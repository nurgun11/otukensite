<?php

namespace App\Filament\Resources\ProductCategories\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('slug')
                    ->label('URL')
                    ->searchable(),
                
                TextColumn::make('description')
                    ->label('Описание')
                    ->limit(50),
                
                TextColumn::make('parent.name')
                    ->label('Родительская категория')
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->label('Создано')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ]);
    }
}