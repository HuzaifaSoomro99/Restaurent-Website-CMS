<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuItemResource\Pages;
use App\Models\MenuItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class MenuItemResource extends Resource
{
    protected static ?string $model = MenuItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-cake';

    protected static ?string $navigationGroup = 'Menu Management';

    protected static ?string $navigationLabel = 'Menu Items';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Dish Information')
                ->schema([

                    Forms\Components\Select::make('menu_category_id')
                        ->label('Category')
                        ->relationship(
                            name: 'category',
                            titleAttribute: 'name'
                        )
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, callable $set) {
                            $set('slug', Str::slug($state));
                        }),

                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    Forms\Components\TextInput::make('price')
                        ->numeric()
                        ->prefix('DKK')
                        ->required()
                        ->minValue(0),

                    Forms\Components\Textarea::make('description')
                        ->rows(4)
                        ->columnSpanFull(),

                    Forms\Components\FileUpload::make('image')
                        ->label('Dish Image')
                        ->image()
                        ->disk('public')
                        ->directory('menu-items')
                        ->imageEditor()
                        ->maxSize(5120)
                        ->columnSpanFull(),

                ])
                ->columns(2),

            Forms\Components\Section::make('Dietary Information')
                ->schema([

                    Forms\Components\Toggle::make('is_vegetarian')
                        ->label('Vegetarian'),

                    Forms\Components\Toggle::make('is_vegan')
                        ->label('Vegan'),

                    Forms\Components\Toggle::make('is_spicy')
                        ->label('Spicy'),

                    Forms\Components\Toggle::make('is_gluten_free')
                        ->label('Gluten Free'),

                ])
                ->columns(4),

            Forms\Components\Section::make('Display Settings')
                ->schema([

                    Forms\Components\Toggle::make('is_available')
                        ->label('Available')
                        ->default(true),

                    Forms\Components\Toggle::make('is_featured')
                        ->label('Featured on Homepage')
                        ->default(false),

                    Forms\Components\TextInput::make('sort_order')
                        ->numeric()
                        ->default(0)
                        ->required(),

                ])
                ->columns(3),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([

                Tables\Columns\ImageColumn::make('image')
                    ->disk('public')
                    ->square(),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable(),

                Tables\Columns\TextColumn::make('category.menu_type')
                    ->label('Menu Type')
                    ->badge(),

                Tables\Columns\TextColumn::make('price')
                    ->money('DKK')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),

                Tables\Columns\IconColumn::make('is_available')
                    ->boolean()
                    ->label('Available'),

            ])
            ->filters([

                Tables\Filters\SelectFilter::make('menu_category_id')
                    ->relationship('category', 'name')
                    ->label('Category'),

                Tables\Filters\TernaryFilter::make('is_available')
                    ->label('Availability'),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured'),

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
            'index' => Pages\ListMenuItems::route('/'),
            'create' => Pages\CreateMenuItem::route('/create'),
            'edit' => Pages\EditMenuItem::route('/{record}/edit'),
        ];
    }
}
