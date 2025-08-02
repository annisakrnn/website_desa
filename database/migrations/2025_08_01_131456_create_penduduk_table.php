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
    Schema::create('penduduk', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('nik')->unique();
        $table->enum('jenis_kelamin', ['L', 'P']);
        $table->integer('umur');
        $table->string('agama');
        $table->string('pekerjaan');
        $table->text('alamat');
        $table->string('status_perkawinan');
        $table->string('pendidikan_terakhir');
        $table->timestamps();
    });
}

    // /**
    //  * Reverse the migrations.
    //  */
    // public function down(): void
    // {
    //     Schema::dropIfExists('penduduk');
    // }
};
