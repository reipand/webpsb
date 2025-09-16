<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentApplicationResource\Pages;
use App\Models\StudentApplication;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput, Select, Grid};
use Filament\Tables\Columns\{TextColumn, BadgeColumn};

class StudentApplicationResource extends Resource
{
    protected static ?string $model = StudentApplication::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'PPDB';
    protected static ?string $navigationLabel = 'Pendaftar';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Grid::make(2)->schema([
                TextInput::make('nis')->required()->maxLength(20),
                Select::make('jenis_kelamin')
                    ->required()
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ]),
                TextInput::make('nama_lengkap')->required()->maxLength(150)->columnSpanFull(),
                TextInput::make('email')->email()->required(),
                TextInput::make('notelp')->required(),
                TextInput::make('asal_sekolah')->required(),
                TextInput::make('minat_jurusan')->required(),

                TextInput::make('agama')->required(),
                TextInput::make('nik')->required()->length(16),
                TextInput::make('ttl')->label('Tempat & Tanggal Lahir')->required(),
                TextInput::make('umur')->numeric()->required(),

                // Nilai pelajaran
                TextInput::make('nilai_ipa')->numeric()->minValue(0)->maxValue(100),
                TextInput::make('nilai_ips')->numeric()->minValue(0)->maxValue(100),
                TextInput::make('nilai_matematika')->numeric()->minValue(0)->maxValue(100),
                TextInput::make('nilai_binggris')->numeric()->minValue(0)->maxValue(100),
                TextInput::make('nilai_bindo')->numeric()->minValue(0)->maxValue(100),

                TextInput::make('nama_orang_tua')->required()->columnSpanFull(),
                TextInput::make('orang_tua_email')->email()->required(),
                TextInput::make('orang_tua_telp')->required(),

                Select::make('status_pengumuman')
                    ->label('Status Pengumuman')
                    ->options([
                        'pending' => 'Pending',
                        'lulus' => 'Lulus',
                        'tidak_lulus' => 'Tidak Lulus',
                    ])
                    ->default('pending')
                    ->required()
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nis')->searchable()->sortable(),
                TextColumn::make('nama_lengkap')->searchable()->sortable(),
                TextColumn::make('asal_sekolah')->searchable(),
                BadgeColumn::make('minat_jurusan')->colors(['primary']),
                BadgeColumn::make('jenis_kelamin')->colors([
                    'info' => 'Laki-laki',
                    'warning' => 'Perempuan',
                ]),
                TextColumn::make('agama')->sortable(),
                TextColumn::make('nik')->sortable(),
                TextColumn::make('ttl')->label('TTL'),
                TextColumn::make('umur')->sortable(),

                BadgeColumn::make('status_pengumuman')
                    ->label('Pengumuman')
                    ->colors([
                        'gray' => 'pending',
                        'success' => 'lulus',
                        'danger' => 'tidak_lulus',
                    ])
                    ->sortable(),
                TextColumn::make('created_at')->dateTime()->since()->label('Daftar'),
            ])
            ->defaultSort('id', 'desc')
            ->filters([Tables\Filters\SelectFilter::make('status_pengumuman')
                ->options([
                    'pending' => 'Pending',
                    'lulus' => 'Lulus',
                    'tidak_lulus' => 'Tidak Lulus',
                ]),])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentApplications::route('/'),
            'create' => Pages\CreateStudentApplication::route('/create'),
            'edit' => Pages\EditStudentApplication::route('/{record}/edit'),
        ];
    }
}
