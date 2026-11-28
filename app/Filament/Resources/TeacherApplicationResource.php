<?php

namespace App\Filament\Resources;

use App\Enums\StaffRole;
use App\Enums\SubmissionKind;
use App\Filament\Resources\Pages\ListTeacherApplicationRecords;
use App\Filament\Resources\Pages\ReviewTeacherApplication;

class TeacherApplicationResource extends SubmissionResource
{
    protected static ?StaffRole $role = StaffRole::Recruiter;

    protected static SubmissionKind $kind = SubmissionKind::Recruitment;

    protected static string|\UnitEnum|null $navigationGroup = 'Recruitment';

    protected static ?string $navigationLabel = 'Teacher applications';

    public static function getPages(): array
    {
        return [
            'index' => ListTeacherApplicationRecords::route('/'),
            'view' => ReviewTeacherApplication::route('/{record}'),
        ];
    }
}
