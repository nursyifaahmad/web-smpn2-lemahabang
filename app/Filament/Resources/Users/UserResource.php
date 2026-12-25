<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Pages\ViewUser;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationLabel = 'Manajemen Akun Pengguna';

    protected static ?string $modelLabel = 'Akun Pengguna';

    protected static ?string $pluralModelLabel = 'Akun Pengguna';

    protected static \UnitEnum|string|null $navigationGroup = 'Pengaturan Sistem';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canCreate(): bool
    {
        return (auth()->user()?->isAdmin() ?? false) && User::canCreateMoreAdmins();
    }

    public static function canEdit(Model $record): bool
    {
        $authUser = auth()->user();

        if (! $authUser?->isAdmin() || ! ($record instanceof User)) {
            return false;
        }

        // Akun tertaut SSO bersifat Hanya Lihat (Read-Only) di Website Utama
        return ! $record->isSsoLinked();
    }

    public static function canDelete(Model $record): bool
    {
        $authUser = auth()->user();

        if (! $authUser?->isAdmin() || ! ($record instanceof User)) {
            return false;
        }

        // Akun tertaut SSO tidak dapat dihapus oleh Admin Website Utama
        if ($record->isSsoLinked()) {
            return false;
        }

        // Mencegah Admin menghapus akunnya sendiri yang sedang aktif login
        if ($authUser->getKey() === $record->getKey()) {
            return false;
        }

        // Mencegah menghapus satu-satunya akun Admin yang tersisa
        if ($record->isAdmin() && User::adminCount() <= 1) {
            return false;
        }

        return true;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'view' => ViewUser::route('/{record}'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
