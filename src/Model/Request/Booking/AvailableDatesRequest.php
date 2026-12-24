<?php

/**
 * PHP version 7.3
 *
 * @category AvailableDatesRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */

namespace RetailCrm\Api\Model\Request\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;
use RetailCrm\Api\Interfaces\RequestInterface;

/**
 * Class AvailableDatesRequest
 *
 * @category AvailableDatesRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */
class AvailableDatesRequest implements RequestInterface
{
    /**
     * @var \RetailCrm\Api\Model\Filter\Booking\AvailableDatesFilter
     *
     * @Form\Type("RetailCrm\Api\Model\Filter\Booking\AvailableDatesFilter")
     * @Form\SerializedName("filter")
     */
    public $filter;
}
