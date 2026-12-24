<?php

/**
 * PHP version 7.3
 *
 * @category AvailabilityFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */

namespace RetailCrm\Api\Model\Filter\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;

/**
 * Class AvailabilityFilter
 *
 * @category AvailabilityFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */
abstract class AvailabilityFilter
{
    /**
     * @var int[]
     *
     * @Form\Type("array<int>")
     * @Form\SerializedName("specialistIds")
     */
    public $specialistIds;

    /**
     * @var string
     *
     * @Form\Type("string")
     * @Form\SerializedName("specialization")
     */
    public $specialization;

    /**
     * @var string[]
     *
     * @Form\Type("array<string>")
     * @Form\SerializedName("sites")
     */
    public $sites;

    /**
     * @var int[]
     *
     * @Form\Type("array<int>")
     * @Form\SerializedName("offerIds")
     */
    public $offerIds;

    /**
     * @var int
     *
     * @Form\Type("int")
     * @Form\SerializedName("duration")
     */
    public $duration;

    /**
     * @var int
     *
     * @Form\Type("int")
     * @Form\SerializedName("exceptAppointmentId")
     */
    public $exceptAppointmentId;
}
