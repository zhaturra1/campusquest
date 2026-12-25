<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('missions', function (Blueprint $table) {
            if (! Schema::hasColumn('missions', 'image_path')) {
                $table->string('image_path')->nullable()->after('location');
            }
            if (! Schema::hasColumn('missions', 'partner_name')) {
                $table->string('partner_name')->nullable()->after('image_path');
            }
            if (! Schema::hasColumn('missions', 'registration_url')) {
                $table->string('registration_url')->nullable()->after('partner_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('missions', function (Blueprint $table) {
            $cols = array_filter(
                ['image_path', 'partner_name', 'registration_url'],
                fn ($c) => Schema::hasColumn('missions', $c)
            );
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
