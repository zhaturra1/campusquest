<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'headline')) {
                $table->string('headline', 140)->nullable()->after('faculty');
            }
            if (! Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable()->after('headline');
            }
            if (! Schema::hasColumn('users', 'skills')) {
                $table->string('skills', 500)->nullable()->after('bio');
            }
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 40)->nullable()->after('skills');
            }
            if (! Schema::hasColumn('users', 'social_link')) {
                $table->string('social_link', 255)->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'avatar_path')) {
                $table->string('avatar_path', 255)->nullable()->after('social_link');
            }
        });

        if (! Schema::hasTable('portfolio_stories')) {
            Schema::create('portfolio_stories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->text('content');
                $table->string('photo_path', 255)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('portfolio_experiences')) {
            Schema::create('portfolio_experiences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('title', 140);
                $table->string('organization', 140)->nullable();
                $table->string('period', 80)->nullable();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('community_messages')) {
            Schema::create('community_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('parent_id')->nullable()->constrained('community_messages')->cascadeOnDelete();
                $table->string('tag', 40)->default('Proyek & Lomba');
                $table->text('body');
                $table->unsignedInteger('likes_count')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('community_messages');
        Schema::dropIfExists('portfolio_experiences');
        Schema::dropIfExists('portfolio_stories');

        Schema::table('users', function (Blueprint $table) {
            foreach (['avatar_path', 'social_link', 'phone', 'skills', 'bio', 'headline'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
