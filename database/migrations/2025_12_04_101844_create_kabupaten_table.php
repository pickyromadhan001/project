<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kabupaten', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kabupaten', 100);
            $table->decimal('latitude', 10, 7)->nullable();  // centroid opsional
            $table->decimal('longitude', 10, 7)->nullable(); // centroid opsional
            $table->geometry('geom')->nullable();            // polygon wilayah
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kabupaten');
    }
};
