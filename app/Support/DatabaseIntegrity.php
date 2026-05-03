<?php

namespace App\Support;

use Illuminate\Database\QueryException;

final class DatabaseIntegrity
{
    /**
     * Delete/update blocked because another row references this one (or FK child exists).
     */
    public static function isReferencedRowViolation(QueryException $e): bool
    {
        $message = $e->getMessage();
        $code = (string) $e->getCode();
        $sqlState = $e->errorInfo[0] ?? '';

        if ($sqlState === '23000') {
            return true;
        }

        if (in_array($code, ['23000', '1451', '1452'], true)) {
            return true;
        }

        if ($code === '19' && str_contains($message, 'FOREIGN KEY')) {
            return true;
        }

        if (str_contains($message, 'FOREIGN KEY constraint failed')
            || str_contains($message, 'foreign key constraint')
            || str_contains($message, 'Integrity constraint violation')
            || str_contains($message, 'Cannot delete or update a parent row')
            || str_contains($message, 'Cannot add or update a child row')
        ) {
            return true;
        }

        return false;
    }
}
