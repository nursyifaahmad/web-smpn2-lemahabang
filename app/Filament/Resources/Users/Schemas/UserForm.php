<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required(),
                TextInput::make('email')
                    ->label('Alamat Email')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create')
                    ->helperText('Kosongkan jika tidak ingin mengubah password.'),
                Select::make('role')
                    ->label('Hak Akses / Peran')
                    ->options([
                        'admin' => 'Administrator (Akses Penuh)',
                        'guru' => 'Guru (Akses Portal Materi PDF)',
                    ])
                    ->default('guru')
                    ->required(),
                TextInput::make('nip')
                    ->label('NIP Pegawai (Opsional)'),
                TextInput::make('subject')
                    ->label('Mata Pelajaran yang Diampu')
                    ->placeholder('Contoh: Bahasa Inggris, IPA'),
                TextInput::make('phone')
                    ->label('Nomor Telepon / WhatsApp'),
            ]);
    }
}
