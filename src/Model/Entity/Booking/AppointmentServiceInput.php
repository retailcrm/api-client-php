<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentServiceInput
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class AppointmentServiceInput
 *
 * @category AppointmentServiceInput
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class AppointmentServiceInput
{
    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("offerId")
     */
    public $offerId;

    /**
     * @var float
     *
     * @JMS\Type("float")
     * @JMS\SerializedName("price")
     */
    public $price;
}
