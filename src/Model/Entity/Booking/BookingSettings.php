<?php

/**
 * PHP version 7.3
 *
 * @category BookingSettings
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class BookingSettings
 *
 * @category BookingSettings
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class BookingSettings
{
    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("gridStep")
     */
    public $gridStep;

    /**
     * @var bool
     *
     * @JMS\Type("bool")
     * @JMS\SerializedName("gaplessSlots")
     */
    public $gaplessSlots;
}
