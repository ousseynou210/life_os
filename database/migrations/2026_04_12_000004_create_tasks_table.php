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
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('goal_id')->constrained()->cascadeOnDelete();
            $table->string('title', 200);
            $table->enum('type', ['ponctuelle', 'recurrente', 'libre'])->default('libre');
            $table->date('task_date')->nullable();
            $table->json('recurrence_days')->nullable();
            $table->boolean('completed_today')->default(false);
            $table->date('last_completed_at')->nullable();
            $table->integer('streak')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
