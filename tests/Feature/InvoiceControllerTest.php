<?php

declare(strict_types=1);

namespace PhpLightningTest\Feature;

use Gacela\Framework\Bootstrap\GacelaConfig;
use Gacela\Framework\Gacela;
use Gacela\Router\Entities\Request;
use PhpLightning\Config\LightningConfig;
use PhpLightning\Invoice\Infrastructure\Controller\InvoiceController;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

final class InvoiceControllerTest extends TestCase
{
    #[RunInSeparateProcess]
    public function test_head_with_an_amount_does_not_create_an_invoice(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'HEAD';
        $_GET['amount'] = '2000';

        Gacela::bootstrap(__DIR__, static function (GacelaConfig $config): void {
            $config->addAppConfigKeyValues(
                (new LightningConfig()) // @phpstan-ignore-line
                    ->setCallbackUrl('https://callback.url/receiver')
                    ->setDomain('domain.com')
                    ->setReceiver('receiver')
                    ->setSendableRange(1_000, 10_000)
                    ->addBackendsFile(__DIR__ . DIRECTORY_SEPARATOR . 'backends.json')
                    ->jsonSerialize(),
            );
        });

        $body = (string)(new InvoiceController(Request::fromGlobals()))('alice');

        self::assertStringContainsString('"tag":"payRequest"', $body);
    }
}
