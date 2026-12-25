<?php

namespace App\Filament\Resources\CbtQuestionBanks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CbtQuestionBankForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ================= SEKSI 1: IDENTITAS BANK SOAL =================
                Section::make('1. Identitas & Informasi Bank Soal')
                    ->description('Lengkapi judul, mata pelajaran, dan jenjang kelas untuk bank soal ini.')
                    ->collapsible()
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Bank Soal')
                            ->placeholder('Contoh: Bank Soal UTS IPA Kelas VII Semester Ganjil')
                            ->required()
                            ->columnSpanFull(),

                        Select::make('user_id')
                            ->label('Guru Pembuat / Pengampu')
                            ->relationship('user', 'name', fn ($query) => $query->whereIn('role', ['admin', 'guru']))
                            ->default(fn () => auth()->id())
                            ->disabled(fn () => auth()->user()?->isGuru())
                            ->dehydrated()
                            ->required(),

                        Select::make('subject_id')
                            ->label('Mata Pelajaran')
                            ->relationship('subject', 'name', function (\Illuminate\Database\Eloquent\Builder $query): void {
                                $user = auth()->user();
                                if (! $user || ! $user->isGuru()) {
                                    return;
                                }

                                $idpSubjectIds = \App\Models\CbtTeacherClassroom::query()
                                    ->where('user_id', $user->id)
                                    ->whereNotNull('idp_subject_id')
                                    ->pluck('idp_subject_id')
                                    ->unique()
                                    ->values()
                                    ->all();

                                if ($idpSubjectIds !== [] && (clone $query)->whereIn('idp_subject_id', $idpSubjectIds)->exists()) {
                                    $query->whereIn('idp_subject_id', $idpSubjectIds);
                                }
                            })
                            ->helperText('Otomatis terisi dari Web Administrasi Guru.')
                            ->required(),

                        Select::make('grade')
                            ->label('Tingkat Kelas')
                            ->options([
                                'Semua Kelas' => 'Semua Tingkat',
                                'VII' => 'Kelas VII (Tujuh)',
                                'VIII' => 'Kelas VIII (Delapan)',
                                'IX' => 'Kelas IX (Sembilan)',
                            ])
                            ->default('Semua Kelas')
                            ->required(),

                        Textarea::make('description')
                            ->label('Keterangan / Kisi-Kisi Singkat (Opsional)')
                            ->placeholder('Catatan materi atau petunjuk pengerjaan...')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(3),

                // ================= SEKSI 2: PENYUSUNAN BUTIR SOAL =================
                Section::make('2. Daftar Butir Soal (Pilihan Ganda & Esai)')
                    ->description('Kelola butir soal ujian di bawah ini. Soal akan otomatis terlipat rapi agar nyaman saat menyusun 40-50 nomor.')
                    ->schema([
                        Repeater::make('questions')
                            ->label('')
                            ->relationship('questions')
                            ->addActionLabel('+ Tambah Nomor Soal Baru')
                            ->collapsible()
                            ->collapsed(true)
                            ->cloneable()
                            ->reorderableWithButtons()
                            ->collapseAllAction(fn ($action) => $action->label('Tutup Semua Soal'))
                            ->expandAllAction(fn ($action) => $action->label('Buka Semua Soal'))
                            ->itemLabel(function (array $state): ?string {
                                $text = isset($state['question_text']) ? trim(strip_tags($state['question_text'])) : '';
                                $snippet = $text !== '' ? (mb_strlen($text) > 40 ? mb_substr($text, 0, 40) . '...' : $text) : '(Teks pertanyaan belum diisi)';
                                $type = ($state['type'] ?? 'pilihan_ganda') === 'uraian' ? 'Esai' : 'PilGan';
                                $weight = $state['score_weight'] ?? 2;

                                $key = '';
                                if ($type === 'PilGan' && ! empty($state['options']) && is_array($state['options'])) {
                                    foreach ($state['options'] as $opt) {
                                        if (! empty($opt['is_correct'])) {
                                            $key = ' • Kunci: ' . ($opt['option_label'] ?? '?');
                                            break;
                                        }
                                    }
                                }

                                return "{$snippet} [{$type}{$key}] (Bobot: {$weight})";
                            })
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Select::make('type')
                                            ->label('Tipe Soal')
                                            ->options([
                                                'pilihan_ganda' => 'Pilihan Ganda (Opsi A, B, C, D)',
                                                'uraian' => 'Uraian / Esai (Siswa Ketik Jawaban)',
                                            ])
                                            ->default('pilihan_ganda')
                                            ->live()
                                            ->required(),

                                        TextInput::make('score_weight')
                                            ->label('Bobot Poin Soal')
                                            ->numeric()
                                            ->default(2)
                                            ->helperText('Contoh: Untuk 50 soal, isi 2 poin per soal agar total nilai 100.')
                                            ->required(),
                                    ]),

                                Textarea::make('question_text')
                                    ->label('Teks Pertanyaan Soal')
                                    ->placeholder('Tuliskan bunyi pertanyaan soal di sini...')
                                    ->rows(3)
                                    ->autosize()
                                    ->required()
                                    ->columnSpanFull(),

                                FileUpload::make('question_image')
                                    ->label('Gambar / Bagan Soal (Opsional)')
                                    ->image()
                                    ->disk('public')
                                    ->directory('cbt-soal')
                                    ->columnSpanFull(),

                                // Pesan jika memilih tipe Esai
                                Placeholder::make('essay_notice')
                                    ->label('')
                                    ->content('📝 Soal ini bertipe Esai / Uraian. Siswa akan mengetikkan jawaban secara langsung pada lembar ujian CBT. Tidak memerlukan pilihan ganda.')
                                    ->visible(fn ($get) => ($get('type') ?? 'pilihan_ganda') === 'uraian')
                                    ->columnSpanFull(),

                                // Pilihan Jawaban Khusus Pilihan Ganda (A, B, C, D)
                                Repeater::make('options')
                                    ->label('Pilihan Jawaban (A, B, C, D)')
                                    ->relationship('options')
                                    ->visible(fn ($get) => ($get('type') ?? 'pilihan_ganda') === 'pilihan_ganda')
                                    ->schema([
                                        Select::make('option_label')
                                            ->label('Opsi')
                                            ->options([
                                                'A' => 'A',
                                                'B' => 'B',
                                                'C' => 'C',
                                                'D' => 'D',
                                                'E' => 'E',
                                            ])
                                            ->required()
                                            ->default('A'),

                                        TextInput::make('option_text')
                                            ->label('Kalimat Jawaban')
                                            ->placeholder('Tuliskan teks jawaban...')
                                            ->required()
                                            ->grow(),

                                        Toggle::make('is_correct')
                                            ->label('Kunci Benar?')
                                            ->inline(false)
                                            ->default(false),
                                    ])
                                    ->columns(3)
                                    ->minItems(2)
                                    ->maxItems(5)
                                    ->defaultItems(4)
                                    ->reorderable(false)
                                    ->addActionLabel('+ Tambah Pilihan Jawaban')
                                    ->columnSpanFull(),
                            ])
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
