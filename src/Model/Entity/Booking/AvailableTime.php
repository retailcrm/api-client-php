<?php

/**
 * PHP version 7.3
 *
 * @category AvailableTime
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class AvailableTime
 *
 * @category AvailableTime
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class AvailableTime
{
    /**
     * @var \DateTime
     *
     * @JMS\Type("DateTime<'Y-m-d H:i:s'>")
     * @JMS\SerializedName("startAt")
     */
    public $startAt;

    /**
     * @var \DateTime
     *
     * @JMS\Type("DateTime<'Y-m-d H:i:s'>")
     * @JMS\SerializedName("endAt")
     */
    public $endAt;

    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("specialistId")
     */
    public $specialistId;
}
