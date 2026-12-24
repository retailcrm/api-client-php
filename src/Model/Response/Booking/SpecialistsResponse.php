<?php

/**
 * PHP version 7.3
 *
 * @category SpecialistsResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\AbstractCursorPaginatedResponse;

/**
 * Class SpecialistsResponse
 *
 * @category SpecialistsResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class SpecialistsResponse extends AbstractCursorPaginatedResponse
{
    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\Specialist[]
     *
     * @JMS\Type("array<RetailCrm\Api\Model\Entity\Booking\Specialist>")
     * @JMS\SerializedName("specialists")
     */
    public $specialists;
}
