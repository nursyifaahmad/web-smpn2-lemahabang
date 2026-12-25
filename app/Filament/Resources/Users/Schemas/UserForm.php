<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Callout::make('Akun Tertaut SSO — Hanya Lihat (Read-Only)')
                    ->description('Akun guru ini tertaut SSO dengan Portal Administrasi Guru sehingga bersifat Hanya Lihat (Read-Only) di Website Utama — tidak dapat diubah, direset kata sandinya, maupun dihapus dari Website Utama. Seluruh pengelolaan akun dilakukan terpusat di Portal Administrasi Guru.')
                    ->color('info')
                    ->icon('heroicon-o-shield-check')
                    ->columnSpanFull()
                    ->visible(fn (?User $record): bool => (bool) $record?->isSsoLinked()),

                Callout::make('Ketentuan Pembuatan Akun Website Utama')
                    ->description(fn (): string => sprintf(
                        'Admin Website Utama hanya dapat membuat akun dengan peran Admin Utama Website (kuota saat ini: %d / %d akun). Akun Guru dibuat dan dikelola terpusat di Portal Administrasi Guru.',
                        User::adminCount(),
                        User::MAX_ADMIN_ACCOUNTS
                    ))
                    ->color('warning')
                    ->icon('heroicon-o-information-circle')
                    ->columnSpanFull()
                    ->visible(fn (string $operation): bool => $operation === 'create'),

                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required(),

                TextInput::make('email')
                    ->label('Alamat Email')
                    ->email()
                    ->required()
                    ->unique(table: User::class, ignoreRecord: true)
                    ->disabled(fn (?User $record): bool => (bool) $record?->isSsoLinked())
                    ->dehydrated(fn (?User $record): bool => ! ($record?->isSsoLinked() ?? false))
                    ->helperText(fn (?User $record): ?string => $record?->isSsoLinked()
                        ? 'Email disinkronkan otomatis dari Portal Administrasi Guru.'
                        : null),

                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->minLength(6)
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                    ->dehydrated(fn ($state, ?User $record): bool => filled($state) && ! ($record?->isSsoLinked() ?? false))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->hidden(fn (?User $record): bool => (bool) $record?->isSsoLinked())
                    ->helperText(fn (string $operation): string => $operation === 'create'
                        ? 'Minimal 6 karakter.'
                        : 'Kosongkan jika tidak ingin mengubah password.'),

                Select::make('role')
                    ->label('Hak Akses / Peran')
                    ->options(fn (?User $record): array => $record === null
                        ? [
                            'admin' => 'Admin Utama Website (Akses Penuh)',
                        ]
                        : [
                            'admin' => 'Admin Utama Website (Akses Penuh)',
                            'guru' => 'Guru (Terkelola di Portal Administrasi Guru)',
                        ])
                    ->default('admin')
                    ->disabled()
                    ->dehydrated(fn (string $operation): bool => $operation === 'create')
                    ->required()
                    ->helperText(fn (string $operation): string => $operation === 'create'
                        ? 'Peran dikunci ke Admin Utama Website (maksimal ' . User::MAX_ADMIN_ACCOUNTS . ' akun). Akun Guru tidak dibuat di Website Utama.'
                        : 'Peran akun tidak dapat diubah untuk menjaga pemisahan akun Admin Website dan akun Guru SSO.'),

                TextInput::make('nip')
                    ->label('NIP Pegawai (Opsional)'),

                TextInput::make('subject')
                    ->label('Mata Pelajaran yang Diampu')
                    ->placeholder('Contoh: Bahasa Inggris, IPA')
                    ->visible(fn (?User $record): bool => (bool) $record?->isGuru()),

                TextInput::make('phone')
                    ->label('Nomor Telepon / WhatsApp'),
            ]);
    }
}
