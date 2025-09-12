<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\ProductCategory;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')
                    ->label('Изображение')
                    ->circular(),
                
                TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('sku')
                    ->label('Артикул')
                    ->searchable(),
                
                TextColumn::make('price')
                    ->label('Цена')
                    ->money('RUB')
                    ->sortable(),
                
                TextColumn::make('sale_price')
                    ->label('Цена со скидкой')
                    ->money('RUB')
                    ->sortable(),
                
                TextColumn::make('stock_quantity')
                    ->label('На складе')
                    ->sortable(),
                
                TextColumn::make('category.name')
                    ->label('Категория')
                    ->sortable(),
                
                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'warning',
                        'out_of_stock' => 'danger',
                    }),
                
                TextColumn::make('created_at')
                    ->label('Создано')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'active' => 'Активен',
                        'inactive' => 'Неактивен',
                        'out_of_stock' => 'Нет в наличии',
                    ]),
                
                SelectFilter::make('category_id')
                    ->label('Категория')
                    ->options(ProductCategory::all()->pluck('name', 'id')),
            ]);
    }
}