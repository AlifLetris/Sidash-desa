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
        Schema::table('complaints', function (Blueprint $table) {
            $table->timestamp('started_at')->nullable()->after('assigned_at');
            $table->unsignedTinyInteger('rating')->nullable()->after('completed_at');
            $table->text('feedback_notes')->nullable()->after('rating');
            $table->timestamp('feedback_submitted_at')->nullable()->after('feedback_notes');
        });

        Schema::table('feedback', function (Blueprint $table) {
            $table->foreignId('complaint_id')->nullable()->after('user_id')->constrained('complaints')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->dropForeign(['complaint_id']);
            $table->dropColumn('complaint_id');
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['started_at', 'rating', 'feedback_notes', 'feedback_submitted_at']);
        });
    }
};
