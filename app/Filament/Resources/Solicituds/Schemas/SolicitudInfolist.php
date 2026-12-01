<?php

namespace App\Filament\Resources\Solicituds\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SolicitudInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('mascota.nombre')->label('Mascota'),
            TextEntry::make('adoptante.nombre')->label('Adoptante'),
            TextEntry::make('fecha_solicitud')->label('Fecha de solicitud')->date(),
            TextEntry::make('estado')->label('Estado')->badge(),
            TextEntry::make('motivo')->label('Motivo')->columnSpanFull(),
            TextEntry::make('observaciones')->label('Observaciones')->columnSpanFull(),
        ]);
    }
}
