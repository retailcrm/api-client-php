<?php

/**
 * PHP version 7.3
 *
 * @category SpecialistFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */

namespace RetailCrm\Api\Model\Filter\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;

/**
 * Class SpecialistFilter
 *
 * @category SpecialistFilter
 * @package  RetailCrm\Api\Model\Filter\Booking
 */
class SpecialistFilter
{
    /**
     * @var int[]
     *
     * @Form\Type("array<int>")
     * @Form\SerializedName("ids")
     */
    public $ids;

    /**
     * @var bool
     *
     * @Form\Type("bool")
     * @Form\SerializedName("active")
     */
    public $active;

    /**
     * @var string[]
     *
     * @Form\Type("array<string>")
     * @Form\SerializedName("sites")
     */
    public $sites;

    /**
     * @var string
     *
     * @Form\Type("string")
     * @Form\SerializedName("specialization")
     */
    public $specialization;

    /**
     * @var int[]
     *
     * @Form\Type("array<int>")
     * @Form\SerializedName("offerIds")
     */
    public $offerIds;
}
