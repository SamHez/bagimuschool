<?php

namespace App\Filament\Resources;

use App\Enums\StaffRole;
use App\Enums\SubmissionKind;
use App\Filament\Resources\Pages\ListAdmissionRecords;
use App\Filament\Resources\Pages\ReviewAdmission;

class AdmissionResource extends SubmissionResource
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?StaffRole $role = StaffRole::Admissions;

    protected static SubmissionKind $kind = SubmissionKind::Admission;

    protected static string|\UnitEnum|null $navigationGroup = 'Admissions';

    protected static ?string $navigationLabel = 'Applications';

    public static function getPages(): array
    {
        return [
            'index' => ListAdmissionRecords::route('/'),
            'view' => ReviewAdmission::route('/{record}'),
        ];
    }
}
