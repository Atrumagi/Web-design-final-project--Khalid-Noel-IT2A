<?php
declare(strict_types=1);

/**
 * Copy to database.local.php on the host and enter the values from its
 * database control panel. Keep database.local.php out of Git.
 */
return [
    'host' => 'database-hostname-from-provider',
    'name' => 'database-name-from-provider',
    'user' => 'database-username-from-provider',
    'password' => 'database-password-from-provider',
];
