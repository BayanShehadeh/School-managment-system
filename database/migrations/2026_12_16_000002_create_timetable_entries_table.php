<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTimetableEntriesTable extends Migration
{
    public function up()
    {
        Schema::create('timetable_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained()->onDelete('cascade');
            $table->unsignedTinyInteger('day');    // 0 = Sunday ... 4 = Thursday
            $table->unsignedTinyInteger('period'); // 1..N
            $table->string('subject', 100);
            $table->foreignId('teacher_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();

            $table->unique(['section_id', 'day', 'period']);
            // a teacher can't be in two sections at the same time
            $table->unique(['teacher_id', 'day', 'period']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('timetable_entries');
    }
}
