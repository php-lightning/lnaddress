<?php

declare(strict_types=1);

namespace PhpLightning\Invoice\Infrastructure\Plugin;

use Gacela\Router\Configure\Handlers;
use Gacela\Router\Configure\Middlewares;
use Gacela\Router\Configure\Routes;
use Gacela\Router\RouterInterface;
use PhpLightning\Invoice\Infrastructure\Controller\InvoiceController;
use PhpLightning\Invoice\Infrastructure\Handler\InvoiceExceptionHandler;
use PhpLightning\Invoice\Infrastructure\Middleware\CorsMiddleware;
use Throwable;

final readonly class InvoiceRoutesPlugin
{
    public function __construct(
        private RouterInterface $router,
    ) {
    }

    public function __invoke(): void
    {
        $this->router->configure(
            static function (Routes $routes, Middlewares $middlewares, Handlers $handlers): void {
                $routes->get('{username?}', InvoiceController::class);
                $middlewares->add(new CorsMiddleware());
                $handlers->handle(Throwable::class, new InvoiceExceptionHandler());
            },
        );
    }
}
