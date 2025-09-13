<?php

namespace App\Filament\Resources\ProductCategories\Schemas;

use App\Models\ProductCategory;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ProductCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('name')
                    ->label('Название категории')
                    ->required()
                    ->maxLength(255),
                
                TextInput::make('slug')
                    ->label('URL-адрес')
                    ->required()
                    ->maxLength(255)
                    ->unique(ProductCategory::class, 'slug', ignoreRecord: true),
                
                Textarea::make('description')
                    ->label('Описание')
                    ->rows(3)
                    ->columnSpanFull(),
                
                Select::make('parent_id')
                    ->label('Родительская категория')
                    ->options(ProductCategory::whereNull('parent_id')->pluck('name', 'id'))
                    ->placeholder('Выберите родительскую категорию (необязательно)')
                    ->searchable(),
            ]);
    }
}
