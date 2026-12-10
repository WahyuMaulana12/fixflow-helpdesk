<?php

namespace App\Filament\Resources\Tickets;

use App\Filament\Resources\Tickets\Pages\CreateTicket;
use App\Filament\Resources\Tickets\Pages\EditTicket;
use App\Filament\Resources\Tickets\Pages\ListTickets;
use App\Filament\Resources\Tickets\RelationManagers\RepliesRelationManager;
use App\Models\Ticket;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-ticket';
    protected static ?string $navigationLabel = 'Tiket Kendala';
    protected static ?string $pluralModelLabel = 'Daftar Tiket';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pelapor & Tiket')
                    ->columns(2)
                    ->schema([
                        TextInput::make('ticket_number')
                            ->label('Nomor Tiket')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('Otomatis dibuat sistem'),
                        Select::make('status')
                            ->label('Status Penanganan')
                            ->options([
                                'open' => 'Open (Menunggu)',
                                'in_progress' => 'In Progress (Dikerjakan)',
                                'resolved' => 'Resolved (Selesai)',
                                'closed' => 'Closed (Ditutup)',
                            ])
                            ->required()
                            ->default('open'),
                        TextInput::make('requester_name')
                            ->label('Nama Pelapor')
                            ->required(),
                        TextInput::make('requester_email')
                            ->label('Email Pelapor')
                            ->email(),
                        Select::make('department_id')
                            ->label('Divisi / Departemen')
                            ->relationship('department', 'name')
                            ->required(),
                        Select::make('category_id')
                            ->label('Kategori Kendala')
                            ->relationship('category', 'name')
                            ->required(),
                        Select::make('priority')
                            ->label('Tingkat Prioritas')
                            ->options([
                                'low' => 'Low (Rendah)',
                                'medium' => 'Medium (Sedang)',
                                'high' => 'High (Tinggi)',
                                'urgent' => 'Urgent (Darurat)',
                            ])
                            ->required()
                            ->default('medium'),
                        Select::make('assigned_to')
                            ->label('Teknisi Penanggung Jawab')
                            ->relationship('assignee', 'name')
                            ->searchable()
                            ->preload(),
                    ]),

                Section::make('Detail Kendala')
                    ->schema([
                        TextInput::make('subject')
                            ->label('Judul / Subjek Masalah')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Deskripsi Lengkap')
                            ->required()
                            ->rows(4),
                        FileUpload::make('attachment')
                            ->label('Lampiran Foto / Screenshot')
                            ->image()
                            ->directory('ticket-attachments'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('ticket_number')
                    ->label('No. Tiket')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),
                TextColumn::make('subject')
                    ->label('Subjek Kendala')
                    ->searchable()
                    ->limit(35),
                TextColumn::make('requester_name')
                    ->label('Pelapor')
                    ->description(fn (Ticket $record): string => $record->department->name ?? '-')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('priority')
                    ->label('Prioritas')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'low' => 'gray',
                        'medium' => 'info',
                        'high' => 'warning',
                        'urgent' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'info',
                        'in_progress' => 'warning',
                        'resolved' => 'success',
                        'closed' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'open' => 'Open',
                        'in_progress' => 'In Progress',
                        'resolved' => 'Resolved',
                        'closed' => 'Closed',
                        default => $state,
                    }),
                TextColumn::make('assignee.name')
                    ->label('Teknisi')
                    ->placeholder('Belum ditugaskan'),
                TextColumn::make('created_at')
                    ->label('Waktu Lapor')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'open' => 'Open',
                        'in_progress' => 'In Progress',
                        'resolved' => 'Resolved',
                        'closed' => 'Closed',
                    ]),
                SelectFilter::make('priority')
                    ->options([
                        'low' => 'Low',
                        'medium' => 'Medium',
                        'high' => 'High',
                        'urgent' => 'Urgent',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->label('Kelola'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RepliesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTickets::route('/'),
            'create' => CreateTicket::route('/create'),
            'edit' => EditTicket::route('/{record}/edit'),
        ];
    }
}
