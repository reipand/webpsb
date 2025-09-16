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
        Schema::create('student_applications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $t->string('nis');
            $t->string('nama_lengkap');
            $t->string('email');
            $t->string('notelp');
            $t->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $t->string('asal_sekolah');
            $t->string('minat_jurusan');
            $t->string('nama_orang_tua');
            $t->string('orang_tua_telp');
            $t->string('orang_tua_email');
            $t->string('agama', 50);
            $t->string('nik', 16);
            $t->string('ttl', 150); // atau pisah jadi tempat_lahir & tanggal_lahir
            $t->unsignedTinyInteger('umur');

            $t->decimal('nilai_ipa', 5, 2);
            $t->decimal('nilai_ips', 5, 2);
            $t->decimal('nilai_matematika', 5, 2);
            $t->decimal('nilai_binggris', 5, 2);
            $t->decimal('nilai_bindo', 5, 2);
            $t->enum('status_pengumuman', ['pending', 'lulus', 'tidak_lulus'])
                ->default('pending');
            $t->timestamps();

            $t->index(['nis', 'minat_jurusan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_applications');
    }
};
