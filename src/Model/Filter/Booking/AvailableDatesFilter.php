<?php

/**
 * PHP version 7.3
 *
 * @category AvailableDatesFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */

namespace RetailCrm\Api\Model\Filter\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;

/**
 * Class AvailableDatesFilter
 *
 * @category AvailableDatesFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */
class AvailableDatesFilter extends AvailabilityFilter
{
    /**
     * @var string
     *
     * @Form\Type("string")
     * @Form\SerializedName("dateFrom")
     */
    public $dateFrom;

    /**
     * @var string
     *
     * @Form\Type("string")
     * @Form\SerializedName("dateTo")
     */
    public $dateTo;
}
