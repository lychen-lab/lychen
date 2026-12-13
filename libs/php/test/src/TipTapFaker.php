<?php

namespace Lychen\Test;

use function Zenstruck\Foundry\faker;

/**
 * Random Tiptap JSON documents (one paragraph of text, or null) for the factories and tests.
 */
class TipTapFaker
{
    /**
     * @return array<string, mixed>|null
     */
    public static function randomContent(): ?array
    {
        return faker()->boolean() ? TipTapFaker::sentences() : TipTapFaker::paragraphs();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function sentences(int $min = 1, int $max = 3, bool $random = true): ?array
    {
        return (!$random || faker()->boolean(70)) ? [
            'type' => 'doc',
            'content' => [
                [
                    'type' => 'paragraph',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => faker()->sentences(faker()->biasedNumberBetween($min, $max), asText: true),
                        ],
                    ],
                ],
            ],
        ] : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function paragraphs(int $min = 1, int $max = 3, bool $random = true): ?array
    {
        return (!$random || faker()->boolean(70)) ? [
            'type' => 'doc',
            'content' => [
                [
                    'type' => 'paragraph',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => faker()->paragraph(faker()->biasedNumberBetween($min, $max)),
                        ],
                    ],
                ],
            ],
        ] : null;
    }
}
