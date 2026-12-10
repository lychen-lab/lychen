<?php

namespace Lychen\FloraApiSdk\Generated\Exception;

class ApiConsumptionMethodsUlidPatchUnprocessableEntityException extends UnprocessableEntityException
{
    public function __construct(
        /**
         * @var \Lychen\FloraApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\FloraApiSdk\Generated\Model\ConstraintViolation
         */
        private readonly \Lychen\FloraApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\FloraApiSdk\Generated\Model\ConstraintViolation $constraintViolation,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('An error occurred');
    }
    public function getConstraintViolation(): \Lychen\FloraApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\FloraApiSdk\Generated\Model\ConstraintViolation
    {
        return $this->constraintViolation;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}