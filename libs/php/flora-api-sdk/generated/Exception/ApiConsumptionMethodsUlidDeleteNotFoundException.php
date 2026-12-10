<?php

namespace Lychen\FloraApiSdk\Generated\Exception;

class ApiConsumptionMethodsUlidDeleteNotFoundException extends NotFoundException
{
    public function __construct(
        /**
         * @var \Lychen\FloraApiSdk\Generated\Model\ErrorJsonld|\Lychen\FloraApiSdk\Generated\Model\Error
         */
        private readonly \Lychen\FloraApiSdk\Generated\Model\ErrorJsonld|\Lychen\FloraApiSdk\Generated\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Not found');
    }
    public function getError(): \Lychen\FloraApiSdk\Generated\Model\ErrorJsonld|\Lychen\FloraApiSdk\Generated\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}