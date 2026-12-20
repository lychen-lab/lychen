<?php

namespace App\Story;

use App\Factory\AreaProposalFactory;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Zenstruck\Foundry\Story;

final class DefaultAreaProposalsStory extends Story
{
    /**
     * Real towns, so that a distance search finds something in dev: [city, postal code,
     * latitude, longitude] of the town hall, from which each listing lies a little away.
     */
    public const array TOWNS = [
        ['Lille', '59000', 50.6366, 3.0635],
        ['Roubaix', '59100', 50.6901, 3.1817],
        ['Lyon', '69001', 45.7676, 4.8343],
        ['Villeurbanne', '69100', 45.7719, 4.8903],
        ['Nantes', '44000', 47.2184, -1.5536],
        ['Rennes', '35000', 48.1113, -1.6800],
        ['Bordeaux', '33000', 44.8378, -0.5792],
        ['Toulouse', '31000', 43.6047, 1.4442],
        ['Montpellier', '34000', 43.6108, 3.8767],
        ['Grenoble', '38000', 45.1885, 5.7245],
    ];

    /**
     * @return array{city: string, postalCode: string, latitude: float, longitude: float}
     */
    public static function somewhere(int $i): array
    {
        [$city, $postalCode, $latitude, $longitude] = self::TOWNS[$i % \count(self::TOWNS)];
        // Up to about 3 km from the town hall, the same for a given $i.
        $offset = (($i * 37) % 61 - 30) / 1000;

        return [
            'city' => $city,
            'postalCode' => $postalCode,
            'latitude' => $latitude + $offset,
            'longitude' => $longitude - $offset,
        ];
    }

    public function build(): void
    {
        for ($i = 0; $i < 30; ++$i) {
            // Other users only see published proposals: keep most of them published so
            // listings aren't empty in dev, plus a few drafts only their proposer sees.
            $place = 0 === $i % 5 ? AreaProposalWorkflow::PLACE_DRAFT : AreaProposalWorkflow::PLACE_PUBLISHED;
            $this->addToPool('default', AreaProposalFactory::new(['place' => $place, ...self::somewhere($i)])->create());
        }
    }
}
