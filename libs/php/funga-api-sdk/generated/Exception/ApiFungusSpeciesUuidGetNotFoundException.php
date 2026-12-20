<?php

namespace Lychen\FungaApiSdk\Generated\Exception;

class ApiFungusSpeciesUuidGetNotFoundException extends NotFoundException
{
    public function __construct(
        /**
         * @var \Lychen\FungaApiSdk\Generated\Model\ErrorJsonld|\Lychen\FungaApiSdk\Generated\Model\Error
         */
        private readonly \Lychen\FungaApiSdk\Generated\Model\ErrorJsonld|\Lychen\FungaApiSdk\Generated\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Not found');
    }
    public function getError(): \Lychen\FungaApiSdk\Generated\Model\ErrorJsonld|\Lychen\FungaApiSdk\Generated\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}