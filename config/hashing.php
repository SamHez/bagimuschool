<?php

return [
    'driver' => 'argon2id',

    'argon' => [
        // Accept existing bcrypt passwords and rehash on successful sign-in.
        'verify' => false,
    ],

    'rehash_on_login' => true,
];
