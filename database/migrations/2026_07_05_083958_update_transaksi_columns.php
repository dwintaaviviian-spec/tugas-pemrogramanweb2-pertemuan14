<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi', 'kode_transaksi')) {
                $table->string('kode_transaksi')->nullable()->unique()->after('id');
            }

            if (!Schema::hasColumn('transaksi', 'tanggal_dikembalikan')) {
                $table->date('tanggal_dikembalikan')->nullable()->after('tanggal_kembali');
            }

            if (!Schema::hasColumn('transaksi', 'denda')) {
                $table->integer('denda')->default(0)->after('status');
            }

            if (!Schema::hasColumn('transaksi', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('denda');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            if (Schema::hasColumn('transaksi', 'kode_transaksi')) {
                $table->dropColumn('kode_transaksi');
            }

            if (Schema::hasColumn('transaksi', 'tanggal_dikembalikan')) {
                $table->dropColumn('tanggal_dikembalikan');
            }

            if (Schema::hasColumn('transaksi', 'denda')) {
                $table->dropColumn('denda');
            }

            if (Schema::hasColumn('transaksi', 'keterangan')) {
                $table->dropColumn('keterangan');
            }
        });
    }
};