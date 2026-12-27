<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('xp_histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('source_type', 30);
            $t->unsignedBigInteger('source_id');
            $t->string('description');
            $t->unsignedInteger('amount');
            $t->timestamps();
            $t->unique(['user_id', 'source_type', 'source_id']);
        });
        Schema::table('user_badges', fn (Blueprint $t) => $t->unique(['user_id', 'badge_id']));
    }

    public function down(): void
    {
        Schema::table('user_badges', fn (Blueprint $t) => $t->dropUnique(['user_id', 'badge_id']));
        Schema::dropIfExists('xp_histories');
    }
};
