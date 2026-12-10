<?php

namespace App\Filament\Resources\Tickets\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class RepliesRelationManager extends RelationManager
{
    protected static string $relationship = 'replies';
    protected static ?string $title = 'Riwayat Diskusi & Progres Penanganan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('sender_type')
                    ->default('agent'),
                TextInput::make('sender_name')
                    ->label('Nama Pengirim (Tim IT)')
                    ->default(fn () => Auth::user()?->name ?? 'IT Support')
                    ->required(),
                Textarea::make('message')
                    ->label('Pesan Balasan / Update Progres')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('sender_name')
            ->defaultSort('created_at', 'asc')
            ->columns([
                TextColumn::make('sender_type')
                    ->label('Peran')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'agent' ? 'primary' : 'gray')
                    ->formatStateUsing(fn (string $state): string => $state === 'agent' ? 'Tim IT' : 'Pelapor'),
                TextColumn::make('sender_name')
                    ->label('Nama')
                    ->weight('bold'),
                TextColumn::make('message')
                    ->label('Pesan')
                    ->wrap(),
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Kirim Balasan IT')
                    ->modalHeading('Balas Tiket Pengguna'),
            ])
            ->recordActions([
                DeleteAction::make(),
            ]);
    }
}
