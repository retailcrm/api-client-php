<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentService
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class AppointmentService
 *
 * @category AppointmentService
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class AppointmentService
{
    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("id")
     */
    public $id;

    /**
     * @var int|null
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("offerId")
     */
    public $offerId;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("name")
     */
    public $name;

    /**
     * @var float
     *
     * @JMS\Type("float")
     * @JMS\SerializedName("price")
     */
    public $price;

    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("duration")
     */
    public $duration;
}
