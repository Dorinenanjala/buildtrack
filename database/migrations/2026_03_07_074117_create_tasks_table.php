<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task_name');
            $table->enum('status', ['Pending', 'Ongoing', 'Completed'])->default('Pending');
            $table->unsignedBigInteger('assigned_to')->nullable();
$table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->onDelete('cascade'); // ensures tasks are deleted if the project is deleted
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};