<?php

/**
 * PHP version 7.3
 *
 * @category SpecialistPhone
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class SpecialistPhone
 *
 * @category SpecialistPhone
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class SpecialistPhone
{
    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("number")
     */
    public $number;
}
