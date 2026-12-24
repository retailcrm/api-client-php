<?php

/**
 * PHP version 7.3
 *
 * @category ServicesResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\AbstractCursorPaginatedResponse;

/**
 * Class ServicesResponse
 *
 * @category ServicesResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class ServicesResponse extends AbstractCursorPaginatedResponse
{
    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\Service[]
     *
     * @JMS\Type("array<RetailCrm\Api\Model\Entity\Booking\Service>")
     * @JMS\SerializedName("services")
     */
    public $services;
}
