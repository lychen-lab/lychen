<?php

namespace App\Tests\Functional;

use App\Entity\FungusSpecies;
use App\Factory\FungusSpeciesFactory;
use Doctrine\ORM\EntityManagerInterface;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;
use Symfony\Component\Uid\Uuid;

/**
 * The createdAt and updatedAt of lychen/model's traits, which Gedmo's TimestampableListener
 * (config/services.php) sets from Symfony's clock. The API exposes neither, and its species are
 * read-only: the dates are read from the database.
 */
class TimestampableTest extends AbstractApiTestCase
{
    use ClockSensitiveTrait;

    public function testTheCreationSetsBothDatesAndAChangeOnlyUpdatedAt(): void
    {
        static::mockTime(new \DateTimeImmutable('2026-06-01 10:00:00'));
        $uuid = FungusSpeciesFactory::createOne(['code' => 'shiitake'])->getUuid();

        $species = $this->reload($uuid);
        self::assertSame('2026-06-01T10:00:00+00:00', $species->getCreatedAt()->format(\DATE_ATOM));
        self::assertSame('2026-06-01T10:00:00+00:00', $species->getUpdatedAt()?->format(\DATE_ATOM));

        static::mockTime(new \DateTimeImmutable('2026-06-02 11:30:00'));
        $species->setScientificName('Lentinula edodes');
        $this->entityManager()->flush();

        $species = $this->reload($uuid);
        self::assertSame('2026-06-01T10:00:00+00:00', $species->getCreatedAt()->format(\DATE_ATOM));
        self::assertSame('2026-06-02T11:30:00+00:00', $species->getUpdatedAt()?->format(\DATE_ATOM));
    }

    /**
     * The species as the database has it.
     */
    private function reload(Uuid $uuid): FungusSpecies
    {
        $this->entityManager()->clear();
        $species = $this->entityManager()->getRepository(FungusSpecies::class)->findOneBy(['uuid' => $uuid]);
        self::assertInstanceOf(FungusSpecies::class, $species);

        return $species;
    }

    private function entityManager(): EntityManagerInterface
    {
        return static::getContainer()->get(EntityManagerInterface::class);
    }
}
