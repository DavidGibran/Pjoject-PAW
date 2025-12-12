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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('david_gibran_id');
            $table->string('nama_pemesan');
            $table->date('tanggal_kunjungan');
            $table->integer('jumlah_tiket');
            $table->double('total_harga');
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->foreign('david_gibran_id')
                ->references('id')
                ->on('david_gibrans')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
