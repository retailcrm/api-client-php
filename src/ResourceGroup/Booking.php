<?php

/**
 * PHP version 7.3
 *
 * @category Booking
 * @package  RetailCrm\Api\ResourceGroup
 */

namespace RetailCrm\Api\ResourceGroup;

use RetailCrm\Api\Enum\RequestMethod;
use RetailCrm\Api\Model\Request\Booking\AppointmentsCreateRequest;
use RetailCrm\Api\Model\Request\Booking\AppointmentsEditRequest;
use RetailCrm\Api\Model\Request\Booking\AppointmentsHistoryRequest;
use RetailCrm\Api\Model\Request\Booking\AppointmentsRequest;
use RetailCrm\Api\Model\Request\Booking\AvailableDatesRequest;
use RetailCrm\Api\Model\Request\Booking\AvailableTimesRequest;
use RetailCrm\Api\Model\Request\Booking\ServicesRequest;
use RetailCrm\Api\Model\Request\Booking\SpecialistsRequest;
use RetailCrm\Api\Model\Request\BySiteRequest;
use RetailCrm\Api\Model\Response\Booking\AppointmentHistoryResponse;
use RetailCrm\Api\Model\Response\Booking\AppointmentResponse;
use RetailCrm\Api\Model\Response\Booking\AppointmentsResponse;
use RetailCrm\Api\Model\Response\Booking\AvailableDatesResponse;
use RetailCrm\Api\Model\Response\Booking\AvailableTimesResponse;
use RetailCrm\Api\Model\Response\Booking\BookingSettingsResponse;
use RetailCrm\Api\Model\Response\Booking\ServicesResponse;
use RetailCrm\Api\Model\Response\Booking\SpecialistResponse;
use RetailCrm\Api\Model\Response\Booking\SpecialistsResponse;
use RetailCrm\Api\Model\Response\Booking\StatusGroupsResponse;
use RetailCrm\Api\Model\Response\Booking\StatusesResponse;
use RetailCrm\Api\Model\Response\IdResponse;
use RetailCrm\Api\Model\Response\SuccessResponse;

