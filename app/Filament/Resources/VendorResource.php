<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VendorResource\Pages;
use App\Filament\Resources\VendorResource\RelationManagers;
use App\Models\Vendor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Database\Eloquent\Collection;
use Filament\Notifications\Notification;

class VendorResource extends Resource
{
    protected static ?string $navigationGroup = 'ข้อมูลหลัก (Master Data)';

    protected static ?int $navigationSort = 1;

    protected static ?string $model = Vendor::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Section::make('ข้อมูลผู้ขาย')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('ชื่อร้านค้า/บริษัท')
                        ->required()
                        ->columnSpanFull(), // ให้กว้างเต็มบรรทัด
                    Forms\Components\TextInput::make('tax_id')
                        ->label('เลขประจำตัวผู้เสียภาษี'),
                    Forms\Components\TextInput::make('tel')
                        ->label('เบอร์โทรศัพท์'),
                    Forms\Components\TextInput::make('fax')
                        ->label('เบอร์แฟกซ์'),
                    Forms\Components\Textarea::make('address')
                        ->label('ที่อยู่')
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2), // แบ่งเป็น 2 คอลัมน์ซ้ายขวา
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextInputColumn::make('name')->label('ชื่อร้าน')->searchable(),
            Tables\Columns\TextInputColumn::make('tax_id')->label('เลขผู้เสียภาษี')->searchable(),
            Tables\Columns\TextInputColumn::make('tel')->label('เบอร์โทร'),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),

                // แก้ไขที่อยู่พร้อมกันหลายร้าน (เผื่อร้านย้ายไปโซนเดียวกัน)
                Tables\Actions\BulkAction::make('updateAddress')
                    ->label('แก้ไขที่อยู่ (กลุ่ม)')
                    ->icon('heroicon-o-map-pin')
                    ->form([
                        Forms\Components\Textarea::make('address')->label('ที่อยู่ใหม่')->required(),
                    ])
                    ->action(function (Collection $records, array $data) {
                        foreach ($records as $record) {
                            $record->update(['address' => $data['address']]);
                        }
                        Notification::make()->title('บันทึกเรียบร้อย')->success()->send();
                    })
                    ->deselectRecordsAfterCompletion(),
            ]),
        ]);
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVendors::route('/'),
            'create' => Pages\CreateVendor::route('/create'),
            'edit' => Pages\EditVendor::route('/{record}/edit'),
        ];
    }
}
