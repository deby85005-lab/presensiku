<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('schedules', 'qr_token')) {
                $table->string('qr_token', 64)->nullable();
            }

            if (!Schema::hasColumn('schedules', 'qr_expires_at')) {
                $table->timestamp('qr_expires_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data yang sudah ada tetap aman.
    }
};