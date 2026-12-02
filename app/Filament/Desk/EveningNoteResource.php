<?php

namespace App\Filament\Desk;

use App\Filament\Desk\EveningNoteResource\Pages;
use App\Models\EveningNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EveningNoteResource extends Resource
{
    protected static ?string $model = EveningNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-moon';

    protected static ?string $navigationLabel = 'Evening';

    protected static ?string $modelLabel = 'Evening Review';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\Textarea::make('finished')->label('Finished')->rows(4)->columnSpanFull(),
                Forms\Components\Textarea::make('slipped')->label('Slipped')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('tomorrow')->label('Tomorrow')->required()->maxLength(180),
                Forms\Components\Toggle::make('closed')->label('Closed'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('finished')->label('Finished')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('slipped')->label('Slipped')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('tomorrow')->label('Tomorrow')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('closed')->label('Closed')->boolean(),
            ])
            ->actions([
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
