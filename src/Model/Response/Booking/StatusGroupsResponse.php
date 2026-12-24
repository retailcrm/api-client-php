<?php

/**
 * PHP version 7.3
 *
 * @category StatusGroupsResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\SuccessResponse;

/**
 * Class StatusGroupsResponse
 *
 * @category StatusGroupsResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class StatusGroupsResponse extends SuccessResponse
{
    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\AppointmentStatusGroup[]
     *
     * @JMS\Type("array<RetailCrm\Api\Model\Entity\Booking\AppointmentStatusGroup>")
     * @JMS\SerializedName("statusGroups")
     */
    public $statusGroups;
}
