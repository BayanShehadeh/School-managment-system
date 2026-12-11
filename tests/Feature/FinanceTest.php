<?php

namespace Tests\Feature;

use App\Models\Fee;
use App\Models\Grade;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceTest extends TestCase
{
    use RefreshDatabase;

    private $accountant;
    private $grade;
    private $c1;
    private $c2;
    private $guardian;

    protected function setUp(): void
    {
        parent::setUp();

        $this->accountant = $this->user('acc', User::ROLE_ACCOUNTANT);
        $this->grade = Grade::create(['name' => 'G']);
        $this->c1 = $this->grade->classrooms()->create(['name' => 'C1']);
        $this->c2 = $this->grade->classrooms()->create(['name' => 'C2']);
        $this->guardian = $this->user('parent', User::ROLE_PARENT)->guardian()->create(['phone' => '1']);
    }

    private function user($key, $role)
    {
        return User::create(['name' => $key, 'email' => "{$key}@t.test", 'password' => 'x', 'role' => $role]);
    }

    private function student($key, $classroom)
    {
        $section = $classroom->sections()->firstOrCreate(['name' => 'أ'], ['grade_id' => $this->grade->id]);

        return $this->user($key, User::ROLE_STUDENT)->student()->create([
            'guardian_id' => $this->guardian->id, 'grade_id' => $this->grade->id, 'classroom_id' => $classroom->id,
            'section_id' => $section->id, 'gender' => 'male', 'birth_date' => '2018-01-01',
        ]);
    }

    private function feePayload(array $overrides = [])
    {
        return array_merge([
            'name' => 'القسط الأول', 'type' => 'tuition', 'amount' => '500',
            'grade_id' => $this->grade->id, 'classroom_id' => '', 'academic_year' => Fee::currentAcademicYear(),
        ], $overrides);
    }

    public function test_fee_is_charged_to_targeted_students_and_amount_changes_propagate()
    {
        $a = $this->student('a', $this->c1);
        $b = $this->student('b', $this->c2);

        $this->actingAs($this->accountant)->post(route('finance.fees.store'), $this->feePayload())->assertSessionHas('success');
        $this->post(route('finance.fees.store'), $this->feePayload(['name' => 'باص', 'type' => 'transport', 'amount' => 100, 'classroom_id' => $this->c1->id]));

        $this->assertEquals(600, $a->charges()->sum('amount'));
        $this->assertEquals(500, $b->charges()->sum('amount'));

        $fee = Fee::firstWhere('name', 'القسط الأول');
        $this->put(route('finance.fees.update', $fee), $this->feePayload(['amount' => 450]))->assertSessionHas('success');
        $this->assertEquals(450, $b->charges()->sum('amount'));

        // retargeting a fee that has charges is refused
        $this->put(route('finance.fees.update', $fee), $this->feePayload(['classroom_id' => $this->c2->id]))->assertSessionHas('error');

        // a student who joins later gets this year's matching fees through "apply"
        $c = $this->student('c', $this->c1);
        $this->post(route('finance.fees.apply', $fee))->assertSessionHas('success');
        $this->assertEquals(450, $c->charges()->sum('amount'));

        $this->get(route('finance.fees.index'))->assertOk()->assertSee('القسط الأول');
        $this->get(route('finance.fees.create'))->assertOk();
        $this->get(route('finance.fees.edit', $fee))->assertOk();
    }

    public function test_students_created_by_admin_get_current_fees()
    {
        $this->actingAs($this->accountant)->post(route('finance.fees.store'), $this->feePayload());
        $section = $this->c1->sections()->create(['name' => 'أ', 'grade_id' => $this->grade->id]);

        $this->actingAs($this->user('admin', User::ROLE_ADMIN))->post(route('students.store'), [
            'name' => 'new', 'email' => 'new@t.test', 'password' => 'secret123', 'guardian_id' => $this->guardian->id,
            'grade_id' => $this->grade->id, 'classroom_id' => $this->c1->id, 'section_id' => $section->id,
            'gender' => 'male', 'birth_date' => '2018-01-01',
        ])->assertSessionHas('success');

        $this->assertEquals(500, Student::first()->charges()->sum('amount'));
    }

    public function test_payments_balance_receipt_and_delete()
    {
        $a = $this->student('a', $this->c1);
        $this->actingAs($this->accountant)->post(route('finance.fees.store'), $this->feePayload());

        $this->post(route('finance.payments.store', $a), [
            'amount' => 200, 'paid_at' => today()->toDateString(), 'method' => 'cash',
        ])->assertSessionHas('success');

        $payment = Payment::first();
        $this->assertSame($this->accountant->id, $payment->received_by);
        $this->assertEquals(300, Student::withBalance()->find($a->id)->balance);

        $this->get(route('finance.accounts.index'))->assertOk()->assertSee('300.00');
        $this->get(route('finance.accounts.index', ['status' => 'paid']))->assertOk()->assertDontSee('300.00');
        $this->get(route('finance.accounts.show', $a))->assertOk()->assertSee($payment->receipt_no);
        $this->get(route('finance.payments.show', $payment))->assertOk()->assertSee('إيصال قبض')->assertSee('200.00');
        $this->get(route('finance.payments.index'))->assertOk()->assertSee($payment->receipt_no);
        $this->get('/dashboard')->assertOk()->assertSee('مقبوضات اليوم');

        $this->post(route('finance.payments.store', $a), ['amount' => 50, 'paid_at' => today()->addDay()->toDateString(), 'method' => 'cash'])
            ->assertSessionHasErrors('paid_at');
        $this->post(route('finance.payments.store', $a), ['amount' => 0, 'paid_at' => today()->toDateString(), 'method' => 'cash'])
            ->assertSessionHasErrors('amount');

        $this->delete(route('finance.payments.destroy', $payment))->assertSessionHas('success');
        $this->assertEquals(500, Student::withBalance()->find($a->id)->balance);
    }

    public function test_parent_sees_child_balance_and_access_rules()
    {
        $a = $this->student('a', $this->c1);
        $this->actingAs($this->accountant)->post(route('finance.fees.store'), $this->feePayload());

        $this->actingAs($this->guardian->user)->get('/dashboard')->assertOk()->assertSee('المتبقي: 500.00');
        $this->get(route('finance.accounts.index'))->assertForbidden();
        $this->actingAs($this->user('t', User::ROLE_TEACHER))->get(route('finance.fees.index'))->assertForbidden();
        $this->actingAs($this->user('admin', User::ROLE_ADMIN))->get(route('finance.accounts.show', $a))->assertOk();
    }

    public function test_grade_with_fees_cannot_be_deleted()
    {
        $grade = Grade::create(['name' => 'Empty']);
        Fee::create($this->feePayload(['grade_id' => $grade->id, 'classroom_id' => null]));

        $this->actingAs($this->user('admin', User::ROLE_ADMIN))->delete(route('grades.destroy', $grade))->assertSessionHas('error');
    }
}
