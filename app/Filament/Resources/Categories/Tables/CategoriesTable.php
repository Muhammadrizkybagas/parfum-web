<?php

namespace App\Filament\Resources\Categories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn (Builder $query) => $query->withCount(['products']),
            )
            ->columns([
                TextColumn::make('no')->label('#')->rowIndex(),
                TextColumn::make('name')->label('Nama'),
                TextColumn::make('products_count')->label('Jumlah Produk'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()->mutateDataUsing(function (
                    array $data,
                ): array {
                    $data['slug'] = str($data['name'])->slug();

                    return $data;
                }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}
