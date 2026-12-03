<?php
// FrankyCRM configuration.
// install.php creates config.php from this file. You can also copy it manually.
return [
    // 'mysql' (recommended on shared hosting) or 'sqlite'
    'db_driver' => 'mysql',

    // MySQL / MariaDB
    'db_host' => 'localhost',
    'db_name' => 'frankycrm',
    'db_user' => 'frankycrm',
    'db_pass' => 'change_me',

    // SQLite file (only used when db_driver = sqlite). Keep it inside a folder
    // that is not web-accessible – uploads/ is protected by .htaccess.
    'sqlite_path' => __DIR__ . '/uploads/frankycrm.sqlite',

    // Name shown in the header and page titles
    'app_name' => 'FrankyCRM',

    // Default language for new users and the login page: 'en' or 'bg'
    // (each user can change their own language in Profile)
    'default_lang' => 'en',

    'currency' => 'EUR',
    'timezone' => 'Europe/Sofia',

    // Maximum size of an uploaded file, in bytes
    'max_upload' => 20 * 1024 * 1024,

    // Allowed file extensions for uploads
    'allowed_ext' => ['pdf','doc','docx','xls','xlsx','ppt','pptx','odt','ods','txt','csv',
                      'jpg','jpeg','png','gif','webp','zip','rar','7z','eml','msg'],

    // Deal stages, in pipeline order. Built-in keys are translated automatically.
    // 'won' and 'lost' mean the deal is closed – keep them.
    // For a custom stage use 'key' => 'Label', e.g. 'meeting' => 'Meeting'.
    'stages' => ['new', 'contacted', 'proposal', 'negotiation', 'won', 'lost'],
];
