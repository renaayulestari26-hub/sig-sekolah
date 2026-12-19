<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sekolahs')) {
            return;
        }

        Schema::create('sekolahs', function (Blueprint $table) {
            $table->id();
            $table->string('npsn', 20)->unique();
            $table->string('nama');
            $table->string('jenjang', 20);
            $table->string('status', 20);
            $table->string('alamat')->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('telepon', 30)->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Jangan hapus tabel sekolahs karena bisa berisi data.
        if (app()->environment('testing')) {
            Schema::dropIfExists('sekolahs');
        }
    }
};
