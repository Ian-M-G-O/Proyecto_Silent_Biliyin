<?php

namespace App\Filament\Resources\Solicituds\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SolicitudsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('mascota.nombre')
                    ->label('Mascota')
                    ->searchable(),
                TextColumn::make('adoptante.nombre')
                    ->label('Adoptante')
                    ->searchable(),
                TextColumn::make('fecha_solicitud')
                    ->label('Fecha de solicitud')
                    ->date()
                    ->sortable(),
                TextColumn::make('estado')
                    ->label('Estado')
                    ->badge()
                    ->searchable(),
            ])
            ->defaultSort('fecha_solicitud', 'desc')
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}