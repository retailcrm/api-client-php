<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentHistoryFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */

namespace RetailCrm\Api\Model\Filter\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;

/**
 * Class AppointmentHistoryFilter
 *
 * @category AppointmentHistoryFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */
class AppointmentHistoryFilter
{
    /**
     * @var \DateTime
     *
     * @Form\Type("DateTime<'Y-m-d H:i:s'>")
     * @Form\SerializedName("startDate")
     */
    public $startDate;

    /**
     * @var \DateTime
     *
     * @Form\Type("DateTime<'Y-m-d H:i:s'>")
     * @Form\SerializedName("endDate")
     */
    public $endDate;

    /**
     * @var int
     *
     * @Form\Type("int")
     * @Form\SerializedName("appointmentId")
     */
    public $appointmentId;

    /**
     * @var int
     *
     * @Form\Type("int")
     * @Form\SerializedName("sinceId")
     */
    public $sinceId;
}
