<?php

namespace App\Enums;

use App\Filament\Resources\AdmissionResource;
use App\Filament\Resources\EnquiryResource;
use App\Filament\Resources\TeacherApplicationResource;

enum SubmissionKind: string
{
    case Admission = 'admission';
    case Recruitment = 'recruitment';
    case Enquiry = 'enquiry';

    public function role(): StaffRole
    {
        return match ($this) {
            self::Admission, self::Enquiry => StaffRole::Admissions,
            self::Recruitment => StaffRole::Recruiter,
        };
    }

    public function statuses(): array
    {
        return ['received' => 'Received', 'in_review' => 'In review'] + match ($this) {
            self::Admission => [
                'awaiting_information' => 'Awaiting information',
                'offered' => 'Offered',
                'enrolled' => 'Enrolled',
                'closed' => 'Closed',
            ],
            self::Recruitment => [
                'shortlisted' => 'Shortlisted',
                'interview' => 'Interview',
                'hired' => 'Hired',
                'closed' => 'Closed',
            ],
            self::Enquiry => ['responded' => 'Responded', 'closed' => 'Closed'],
        };
    }

    public function resource(): string
    {
        return match ($this) {
            self::Admission => AdmissionResource::class,
            self::Recruitment => TeacherApplicationResource::class,
            self::Enquiry => EnquiryResource::class,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Admission => 'Admissions application',
            self::Recruitment => 'Teacher application',
            self::Enquiry => 'School enquiry',
        };
    }
}
