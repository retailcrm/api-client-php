<?php

/**
 * PHP version 7.3
 *
 * @category AvailableDatesResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\SuccessResponse;

/**
 * Class AvailableDatesResponse
 *
 * @category AvailableDatesResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class AvailableDatesResponse extends SuccessResponse
{
    /**
     * @var string[]
     *
     * @JMS\Type("array<string>")
     * @JMS\SerializedName("dates")
     */
    public $dates;
}
