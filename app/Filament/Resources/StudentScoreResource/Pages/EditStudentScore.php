<?php

namespace App\Filament\Resources\StudentScoreResource\Pages;

use App\Filament\Resources\StudentScoreResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudentScore extends EditRecord
{
    protected static string $resource = StudentScoreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
