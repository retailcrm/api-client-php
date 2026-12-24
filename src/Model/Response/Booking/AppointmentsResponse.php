<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentsResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\AbstractCursorPaginatedResponse;

/**
 * Class AppointmentsResponse
 *
 * @category AppointmentsResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class AppointmentsResponse extends AbstractCursorPaginatedResponse
{
    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\Appointment[]
     *
     * @JMS\Type("array<RetailCrm\Api\Model\Entity\Booking\Appointment>")
     * @JMS\SerializedName("appointments")
     */
    public $appointments;
}
