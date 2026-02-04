<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AssetResource\Pages;
use App\Models\Asset;
use App\Models\AssetType;
use App\Models\AssetList;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use App\Settings\GeneralSettings;
use Filament\Tables\Actions\Action;

class AssetResource extends Resource
{
    protected static ?string $model = Asset::class;

    protected static ?string $navigationIcon = 'heroicon-o-qr-code';
    protected static ?string $navigationLabel = 'ทะเบียนครุภัณฑ์';
    protected static ?string $modelLabel = 'ครุภัณฑ์';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // --- ส่วนที่ 1: ระบบสร้างรหัสอัตโนมัติ ---
                Forms\Components\Section::make('สร้างรหัสครุภัณฑ์ (Auto Generate)')
                    ->description('ระบบจะคำนวณเลขรันลำดับให้อัตโนมัติเมื่อเลือกข้อมูลครบ')
                    ->schema([
                        // 1. Prefix (เช่น สสก)
                        Forms\Components\TextInput::make('prefix')
                            ->label('คำนำหน้า (Prefix)')
                            // ใช้ fn() เพื่อดึงค่าจาก Settings แบบ Realtime
                            ->default(fn (GeneralSettings $settings) => $settings->default_prefix) 
                            ->required(),

                        // 2. ปีงบประมาณ (เช่น 68)
                        Forms\Components\TextInput::make('fiscal_year')
                            ->label('ปีงบประมาณ (2 หลัก)')
                            // ดึงค่าจาก Settings
                            ->default(fn (GeneralSettings $settings) => $settings->current_fiscal_year)
                            ->required(),

                        // 3. หมวดหมู่หลัก (001)
                        Forms\Components\Select::make('asset_type_id')
                            ->label('ประเภทครุภัณฑ์')
                            ->options(AssetType::all()->pluck('name', 'id'))
                            ->searchable()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get) {
                                $set('asset_list_id', null);
                                self::generateCode($get, $set);
                            }),

