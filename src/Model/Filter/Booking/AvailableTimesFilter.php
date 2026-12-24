<?php

/**
 * PHP version 7.3
 *
 * @category AvailableTimesFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */

namespace RetailCrm\Api\Model\Filter\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;

/**
 * Class AvailableTimesFilter
 *
 * @category AvailableTimesFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */
class AvailableTimesFilter extends AvailabilityFilter
{
    /**
     * @var string
     *
     * @Form\Type("string")
     * @Form\SerializedName("date")
     */
    public $date;
}
