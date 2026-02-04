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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();

            // 1. รหัสและรายละเอียดหลัก
            // เก็บ code_asset เป็น index เพื่อให้ค้นหาเร็ว
            $table->string('code')->nullable()->index()->comment('รหัสครุภัณฑ์ (code_asset)');
            $table->string('code_type')->nullable()->comment('รหัสหมวด (code_type)');
            $table->string('name')->nullable()->comment('ชื่อรายการ (property)');
            $table->string('model')->nullable()->comment('ยี่ห้อ/รุ่น (model)');
            
            // 2. สถานที่และหน่วยงาน
            $table->string('location')->nullable()->comment('สถานที่ (building+room)');
            $table->string('workgroup')->nullable()->comment('กลุ่มสาระ (workgroup)');
            
            // 3. ข้อมูลการเงินและที่มา
            $table->decimal('price', 12, 2)->nullable()->comment('ราคา (price)');
            $table->date('acquired_at')->nullable()->comment('วันที่ได้รับ (asset_date)');
            $table->string('fiscal_year')->nullable()->comment('ปีงบประมาณ (budget_year)');
            $table->string('reference_doc')->nullable()->comment('เลขที่เอกสาร (book)');
            
            // 4. สถานะและผู้รับผิดชอบ
            $table->string('status')->default('active')->comment('สถานะการใช้งาน');
            $table->text('status_remark')->nullable()->comment('หมายเหตุสถานะ');
            $table->string('responsible_person')->nullable()->comment('ผู้รับผิดชอบ (officer_person)');
            
            // 5. ข้อมูลอื่นๆ (เก็บไว้เผื่อใช้)
            $table->string('image_path')->nullable()->comment('รูปภาพ (photo)');
            $table->string('company_id')->nullable();
            $table->string('budget_type_id')->nullable();
            $table->string('method_id')->nullable();

            $table->timestamps();
        });

        Schema::table('assets', function (Blueprint $table) {
    // เพิ่มฟิลด์ใหม่ (ถ้ามีตารางเดิมอยู่แล้วให้ใช้ table ถ้าสร้างใหม่ใช้ create)
    $table->string('prefix')->default('สสก');
    $table->foreignId('asset_type_id')->nullable()->constrained();
    $table->foreignId('asset_list_id')->nullable()->constrained();
    $table->integer('running_number')->default(0); // เก็บเลขลำดับเพียวๆ ไว้คำนวณ (เช่น 19)
    // $table->string('fiscal_year'); // (มีอยู่แล้วจากโค้ดเก่า)
    // $table->string('code'); // (มีอยู่แล้ว เก็บ string เต็มๆ)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};