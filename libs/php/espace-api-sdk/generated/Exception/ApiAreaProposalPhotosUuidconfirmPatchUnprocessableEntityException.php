<?php

namespace Lychen\EspaceApiSdk\Generated\Exception;

class ApiAreaProposalPhotosUuidconfirmPatchUnprocessableEntityException extends UnprocessableEntityException
{
    public function __construct(
        /**
         * @var \Lychen\EspaceApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\EspaceApiSdk\Generated\Model\ConstraintViolation
         */
        private readonly \Lychen\EspaceApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\EspaceApiSdk\Generated\Model\ConstraintViolation $constraintViolation,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('An error occurred');
    }
    public function getConstraintViolation(): \Lychen\EspaceApiSdk\Generated\Model\ConstraintViolationJsonld|\Lychen\EspaceApiSdk\Generated\Model\ConstraintViolation
    {
        return $this->constraintViolation;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}