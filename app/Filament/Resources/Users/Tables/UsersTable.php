<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Pengguna')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->label('Email Login')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->label('Peran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',
                        'guru' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('subject')
                    ->label('Mapel')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('sso_user_id')
                    ->label('Status SSO')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => filled($state) ? 'Tertaut SSO' : 'Lokal')
                    ->color(fn ($state): string => filled($state) ? 'info' : 'gray')
                    ->placeholder('Lokal')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Filter Peran')
                    ->options([
                        'admin' => 'Administrator',
                        'guru' => 'Guru',
                    ]),
            ])
            ->recordActions([
                \Filament\Actions\Action::make('resetPassword')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->form([
                        \Filament\Forms\Components\TextInput::make('new_password')
                            ->label('Password Baru')
                            ->password()
                            ->required()
                            ->minLength(6)
                            ->placeholder('Ketik password baru...'),
                    ])
                    ->action(function (\App\Models\User $record, array $data): void {
                        $record->update([
                            'password' => \Illuminate\Support\Facades\Hash::make($data['new_password']),
                        ]);
                        \Filament\Notifications\Notification::make()
                            ->title('Password Berhasil Direset')
                            ->body('Password untuk ' . $record->name . ' berhasil diperbarui.')
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
