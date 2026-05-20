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
        // Relasi Pengaduan ke table kategori dan Users
        Schema::table('pengaduan', function(Blueprint $table){
            $table->foreign('kategori_id')->references('id')->on('pengaduan')->onUpdateCascade()->onDeletCascade();
            $table->foreign('masyarakat_id')->references('id')->on('users')->onUpdateCascade()->onDeletCascade();
        });
        // Relasi Tanggapan ke table Pengaduan dan Users
        Schema::table('tanggapan', function(Blueprint $table){
            $table->foreign('users-id')->references('id')->on('users')->onUpdateCascade()->onDeletCascade();
            $table->foreign('pengaduan_id')->references('id')->on('pengaduan')->onUpdateCascade()->onDeletCascade();
        });

    }     

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
