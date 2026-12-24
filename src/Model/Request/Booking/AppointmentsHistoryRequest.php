<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentsHistoryRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */

namespace RetailCrm\Api\Model\Request\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;
use RetailCrm\Api\Interfaces\RequestInterface;
use RetailCrm\Api\Model\Request\Traits\HistoryPageLimitTrait;

/**
 * Class AppointmentsHistoryRequest
 *
 * @category AppointmentsHistoryRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */
class AppointmentsHistoryRequest implements RequestInterface
{
    use HistoryPageLimitTrait;

    /**
     * @var \RetailCrm\Api\Model\Filter\Booking\AppointmentHistoryFilter
     *
     * @Form\Type("RetailCrm\Api\Model\Filter\Booking\AppointmentHistoryFilter")
     * @Form\SerializedName("filter")
     */
    public $filter;
}
