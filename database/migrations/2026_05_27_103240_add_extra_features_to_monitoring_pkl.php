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
        // Tambahkan kolom foto di jurnals
        Schema::table('jurnals', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('deskripsi');
        });

        // Buat tabel penilaians
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penempatan_id')->constrained('penempatans')->onDelete('cascade');
            $table->integer('disiplin')->default(0);
            $table->integer('kerja_sama')->default(0);
            $table->integer('tanggung_jawab')->default(0);
            $table->integer('komunikasi')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jurnals', function (Blueprint $table) {
            $table->dropColumn('foto');
        });

        Schema::dropIfExists('penilaians');
    }
};
