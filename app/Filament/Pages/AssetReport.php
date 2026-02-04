<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AssetStatsOverview;
use App\Models\Asset;
use App\Models\AssetType;
use App\Models\Location;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Filters\SelectFilter;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class AssetReport extends Page implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationLabel = 'รายงานทะเบียนทรัพย์สิน';
    protected static ?string $title = 'รายงานทะเบียนคุมทรัพย์สิน (รายตัว)';
    protected static ?string $navigationGroup = 'รายงาน (Reports)';
    protected static string $view = 'filament.pages.asset-report';

    // เรียกใช้ Widget สรุปยอดที่เราสร้างไว้
    protected function getHeaderWidgets(): array
    {
        return [
            AssetStatsOverview::class,
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Asset::query())
            ->columns([
                // 1. วันเดือนปีที่ได้มา
                Tables\Columns\TextColumn::make('acquired_at')
                    ->label('ว/ด/ป ที่ได้มา')
                    ->date('d/m/Y')
                    ->sortable(),

                // 2. รหัสและรายการ
                Tables\Columns\TextColumn::make('code')
                    ->label('รหัสครุภัณฑ์')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('name')
                    ->label('รายการ / ยี่ห้อ / รุ่น')
                    ->searchable()
                    ->wrap() // ให้ขึ้นบรรทัดใหม่ถ้ายาว
                    ->description(fn (Asset $record) => $record->model ? "รุ่น: {$record->model}" : null),

                // 3. ประเภทเงิน
                Tables\Columns\TextColumn::make('budgetType.name')
                    ->label('ประเภทเงิน')
                    ->toggleable(isToggledHiddenByDefault: true), // ซ่อนไว้ก่อน

                // 4. ราคาต่อหน่วย
                Tables\Columns\TextColumn::make('price')
                    ->label('ราคาหน่วย')
                    ->money('THB')
                    ->sortable(),

                // 5. อายุและการเสื่อม (สำคัญมากสำหรับตรวจสอบ)
                Tables\Columns\TextColumn::make('type.useful_life')
                    ->label('อายุ(ปี)')
                    ->numeric()
                    ->alignment('center'),

                Tables\Columns\TextColumn::make('type.depreciation_rate')
                    ->label('เสื่อม(%)')
                    ->numeric()
                    ->suffix('%')
                    ->alignment('center'),

                // 6. มูลค่าปัจจุบัน (คำนวณจาก Model)
                Tables\Columns\TextColumn::make('calculated_depreciation')
                    ->label('ค่าเสื่อมสะสม')
                    ->money('THB')
                    ->color('danger')
                    ->sortable(query: function ($query, $direction) {
                        // การ Sort ค่าที่คำนวณ (Computed) อาจต้องใช้ Raw Query หรือข้ามไปก่อน
                        return $query; 
                    }),

                Tables\Columns\TextColumn::make('current_value')
                    ->label('มูลค่าสุทธิ')
                    ->money('THB')
                    ->weight('bold')
                    ->color('success'),

                // 7. สถานที่และผู้รับผิดชอบ
                Tables\Columns\TextColumn::make('location.name')
                    ->label('สถานที่ตั้ง')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('personnel.name')
                    ->label('ผู้รับผิดชอบ')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // ตัวกรองปีงบประมาณ
                SelectFilter::make('fiscal_year')
                    ->label('ปีงบประมาณ')
                    ->options(fn () => Asset::select('fiscal_year')->distinct()->pluck('fiscal_year', 'fiscal_year')->toArray()),

                // ตัวกรองหมวดหมู่
                SelectFilter::make('asset_type_id')
                    ->label('ประเภทครุภัณฑ์')
                    ->options(AssetType::all()->pluck('name', 'id'))
                    ->searchable(),

                // ตัวกรองสถานที่
                SelectFilter::make('location_id')
                    ->label('สถานที่ตั้ง')
                    ->options(Location::all()->pluck('name', 'id'))
                    ->searchable(),
            ])
            ->headerActions([
                ExportAction::make()
                    ->label('ดาวน์โหลด Excel')
                    ->exports([
                        ExcelExport::make()
                            ->fromTable()
                            ->withFilename('รายงานทะเบียนคุมทรัพย์สิน-' . date('Y-m-d'))
                    ]),
            ])
            ->defaultSort('code', 'asc')
            ->striped(); // ทำสีสลับบรรทัดให้อ่านง่าย
    }
}