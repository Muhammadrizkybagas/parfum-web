<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make([
                ImageEntry::make('image_url')
                    ->disk('public')
                    ->imageSize('100%')
                    ->hiddenLabel(),
                TextEntry::make('name')->hiddenLabel()->size(TextSize::Large),
                TextEntry::make('description')->hiddenLabel(),
                Grid::make([
                    'default' => 1,
                    'lg' => 2,
                ])->schema([
                    TextEntry::make('price')
                        ->label('Harga per pcs')
                        ->money('IDR')
                        ->prefix('Rp. '),
                    TextEntry::make('category.name')->label('Kategori'),
                ]),
            ])->columnSpanFull(),
        ]);
    }
}
