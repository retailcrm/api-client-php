<?php

/**
 * PHP version 7.3
 *
 * @category StatusesResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\SuccessResponse;

/**
 * Class StatusesResponse
 *
 * @category StatusesResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class StatusesResponse extends SuccessResponse
{
    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\AppointmentStatus[]
     *
     * @JMS\Type("array<RetailCrm\Api\Model\Entity\Booking\AppointmentStatus>")
     * @JMS\SerializedName("statuses")
     */
    public $statuses;
}
