<?php

namespace App\Filament\Resources\Solicituds;

use App\Filament\Resources\Solicituds\Pages\CreateSolicitud;
use App\Filament\Resources\Solicituds\Pages\EditSolicitud;
use App\Filament\Resources\Solicituds\Pages\ListSolicituds;
use App\Filament\Resources\Solicituds\Pages\ViewSolicitud;
use App\Filament\Resources\Solicituds\Schemas\SolicitudForm;
use App\Filament\Resources\Solicituds\Schemas\SolicitudInfolist;
use App\Filament\Resources\Solicituds\Tables\SolicitudsTable;
use App\Models\Solicitud;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SolicitudResource extends Resource
{
    protected static ?string $model = Solicitud::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $modelLabel = 'Solicitud';

    protected static ?string $pluralModelLabel = 'Solicitudes';

    protected static ?string $navigationLabel = 'Solicitudes';

    // Cambia por una columna real de tu tabla (por ejemplo 'nombre_solicitante')
    // o bórralo si no tienes una columna que sirva de título.
    protected static ?string $recordTitleAttribute = 'nombre_solicitante';

    protected static function esPersonal(): bool
    {
        // Ajusta a los valores reales de la columna rol de tu tabla de usuarios
        return in_array(auth()->user()?->rol, ['Administrador', 'Coordinador', 'Asistente']);
    }

    public static function canViewAny(): bool
    {
        return static::esPersonal();
    }

    public static function canCreate(): bool
    {
        return static::esPersonal();
    }

    public static function canEdit(Model $record): bool
    {
        return static::esPersonal();
    }

    public static function form(Schema $schema): Schema
    {
        return SolicitudForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SolicitudInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SolicitudsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSolicituds::route('/'),
            'create' => CreateSolicitud::route('/create'),
            'view' => ViewSolicitud::route('/{record}'),
            'edit' => EditSolicitud::route('/{record}/edit'),
        ];
    }
}