<?php

/**
 * PHP version 7.3
 *
 * @category Specialist
 * @package  RetailCrm\Api\Model\Entity\Booking
 */

namespace RetailCrm\Api\Model\Entity\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;

/**
 * Class Specialist
 *
 * @category Specialist
 * @package  RetailCrm\Api\Model\Entity\Booking
 */
class Specialist
{
    /**
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("id")
     */
    public $id;

    /**
     * @var bool
     *
     * @JMS\Type("bool")
     * @JMS\SerializedName("active")
     */
    public $active;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("firstName")
     */
    public $firstName;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("lastName")
     */
    public $lastName;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("patronymic")
     */
    public $patronymic;

    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\SpecialistPhone
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\Booking\SpecialistPhone")
     * @JMS\SerializedName("phone")
     */
    public $phone;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("email")
     */
    public $email;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("description")
     */
    public $description;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("specialization")
     */
    public $specialization;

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
     * @var int
     *
     * @JMS\Type("int")
     * @JMS\SerializedName("userId")
     */
    public $userId;

    /**
     * @var \DateTime
     *
     * @JMS\Type("DateTime<'Y-m-d H:i:s'>")
     * @JMS\SerializedName("createdAt")
     */
    public $createdAt;

    /**
     * @var string
     *
     * @JMS\Type("string")
     * @JMS\SerializedName("photoUrl")
     */
    public $photoUrl;

    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\SpecialistService[]
     *
     * @JMS\Type("array<RetailCrm\Api\Model\Entity\Booking\SpecialistService>")
     * @JMS\SerializedName("services")
     */
    public $services;
}
