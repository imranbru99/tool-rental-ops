<?php

namespace App\Filament\Books;

use App\Filament\Books\ToolRentalOpsCashResource\Pages;
use App\Models\ToolRentalOpsCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ToolRentalOpsCashResource extends Resource
{
    protected static ?string $model = ToolRentalOpsCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Elmhall';

    protected static ?string $modelLabel = 'Money · Elmhall';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
                Forms\Components\TextInput::make('late_fee')->label('Late fee')->numeric(),
                Forms\Components\TextInput::make('net_amount')->label('Net')->numeric(),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
                Forms\Components\Select::make('method_name')->label('Method')->options(['cash' => 'Cash', 'card' => 'Card', 'transfer' => 'Transfer', 'credit' => 'Credit'])->required(),
                Forms\Components\Toggle::make('receipt_sent')->label('Receipt sent'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('late_fee')->label('Late fee')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('net_amount')->label('Net')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')->label('Tax')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('method_name')->label('Method')->badge()->searchable(),
                Tables\Columns\IconColumn::make('receipt_sent')->label('Receipt sent')->boolean(),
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
