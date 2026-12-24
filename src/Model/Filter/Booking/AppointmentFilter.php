<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */

namespace RetailCrm\Api\Model\Filter\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;

/**
 * Class AppointmentFilter
 *
 * @category AppointmentFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */
class AppointmentFilter
{
    /**
     * @var int[]
     *
     * @Form\Type("array<int>")
     * @Form\SerializedName("ids")
     */
    public $ids;

    /**
     * @var string[]
     *
     * @Form\Type("array<string>")
     * @Form\SerializedName("externalIds")
     */
    public $externalIds;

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
     * @var string[]
     *
     * @Form\Type("array<string>")
     * @Form\SerializedName("statuses")
     */
    public $statuses;

    /**
     * @var int[]
     *
     * @Form\Type("array<int>")
     * @Form\SerializedName("customerIds")
     */
    public $customerIds;

    /**
     * @var string[]
     *
     * @Form\Type("array<string>")
     * @Form\SerializedName("customerExternalIds")
     */
    public $customerExternalIds;

    /**
     * @var int[]
     *
     * @Form\Type("array<int>")
     * @Form\SerializedName("orderIds")
     */
    public $orderIds;

    /**
     * @var string[]
     *
     * @Form\Type("array<string>")
     * @Form\SerializedName("orderExternalIds")
     */
    public $orderExternalIds;

    /**
     * @var string[]
     *
     * @Form\Type("array<string>")
     * @Form\SerializedName("orderNumbers")
     */
    public $orderNumbers;

    /**
     * @var \DateTime
     *
     * @Form\Type("DateTime<'Y-m-d H:i:s'>")
     * @Form\SerializedName("startAtFrom")
     */
    public $startAtFrom;

    /**
     * @var \DateTime
     *
     * @Form\Type("DateTime<'Y-m-d H:i:s'>")
     * @Form\SerializedName("startAtTo")
     */
    public $startAtTo;
}
