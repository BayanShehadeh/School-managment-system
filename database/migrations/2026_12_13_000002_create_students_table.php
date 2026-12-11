<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->foreignId('guardian_id')->constrained()->onDelete('restrict');
            $table->foreignId('grade_id')->constrained()->onDelete('restrict');
            $table->foreignId('classroom_id')->constrained()->onDelete('restrict');
            $table->foreignId('section_id')->constrained()->onDelete('restrict');
            $table->enum('gender', ['male', 'female']);
            $table->date('birth_date');
            $table->string('national_id', 30)->nullable()->unique();
            $table->date('admission_date')->nullable();
            $table->string('address')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
}
