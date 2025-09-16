<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentScoreResource\Pages;
use App\Models\StudentApplication;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\DB;

class StudentScoreResource extends Resource
{
    protected static ?string $model = StudentApplication::class;
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-bar';
    protected static ?string $navigationGroup = 'PPDB';
    protected static ?string $navigationLabel = 'Rekap Nilai';

   public static function table(Table $table): Table
{
    return $table
        ->modifyQueryUsing(function (Builder $query) {
            // urutkan dari rata-rata tertinggi
            return $query->orderByDesc(
                DB::raw('(nilai_ipa + nilai_ips + nilai_matematika + nilai_binggris + nilai_bindo) / 5')
            );
        })
        ->columns([
            TextColumn::make('nama_lengkap')
                ->label('Nama Siswa')
                ->sortable()
                ->searchable(),

            TextColumn::make('nilai_ipa')->label('IPA'),
            TextColumn::make('nilai_ips')->label('IPS'),
            TextColumn::make('nilai_matematika')->label('MTK'),
            TextColumn::make('nilai_binggris')->label('B. Inggris'),
            TextColumn::make('nilai_bindo')->label('B. Indo'),
            TextColumn::make('umur')->sortable(),

            TextColumn::make('rata_rata')
                ->label('Rata-rata')
                ->color(fn($record) => $record->rata_rata >= 75 ? 'success' : 'danger'),

            TextColumn::make('ranking')
                ->label('Ranking')
                ->getStateUsing(function ($record) {
                    $all = \App\Models\StudentApplication::all()
                        ->sortByDesc(fn($a) => $a->rata_rata)
                        ->values();

                    return $all->search(fn($a) => $a->id === $record->id) + 1;
                }),
        ]);
}

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentScores::route('/'),
        ];
    }
}
