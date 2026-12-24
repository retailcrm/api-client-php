<?php

/**
 * PHP version 7.3
 *
 * @category AppointmentHistoryResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */

namespace RetailCrm\Api\Model\Response\Booking;

use RetailCrm\Api\Component\Serializer\Annotation as JMS;
use RetailCrm\Api\Model\Response\AbstractPaginatedResponse;

/**
 * Class AppointmentHistoryResponse
 *
 * @category AppointmentHistoryResponse
 * @package  RetailCrm\Api\Model\Response\Booking
 */
class AppointmentHistoryResponse extends AbstractPaginatedResponse
{
    /**
     * @var \DateTime
     *
     * @JMS\Type("DateTime<'Y-m-d H:i:s'>")
     * @JMS\SerializedName("generatedAt")
     */
    public $generatedAt;

    /**
     * @var \RetailCrm\Api\Model\Entity\Booking\AppointmentHistory[]
     *
     * @JMS\Type("array<RetailCrm\Api\Model\Entity\Booking\AppointmentHistory>")
     * @JMS\SerializedName("history")
     */
    public $history;
}
