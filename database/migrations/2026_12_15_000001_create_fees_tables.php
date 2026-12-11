<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeesTables extends Migration
{
    public function up()
    {
        // A fee definition for a whole grade, or one classroom of it.
        Schema::create('fees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['tuition', 'transport', 'books', 'uniform', 'activities', 'other']);
            $table->decimal('amount', 10, 2);
            $table->foreignId('grade_id')->constrained()->onDelete('restrict');
            $table->foreignId('classroom_id')->nullable()->constrained()->onDelete('restrict');
            $table->string('academic_year', 9);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // The fee charged to each student (amount copied so it can differ per student later).
        Schema::create('student_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('fee_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->timestamps();

            $table->unique(['student_id', 'fee_id']);
        });

        // Money received on a student's account.
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->date('paid_at');
            $table->enum('method', ['cash', 'bank_transfer', 'cheque', 'card']);
            $table->string('reference', 100)->nullable();
            $table->string('notes')->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('paid_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('student_fees');
        Schema::dropIfExists('fees');
    }
}
