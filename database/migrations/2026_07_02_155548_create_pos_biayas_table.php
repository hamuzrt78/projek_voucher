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
        Schema::create('pos_biayas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_biaya', 200);
            $table->double('anggaran', 15, 2)->default(0);
            $table->double('realisasi', 15, 2)->default(0);
            $table->double('sisa', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_biayas');
    }
};
