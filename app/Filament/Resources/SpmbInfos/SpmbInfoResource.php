<?php

namespace App\Filament\Resources\SpmbInfos;

use App\Filament\Resources\SpmbInfos\Pages\CreateSpmbInfo;
use App\Filament\Resources\SpmbInfos\Pages\EditSpmbInfo;
use App\Filament\Resources\SpmbInfos\Pages\ListSpmbInfos;
use App\Filament\Resources\SpmbInfos\Schemas\SpmbInfoForm;
use App\Filament\Resources\SpmbInfos\Tables\SpmbInfosTable;
use App\Models\SpmbInfo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SpmbInfoResource extends Resource
{
    protected static ?string $model = SpmbInfo::class;

    protected static ?string $navigationLabel = 'Informasi SPMB / PPDB';

    protected static ?string $modelLabel = 'Informasi SPMB';

    protected static ?string $pluralModelLabel = 'Informasi SPMB';

    protected static \UnitEnum|string|null $navigationGroup = 'Kesiswaan & SPMB';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return SpmbInfoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpmbInfosTable::configure($table);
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
            'index' => ListSpmbInfos::route('/'),
            'create' => CreateSpmbInfo::route('/create'),
            'edit' => EditSpmbInfo::route('/{record}/edit'),
        ];
    }
}

