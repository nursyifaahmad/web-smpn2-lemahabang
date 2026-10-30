<?php

namespace App\Filament\Resources\CbtSubjects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CbtSubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Mata Pelajaran')
                    ->placeholder('Contoh: Ilmu Pengetahuan Alam (IPA)')
                    ->required(),

                TextInput::make('code')
                    ->label('Kode Singkatan')
                    ->placeholder('Contoh: IPA, MTK, BIND')
                    ->unique(ignoreRecord: true)
                    ->required(),
            ]);
    }
}
