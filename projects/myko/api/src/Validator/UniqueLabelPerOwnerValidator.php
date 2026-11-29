<?php

namespace App\Validator;

use App\Entity\MushroomLog;
use App\Repository\MushroomLogRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

final class UniqueLabelPerOwnerValidator extends ConstraintValidator
{
    public function __construct(private readonly MushroomLogRepository $logs)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof UniqueLabelPerOwner) {
            throw new UnexpectedTypeException($constraint, UniqueLabelPerOwner::class);
        }

        if (!$value instanceof MushroomLog) {
            throw new UnexpectedValueException($value, MushroomLog::class);
        }

        if ($this->logs->labelIsTaken($value)) {
            $this->context->buildViolation($constraint->message)->atPath('label')->addViolation();
        }
    }
}
