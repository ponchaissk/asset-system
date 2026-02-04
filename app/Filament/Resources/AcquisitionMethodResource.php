<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AcquisitionMethodResource\Pages;
use App\Filament\Resources\AcquisitionMethodResource\RelationManagers;
use App\Models\AcquisitionMethod;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Database\Eloquent\Collection;
use Filament\Notifications\Notification;

class AcquisitionMethodResource extends Resource
{
    protected static ?string $navigationGroup = 'ข้อมูลหลัก (Master Data)';

    protected static ?int $navigationSort = 1;

    protected static ?string $model = AcquisitionMethod::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('code')
                ->label('รหัส'),
            Forms\Components\TextInput::make('name')
                ->label('ชื่อวิธีการได้มา')
                ->required(),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextInputColumn::make('code')->label('รหัส')->sortable(),
            Tables\Columns\TextInputColumn::make('name')->label('ชื่อวิธีการ')->searchable(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),

                Tables\Actions\BulkAction::make('updateName')
                    ->label('แก้ไขชื่อ (กลุ่ม)')
                    ->icon('heroicon-o-pencil-square')
                    ->form([
                        Forms\Components\TextInput::make('name')->label('ชื่อวิธีการใหม่')->required(),
                    ])
                    ->action(function (Collection $records, array $data) {
                        foreach ($records as $record) {
                            $record->update(['name' => $data['name']]);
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
            'index' => Pages\ListAcquisitionMethods::route('/'),
            'create' => Pages\CreateAcquisitionMethod::route('/create'),
            'edit' => Pages\EditAcquisitionMethod::route('/{record}/edit'),
        ];
    }
}
