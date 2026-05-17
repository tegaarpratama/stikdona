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
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn(['potongan_terlambat', 'potongan_absen']);
            $table->integer('total_jam_penalti')->default(0)->after('tunjangan');
            $table->decimal('total_potongan', 15, 2)->default(0)->after('total_jam_penalti');
            $table->integer('jml_kehadiran')->default(0)->after('total_potongan');
            $table->integer('jml_mangkir')->default(0)->after('jml_kehadiran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('potongan_terlambat', 15, 2)->default(0);
            $table->decimal('potongan_absen', 15, 2)->default(0);
            $table->dropColumn(['total_jam_penalti', 'total_potongan', 'jml_kehadiran', 'jml_mangkir']);
        });
    }
};
