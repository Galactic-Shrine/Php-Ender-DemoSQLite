<?php
declare(strict_types=1);
return ['doctrine' => ['label' => 'SQLite',
    'connection' => ['driver' => 'pdo_sqlite', 'path' => '%project_dir%/var/storage/notes.sqlite'],
]];
