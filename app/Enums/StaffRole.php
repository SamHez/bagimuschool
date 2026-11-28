<?php

namespace App\Enums;

enum StaffRole: string
{
    case Admissions = 'admissions';
    case Recruiter = 'recruiter';
    case Editor = 'editor';
}
