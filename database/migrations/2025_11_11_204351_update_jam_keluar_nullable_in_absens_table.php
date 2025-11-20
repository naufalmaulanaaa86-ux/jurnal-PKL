<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('absens', function (Blueprint $table) {
            $table->dateTime('jam_keluar')->nullable()->change();
            $table->dateTime('jam_masuk')->nullable()->change(); // optional, kalau mau jam_masuk juga bisa null untuk alpa
        });
    }

    public function down(): void
    {
        Schema::table('absens', function (Blueprint $table) {
            $table->dateTime('jam_keluar')->nullable(false)->change();
            $table->dateTime('jam_masuk')->nullable(false)->change();
        });
    }
};

