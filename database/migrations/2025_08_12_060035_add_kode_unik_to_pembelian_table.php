<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('pembelians', function (Blueprint $table) {
        if (!Schema::hasColumn('pembelians', 'total_bayar')) {
            $table->integer('total_bayar')->nullable();
        }
    });
}

public function down(): void
{
    Schema::table('pembelians', function (Blueprint $table) {
        $table->dropColumn('total_bayar');
    });
}

};
