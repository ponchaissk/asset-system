<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // ใส่ค่าเริ่มต้นให้ระบบ
        $this->migrator->add('general.school_name', 'โรงเรียนสตรีสิริเกศ');
        $this->migrator->add('general.default_prefix', 'สสก');
        $this->migrator->add('general.current_fiscal_year', '69');
        $this->migrator->add('general.site_logo', null); // โลโก้ให้เป็นค่าว่างไปก่อน
    }
};