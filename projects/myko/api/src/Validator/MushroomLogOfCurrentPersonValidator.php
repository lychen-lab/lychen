<?php

namespace App\Validator;

use App\Entity\MushroomLog;
use App\Entity\Person;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class MushroomLogOfCurrentPersonValidator extends ConstraintValidator
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly Security $security,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof MushroomLogOfCurrentPerson) {
            throw new UnexpectedTypeException($constraint, MushroomLogOfCurrentPerson::class);
        }

        // Not sent: nothing to check (NotNull says if it must be).
        if (null === $value) {
            return;
        }

        $person = $this->security->getUser();
        if ($person instanceof Person && $this->isInAZoneOf($person, $value)) {
            return;
        }

        $this->context->buildViolation($constraint->message)
            ->setParameter('{{ uuid }}', (string) $value)
            ->setInvalidValue($value)
            ->addViolation();
    }

    private function isInAZoneOf(Person $person, mixed $uuid): bool
    {
        $log = $this->entityManager->getRepository(MushroomLog::class)->createQueryBuilder('log')
            ->join('log.zone', 'zone')
            ->where('log.uuid = :uuid')
            ->andWhere('zone.owner = :owner')
            ->setParameter('uuid', (string) $uuid)
            ->setParameter('owner', $person)
            ->getQuery()
            ->getOneOrNullResult();

        return null !== $log;
    }
}
