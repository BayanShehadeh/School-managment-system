<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUserAccount;
use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GuardianController extends Controller
{
    use ManagesUserAccount;

    public function index()
    {
        $guardians = Guardian::with('user')->withCount('students')->orderBy('id')->get();

        return view('guardians.index', compact('guardians'));
    }

    public function create()
    {
        return view('guardians.form', ['guardian' => new Guardian()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $this->createAccount($data, User::ROLE_PARENT)->guardian()->create($data);
        });

        return redirect()->route('guardians.index')->with('success', 'تمت إضافة ولي الأمر بنجاح');
    }

    public function show(Guardian $guardian)
    {
        $guardian->load('user', 'students.user', 'students.grade', 'students.classroom', 'students.section');

        return view('guardians.show', compact('guardian'));
    }

    public function edit(Guardian $guardian)
    {
        return view('guardians.form', compact('guardian'));
    }

    public function update(Request $request, Guardian $guardian)
    {
        $data = $this->validated($request, $guardian);

        DB::transaction(function () use ($data, $guardian) {
            $this->updateAccount($guardian->user, $data);
            $guardian->update($data);
        });

        return redirect()->route('guardians.index')->with('success', 'تم تعديل بيانات ولي الأمر بنجاح');
    }

    public function destroy(Guardian $guardian)
    {
        if ($guardian->students()->exists()) {
            return back()->with('error', 'لا يمكن حذف ولي الأمر لوجود طلاب مرتبطين به');
        }

        $guardian->user->delete();

        return back()->with('success', 'تم حذف ولي الأمر بنجاح');
    }

    private function validated(Request $request, Guardian $guardian = null)
    {
        return $request->validate($this->accountRules(optional($guardian)->user) + [
            'phone' => ['required', 'string', 'max:20'],
            'national_id' => ['nullable', 'string', 'max:30', Rule::unique('guardians')->ignore($guardian)],
            'job' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:191'],
        ]);
    }
}
