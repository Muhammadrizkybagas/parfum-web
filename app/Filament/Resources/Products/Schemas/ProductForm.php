<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make([
                    FileUpload::make('image_url')
                        ->label('Gambar produk')
                        ->disk('public')
                        ->directory('products')
                        ->image()
                        ->maxSize(1024 * 5)
                        ->required()
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ]),
                    TextInput::make('name')
                        ->label('Nama')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ]),
                    Textarea::make('description')
                        ->label('Deskripsi')
                        ->required()
                        ->autosize()
                        ->columnSpan([
                            'default' => 1,
                            'lg' => 2,
                        ]),
                    TextInput::make('price')
                        ->label('Harga')
                        ->required()
                        ->prefix('Rp. ')
                        ->mask(RawJs::make('$money($input)')),
                    Select::make('category_id')
                        ->label('Kategori')
                        ->required()
                        ->options(Category::all()->pluck('name', 'id')),
                    // Grid::make(1)->schema([
                    // ]),
                    // Grid::make(1)->schema([
                    //
                    // ]),
                ])->columns([
                    'default' => 1,
                    'lg' => 2,
                ]),
            ])
            ->columns(1);
    }
}
