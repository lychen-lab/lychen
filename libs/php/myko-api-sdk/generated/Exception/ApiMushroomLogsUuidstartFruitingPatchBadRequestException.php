<?php

namespace Lychen\MykoApiSdk\Generated\Exception;

class ApiMushroomLogsUuidstartFruitingPatchBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \Lychen\MykoApiSdk\Generated\Model\ErrorJsonld|\Lychen\MykoApiSdk\Generated\Model\Error
         */
        private readonly \Lychen\MykoApiSdk\Generated\Model\ErrorJsonld|\Lychen\MykoApiSdk\Generated\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Invalid input');
    }
    public function getError(): \Lychen\MykoApiSdk\Generated\Model\ErrorJsonld|\Lychen\MykoApiSdk\Generated\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}