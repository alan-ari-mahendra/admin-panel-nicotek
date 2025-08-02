<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DaftarClinicResource\Pages;
use App\Filament\Resources\DaftarClinicResource\RelationManagers;
use App\Models\Clinic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DaftarClinicResource extends Resource
{
    protected static ?string $model = Clinic::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('Clinic_Code')->label('Kode Klinik')->searchable(),
                Tables\Columns\TextColumn::make('CodeType')->label('Tipe Kode'),
                Tables\Columns\TextColumn::make('CodeDefinition')->label('Definisi'),
                Tables\Columns\TextColumn::make('CodeDescriptionEn')->label('Deskripsi (EN)'),
                Tables\Columns\TextColumn::make('CodeDescriptionAr')->label('Deskripsi (AR)'),
                Tables\Columns\TextColumn::make('CodeUnique')->label('Kode Unik'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageDaftarClinics::route('/'),
        ];
    }
}
