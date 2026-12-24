<?php

/**
 * PHP version 7.3
 *
 * @category AvailableTimesResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\SuccessResponse;

/**
 * Class AvailableTimesResponse
 *
 * @category AvailableTimesResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class AvailableTimesResponse extends SuccessResponse
{
    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\AvailableTime[]
     *
     * @JMS\Type("array<RetailCrm\Api\Model\Entity\Booking\AvailableTime>")
     * @JMS\SerializedName("times")
     */
    public $times;
}
