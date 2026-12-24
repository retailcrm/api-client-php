<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentHistory
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class AppointmentHistory
 *
 * @category AppointmentHistory
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class AppointmentHistory
{
    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("id")
     */
    public $id;

    /**
     * @var \DateTime
     *
     * @JMS\Type("DateTime<'Y-m-d H:i:s'>")
     * @JMS\SerializedName("createdAt")
     */
    public $createdAt;

    /**
     * @var bool
     *
     * @JMS\Type("bool")
     * @JMS\SerializedName("created")
     */
    public $created;

    /**
     * @var bool
     *
     * @JMS\Type("bool")
     * @JMS\SerializedName("deleted")
     */
    public $deleted;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("source")
     */
    public $source;

    /**
     * @var \RetailCrm\Api\Model\Entity\HistoryUser
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\HistoryUser")
     * @JMS\SerializedName("user")
     */
    public $user;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("field")
     */
    public $field;

    /**
     * @var mixed
     *
     * @JMS\Type("mixed")
     * @JMS\SerializedName("oldValue")
     */
    public $oldValue;

    /**
     * @var mixed
     *
     * @JMS\Type("mixed")
     * @JMS\SerializedName("newValue")
     */
    public $newValue;

    /**
     * @var \RetailCrm\Api\Model\Entity\HistoryApiKey
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\HistoryApiKey")
     * @JMS\SerializedName("apiKey")
     */
    public $apiKey;

    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\AppointmentReference
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\Booking\AppointmentReference")
     * @JMS\SerializedName("appointment")
     */
    public $appointment;

    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\AppointmentService
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\Booking\AppointmentService")
     * @JMS\SerializedName("service")
     */
    public $service;
}
