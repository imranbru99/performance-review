<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ReviewNoteResource\Pages;
use App\Models\ReviewNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewNoteResource extends Resource
{
    protected static ?string $model = ReviewNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Reviews';

    protected static ?string $modelLabel = 'Performance Review';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('person')->label('Person')->required()->maxLength(180),
                Forms\Components\TextInput::make('period')->label('Period')->required()->maxLength(180),
                Forms\Components\Select::make('rating')->label('Rating')->options(['below' => 'Below', 'solid' => 'Solid', 'strong' => 'Strong'])->required(),
                Forms\Components\Textarea::make('ask')->label('One ask')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('person')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('period')->label('Period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rating')->label('Rating')->badge()->searchable(),
                Tables\Columns\TextColumn::make('ask')->label('One ask')->limit(40)->toggleable(),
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
