<?php

/**
 * PHP version 7.3
 *
 * @category SpecialistService
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class SpecialistService
 *
 * @category SpecialistService
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class SpecialistService
{
    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("offerId")
     */
    public $offerId;

    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("duration")
     */
    public $duration;

    /**
     * @var float
     *
     * @JMS\Type("float")
     * @JMS\SerializedName("price")
     */
    public $price;
}
