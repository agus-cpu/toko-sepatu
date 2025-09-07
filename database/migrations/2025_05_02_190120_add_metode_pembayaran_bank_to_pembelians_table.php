<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelians', function (Blueprint $table) {
            if (!Schema::hasColumn('pembelians', 'metode_pembayaran')) {
                $table->string('metode_pembayaran')->after('total');
            }

            if (!Schema::hasColumn('pembelians', 'bank')) {
                $table->string('bank')->nullable()->after('metode_pembayaran');
                $table->string('no_transaksi')->nullable()->after('bank');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembelians', function (Blueprint $table) {
            $table->dropColumn('metode_pembayaran');
            $table->dropColumn('bank');
        });
    }
};
