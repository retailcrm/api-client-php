<?php

/**
 * PHP version 7.3
 *
 * @category CursorRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */

namespace RetailCrm\Api\Model\Request\Booking;

use RetailCrm\Api\Component\FormData\Mapping as Form;
use RetailCrm\Api\Interfaces\RequestInterface;

/**
 * Class CursorRequest
 *
 * @category CursorRequest
 * @package  RetailCrm\Api\Model\Request\Booking
 */
abstract class CursorRequest implements RequestInterface
{
    /**
     * @var int
     *
     * @Form\Type("int")
     * @Form\SerializedName("limit")
     */
    public $limit;

    /**
     * @var string
     *
     * @Form\Type("string")
     * @Form\SerializedName("cursor")
     */
    public $cursor;
}
