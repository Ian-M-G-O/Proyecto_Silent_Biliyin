<?php

namespace App\Filament\Resources\Solicituds\Schemas;

use App\Models\Mascota;
use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SolicitudForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('id_mascota')
                ->label('Mascota')
                ->options(fn () => Mascota::where('activo', true)
                    ->where('estado', '!=', 'Adoptada')
                    ->pluck('nombre', 'id_mascota'))
                ->searchable()
                ->required()
                ->rules([
                    fn () => function (string $attribute, $value, Closure $fail) {
                        if (Mascota::where('id_mascota', $value)->where('estado', 'Adoptada')->exists()) {
                            $fail('Esta mascota ya fue adoptada y no acepta solicitudes.');
                        }
                    },
                ]),

            Select::make('id_adoptante')
                ->label('Adoptante')
                ->relationship('adoptante', 'nombre')
                ->searchable()
                ->preload()
                ->required(),

            DatePicker::make('fecha_solicitud')
                ->label('Fecha de solicitud')
                ->default(now())
                ->maxDate(now())
                ->required(),

            Textarea::make('motivo')->label('Motivo')->rows(3),

            Hidden::make('id_usuario')
                ->default(fn () => auth()->user()?->id_usuario),
        ]);
    }
}