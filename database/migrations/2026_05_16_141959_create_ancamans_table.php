<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ancamans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bencana_id')
                ->constrained('bencanas')
                ->onDelete('cascade');

            $table->string('nama_ancaman');
            $table->string('magnitudo')->nullable();
            $table->string('tinggi_gelombang')->nullable();

            $table->bigInteger('penduduk_terdampak')->default(0);
            $table->bigInteger('korban_jiwa')->default(0);
            $table->bigInteger('pengungsi')->default(0);

            $table->enum('status', [
                'normal',
                'siaga',
                'awas',
                'darurat'
            ])->default('normal');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ancamans');
    }
};
