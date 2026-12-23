<?php

declare(strict_types=1);

namespace PhpLightningTest\Unit\Invoice\Infrastructure\Handler;

use PhpLightning\Invoice\Infrastructure\Handler\InvoiceExceptionHandler;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use TypeError;

final class InvoiceExceptionHandlerTest extends TestCase
{
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function test_renders_exception_as_lnurl_error(): void
    {
        $json = (new InvoiceExceptionHandler())(new RuntimeException('Missing backend options for bob'));

        self::assertSame([
            'status' => 'ERROR',
            'reason' => 'Missing backend options for bob',
        ], json_decode($json, true, flags: JSON_THROW_ON_ERROR));
    }

    #[RunInSeparateProcess]
    public function test_hides_the_message_of_a_php_error_and_logs_it(): void
    {
        $log = (string)tempnam(sys_get_temp_dir(), 'lnaddress');
        ini_set('error_log', $log);

        $json = (new InvoiceExceptionHandler())(new TypeError('Secret::method() in /srv/app'));

        self::assertSame(
            ['status' => 'ERROR', 'reason' => 'Internal server error'],
            json_decode($json, true, flags: JSON_THROW_ON_ERROR),
        );
        self::assertStringContainsString('Secret::method() in /srv/app', (string)file_get_contents($log));
        unlink($log);
    }
}
