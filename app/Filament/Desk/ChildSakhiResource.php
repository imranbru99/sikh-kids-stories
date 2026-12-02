<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ChildSakhiResource\Pages;
use App\Models\ChildSakhi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ChildSakhiResource extends Resource
{
    protected static ?string $model = ChildSakhi::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Stories';

    protected static ?string $modelLabel = 'Sikh Kids Stories';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('story_title')->label('Sakhi')->required()->maxLength(180),
                Forms\Components\TextInput::make('guru_name')->label('Guru')->required()->maxLength(180),
                Forms\Components\TextInput::make('moral_line')->label('Moral')->required()->maxLength(180),
                Forms\Components\Select::make('age_band')->label('Age')->options(['4to6' => '4To6', '7to9' => '7To9', '10to12' => '10To12'])->required(),
                Forms\Components\DatePicker::make('told_on')->label('Told'),
                Forms\Components\Toggle::make('told')->label('Told'),
                Forms\Components\Textarea::make('script')->label('Script')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('story_title')->label('Sakhi')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('guru_name')->label('Guru')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('moral_line')->label('Moral')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('age_band')->label('Age')->badge()->searchable(),
                Tables\Columns\TextColumn::make('told_on')->label('Told')->date()->sortable(),
                Tables\Columns\IconColumn::make('told')->label('Told')->boolean(),
                Tables\Columns\TextColumn::make('script')->label('Script')->limit(40)->toggleable(),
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
