<?php

namespace Lychen\MykoApiSdk\Generated\Exception;

class ApiMushroomLogsUuidstartFruitingPatchUnprocessableEntityException extends UnprocessableEntityException
{
    public function __construct(
        /**
         * @var \Lychen\MykoApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\MykoApiSdk\Generated\Model\ConstraintViolation
         */
        private readonly \Lychen\MykoApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\MykoApiSdk\Generated\Model\ConstraintViolation $constraintViolation,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('An error occurred');
    }
    public function getConstraintViolation(): \Lychen\MykoApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\MykoApiSdk\Generated\Model\ConstraintViolation
    {
        return $this->constraintViolation;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}