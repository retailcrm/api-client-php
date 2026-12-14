<?php

/**
 * PHP version 7.3
 *
 * @category AccountNotFoundHandler
 * @package  RetailCrm\Api\Handler\Response
 */

namespace RetailCrm\Api\Handler\Response;

use RetailCrm\Api\Event\FailureRequestEvent;
use RetailCrm\Api\Model\Response\ErrorResponse;
use RetailCrm\Api\Model\ResponseData;

/**
 * Handles HTML method errors. Missing accounts return JSON handled by ErrorResponseHandler.
 *
 * @category AccountNotFoundHandler
 * @package  RetailCrm\Api\Handler\Response
 */
class AccountNotFoundHandler extends AbstractResponseHandler
{
    /**
     * @inheritDoc
     */
    protected function handleResponse(ResponseData $responseData)
    {
        $response = $responseData->response;
        if (
            405 !== $response->getStatusCode() ||
            false === stripos($response->getHeaderLine('Content-Type'), 'text/html')
        ) {
            return $this->next($responseData);
        }

        $error = new ErrorResponse();
        $error->errorMsg = 'Method Not Allowed';
        $event = new FailureRequestEvent(
            $responseData->baseUrl,
            $responseData->request,
            $response,
            $this->apiExceptionFactory->createException($error, $response->getStatusCode())
        );
        $this->dispatch($event);

        if (!$event->shouldSuppressThrow()) {
            throw $event->getException();
        }

        // A suppressed HTML error cannot go through the JSON response pipeline.
        $payload = ['success' => false, 'errorMsg' => $error->errorMsg];
        if ($responseData->custom) {
            $responseData->responseArray = $payload;
            return;
        }

        /** @var \RetailCrm\Api\Interfaces\ResponseInterface $model */
        $model = $this->serializer->deserialize(
            json_encode($payload, JSON_THROW_ON_ERROR),
            $responseData->type,
            'json'
        );
        $responseData->responseModel = $model;
    }
}
