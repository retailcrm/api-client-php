<?php

/**
 * PHP version 7.3
 *
 * @category SpecialistResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\SuccessResponse;

/**
 * Class SpecialistResponse
 *
 * @category SpecialistResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class SpecialistResponse extends SuccessResponse
{
    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\Specialist
     *
     * @JMS\Type("RetailCrm\Api\Model\Entity\Booking\Specialist")
     * @JMS\SerializedName("specialist")
     */
    public $specialist;
}
