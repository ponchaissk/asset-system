<?php

namespace App\Filament\Pages;

use App\Settings\GeneralSettings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;

class ManageGeneralSettings extends SettingsPage
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth'; // ไอคอนฟันเฟือง
    protected static ?string $navigationLabel = 'ตั้งค่าระบบ';
    protected static ?string $title = 'ตั้งค่าระบบทั่วไป';
    protected static string $settings = GeneralSettings::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('ข้อมูลหน่วยงาน')
                    ->description('ข้อมูลพื้นฐานที่ใช้แสดงผลในระบบ')
                    ->schema([
                        Forms\Components\TextInput::make('school_name')
                            ->label('ชื่อโรงเรียน/หน่วยงาน')
                            ->required()
                            ->columnSpanFull(),
                        
                        Forms\Components\FileUpload::make('site_logo')
                            ->label('โลโก้หน่วยงาน')
                            ->image()
                            ->directory('site-settings')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('การตั้งค่าครุภัณฑ์')
                    ->description('ค่าเริ่มต้นสำหรับใช้ในการรันรหัส')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('default_prefix')
                            ->label('คำนำหน้า (Prefix) เริ่มต้น')
                            ->default('สสก')
                            ->required(),

                        Forms\Components\TextInput::make('current_fiscal_year')
                            ->label('ปีงบประมาณปัจจุบัน')
                            ->default(substr(date('Y') + 543, 2))
                            ->required(),
                    ]),
            ]);
    }
}