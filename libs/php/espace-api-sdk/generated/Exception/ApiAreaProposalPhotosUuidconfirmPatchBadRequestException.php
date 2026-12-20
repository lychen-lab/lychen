<?php

namespace Lychen\EspaceApiSdk\Generated\Exception;

class ApiAreaProposalPhotosUuidconfirmPatchBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld|\Lychen\EspaceApiSdk\Generated\Model\Error
         */
        private readonly \Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld|\Lychen\EspaceApiSdk\Generated\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Invalid input');
    }
    public function getError(): \Lychen\EspaceApiSdk\Generated\Model\ErrorJsonld|\Lychen\EspaceApiSdk\Generated\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}