<?php

namespace App\Filament\Resources\Users\Tables;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->checkIfRecordIsSelectableUsing(fn (User $record): bool => UserResource::canDelete($record))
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
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'admin' => 'Admin Utama',
                        'guru' => 'Guru',
                        default => $state,
                    })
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
                        'admin' => 'Admin Utama Website',
                        'guru' => 'Guru',
                    ]),
            ])
            ->recordActions([
                Action::make('resetPassword')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->visible(fn (User $record): bool => ! $record->isSsoLinked())
                    ->authorize(fn (User $record): bool => ! $record->isSsoLinked())
                    ->form([
                        TextInput::make('new_password')
                            ->label('Password Baru')
                            ->password()
                            ->required()
                            ->minLength(6)
                            ->placeholder('Ketik password baru...'),
                    ])
                    ->action(function (User $record, array $data): void {
                        if ($record->isSsoLinked()) {
                            Notification::make()
                                ->title('Tidak Diizinkan')
                                ->body('Password akun tertaut SSO hanya dapat diubah melalui Portal Administrasi Guru.')
                                ->danger()
                                ->send();

                            return;
                        }

                        $record->update([
                            'password' => Hash::make($data['new_password']),
                        ]);

                        Notification::make()
                            ->title('Password Berhasil Direset')
                            ->body('Password untuk ' . $record->name . ' berhasil diperbarui.')
                            ->success()
                            ->send();
                    }),
                ViewAction::make()
                    ->label('Lihat')
                    ->visible(fn (User $record): bool => $record->isSsoLinked()),
                EditAction::make()
                    ->visible(fn (User $record): bool => UserResource::canEdit($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->authorizeIndividualRecords('delete'),
                ]),
            ]);
    }
}
