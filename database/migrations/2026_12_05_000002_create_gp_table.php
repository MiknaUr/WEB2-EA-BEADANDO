<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gp', function (Blueprint $table) {
            $table->date('datum')->primary();
            $table->string('nev', 30);
            $table->string('helyszin', 30);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gp');
    }
};
