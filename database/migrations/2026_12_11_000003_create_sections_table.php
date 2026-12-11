<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSectionsTable extends Migration
{
    public function up()
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('grade_id')->constrained()->onDelete('restrict');
            $table->foreignId('classroom_id')->constrained()->onDelete('restrict');
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->unique(['classroom_id', 'name']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('sections');
    }
}
