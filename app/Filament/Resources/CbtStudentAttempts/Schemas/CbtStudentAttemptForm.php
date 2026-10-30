<?php

namespace App\Filament\Resources\CbtStudentAttempts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CbtStudentAttemptForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('exam_id')
                    ->relationship('exam', 'title')
                    ->required(),
                Select::make('student_id')
                    ->relationship('student', 'name')
                    ->required(),
                Select::make('session_id')
                    ->relationship('session', 'id')
                    ->default(null),
                DateTimePicker::make('started_at'),
                DateTimePicker::make('submitted_at'),
                TextInput::make('remaining_seconds')
                    ->numeric()
                    ->default(null),
                TextInput::make('violation_count')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_locked')
                    ->required(),
                TextInput::make('lock_reason')
                    ->default(null),
                TextInput::make('score')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                Select::make('status')
                    ->options([
            'not_started' => 'Not started',
            'in_progress' => 'In progress',
            'locked' => 'Locked',
            'submitted' => 'Submitted',
        ])
                    ->default('not_started')
                    ->required(),
                TextInput::make('ip_address')
                    ->default(null),
                Textarea::make('user_agent')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
