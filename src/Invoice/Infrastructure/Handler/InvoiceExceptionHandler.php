<?php

declare(strict_types=1);

namespace PhpLightning\Invoice\Infrastructure\Handler;

use Error;
use Gacela\Router\Entities\JsonResponse;
use Throwable;

/**
 * Global router exception handler: turns any uncaught error into the LNURL
 * error object, so controllers don't each need a try/catch.
 */
final class InvoiceExceptionHandler
{
    public function __invoke(Throwable $exception): string
    {
        return (string)new JsonResponse([
            'status' => 'ERROR',
            'reason' => $exception instanceof Error ? $this->logged($exception) : $exception->getMessage(),
        ]);
    }

    /**
     * The message of a PHP error names classes and file paths, so it goes to the log only.
     */
    private function logged(Error $error): string
    {
        error_log("Uncaught {$error}");

        return 'Internal server error';
    }
}
