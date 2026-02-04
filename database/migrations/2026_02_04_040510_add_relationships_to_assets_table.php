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
        Schema::table('assets', function (Blueprint $table) {
            
            // 1. ประเภทเงิน
            if (!Schema::hasColumn('assets', 'budget_type_id')) {
                $table->foreignId('budget_type_id')->nullable()->constrained();
            }

            // 2. วิธีการได้มา
            if (!Schema::hasColumn('assets', 'acquisition_method_id')) {
                $table->foreignId('acquisition_method_id')->nullable()->constrained();
            }

            // 3. สถานที่ตั้ง
            if (!Schema::hasColumn('assets', 'location_id')) {
                $table->foreignId('location_id')->nullable()->constrained();
            }

            // 4. โครงการ
            if (!Schema::hasColumn('assets', 'project_id')) {
                $table->foreignId('project_id')->nullable()->constrained();
            }

            // 5. ผู้ขาย (Vendor)
            if (!Schema::hasColumn('assets', 'vendor_id')) {
                $table->foreignId('vendor_id')->nullable()->constrained();
            }

            // 6. บุคลากร (Personnel)
            if (!Schema::hasColumn('assets', 'personnel_id')) {
                $table->foreignId('personnel_id')->nullable()->constrained();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            //
        });
    }
};
