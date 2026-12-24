<?php

/**
 * PHP version 7.3
 *
 * @category AvailableTimesRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */

namespace RetailCrm\Api\Model\Request\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;
use RetailCrm\Api\Interfaces\RequestInterface;

/**
 * Class AvailableTimesRequest
 *
 * @category AvailableTimesRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */
class AvailableTimesRequest implements RequestInterface
{
    /**
     * @var \RetailCrm\Api\Model\Filter\Booking\AvailableTimesFilter
     *
     * @Form\Type("RetailCrm\Api\Model\Filter\Booking\AvailableTimesFilter")
     * @Form\SerializedName("filter")
     */
    public $filter;
}
