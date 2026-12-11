<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeachersTable extends Migration
{
    public function up()
    {
        // Profile data; name, email and password live on the linked user account.
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->string('specialization', 100);
            $table->enum('gender', ['male', 'female']);
            $table->string('phone', 20)->nullable();
            $table->date('joining_date')->nullable();
            $table->string('address')->nullable();
            $table->timestamps();
        });

        Schema::create('section_teacher', function (Blueprint $table) {
            $table->foreignId('section_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->primary(['section_id', 'teacher_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('section_teacher');
        Schema::dropIfExists('teachers');
    }
}
