<?php

/**
 * PHP version 7.3
 *
 * @category BookingSettingsResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\SuccessResponse;

/**
 * Class BookingSettingsResponse
 *
 * @category BookingSettingsResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class BookingSettingsResponse extends SuccessResponse
{
    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\BookingSettings
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\Booking\BookingSettings")
     * @JMS\SerializedName("settings")
     */
    public $settings;
}
