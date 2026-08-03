<?php

namespace App\Exceptions;

use RuntimeException;

class UserDeletionIncompleteException extends RuntimeException
{
    /**
     * @param  array<int, string>  $tables
     * @param  string|null  $reason  user-facing Persian explanation
     */
    public function __construct(
        public readonly array $tables = [],
        public readonly ?string $reason = null,
    ) {
        $tables = array_values(array_unique($tables));

        parent::__construct(
            'User deletion could not be completed: orphan references remain in ' . implode(', ', $tables)
        );
    }
}
