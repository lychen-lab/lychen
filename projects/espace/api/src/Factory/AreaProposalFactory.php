<?php

namespace App\Factory;

use App\Entity\AreaProposal;
use App\Entity\Enum\AreaType;
use App\Entity\Enum\Compensation;
use App\Entity\Enum\SoilType;
use App\Entity\Enum\SunExposure;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

/**
 * @extends PersistentObjectFactory<AreaProposal>
 */
final class AreaProposalFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return AreaProposal::class;
    }

    private const array RULES = [
        'Pas de pesticides ni d’engrais chimiques.',
        'Prévenir avant de venir.',
        'Refermer le portail en partant.',
        'Pas de feu.',
        'Les outils restent sur place.',
    ];

    #[\Override]
    protected function defaults(): array|callable
    {
        $surfaceTotal = self::faker()->numberBetween(5, 1000);

        return [
            'description' => self::faker()->text(),
            'title' => self::faker()->text(120),
            'city' => self::faker()->city(),
            'surfaceToShare' => self::faker()->numberBetween(5, $surfaceTotal),
            'surfaceTotal' => $surfaceTotal,
            'altitude' => self::faker()->numberBetween(0, 1000),
            'postalCode' => self::faker()->numerify('#####'),
            'areaType' => self::faker()->randomElement(AreaType::cases()),
            'waterAccess' => self::faker()->boolean(),
            'toolsAvailable' => self::faker()->boolean(),
            'storageAvailable' => self::faker()->boolean(),
            'accessibleForReducedMobility' => self::faker()->boolean(30),
            'sunExposure' => self::faker()->randomElement(SunExposure::cases()),
            'soilType' => self::faker()->randomElement(SoilType::cases()),
            'rules' => self::faker()->randomElements(self::RULES, self::faker()->numberBetween(0, 3)),
            'compensation' => self::faker()->randomElement(Compensation::cases()),
            // Lazy so that tests overriding these relations don't need existing rows.
            'proposer' => lazy(static fn () => PersonFactory::randomOrCreate()),
            'activities' => lazy(static fn () => AreaActivityFactory::randomRangeOrCreate(1, 5)),
        ];
    }

    #[\Override]
    protected function initialize(): static
    {
        return $this;
    }
}
