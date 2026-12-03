<?php

namespace Lychen\Fixtures\Flora;

/**
 * The ids of flora's default plants (flora-api's DefaultPlantsStory): flora's fixtures create
 * each plant with its id, another API's fixtures refer to it (tera's harvests, `plantId`).
 *
 * Flora identifies a plant by ULID, which Ulid::fromString() reads from these as
 * Uuid::fromString() does: one 128-bit value, written here as a UUID v7.
 */
final class Plants
{
    /** Concombre du Kenya Kiwano. */
    public const string PLANT_1 = '01a23c03-2bfb-72d1-a20b-cb4828684df6';
    /** Laitue Feuille de Chêne Blonde. */
    public const string PLANT_2 = '01a23c03-2bfc-748c-bea9-38f149a85a8a';
    /** Artichaut Imperial Star. */
    public const string PLANT_3 = '01a23c03-2bfd-78ce-9d4e-8fe3a998039e';
    /** Carotte violette Gniff. */
    public const string PLANT_4 = '01a23c03-2bfe-78c2-9ee6-97d7d44a8560';
    /** Haricot à rames mangetout à cosses violettes. */
    public const string PLANT_5 = '01a23c03-2bff-7210-912e-61bf039bbe5c';
    /** Basilic Grand vert. */
    public const string PLANT_6 = '01a23c03-2c00-7c49-92cc-a94432e6b718';
    /** Bleuet bleu. */
    public const string PLANT_7 = '01a23c03-2c01-7c61-b37b-dd3b098b65bf';

    public const array ALL = [
        self::PLANT_1,
        self::PLANT_2,
        self::PLANT_3,
        self::PLANT_4,
        self::PLANT_5,
        self::PLANT_6,
        self::PLANT_7,
    ];
}
