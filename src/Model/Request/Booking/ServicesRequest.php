<?php

/**
 * PHP version 7.3
 *
 * @category ServicesRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */

namespace RetailCrm\Api\Model\Request\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;

/**
 * Class ServicesRequest
 *
 * @category ServicesRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */
class ServicesRequest extends CursorRequest
{
    /**
     * @var \RetailCrm\Api\Model\Filter\Booking\ServiceFilter
     *
     * @Form\Type("RetailCrm\Api\Model\Filter\Booking\ServiceFilter")
     * @Form\SerializedName("filter")
     */
    public $filter;
}
