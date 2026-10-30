<?php

namespace App\Filament\Resources\CbtStudents\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class CbtStudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nisn')
                    ->label('NISN (Nomor Induk Siswa Nasional)')
                    ->placeholder('Contoh: 0081234001')
                    ->unique(ignoreRecord: true)
                    ->required(),

                TextInput::make('name')
                    ->label('Nama Lengkap Siswa')
                    ->placeholder('Nama lengkap sesuai dapodik...')
                    ->required(),

                Select::make('grade')
                    ->label('Tingkat Kelas')
                    ->options([
                        'VII' => 'Kelas VII (Tujuh)',
                        'VIII' => 'Kelas VIII (Delapan)',
                        'IX' => 'Kelas IX (Sembilan)',
                    ])
                    ->default('VII')
                    ->required(),

                TextInput::make('classroom')
                    ->label('Rombongan Belajar (Kelas)')
                    ->placeholder('Contoh: 7A, 7B, 8C')
                    ->required(),

                TextInput::make('exam_room')
                    ->label('Lokasi Ruang Ujian')
                    ->placeholder('Contoh: Ruang 01, Lab Komputer 1')
                    ->default('Ruang 01')
                    ->required(),

                TextInput::make('password')
                    ->label('Password / PIN Login')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => ! empty($state) ? Hash::make($state) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->helperText('Untuk akun baru, isikan PIN default (contoh: 123456). Kosongkan jika tidak ingin mengubah password saat edit.'),
            ]);
    }
}
