<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\ProductCategory;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(255),
                
                TextInput::make('slug')
                    ->label('URL-адрес')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                
                RichEditor::make('description')
                    ->label('Описание')
                    ->required()
                    ->columnSpanFull(),
                
                TextInput::make('price')
                    ->label('Цена')
                    ->numeric()
                    ->prefix('₽')
                    ->required(),
                
                TextInput::make('sale_price')
                    ->label('Цена со скидкой')
                    ->numeric()
                    ->prefix('₽'),
                
                TextInput::make('sku')
                    ->label('Артикул')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                
                TextInput::make('stock_quantity')
                    ->label('Количество на складе')
                    ->numeric()
                    ->default(0)
                    ->required(),
                
                FileUpload::make('featured_image')
                    ->label('Главное изображение')
                    ->image()
                    ->directory('products'),
                
                FileUpload::make('gallery')
                    ->label('Галерея изображений')
                    ->image()
                    ->multiple()
                    ->directory('products/gallery'),
                
                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'active' => 'Активен',
                        'inactive' => 'Неактивен',
                        'out_of_stock' => 'Нет в наличии',
                    ])
                    ->default('active')
                    ->required(),
                
                Select::make('category_id')
                    ->label('Категория')
                    ->options(ProductCategory::all()->pluck('name', 'id'))
                    ->required(),
            ]);
    }
}