/**
 * Booking settings, professionals, services, availability and appointments.
 * Requires booking_read for GET and booking_write for POST.
 *
 * @category Booking
 * @package  RetailCrm\Api\ResourceGroup
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class Booking extends AbstractApiResourceGroup
{
    /**
     * Makes GET "/api/v5/booking/settings" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $response = $client->booking->settings();
     * ```
     *
     * @return BookingSettingsResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function settings(): BookingSettingsResponse
    {
        /** @var BookingSettingsResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            'booking/settings',
            null,
            BookingSettingsResponse::class
        );
        return $response;
    }

    /**
     * Makes GET "/api/v5/booking/statuses" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $response = $client->booking->statuses();
     * ```
     *
     * @return StatusesResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function statuses(): StatusesResponse
    {
        /** @var StatusesResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            'booking/statuses',
            null,
            StatusesResponse::class
        );
        return $response;
    }

    /**
     * Makes GET "/api/v5/booking/status-groups" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $response = $client->booking->statusGroups();
     * ```
     *
     * @return StatusGroupsResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function statusGroups(): StatusGroupsResponse
    {
        /** @var StatusGroupsResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            'booking/status-groups',
            null,
            StatusGroupsResponse::class
        );
        return $response;
    }

    /**
     * Makes GET "/api/v5/booking/specialists" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $request = new \RetailCrm\Api\Model\Request\Booking\SpecialistsRequest();
     * $request->filter = new \RetailCrm\Api\Model\Filter\Booking\SpecialistFilter();
     * $request->filter->active = true;
     * $response = $client->booking->specialists($request);
     * ```
     *
     * @param SpecialistsRequest|null $request
     *
     * @return SpecialistsResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function specialists(?SpecialistsRequest $request = null): SpecialistsResponse
    {
        /** @var SpecialistsResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            'booking/specialists',
            $request,
            SpecialistsResponse::class
        );
        return $response;
    }

    /**
     * Makes GET "/api/v5/booking/specialists/{id}" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $response = $client->booking->specialistsGet(15);
     * ```
     *
     * @param int $id
     *
     * @return SpecialistResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function specialistsGet(int $id): SpecialistResponse
    {
        /** @var SpecialistResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            sprintf('booking/specialists/%s', $id),
            null,
            SpecialistResponse::class
        );
        return $response;
    }

    /**
     * Makes GET "/api/v5/booking/services" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $request = new \RetailCrm\Api\Model\Request\Booking\ServicesRequest();
     * $request->filter = new \RetailCrm\Api\Model\Filter\Booking\ServiceFilter();
     * $request->filter->specialistIds = [15];
     * $response = $client->booking->services($request);
     * ```
     *
     * @param ServicesRequest|null $request
     *
     * @return ServicesResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function services(?ServicesRequest $request = null): ServicesResponse
    {
        /** @var ServicesResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            'booking/services',
            $request,
            ServicesResponse::class
        );
        return $response;
    }

    /**
     * Makes GET "/api/v5/booking/available-dates" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $request = new \RetailCrm\Api\Model\Request\Booking\AvailableDatesRequest();
     * $request->filter = new \RetailCrm\Api\Model\Filter\Booking\AvailableDatesFilter();
     * $request->filter->dateFrom = '2027-05-01';
     * $request->filter->dateTo = '2027-05-07';
     * $request->filter->offerIds = [20];
     * $response = $client->booking->availableDates($request);
     * ```
     *
     * @param AvailableDatesRequest $request
     *
     * @return AvailableDatesResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function availableDates(AvailableDatesRequest $request): AvailableDatesResponse
    {
        /** @var AvailableDatesResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            'booking/available-dates',
            $request,
            AvailableDatesResponse::class
        );
        return $response;
    }

    /**
     * Makes GET "/api/v5/booking/available-times" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $request = new \RetailCrm\Api\Model\Request\Booking\AvailableTimesRequest();
     * $request->filter = new \RetailCrm\Api\Model\Filter\Booking\AvailableTimesFilter();
     * $request->filter->date = '2027-05-03';
     * $request->filter->offerIds = [20];
     * $response = $client->booking->availableTimes($request);
     * ```
     *
     * @param AvailableTimesRequest $request
     *
     * @return AvailableTimesResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function availableTimes(AvailableTimesRequest $request): AvailableTimesResponse
    {
        /** @var AvailableTimesResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            'booking/available-times',
            $request,
            AvailableTimesResponse::class
        );
        return $response;
    }

    /**
     * Makes GET "/api/v5/booking/appointments" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $request = new \RetailCrm\Api\Model\Request\Booking\AppointmentsRequest();
     * $request->filter = new \RetailCrm\Api\Model\Filter\Booking\AppointmentFilter();
     * $request->filter->specialistIds = [15];
     * $request->limit = 50;
     * $response = $client->booking->appointments($request);
     * ```
     *
     * @param AppointmentsRequest|null $request
     *
     * @return AppointmentsResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function appointments(?AppointmentsRequest $request = null): AppointmentsResponse
    {
        /** @var AppointmentsResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            'booking/appointments',
            $request,
            AppointmentsResponse::class
        );
        return $response;
    }

    /**
     * Makes GET "/api/v5/booking/appointments/{id}" request.
     *
     * Defaults to externalId. Pass by=id to use the internal appointment ID.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $request = new \RetailCrm\Api\Model\Request\BySiteRequest('id');
     * $response = $client->booking->appointmentsGet(123, $request);
     * ```
     *
     * @param int|string $id
     * @param BySiteRequest|null $request
     *
     * @return AppointmentResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function appointmentsGet($id, ?BySiteRequest $request = null): AppointmentResponse
    {
        /** @var AppointmentResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            sprintf('booking/appointments/%s', rawurlencode((string) $id)),
            $request,
            AppointmentResponse::class
        );
        return $response;
    }

    /**
     * Makes GET "/api/v5/booking/appointments/history" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $request = new \RetailCrm\Api\Model\Request\Booking\AppointmentsHistoryRequest();
     * $request->filter = new \RetailCrm\Api\Model\Filter\Booking\AppointmentHistoryFilter();
     * $request->filter->sinceId = 100;
     * $response = $client->booking->appointmentsHistory($request);
     * ```
     *
     * @param AppointmentsHistoryRequest|null $request
     *
     * @return AppointmentHistoryResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function appointmentsHistory(
        ?AppointmentsHistoryRequest $request = null
    ): AppointmentHistoryResponse {
        /** @var AppointmentHistoryResponse $response */
        $response = $this->sendRequest(
            RequestMethod::GET,
            'booking/appointments/history',
            $request,
            AppointmentHistoryResponse::class
        );
        return $response;
    }

    /**
     * Makes POST "/api/v5/booking/appointments/create" request.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $service = new \RetailCrm\Api\Model\Entity\Booking\AppointmentServiceInput();
     * $service->offerId = 20;
     * $request = new \RetailCrm\Api\Model\Request\Booking\AppointmentsCreateRequest();
     * $request->appointment = new \RetailCrm\Api\Model\Entity\Booking\AppointmentInput();
     * $request->appointment->customer = new \RetailCrm\Api\Model\Entity\Booking\CustomerInput();
     * $request->appointment->customer->id = 5;
     * $request->appointment->specialistId = 15;
     * $request->appointment->startAt = new \DateTime('2027-05-03 10:00:00');
     * $request->appointment->services = [$service];
     * $response = $client->booking->appointmentsCreate($request);
     * ```
     *
     * @param AppointmentsCreateRequest $request
     *
     * @return IdResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function appointmentsCreate(AppointmentsCreateRequest $request): IdResponse
    {
        /** @var IdResponse $response */
        $response = $this->sendRequest(
            RequestMethod::POST,
            'booking/appointments/create',
            $request,
            IdResponse::class
        );
        return $response;
    }

    /**
     * Makes POST "/api/v5/booking/appointments/{id}/edit" request.
     *
     * Defaults to externalId. Pass by=id to use the internal appointment ID.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $request = new \RetailCrm\Api\Model\Request\Booking\AppointmentsEditRequest();
     * $request->by = 'id';
     * $request->appointment = new \RetailCrm\Api\Model\Entity\Booking\AppointmentInput();
     * $request->appointment->comment = 'First visit';
     * $response = $client->booking->appointmentsEdit(123, $request);
     * ```
     *
     * @param int|string $id
     * @param AppointmentsEditRequest $request
     *
     * @return IdResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function appointmentsEdit($id, AppointmentsEditRequest $request): IdResponse
    {
        $route = sprintf('booking/appointments/%s/edit', rawurlencode((string) $id));
        if (null !== $request->by) {
            $route .= '?' . http_build_query(['by' => $request->by]);
        }

        /** @var IdResponse $response */
        $response = $this->sendRequest(
            RequestMethod::POST,
            $route,
            $request,
            IdResponse::class
        );
        return $response;
    }

    /**
     * Makes POST "/api/v5/booking/appointments/{id}/delete" request.
     *
     * Defaults to externalId. Pass by=id to use the internal appointment ID.
     *
     * Example (initialize $client with SimpleClientFactory first):
     * ```php
     * $request = new \RetailCrm\Api\Model\Request\BySiteRequest('id');
     * $response = $client->booking->appointmentsDelete(123, $request);
     * ```
     *
     * @param int|string $id
     * @param BySiteRequest|null $request
     *
     * @return SuccessResponse
     * @throws \RetailCrm\Api\Interfaces\ApiExceptionInterface
     * @throws \RetailCrm\Api\Interfaces\ClientExceptionInterface
     */
    public function appointmentsDelete($id, ?BySiteRequest $request = null): SuccessResponse
    {
        $route = sprintf('booking/appointments/%s/delete', rawurlencode((string) $id));
        if (null !== $request) {
            $query = http_build_query(['by' => $request->by, 'site' => $request->site]);
            if ('' !== $query) {
                $route .= '?' . $query;
            }
        }

        /** @var SuccessResponse $response */
        $response = $this->sendRequest(
            RequestMethod::POST,
            $route,
            null,
            SuccessResponse::class
        );
        return $response;
    }
}
