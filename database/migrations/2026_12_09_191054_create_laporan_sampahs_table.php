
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
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();

            // Relasi ke pelapor
            $table->string('nik_pelapor', 16);

            // Data laporan
            $table->string('foto');
            $table->string('koordinat');

            // Kriteria SPK
            $table->integer('c1');
            $table->integer('c2');
            $table->integer('c3');
            $table->integer('c4');
            $table->integer('c5');

            // Status laporan
            $table->enum('status', ['pending', 'proses', 'selesai'])
                  ->default('pending');

            $table->timestamps();

            // Relasi foreign key
            $table->foreign('nik_pelapor')
                  ->references('nik')
                  ->on('masyarakats')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
