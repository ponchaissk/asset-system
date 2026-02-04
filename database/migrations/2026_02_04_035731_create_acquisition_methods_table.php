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
        Schema::create('acquisition_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable(); // รหัส (เช่น 2560-01)
            $table->string('name'); // ชื่อ (เช่น เฉพาะเจาะจง)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acquisition_methods');
    }
};
