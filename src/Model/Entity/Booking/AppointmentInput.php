<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentInput
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class AppointmentInput
 *
 * @category AppointmentInput
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class AppointmentInput
{
    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\CustomerInput
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\Booking\CustomerInput")
     * @JMS\SerializedName("customer")
     */
    public $customer;

    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\OrderInput
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\Booking\OrderInput")
     * @JMS\SerializedName("order")
     */
    public $order;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("externalId")
     */
    public $externalId;

    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("specialistId")
     */
    public $specialistId;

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
     * @var \RetailCrm\Api\Model\Entity\Booking\AppointmentServiceInput[]
     *
     * @JMS\Type("array<RetailCrm\Api\Model\Entity\Booking\AppointmentServiceInput>")
     * @JMS\SerializedName("services")
     */
    public $services;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("comment")
     */
    public $comment;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("status")
     */
    public $status;
}
