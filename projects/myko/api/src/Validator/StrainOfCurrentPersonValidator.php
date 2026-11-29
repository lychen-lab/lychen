<?php

namespace App\Validator;

use App\Entity\Person;
use App\Entity\Strain;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class StrainOfCurrentPersonValidator extends ConstraintValidator
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly Security $security,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof StrainOfCurrentPerson) {
            throw new UnexpectedTypeException($constraint, StrainOfCurrentPerson::class);
        }

        // Absent from a PATCH, or not sent: nothing to check (NotNull says if it must be).
        if (null === $value) {
            return;
        }

        $person = $this->security->getUser();
        if ($person instanceof Person && null !== $this->entityManager->getRepository(Strain::class)->findOneBy(['uuid' => $value, 'owner' => $person])) {
            return;
        }

        $this->context->buildViolation($constraint->message)
            ->setParameter('{{ uuid }}', (string) $value)
            ->setInvalidValue($value)
            ->addViolation();
    }
}
