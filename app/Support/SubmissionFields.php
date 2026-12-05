<?php

namespace App\Support;

use App\Enums\SubmissionKind;
use Illuminate\Validation\Rule;

class SubmissionFields
{
    public const IDENTIFIERS = ['learner_nin', 'father_nin', 'mother_nin'];

    public static function sections(SubmissionKind $kind): array
    {
        return match ($kind) {
            SubmissionKind::Admission => [
                'Learner information' => [
                    'first_name' => ['Learner’s first name', 'text', true, 60],
                    'surname' => ['Learner’s surname', 'text', true, 59],
                    'other_names' => ['Other names (optional)', 'text', false, 100],
                    'sex' => ['Sex', 'select', true, ['Male', 'Female']],
                    'nationality' => ['Nationality', 'text', true, 80],
                    'date_of_birth' => ['Date of birth', 'date', true],
                    'district_of_birth' => ['District of birth', 'text', true, 100],
                    'learner_nin' => ['Learner’s national identification number (if issued)', 'text', false, 32],
                    'former_schools' => ['Former schools attended (if any)', 'textarea', false, 1000],
                ],
                'Father or guardian details' => self::guardian('father'),
                'Mother or guardian details' => self::guardian('mother'),
                'Declaration' => [
                    'signed_as' => ['Signing as', 'select', true, ['Parent', 'Guardian']],
                ],
            ],
            SubmissionKind::Recruitment => [
                'Applicant biography' => [
                    'date_of_birth' => ['Date of birth', 'date', false],
                    'nationality' => ['Nationality', 'text', true, 80],
                    'address' => ['Current town or district', 'text', true, 150],
                    'qualifications' => ['Relevant qualifications', 'textarea', true, 1500],
                    'experience' => ['Relevant work and teaching experience', 'textarea', true, 2000],
                ],
            ],
            SubmissionKind::Enquiry => [],
        };
    }

    private static function guardian(string $prefix): array
    {
        return [
            $prefix.'_first_name' => ['First name', 'text', false, 80],
            $prefix.'_surname' => ['Surname', 'text', false, 80],
            $prefix.'_nationality' => ['Nationality', 'text', false, 80],
            $prefix.'_nin' => ['National identification number (if issued)', 'text', false, 32],
            $prefix.'_phone' => ['Mobile phone', 'tel', false, 30],
        ];
    }

    public static function fields(SubmissionKind $kind): array
    {
        return array_merge([], ...array_values(static::sections($kind)));
    }

    public static function rules(SubmissionKind $kind): array
    {
        $rules = [];

        foreach (static::fields($kind) as $name => $field) {
            [, $type, $required] = $field;
            $limit = $field[3] ?? null;
            $rules[$name] = [$required ? 'required' : 'nullable', ...match ($type) {
                'date' => ['date_format:Y-m-d', 'before_or_equal:today'],
                'select' => [Rule::in($limit)],
                'tel' => ['string', 'regex:/^\+?[0-9][0-9 ()-]{6,29}$/D'],
                default => ['string', 'max:'.$limit],
            }];
        }

        return $rules;
    }
}
