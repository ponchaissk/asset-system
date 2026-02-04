<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $school_name; // ชื่อโรงเรียน
    public string $default_prefix; // Prefix เริ่มต้น (สสก)
    public string $current_fiscal_year; // ปีงบประมาณปัจจุบัน
    public ?string $site_logo; // โลโก้ (ใส่ ? เพราะอาจจะไม่มีก็ได้)

    public static function group(): string
    {
        return 'general';
    }
}