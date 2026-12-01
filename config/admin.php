<?php

return [
    'username' => env('ADMIN_USERNAME', 'admin'),
    'password_hash' => env(
        'ADMIN_PASSWORD_HASH',
        '$2y$12$b3fTbpKPJxWx/LcLjhE93.qidYMR6rjKTztUmVdc.yxteGGJKgkVW',
    ),
    'gallery_path' => public_path('images/galeri'),
];
