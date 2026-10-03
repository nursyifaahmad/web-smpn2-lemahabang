<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Berita / Pengumuman')
                    ->placeholder('Masukkan judul...')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('slug')
                    ->label('URL Slug')
                    ->required(),
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'berita' => 'Berita Sekolah',
                        'pengumuman' => 'Pengumuman Resmi',
                        'artikel' => 'Artikel Pendidikan',
                    ])
                    ->default('berita')
                    ->required(),
                FileUpload::make('thumbnail')
                    ->label('Gambar Utama / Sampul')
                    ->image()
                    ->disk('public')
                    ->directory('posts')
                    ->columnSpanFull(),
                RichEditor::make('content')
                    ->label('Isi Konten Berita')
                    ->placeholder('Tulis berita atau pengumuman lengkap...')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->label('Terbitkan Sekarang')
                    ->default(true)
                    ->required(),
                DateTimePicker::make('published_at')
                    ->label('Tanggal Publikasi')
                    ->default(now()),
            ]);
    }
}
