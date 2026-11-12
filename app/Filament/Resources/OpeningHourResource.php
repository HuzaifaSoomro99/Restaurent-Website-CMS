<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OpeningHourResource\Pages;
use App\Models\OpeningHour;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OpeningHourResource extends Resource
{
protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = OpeningHour::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Restaurant Management';

    protected static ?string $navigationLabel = 'Opening Hours';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Opening Hours Information')
                ->schema([

                    Forms\Components\Toggle::make('is_special')
                        ->label('Special / Holiday Hours')
                        ->default(false)
                        ->live(),

                    Forms\Components\Select::make('day_of_week')
                        ->label('Day')
                        ->options([
                            'Monday' => 'Monday',
                            'Tuesday' => 'Tuesday',
                            'Wednesday' => 'Wednesday',
                            'Thursday' => 'Thursday',
                            'Friday' => 'Friday',
                            'Saturday' => 'Saturday',
                            'Sunday' => 'Sunday',
                        ])
                        ->required()
                        ->visible(fn (Forms\Get $get) => ! $get('is_special')),

                    Forms\Components\DatePicker::make('special_date')
                        ->label('Special Date')
                        ->required(fn (Forms\Get $get) => $get('is_special'))
                        ->visible(fn (Forms\Get $get) => $get('is_special')),

                    Forms\Components\TextInput::make('label')
                        ->label('Special Day Name')
                        ->placeholder('Christmas, New Year, Public Holiday')
                        ->maxLength(255)
                        ->visible(fn (Forms\Get $get) => $get('is_special')),

                    Forms\Components\Toggle::make('is_closed')
                        ->label('Restaurant Closed')
                        ->default(false)
                        ->live(),

                    Forms\Components\TimePicker::make('opening_time')
                        ->label('Opening Time')
                        ->seconds(false)
                        ->required(fn (Forms\Get $get) => ! $get('is_closed'))
                        ->visible(fn (Forms\Get $get) => ! $get('is_closed')),

                    Forms\Components\TimePicker::make('closing_time')
                        ->label('Closing Time')
                        ->seconds(false)
                        ->required(fn (Forms\Get $get) => ! $get('is_closed'))
                        ->after('opening_time')
                        ->visible(fn (Forms\Get $get) => ! $get('is_closed')),

                ])
                ->columns(2),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('special_date')
            ->columns([

                Tables\Columns\TextColumn::make('day_of_week')
                    ->label('Day')
                    ->searchable(),

                Tables\Columns\TextColumn::make('special_date')
                    ->date()
                    ->placeholder('Weekly')
                    ->sortable(),

                Tables\Columns\TextColumn::make('label')
                    ->placeholder('Regular Hours'),

                Tables\Columns\TextColumn::make('opening_time')
                    ->time('h:i A')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('closing_time')
                    ->time('h:i A')
                    ->placeholder('-'),

                Tables\Columns\IconColumn::make('is_closed')
                    ->boolean()
                    ->label('Closed'),

                Tables\Columns\IconColumn::make('is_special')
                    ->boolean()
                    ->label('Special Hours'),

            ])
            ->filters([

                Tables\Filters\TernaryFilter::make('is_special')
                    ->label('Special / Weekly'),

                Tables\Filters\TernaryFilter::make('is_closed')
                    ->label('Closed Status'),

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
            'index' => Pages\ListOpeningHours::route('/'),
            'create' => Pages\CreateOpeningHour::route('/create'),
            'edit' => Pages\EditOpeningHour::route('/{record}/edit'),
        ];
    }
}
