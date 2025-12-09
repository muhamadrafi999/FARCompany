<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_activity', function (Blueprint $table) {
            $table->id();
            $table->string('user_name'); // nama pelamar
            $table->string('activity');  // aktivitas yang dilakukan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_activity');
    }
};
