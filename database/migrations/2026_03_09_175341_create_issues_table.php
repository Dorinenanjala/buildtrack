<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('issues', function (Blueprint $table) {
        $table->id();

        $table->foreignId('project_id')->constrained()->cascadeOnDelete();

        $table->string('title');
        $table->text('description')->nullable();

        $table->enum('priority', ['Low', 'Medium', 'High'])->default('Medium');

        $table->enum('status', ['Open', 'In Progress', 'Resolved'])->default('Open');

        $table->foreignId('assigned_to')->nullable()->constrained('users');

        $table->timestamps();
$table->string('status')->default('Open');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
