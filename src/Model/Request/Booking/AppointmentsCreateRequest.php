<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentsCreateRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */

namespace RetailCrm\Api\Model\Request\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;
use RetailCrm\Api\Interfaces\RequestInterface;

/**
 * Class AppointmentsCreateRequest
 *
 * @category AppointmentsCreateRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */
class AppointmentsCreateRequest implements RequestInterface
{
    /**
     * @var string
     *
     * @Form\Type("string")
     * @Form\SerializedName("site")
     */
    public $site;

    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\AppointmentInput|array<string, mixed>
     *
     * @Form\Type("RetailCrm\Api\Model\Entity\Booking\AppointmentInput")
     * @Form\SerializedName("appointment")
     * @Form\JsonField()
     */
    public $appointment;
}
