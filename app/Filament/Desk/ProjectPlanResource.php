<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ProjectPlanResource\Pages;
use App\Models\ProjectPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectPlanResource extends Resource
{
    protected static ?string $model = ProjectPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationLabel = 'Plans';

    protected static ?string $modelLabel = 'Project Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('project')->label('Project')->required()->maxLength(180),
                Forms\Components\TextInput::make('outcome')->label('Outcome')->required()->maxLength(180),
                Forms\Components\Textarea::make('first_week')->label('First week')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('risk')->label('Risk')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('project')->label('Project')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('outcome')->label('Outcome')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('first_week')->label('First week')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('risk')->label('Risk')->searchable()->sortable(),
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
