<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content')->nullable();
            $table->string('lesson_url')->nullable();
            $table->string('file')->nullable();
            $table->unsignedBigInteger('modul_id');
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->foreign('modul_id')->references('id')->on('modules')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('lessons');
    }
};
