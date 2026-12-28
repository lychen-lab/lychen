<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    // The public listings (App\Security\PublicRead) also answer the public site. NelmioCors drops a
    // path's false options, so credentials stay allowed as everywhere else: the API reads a bearer
    // token, never a cookie. Declared before the shared configuration on purpose: NelmioCors takes the first
    // path that matches, and the shared one's "^/" would match first.
    $containerConfigurator->extension('nelmio_cors', [
        'paths' => [
            '^/api/public/' => [
                'allow_origin' => ['%env(CORS_PUBLIC_ALLOW_ORIGIN)%'],
                'allow_methods' => ['GET', 'HEAD', 'OPTIONS'],
                'allow_headers' => ['Content-Type', 'Preload', 'Fields'],
                'expose_headers' => ['Link', 'ETag'],
            ],
        ],
    ]);

    $containerConfigurator->import('@LychenConfig/config/packages/nelmio_cors.php');
};
