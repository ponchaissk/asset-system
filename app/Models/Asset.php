<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Asset extends Model
{
    use HasFactory;

    // บรรทัดนี้สำคัญมาก: อนุญาตให้บันทึกข้อมูลได้ทุกช่อง (ปลดล็อก Mass Assignment)
    protected $guarded = [];

    // --- ความสัมพันธ์ (Relationships) ---
    
    // 1. ความสัมพันธ์กับตาราง AssetType (หมวดหมู่)
    public function type()
    {
        return $this->belongsTo(AssetType::class, 'asset_type_id');
    }

    // 2. ความสัมพันธ์กับตาราง AssetList (รายการ)
    public function list()
    {
        return $this->belongsTo(AssetList::class, 'asset_list_id');
    }

    public function budgetType() { return $this->belongsTo(BudgetType::class); }
    public function acquisitionMethod() { return $this->belongsTo(AcquisitionMethod::class); }
    public function location() { return $this->belongsTo(Location::class); }
    public function project() { return $this->belongsTo(Project::class); }
    public function vendor() { return $this->belongsTo(Vendor::class); }
    public function personnel() { return $this->belongsTo(Personnel::class); }
    
    // 1. ดึงอัตราค่าเสื่อมจากประเภททรัพย์สิน (ถ้าไม่มีให้เป็น 0)
    public function getDepreciationRateAttribute()
    {
        return $this->type->depreciation_rate ?? 0;
    }

    // 2. คำนวณอายุการใช้งาน (ปี, เดือน, วัน)
    public function getAgeTextAttribute()
    {
        if (!$this->acquired_at) return '-';
        
        $diff = Carbon::parse($this->acquired_at)->diff(now());
        return "{$diff->y} ปี {$diff->m} เดือน {$diff->d} วัน";
    }

    // 3. คำนวณค่าเสื่อมราคาสะสม (Accumulated Depreciation)
    public function getCalculatedDepreciationAttribute()
    {
        if (!$this->price || !$this->acquired_at || $this->depreciation_rate <= 0) {
            return 0;
        }

        $days = Carbon::parse($this->acquired_at)->diffInDays(now());
        $rate = $this->depreciation_rate / 100;
        
        // สูตร: (ราคา * เรท * วัน) / 365
        $depreciation = ($this->price * $rate * $days) / 365;

        // ต้องไม่เกิน (ราคา - 1 บาท)
        $maxDepreciation = $this->price - 1; 

        return min($depreciation, $maxDepreciation);
    }

    // 4. คำนวณมูลค่าสุทธิทางบัญชี (Net Book Value)
    public function getCurrentValueAttribute()
    {
        if (!$this->price) return 0;
        return max(1, $this->price - $this->calculated_depreciation);
    }
}