<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_quotas', function (Blueprint $table) {
            $table->id();
            $table->string('route_id');        // selo, suwanting, dll
            $table->date('date');              // tanggal pendakian
            $table->integer('max_quota');      // kuota maksimal
            $table->timestamps();

            $table->unique(['route_id', 'date']); // 1 jalur 1 tanggal = 1 record
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_quotas');
    }
};