                        // 4. รายการย่อย (013)
                        Forms\Components\Select::make('asset_list_id')
                            ->label('รายการ')
                            ->options(function (Get $get) {
                                $typeId = $get('asset_type_id');
                                if (!$typeId) return [];
                                return AssetList::where('asset_type_id', $typeId)->pluck('name', 'id');
                            })
                            ->searchable()
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::generateCode($get, $set)),

                        // 5. รหัสที่ได้
                        Forms\Components\TextInput::make('code')
                            ->label('รหัสครุภัณฑ์ที่ได้')
                            ->placeholder('ระบบจะสร้างให้อัตโนมัติ...')
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->columnSpanFull()
                            ->extraInputAttributes(['style' => 'font-size: 1.2rem; font-weight: bold; color: #2563eb;']),

                        Forms\Components\Hidden::make('running_number'),
                    ])->columns(2),

                // --- ส่วนที่ 2: ข้อมูลทั่วไป ---
                Forms\Components\Section::make('รายละเอียดข้อมูล')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('ชื่อรายการ (แบบเต็ม)')
                            ->required()
                            ->columnSpanFull(),
                        
                        Forms\Components\TextInput::make('model')
                            ->label('ยี่ห้อ/รุ่น'),

                        Forms\Components\Select::make('location_id')
                            ->label('สถานที่ตั้ง')
                            ->relationship('location', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([ // ปุ่ม +
                                Forms\Components\TextInput::make('code')->label('รหัสอาคาร'),
                                Forms\Components\TextInput::make('name')->required()->label('ชื่ออาคาร/สถานที่'),
                            ]),

                        Forms\Components\Select::make('personnel_id')
                            ->label('ผู้รับผิดชอบ/ผู้ถือครอง')
                            ->relationship('personnel', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([ // ปุ่ม +
                                Forms\Components\TextInput::make('name')->required()->label('ชื่อ-สกุล'),
                                Forms\Components\TextInput::make('department')->label('หน่วยงาน'),
                            ]),

                        Forms\Components\Select::make('budget_type_id')
                            ->label('ประเภทเงิน')
                            ->relationship('budgetType', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([ // ปุ่ม +
                                Forms\Components\TextInput::make('code')->label('รหัส'),
                                Forms\Components\TextInput::make('name')->required()->label('ชื่อประเภทเงิน'),
                            ]),

                        Forms\Components\Select::make('acquisition_method_id')
                            ->label('วิธีการได้มา')
                            ->relationship('acquisitionMethod', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([ // ปุ่ม +
                                Forms\Components\TextInput::make('code')->label('รหัส'),
                                Forms\Components\TextInput::make('name')->required()->label('ชื่อวิธี'),
                            ]),

                        Forms\Components\Select::make('vendor_id')
                            ->label('ผู้ขาย/ผู้รับจ้าง')
                            ->relationship('vendor', 'name')
                            
                            // 1. คำสั่งนี้จะทำให้ "คลิกปุ๊บ ข้อมูลโหลดมาโชว์เลย" ไม่ต้องรอพิมพ์
                            ->preload() 
                            
                            // 2. ปลดล็อกจำนวนรายการ (ค่าเดิมคือ 50) 
                            // ใส่เลขเผื่อไว้เยอะๆ เลยครับ เช่น 1000 ร้านค้า
                            ->optionsLimit(1000) 
                            
                            // 3. (แนะนำ) ให้ค้นหาจาก ชื่อ หรือ เลขผู้เสียภาษี ได้ด้วย
                            ->searchable(['name', 'tax_id'])
                            
                            // 4. (แนะนำ) จัดรูปแบบการแสดงผลให้เห็นชื่อคู่กับเลขภาษี
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->name} " . ($record->tax_id ? " ({$record->tax_id})" : ""))
                            
                            // ส่วนปุ่ม + สร้างใหม่ (Code เดิมของคุณ)
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')->required()->label('ชื่อร้านค้า/บริษัท'),
                                Forms\Components\TextInput::make('tax_id')->label('เลขประจำตัวผู้เสียภาษี'),
                                Forms\Components\Textarea::make('address')->label('ที่อยู่'),
                                Forms\Components\TextInput::make('tel')->label('เบอร์โทร'),
                            ]),

                        Forms\Components\Select::make('project_id')
                            ->label('โครงการ/กลุ่มทรัพย์สิน')
                            ->relationship('project', 'name')
                            ->searchable()
                            ->preload()
                            ->optionsLimit(1000)
                            ->createOptionForm([ // ปุ่ม +
                                Forms\Components\TextInput::make('code')->label('รหัสโครงการ'),
                                Forms\Components\TextInput::make('name')->required()->label('ชื่อโครงการ'),
                            ]),
                            
                        Forms\Components\TextInput::make('price')
                            ->label('ราคา')
                            ->numeric()
                            ->prefix('฿'),

                        Forms\Components\DatePicker::make('acquired_at')
                            ->label('วันที่ได้รับ')
                            ->displayFormat('d/m/Y')
                            ->native(false),

                        Forms\Components\Select::make('status')
                            ->label('สถานะ')
                            ->options([
                                'active' => 'ใช้งานปกติ',
                                'repair' => 'ส่งซ่อม',
                                'write_off' => 'จำหน่ายออก',
                            ])
                            ->default('active')
                            ->native(false),

                        Forms\Components\FileUpload::make('image_path')
                            ->label('รูปภาพ')
                            ->image()
                            ->directory('asset-images'),
                          ])->columns(2),
                        Forms\Components\Section::make('QR Code ประจำครุภัณฑ์')
                            ->schema([
                        Forms\Components\View::make('filament.forms.components.qr-code-display')
                            ->view('filament.components.qr-code-viewer'),
                    ])
                    ->hiddenOn('create'), // ซ่อนตอนสร้างใหม่ (เพราะยังไม่มี ID)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('รหัสครุภัณฑ์')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('name')
                    ->label('ชื่อรายการ')
                    ->limit(30)
                    ->searchable(),

                // แก้ไขให้ดึงชื่อหมวดหมู่
                Tables\Columns\TextColumn::make('type.name')
                    ->label('หมวด')
                    ->sortable(),

                Tables\Columns\TextColumn::make('location')
                    ->label('ที่ตั้ง')
                    ->searchable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('ราคา')
                    ->money('THB')
                    ->sortable(),

                Tables\Columns\TextColumn::make('current_value')
                    ->label('มูลค่าปัจจุบัน')
                    ->money('THB')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => $state <= 1 ? 'gray' : 'success') // ถ้าเหลือ 1 บาทให้เป็นสีเทา
                    ->description(fn (Asset $record): string => 'เสื่อม: ' . number_format($record->calculated_depreciation)),

                Tables\Columns\TextColumn::make('status')
                    ->label('สถานะ')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'repair' => 'warning',
                        'write_off' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('print_qr')
                    ->label('QR Code')
                    ->icon('heroicon-o-qr-code')
                    ->url(fn (Asset $record) => route('asset.print-qr', $record))
                    ->openUrlInNewTab(), // เปิดแท็บใหม่เพื่อปริ้น
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAssets::route('/'),
            'create' => Pages\CreateAsset::route('/create'),
            'edit' => Pages\EditAsset::route('/{record}/edit'),
            'view' => Pages\ViewAsset::route('/{record}'),
        ];
    }

    // ฟังก์ชันคำนวณรหัส
    public static function generateCode(Get $get, Set $set)
    {
        $prefix = $get('prefix');
        $typeId = $get('asset_type_id');
        $listId = $get('asset_list_id');
        $year = $get('fiscal_year');

        if (!$prefix || !$typeId || !$listId || !$year) {
            return;
        }

        $typeModel = AssetType::find($typeId);
        $listModel = AssetList::find($listId);

        if (!$typeModel || !$listModel) return;

        $typeCode = $typeModel->code;
        $listCode = $listModel->code;

        $lastRunning = Asset::where('fiscal_year', $year)
            ->where('asset_type_id', $typeId)
            ->where('asset_list_id', $listId)
            ->max('running_number');

        $nextNumber = $lastRunning ? ($lastRunning + 1) : 1;
        $formattedNumber = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $fullCode = "{$prefix}/{$typeCode}/{$listCode}/{$formattedNumber}/{$year}";

        $set('code', $fullCode);
        $set('running_number', $nextNumber);
    }
}