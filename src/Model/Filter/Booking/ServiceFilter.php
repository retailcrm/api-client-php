<?php

/**
 * PHP version 7.3
 *
 * @category ServiceFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */

namespace RetailCrm\Api\Model\Filter\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;

/**
 * Class ServiceFilter
 *
 * @category ServiceFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */
class ServiceFilter
{
    /**
     * @var int[]
     *
     * @Form\Type("array<int>")
     * @Form\SerializedName("specialistIds")
     */
    public $specialistIds;

    /**
     * @var string[]
     *
     * @Form\Type("array<string>")
     * @Form\SerializedName("sites")
     */
    public $sites;
}
