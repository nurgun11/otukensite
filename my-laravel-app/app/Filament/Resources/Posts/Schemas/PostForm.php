<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('title')
                    ->label('Заголовок')
                    ->required()
                    ->maxLength(255),
                
                TextInput::make('slug')
                    ->label('URL-адрес')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                
                RichEditor::make('content')
                    ->label('Содержание')
                    ->required()
                    ->columnSpanFull(),
                
                Textarea::make('excerpt')
                    ->label('Краткое описание')
                    ->maxLength(500)
                    ->columnSpanFull(),
                
                FileUpload::make('featured_image')
                    ->label('Главное изображение')
                    ->image()
                    ->directory('posts'),
                
                Select::make('status')
                    ->label('Статус')
                    ->options([
                        'draft' => 'Черновик',
                        'published' => 'Опубликовано',
                        'archived' => 'Архив',
                    ])
                    ->default('draft')
                    ->required(),
                
                Select::make('author_id')
                    ->label('Автор')
                    ->options(User::all()->pluck('name', 'id'))
                    ->required(),
                
                Select::make('category_id')
                    ->label('Категория')
                    ->options(Category::all()->pluck('name', 'id'))
                    ->required(),
                
                TagsInput::make('tags')
                    ->label('Теги')
                    ->suggestions(Tag::all()->pluck('name')->toArray()),
            ]);
    }
}