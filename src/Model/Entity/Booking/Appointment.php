<?php

/**
 * PHP version 7.3
 *
 * @category Appointment
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class Appointment
 *
 * @category Appointment
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class Appointment
{
    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("id")
     */
    public $id;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("externalId")
     */
    public $externalId;

    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\CustomerReference
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\Booking\CustomerReference")
     * @JMS\SerializedName("customer")
     */
    public $customer;

    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("specialistId")
     */
    public $specialistId;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("site")
     */
    public $site;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("currency")
     */
    public $currency;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("status")
     */
    public $status;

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
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("duration")
     */
    public $duration;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("comment")
     */
    public $comment;

    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\AppointmentService[]
     *
     * @JMS\Type("array<RetailCrm\Api\Model\Entity\Booking\AppointmentService>")
     * @JMS\SerializedName("services")
     */
    public $services;

    /**
     * @var float
     *
     * @JMS\Type("float")
     * @JMS\SerializedName("totalSum")
     */
    public $totalSum;

    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\OrderReference
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\Booking\OrderReference")
     * @JMS\SerializedName("order")
     */
    public $order;

    /**
     * @var \DateTime
     *
     * @JMS\Type("DateTime<'Y-m-d H:i:s'>")
     * @JMS\SerializedName("createdAt")
     */
    public $createdAt;
}
