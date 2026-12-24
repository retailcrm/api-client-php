<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentsEditRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */

namespace RetailCrm\Api\Model\Request\Booking;

/**
 * Class AppointmentsEditRequest
 *
 * @category AppointmentsEditRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */
class AppointmentsEditRequest extends AppointmentsCreateRequest
{
    /** @var string|null Lookup mode for the path identifier (id or externalId). */
    public $by;
}
