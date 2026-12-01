<?php

namespace Lychen\TeraApiSdk\Generated\Exception;

class ApiLandTasksUuidmarkAsInProgressPatchUnprocessableEntityException extends UnprocessableEntityException
{
    public function __construct(
        /**
         * @var \Lychen\TeraApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\TeraApiSdk\Generated\Model\ConstraintViolation
         */
        private readonly \Lychen\TeraApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\TeraApiSdk\Generated\Model\ConstraintViolation $constraintViolation,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('An error occurred');
    }
    public function getConstraintViolation(): \Lychen\TeraApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\TeraApiSdk\Generated\Model\ConstraintViolation
    {
        return $this->constraintViolation;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}