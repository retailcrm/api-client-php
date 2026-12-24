<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentsRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */

namespace RetailCrm\Api\Model\Request\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;

/**
 * Class AppointmentsRequest
 *
 * @category AppointmentsRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */
class AppointmentsRequest extends CursorRequest
{
    /**
     * @var \RetailCrm\Api\Model\Filter\Booking\AppointmentFilter
     *
     * @Form\Type("RetailCrm\Api\Model\Filter\Booking\AppointmentFilter")
     * @Form\SerializedName("filter")
     */
    public $filter;
}
