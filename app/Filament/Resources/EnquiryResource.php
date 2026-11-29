<?php

namespace App\Filament\Resources;

use App\Enums\StaffRole;
use App\Enums\SubmissionKind;
use App\Filament\Resources\Pages\ListEnquiryRecords;
use App\Filament\Resources\Pages\ReviewEnquiry;

class EnquiryResource extends SubmissionResource
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?StaffRole $role = StaffRole::Admissions;

    protected static SubmissionKind $kind = SubmissionKind::Enquiry;

    protected static string|\UnitEnum|null $navigationGroup = 'Admissions';

    protected static ?string $navigationLabel = 'Enquiries';

    public static function getPages(): array
    {
        return [
            'index' => ListEnquiryRecords::route('/'),
            'view' => ReviewEnquiry::route('/{record}'),
        ];
    }
}
