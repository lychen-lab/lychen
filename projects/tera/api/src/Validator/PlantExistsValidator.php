<?php

namespace App\Validator;

use App\Service\PlantVerifier;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class PlantExistsValidator extends ConstraintValidator
{
    public function __construct(private readonly PlantVerifier $plantVerifier)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof PlantExists) {
            throw new UnexpectedTypeException($constraint, PlantExists::class);
        }

        if (null === $value || '' === $value) {
            return;
        }

        // A Uuid from an input DTO, or a string.
        $plant = (string) $value;

        try {
            $this->plantVerifier->assertPlantExists($plant);
        } catch (\Exception $e) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ value }}', $plant)
                ->addViolation();
        }
    }
}
