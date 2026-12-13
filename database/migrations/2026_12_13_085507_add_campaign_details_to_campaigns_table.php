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
        Schema::table('campaigns', function (Blueprint $table) {
            $table->string('brand', 150)->nullable()->after('gambar');
            $table->string('nama_campaign', 150)->nullable()->after('brand');
            $table->text('brief')->nullable()->after('konsep');
            $table->string('target_audiens', 255)->nullable()->after('brief');
            $table->date('tanggal_mulai')->nullable()->after('target_audiens');
            $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
            $table->string('status', 20)->default('Draft')->after('tanggal_selesai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropColumn([
                'brand',
                'nama_campaign',
                'brief',
                'target_audiens',
                'tanggal_mulai',
                'tanggal_selesai',
                'status',
            ]);
        });
    }
};
