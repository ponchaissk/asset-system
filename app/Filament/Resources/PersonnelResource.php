<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonnelResource\Pages;
use App\Models\Personnel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection; // จำเป็นสำหรับ Bulk Action
use Filament\Notifications\Notification; // จำเป็นสำหรับแจ้งเตือน

class PersonnelResource extends Resource
{
    protected static ?string $model = Personnel::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'บุคลากร';
    protected static ?string $modelLabel = 'บุคลากร';
    protected static ?string $navigationGroup = 'ข้อมูลหลัก (Master Data)';
    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('ชื่อ-สกุล')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('department')
                    ->label('สังกัด/หน่วยงาน')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // วิธีที่ 2: แก้ไขในตารางได้เลย (Inline Edit)
                // เปลี่ยนจาก TextColumn เป็น TextInputColumn
                Tables\Columns\TextInputColumn::make('name')
                    ->label('ชื่อ-สกุล')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextInputColumn::make('department')
                    ->label('หน่วยงาน')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                    // วิธีที่ 1: ปุ่มแก้ไขหน่วยงานแบบกลุ่ม (Bulk Action)
                    Tables\Actions\BulkAction::make('updateDepartment')
                        ->label('แก้ไขหน่วยงาน (กลุ่ม)')
                        ->icon('heroicon-o-building-office-2')
                        ->form([
                            Forms\Components\TextInput::make('department')
                                ->label('ระบุหน่วยงานใหม่')
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data) {
                            // วนลูปอัปเดตทุกรายการที่ติ๊กเลือก
                            foreach ($records as $record) {
                                $record->update([
                                    'department' => $data['department'],
                                ]);
                            }

                            // แจ้งเตือนเมื่อเสร็จ
                            Notification::make()
                                ->title('อัปเดตข้อมูลเรียบร้อยแล้ว')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(), // ติ๊กออกเมื่อเสร็จ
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
            'index' => Pages\ListPersonnels::route('/'),
            'create' => Pages\CreatePersonnel::route('/create'),
            'edit' => Pages\EditPersonnel::route('/{record}/edit'),
        ];
    }
}