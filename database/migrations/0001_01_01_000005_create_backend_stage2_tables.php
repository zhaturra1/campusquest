<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mission_id')->constrained()->cascadeOnDelete();
            $table->timestamp('registered_at')->useCurrent();
            $table->timestamps();
            $table->unique(['user_id', 'mission_id']);
        });

        Schema::create('xp_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('source_type', 40);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->integer('amount');
            $table->string('description', 255);
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120);
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->string('participation_role', 60)->nullable()->after('mission_id');
            $table->date('activity_date')->nullable()->after('participation_role');
            $table->foreignId('validated_by')->nullable()->after('admin_notes')->constrained('users')->nullOnDelete();
        });

        Schema::table('user_badges', function (Blueprint $table) {
            $table->unique(['user_id', 'badge_id']);
        });

        Schema::table('team_members', function (Blueprint $table) {
            $table->unique(['team_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropUnique(['team_id', 'user_id']);
        });

        Schema::table('user_badges', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'badge_id']);
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('validated_by');
            $table->dropColumn(['participation_role', 'activity_date']);
        });

        Schema::dropIfExists('notifications');
        Schema::dropIfExists('xp_logs');
        Schema::dropIfExists('mission_registrations');
    }
};
