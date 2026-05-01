<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('domains', function (Blueprint $table) {
            $table->index(['user_id', 'order_index'], 'domains_user_order_index');
        });

        Schema::table('goals', function (Blueprint $table) {
            $table->index(['user_id', 'month'], 'goals_user_month_index');
            $table->index(['domain_id', 'month'], 'goals_domain_month_index');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->index(['user_id', 'type'], 'tasks_user_type_index');
            $table->index(['user_id', 'completed_today'], 'tasks_user_completed_index');
            $table->index(['goal_id', 'type'], 'tasks_goal_type_index');
            $table->index(['task_date'], 'tasks_task_date_index');
            $table->index(['last_completed_at'], 'tasks_last_completed_at_index');
        });

        Schema::table('schedule_slots', function (Blueprint $table) {
            $table->index(['user_id', 'day_type', 'start_time'], 'schedule_slots_user_day_start_index');
        });

        Schema::table('notes', function (Blueprint $table) {
            $table->index(['user_id'], 'notes_user_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('domains', function (Blueprint $table) {
            $table->dropIndex('domains_user_order_index');
        });

        Schema::table('goals', function (Blueprint $table) {
            $table->dropIndex('goals_user_month_index');
            $table->dropIndex('goals_domain_month_index');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex('tasks_user_type_index');
            $table->dropIndex('tasks_user_completed_index');
            $table->dropIndex('tasks_goal_type_index');
            $table->dropIndex('tasks_task_date_index');
            $table->dropIndex('tasks_last_completed_at_index');
        });

        Schema::table('schedule_slots', function (Blueprint $table) {
            $table->dropIndex('schedule_slots_user_day_start_index');
        });

        Schema::table('notes', function (Blueprint $table) {
            $table->dropIndex('notes_user_id_index');
        });
    }
};
