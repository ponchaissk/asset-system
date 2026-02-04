<?php

namespace App\Filament\Widgets;

use App\Models\Asset;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AssetStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // ดึงข้อมูลทั้งหมดมาคำนวณ (อาจจะใช้เวลาหน่อยถ้าข้อมูลเยอะมาก)
        $assets = Asset::all();

        $totalPrice = $assets->sum('price'); // ราคาทุนรวม
        $totalDepreciation = $assets->sum('calculated_depreciation'); // ค่าเสื่อมสะสมรวม
        $netValue = $assets->sum('current_value'); // มูลค่าสุทธิรวม

        return [
            Stat::make('มูลค่ารวมทรัพย์สิน (ราคาทุน)', number_format($totalPrice, 2) . ' บาท')
                ->description('ราคาซื้อทั้งหมด')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),

            Stat::make('ค่าเสื่อมราคาสะสมรวม', number_format($totalDepreciation, 2) . ' บาท')
                ->description('มูลค่าที่ลดลงตามกาลเวลา')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),

            Stat::make('มูลค่าสุทธิทางบัญชี (คงเหลือ)', number_format($netValue, 2) . ' บาท')
                ->description('มูลค่าปัจจุบัน')
                ->descriptionIcon('heroicon-m-chart-pie')
                ->color('success'),
        ];
    }
}