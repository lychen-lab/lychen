<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

// The anonymous reads of /api/public/, by client address (App\Security\PublicRead): the public
// site sends two or three for a page.
return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->extension('framework', [
        'rate_limiter' => [
            'public_read' => [
                'policy' => 'sliding_window',
                'limit' => 300,
                'interval' => '1 minute',
            ],
        ],
    ]);
};
