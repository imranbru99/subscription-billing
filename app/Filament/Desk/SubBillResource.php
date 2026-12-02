<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SubBillResource\Pages;
use App\Models\SubBill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SubBillResource extends Resource
{
    protected static ?string $model = SubBill::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';

    protected static ?string $navigationLabel = 'Subscriptions';

    protected static ?string $modelLabel = 'Subscription Billing';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('subscriber')->label('Subscriber')->required()->maxLength(180),
                Forms\Components\TextInput::make('plan')->label('Plan')->required()->maxLength(180),
                Forms\Components\DatePicker::make('next_on')->label('Next bill'),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('subscriber')->label('Subscriber')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('plan')->label('Plan')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_on')->label('Next bill')->date()->sortable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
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
