<?php

return [
    'name' => 'Bagimu Pre and Primary School',
    'location' => 'Bbira–Nakabugo, Wakiso',
    'address' => 'Plot 4278, off Mityana Road, near Bbira Vocational Institute',
    'phone' => '+256 775 369 724',
    'email' => 'info@bagimupreandprimaryschool.co.ug',
    'socials' => ['Facebook' => null, 'Instagram' => null, 'YouTube' => null],
    'map' => 'https://www.google.com/maps/search/?api=1&query=Bagimu+Pre+and+Primary+School%2C+Bbira+Nakabugo',
    'indexable' => env('SITE_INDEXABLE', false),
    'pupil_photos_approved' => env('SITE_PUPIL_PHOTOS_APPROVED', false),

    'navigation' => [
        'home' => 'Home',
        'about' => 'About',
        'learning' => 'Academics',
        'school-life' => 'School Life',
        'admissions' => 'Admissions',
        'news' => 'News and Events',
        'contact' => 'Contact',
    ],

    'pages' => [
        'home' => [
            'path' => '/',
            'title' => 'Bagimu Pre and Primary School',
            'seo_title' => 'Bagimu Pre and Primary School in Wakiso, Uganda',
            'description' => 'Get to know Bagimu Pre and Primary School in Bbira–Nakabugo, Wakiso. Explore early years and primary learning, admissions and visiting the school.',
            'ready' => true,
        ],
        'about' => [
            'path' => '/about',
            'title' => 'About Bagimu',
            'description' => 'Meet Bagimu Pre and Primary School and learn about its founders, mission, Christian motto and approach to learning.',
            'ready' => true,
        ],
        'learning' => [
            'path' => '/learning',
            'title' => 'Academics at Bagimu',
            'description' => 'Explore early years and primary learning at Bagimu, from play and discovery to growing confidence and independence.',
            'ready' => true,
        ],
        'early-years' => [
            'path' => '/learning/early-years',
            'title' => 'Early Years',
            'description' => 'See how Bagimu encourages curiosity, communication and independence through play in the early years.',
            'parent' => 'learning',
            'ready' => true,
        ],
        'primary' => [
            'path' => '/learning/primary',
            'title' => 'Primary',
            'description' => 'Explore Bagimu’s approach to primary education and how it supports curiosity, cooperation and responsibility.',
            'parent' => 'learning',
            'ready' => true,
        ],
        'school-life' => [
            'path' => '/school-life',
            'title' => 'School Life',
            'description' => 'See the Bagimu school gallery and learn how pupils and families take part in school life.',
            'ready' => true,
        ],
        'admissions' => [
            'path' => '/admissions',
            'header_over_hero' => false,
            'title' => 'Admissions',
            'description' => 'Find out how to ask about class availability, school requirements and a visit to Bagimu.',
            'ready' => true,
        ],
        'admissions-apply' => [
            'path' => '/admissions/apply',
            'title' => 'Apply for admission',
            'description' => 'Find admissions guidance and contact the Bagimu school office.',
            'parent' => 'admissions',
            'ready' => false,
        ],
        'news' => [
            'path' => '/news',
            'title' => 'News and Events',
            'description' => 'School updates and announcements from Bagimu Pre and Primary School.',
            'ready' => false,
        ],
        'careers' => [
            'path' => '/careers',
            'title' => 'Careers at Bagimu',
            'description' => 'Look for teaching opportunities at Bagimu Pre and Primary School in Wakiso.',
            'ready' => false,
        ],
        'contact' => [
            'path' => '/contact',
            'title' => 'Contact Bagimu',
            'description' => 'Call Bagimu Pre and Primary School or find directions to our campus in Bbira–Nakabugo, off Mityana Road.',
            'ready' => true,
        ],
        'privacy' => [
            'path' => '/privacy',
            'title' => 'Privacy',
            'description' => 'Contact the school office with questions about privacy at Bagimu.',
            'ready' => false,
        ],
    ],

    'photos' => [
        'campus' => ['alt' => 'The Bagimu school gate and crest on the entrance wall', 'height' => 571],
        'welcome' => ['alt' => 'Bagimu pupils smiling together in the school courtyard', 'height' => 720, 'additional_widths' => [800, 1280, 1920]],
        'classmates' => ['alt' => 'Bagimu classmates smiling together in blue uniforms', 'height' => 720],
        'pupils' => ['alt' => 'Bagimu pupils in pink and blue uniforms together outside', 'height' => 720],
        'early-years' => ['alt' => 'Bagimu children working together at a classroom table', 'height' => 720, 'additional_widths' => [1280, 1920]],
        'primary' => ['alt' => 'Bagimu pupils sitting together in the school grounds', 'height' => 720, 'additional_widths' => [1280, 1920]],
        'classroom' => ['alt' => 'Pupils and staff gathered in a Bagimu classroom', 'height' => 720],
        'admissions' => ['alt' => 'A Bagimu classroom with colourful chairs and wall displays', 'height' => 720],
    ],

    'albums' => [
        'a-day-at-bagimu' => [
            'title' => 'Explore Bagimu school life',
            'description' => 'Classroom activities and moments together on the school grounds.',
            'cover' => 'classroom',
            'photos' => ['classroom', 'early-years', 'primary', 'pupils', 'classmates'],
        ],
    ],
];
