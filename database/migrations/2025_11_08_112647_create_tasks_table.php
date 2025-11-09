<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('project_id')->comment('проект');
            $table->foreign('project_id')->references('id')->on('projects');
            $table->unsignedBigInteger('status_id')->comment('статус');
            $table->foreign('status_id')->references('id')->on('task_statuses');
            $table->string('name')->comment('заголовок');
            $table->text('description')->comment('описание');
            $table->dateTime('end_date')->nullable()->comment('дата завершения');
            $table->unsignedBigInteger('user_id')->comment('исполнитель');
            $table->foreign('user_id')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
