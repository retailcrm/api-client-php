<?php

/**
 * PHP version 7.3
 *
 * @category SpecialistsRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */

namespace RetailCrm\Api\Model\Request\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;

/**
 * Class SpecialistsRequest
 *
 * @category SpecialistsRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */
class SpecialistsRequest extends CursorRequest
{
    /**
     * @var \RetailCrm\Api\Model\Filter\Booking\SpecialistFilter
     *
     * @Form\Type("RetailCrm\Api\Model\Filter\Booking\SpecialistFilter")
     * @Form\SerializedName("filter")
     */
    public $filter;
}
