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
        Schema::create('master_prodis', function (Blueprint $table) {
            $table->string('id_prodi', 10)->primary(); // VARCHAR(10) Primary Key
            $table->string('nama_prodi', 100);
            $table->string('jenjang', 10);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_prodis');
    }
};
