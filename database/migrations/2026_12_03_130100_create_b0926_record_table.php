<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0926_record', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->string('bin_code');
            $table->date('expiry_on')->nullable();
            $table->date('due_on')->nullable();
            $table->string('priority_band');
            $table->dateTime('window_end')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0926_record');
    }
};
