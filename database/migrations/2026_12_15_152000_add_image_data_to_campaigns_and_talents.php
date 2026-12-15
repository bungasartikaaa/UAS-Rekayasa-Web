<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('campaigns', 'gambar_data')) {
            Schema::table('campaigns', function (Blueprint $table) {
                $table->longText('gambar_data')->nullable()->after('gambar');
                $table->string('gambar_mime', 100)->nullable()->after('gambar_data');
            });
        }

        if (! Schema::hasColumn('talents', 'foto_data')) {
            Schema::table('talents', function (Blueprint $table) {
                $table->longText('foto_data')->nullable()->after('foto');
                $table->string('foto_mime', 100)->nullable()->after('foto_data');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('campaigns', 'gambar_data')) {
            Schema::table('campaigns', function (Blueprint $table) {
                $table->dropColumn(['gambar_data', 'gambar_mime']);
            });
        }

        if (Schema::hasColumn('talents', 'foto_data')) {
            Schema::table('talents', function (Blueprint $table) {
                $table->dropColumn(['foto_data', 'foto_mime']);
            });
        }
    }
};
