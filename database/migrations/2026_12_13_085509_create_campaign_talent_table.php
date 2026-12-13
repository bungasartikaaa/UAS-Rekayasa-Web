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
        Schema::create('campaign_talent', function (Blueprint $table) {
            $table->unsignedBigInteger('id_campaign');
            $table->unsignedBigInteger('id_talent');
            $table->string('peran', 100)->nullable();

            $table->foreign('id_campaign')
                ->references('id_campaign')
                ->on('campaigns')
                ->cascadeOnDelete();

            $table->foreign('id_talent')
                ->references('id_talent')
                ->on('talents')
                ->cascadeOnDelete();

            $table->primary(['id_campaign', 'id_talent']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_talent');
    }
};
