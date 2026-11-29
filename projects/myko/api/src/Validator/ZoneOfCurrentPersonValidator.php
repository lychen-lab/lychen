<?php

namespace App\Validator;

use App\Entity\Person;
use App\Entity\Zone;
use Lychen\Api\Doctrine\UuidEntityFinder;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ZoneOfCurrentPersonValidator extends ConstraintValidator
{
    public function __construct(
        private readonly UuidEntityFinder $finder,
        private readonly Security $security,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ZoneOfCurrentPerson) {
            throw new UnexpectedTypeException($constraint, ZoneOfCurrentPerson::class);
        }

        // Absent from a PATCH, or not sent: nothing to check (NotNull says if it must be).
        if (null === $value) {
            return;
        }

        $person = $this->security->getUser();
        $zone = $this->finder->findByUuids(Zone::class, [$value])[UuidEntityFinder::key($value) ?? ''] ?? null;

        if ($person instanceof Person && $zone?->getOwner()?->getId() === $person->getId()) {
            return;
        }

        $this->context->buildViolation($constraint->message)
            ->setParameter('{{ uuid }}', UuidEntityFinder::key($value) ?? get_debug_type($value))
            ->setInvalidValue($value)
            ->addViolation();
    }
}
