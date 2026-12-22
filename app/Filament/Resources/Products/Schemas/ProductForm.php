<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $operation, ?string $state, Set $set) {
                        if ($operation === 'create') {
                            $set('slug', Str::slug($state));
                        }
                    }),

                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Textarea::make('description')
                    ->rows(5),

                FileUpload::make('image')
                    ->image()
                    ->disk(config('filesystems.image_disk'))
                    ->directory('products')
                    ->visibility(config('filesystems.image_disk') === 's3' ? 'private' : 'public'),

                TextInput::make('price')
                    ->numeric()
                    ->prefix('Rs.')
                    ->helperText('Leave empty to show "Call for price" on the website.'),

                Toggle::make('status')
                    ->label('Show on website')
                    ->default(true),
            ]);
    }
}
