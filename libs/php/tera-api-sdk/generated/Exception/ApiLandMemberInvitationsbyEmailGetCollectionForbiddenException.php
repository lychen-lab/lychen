<?php

namespace Lychen\TeraApiSdk\Generated\Exception;

class ApiLandMemberInvitationsbyEmailGetCollectionForbiddenException extends ForbiddenException
{
    public function __construct(
        /**
         * @var \Lychen\TeraApiSdk\Generated\Model\ErrorJsonld|\Lychen\TeraApiSdk\Generated\Model\Error
         */
        private readonly \Lychen\TeraApiSdk\Generated\Model\ErrorJsonld|\Lychen\TeraApiSdk\Generated\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Forbidden');
    }
    public function getError(): \Lychen\TeraApiSdk\Generated\Model\ErrorJsonld|\Lychen\TeraApiSdk\Generated\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}