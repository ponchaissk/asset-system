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
        Schema::create('asset_lists', function (Blueprint $table) {
    $table->id();
    $table->foreignId('asset_type_id')->constrained()->cascadeOnDelete(); // ผูกกับตารางแม่
    $table->string('code'); // เก็บ "013"
    $table->string('name'); // เก็บ "เครื่องพิมพ์เลเซอร์"
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_lists');
    }
};
