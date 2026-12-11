<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->import('@LychenConfig/config/packages/api_platform.php');

    $containerConfigurator->extension('api_platform', [
        // tera's resources are DTOs in src/Api/Resource (docs/architecture-tera.md).
        // The shared base also maps src/Entity, which holds no resource: a list can
        // only be appended to.
        'mapping' => [
            'paths' => [
                '%kernel.project_dir%/src/Api/Resource',
            ],
        ],
        'title' => 'Tera',
    ]);
};
