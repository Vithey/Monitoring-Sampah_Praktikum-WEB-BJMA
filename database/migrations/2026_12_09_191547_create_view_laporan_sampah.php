<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE VIEW view_laporan_sampah AS
            SELECT
                laporan_sampahs.id,
                laporan_sampahs.nik,
                masyarakats.nama,
                masyarakats.telp,
                masyarakats.email,
                laporan_sampahs.jenis_sampah,
                laporan_sampahs.alamat_lokasi,
                laporan_sampahs.keterangan,
                laporan_sampahs.foto,
                laporan_sampahs.status,
                laporan_sampahs.created_at,
                laporan_sampahs.updated_at
            FROM laporan_sampahs
            INNER JOIN masyarakats
                ON masyarakats.nik = laporan_sampahs.nik
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS view_laporan_sampah");
    }
};
