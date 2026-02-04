<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use App\Models\BudgetType;
use App\Models\AcquisitionMethod;
use App\Models\Location;
use App\Models\Project;
use App\Models\Vendor;
use App\Models\Personnel;
use App\Models\AssetType;
use App\Models\AssetList;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // ปิดการเช็ค Foreign Key ชั่วคราวเพื่อให้ล้างข้อมูลเก่าได้
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // ล้างข้อมูลเก่า (Truncate) - ถ้าไม่อยากลบของเก่าให้ Comment ส่วนนี้ทิ้ง
        BudgetType::truncate();
        AcquisitionMethod::truncate();
        Location::truncate();
        Project::truncate();
        Vendor::truncate();
        Personnel::truncate();
        AssetList::truncate(); // ลบลูกก่อน
        AssetType::truncate(); // ค่อยลบแม่
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('🚀 เริ่มต้นการนำเข้า Master Data...');

        // 1. นำเข้า บุคลากร
        $this->importCsv('personnels.csv', function ($row) {
            Personnel::create([
                'name' => trim($row[1]), // ชื่อ-สกุล
                'department' => isset($row[2]) ? trim($row[2]) : null, // หน่วยงาน
            ]);
        });

        // 2. นำเข้า ผู้ขาย/ผู้รับจ้าง
        $this->importCsv('vendors.csv', function ($row) {
            Vendor::create([
                'tax_id' => trim($row[1]),
                'name' => trim($row[2]),
                'address' => isset($row[3]) ? trim($row[3]) : null,
                'tel' => isset($row[4]) ? trim($row[4]) : null,
                'fax' => isset($row[5]) ? trim($row[5]) : null,
            ]);
        });

        // 3. นำเข้า โครงการ
        $this->importCsv('projects.csv', function ($row) {
            Project::create([
                'code' => trim($row[1]),
                'name' => trim($row[2]),
            ]);
        });

        // 4. นำเข้า สถานที่/อาคาร
        $this->importCsv('locations.csv', function ($row) {
            Location::create([
                'code' => trim($row[1]),
                'name' => trim($row[2]),
            ]);
        });

        // 5. นำเข้า วิธีการได้มา
        $this->importCsv('acquisition_methods.csv', function ($row) {
            AcquisitionMethod::create([
                'code' => trim($row[1]),
                'name' => trim($row[2]),
            ]);
        });

        // 6. นำเข้า ประเภทเงิน
        $this->importCsv('budget_types.csv', function ($row) {
            BudgetType::create([
                'code' => trim($row[1]), // รหัสเช่น 01
                'name' => trim($row[2]),
            ]);
        });

        // 7. นำเข้า ประเภททรัพย์สิน (แม่)
        $this->importCsv('asset_types.csv', function ($row) {
            // CSV: ที่,รหัส,ชื่อ,อายุ,เสื่อม
            // ปรับรหัสให้เป็น 3 หลักเสมอ เช่น 1 -> 001 เพื่อให้ตรงกับไฟล์รายการ
            $code = str_pad(trim($row[1]), 3, '0', STR_PAD_LEFT);
            
            AssetType::create([
                'code' => $code,
                'name' => trim($row[2]),
                'useful_life' => isset($row[3]) ? (int) $row[3] : 0,
                'depreciation_rate' => isset($row[4]) ? (float) $row[4] : 0,
            ]);
        });

        // 8. นำเข้า รายการทรัพย์สิน (ลูก)
        // CSV: ที่,รหัสแม่,ชื่อแม่,รหัสลูก,ชื่อลูก
        $this->importCsv('asset_lists.csv', function ($row) {
            $typeCode = str_pad(trim($row[1]), 3, '0', STR_PAD_LEFT);
            $listCode = str_pad(trim($row[3]), 3, '0', STR_PAD_LEFT);
            $listName = trim($row[4]);

            // หา ID ของแม่ก่อน
            $type = AssetType::where('code', $typeCode)->first();

            if ($type) {
                AssetList::create([
                    'asset_type_id' => $type->id,
                    'code' => $listCode,
                    'name' => $listName,
                ]);
            }
        });
        
        $this->command->info('✅ นำเข้าข้อมูลสำเร็จทุกรายการ!');
    }

    // ฟังก์ชันช่วยอ่าน CSV
    private function importCsv($fileName, $callback)
    {
        $filePath = database_path('data/' . $fileName);
        
        if (!File::exists($filePath)) {
            $this->command->warn("ข้าม: ไม่พบไฟล์ $fileName");
            return;
        }

        $data = array_map('str_getcsv', file($filePath));
        $header = array_shift($data); // เอาบรรทัดหัวตารางออก

        foreach ($data as $row) {
            // ตรวจสอบว่าข้อมูลในแถวนั้นว่างเปล่าหรือไม่ (เช่น บรรทัดสุดท้ายของไฟล์ CSV)
            if (empty($row[0])) continue; 
            
            try {
                $callback($row);
            } catch (\Exception $e) {
                // ถ้า Error แถวไหน ให้ข้ามและแจ้งเตือน
                // $this->command->error("Error importing $fileName: " . $e->getMessage());
            }
        }
        $this->command->info("--> นำเข้า $fileName เสร็จสิ้น");
    }
}