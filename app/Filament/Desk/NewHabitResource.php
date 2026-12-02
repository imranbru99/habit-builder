<?php

namespace App\Filament\Desk;

use App\Filament\Desk\NewHabitResource\Pages;
use App\Models\NewHabit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NewHabitResource extends Resource
{
    protected static ?string $model = NewHabit::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Build';

    protected static ?string $modelLabel = 'Habit Builder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('habit')->label('Habit')->required()->maxLength(180),
                Forms\Components\TextInput::make('cue')->label('Cue')->required()->maxLength(180),
                Forms\Components\TextInput::make('tiny_action')->label('Tiny action')->required()->maxLength(180),
                Forms\Components\TextInput::make('reward')->label('Reward')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('habit')->label('Habit')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cue')->label('Cue')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tiny_action')->label('Tiny action')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reward')->label('Reward')->searchable()->sortable(),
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
