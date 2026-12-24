<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\SuccessResponse;

/**
 * Class AppointmentResponse
 *
 * @category AppointmentResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class AppointmentResponse extends SuccessResponse
{
    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\Appointment
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\Booking\Appointment")
     * @JMS\SerializedName("appointment")
     */
    public $appointment;
}
