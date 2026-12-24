<?php

/**
 * PHP version 7.3
 *
 * @category Service
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class Service
 *
 * @category Service
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class Service
{
    /**
     * @var int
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

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("currency")
     */
    public $currency;
}
