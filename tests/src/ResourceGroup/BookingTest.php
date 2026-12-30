<?php

/**
 * PHP version 7.3
 *
 * @category BookingTest
 * @package  RetailCrm\Tests\ResourceGroup
 */

namespace RetailCrm\Tests\ResourceGroup;

use RetailCrm\Api\Interfaces\ApiExceptionInterface;
use RetailCrm\Api\Model\Entity\Booking\AppointmentInput;
use RetailCrm\Api\Model\Entity\Booking\AppointmentServiceInput;
use RetailCrm\Api\Model\Entity\Booking\CustomerInput;
use RetailCrm\Api\Model\Entity\Booking\OrderInput;
use RetailCrm\Api\Model\Filter\Booking\AppointmentFilter;
use RetailCrm\Api\Model\Filter\Booking\AppointmentHistoryFilter;
use RetailCrm\Api\Model\Filter\Booking\AvailableDatesFilter;
use RetailCrm\Api\Model\Filter\Booking\AvailableTimesFilter;
use RetailCrm\Api\Model\Filter\Booking\ServiceFilter;
use RetailCrm\Api\Model\Filter\Booking\SpecialistFilter;
use RetailCrm\Api\Model\Request\Booking\AppointmentsCreateRequest;
use RetailCrm\Api\Model\Request\Booking\AppointmentsEditRequest;
use RetailCrm\Api\Model\Request\Booking\AppointmentsHistoryRequest;
use RetailCrm\Api\Model\Request\Booking\AppointmentsRequest;
use RetailCrm\Api\Model\Request\Booking\AvailableDatesRequest;
use RetailCrm\Api\Model\Request\Booking\AvailableTimesRequest;
use RetailCrm\Api\Model\Request\Booking\ServicesRequest;
use RetailCrm\Api\Model\Request\Booking\SpecialistsRequest;
use RetailCrm\Api\Model\Request\BySiteRequest;
use RetailCrm\TestUtils\Factory\TestClientFactory;
use RetailCrm\TestUtils\TestCase\AbstractApiResourceGroupTestCase;

/**
 * Tests the booking REST contract.
 *
 * @category BookingTest
 * @package  RetailCrm\Tests\ResourceGroup
 */
class BookingTest extends AbstractApiResourceGroupTestCase
{
    public function testSettings(): void
    {
        $json = '{"success":true,"settings":{"gridStep":15,"gaplessSlots":false}}';
        $mock = self::createApiMockBuilder('booking/settings');
        $mock->matchMethod('GET')->reply(200)->withBody($json);
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertModelEqualsToResponse($json, $client->booking->settings());
    }

    public function testStatuses(): void
    {
        $json = '{"success":true,"statuses":[{"id":7,"code":"no-show","name":"No-show",'
            . '"active":true,"ordering":20,"group":"cancel"}]}';
        $mock = self::createApiMockBuilder('booking/statuses');
        $mock->matchMethod('GET')->reply(200)->withBody($json);
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertModelEqualsToResponse($json, $client->booking->statuses());
    }

    public function testStatusGroups(): void
    {
        $json = '{"success":true,"statusGroups":[{"id":3,"code":"cancel","name":"Cancelled",'
            . '"active":true,"ordering":10,"color":"red","statuses":["no-show","cancelled"]}]}';
        $mock = self::createApiMockBuilder('booking/status-groups');
        $mock->matchMethod('GET')->reply(200)->withBody($json);
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertModelEqualsToResponse($json, $client->booking->statusGroups());
    }

    public function testSpecialists(): void
    {
        $request = new SpecialistsRequest();
        $request->limit = 20;
        $request->cursor = 'page+/=';
        $request->filter = new SpecialistFilter();
        $request->filter->ids = [3, 5];
        $request->filter->active = false;
        $request->filter->sites = ['shop'];
        $request->filter->specialization = 'Stylist';
        $request->filter->offerIds = [20];
        $json = '{"success":true,"pagination":{"nextCursor":"next+/="},"specialists":[{"id":3,"active":false,'
            . '"firstName":"Sam","lastName":"Lee","patronymic":"M","phone":{"number":"+10000000000"},'
            . '"email":"sam@example.com","description":"Haircuts","specialization":"Stylist","site":"shop",'
            . '"currency":"USD","userId":4,"createdAt":"2026-04-01 09:00:00","photoUrl":"https://example.com/3",'
            . '"services":[{"offerId":20,"duration":30,"price":29.5}]}]}';
        $mock = self::createApiMockBuilder('booking/specialists');
        $mock->matchMethod('GET')->matchQuery([
            'limit' => '20', 'cursor' => 'page+/=', 'filter' => [
                'ids' => ['3', '5'], 'active' => '0', 'sites' => ['shop'],
                'specialization' => 'Stylist', 'offerIds' => ['20'],
            ],
        ])->reply(200)->withBody($json);
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertModelEqualsToResponse($json, $client->booking->specialists($request));
    }

    public function testSpecialistsGet(): void
    {
        $json = '{"success":true,"specialist":{"id":3,"active":true,"firstName":"Sam","services":[]}}';
        $mock = self::createApiMockBuilder('booking/specialists/3');
        $mock->matchMethod('GET')->reply(200)->withBody($json);
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertModelEqualsToResponse($json, $client->booking->specialistsGet(3));
    }

    public function testServices(): void
    {
        $request = new ServicesRequest();
        $request->filter = new ServiceFilter();
        $request->filter->sites = ['shop'];
        $request->filter->specialistIds = [3];
        $json = '{"success":true,"pagination":{"nextCursor":""},"services":['
            . '{"offerId":20,"name":"Haircut","duration":30,"price":19.5,"currency":"USD"}]}';
        $mock = self::createApiMockBuilder('booking/services');
        $mock->matchMethod('GET')->matchQuery([
            'filter' => ['specialistIds' => ['3'], 'sites' => ['shop']],
        ])->reply(200)->withBody($json);
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertModelEqualsToResponse($json, $client->booking->services($request));
    }

    public function testAvailableDates(): void
    {
        $request = new AvailableDatesRequest();
        $request->filter = new AvailableDatesFilter();
        $request->filter->dateFrom = '2026-05-01';
        $request->filter->dateTo = '2026-05-07';
        $request->filter->specialistIds = [3];
        $request->filter->offerIds = [20, 21];
        $request->filter->exceptAppointmentId = 42;
        $json = '{"success":true,"dates":["2026-05-02","2026-05-03"]}';
        $mock = self::createApiMockBuilder('booking/available-dates');
        $mock->matchMethod('GET')->matchQuery(['filter' => [
            'dateFrom' => '2026-05-01', 'dateTo' => '2026-05-07', 'specialistIds' => ['3'],
            'offerIds' => ['20', '21'], 'exceptAppointmentId' => '42',
        ]])->reply(200)->withBody($json);
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertModelEqualsToResponse($json, $client->booking->availableDates($request));
    }

    public function testAvailableTimes(): void
    {
        $request = new AvailableTimesRequest();
        $request->filter = new AvailableTimesFilter();
        $request->filter->date = '2026-05-02';
        $request->filter->sites = ['shop'];
        $request->filter->specialization = 'Stylist';
        $request->filter->duration = 30;
        $json = '{"success":true,"times":[{"startAt":"2026-05-02 10:00:00",'
            . '"endAt":"2026-05-02 10:30:00","specialistId":3}]}';
        $mock = self::createApiMockBuilder('booking/available-times');
        $mock->matchMethod('GET')->matchQuery(['filter' => [
            'date' => '2026-05-02', 'specialization' => 'Stylist', 'sites' => ['shop'], 'duration' => '30',
        ]])->reply(200)->withBody($json);
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertModelEqualsToResponse($json, $client->booking->availableTimes($request));
    }

    public function testAppointments(): void
    {
        $request = new AppointmentsRequest();
        $request->limit = 50;
        $request->cursor = 'next+/=';
        $request->filter = new AppointmentFilter();
        $request->filter->ids = [42, 43];
        $request->filter->specialistIds = [3];
        $request->filter->statuses = ['confirmed'];
        $request->filter->orderNumbers = ['001'];
        $request->filter->startAtFrom = new \DateTime('2026-05-02 00:00:00');
        $request->filter->startAtTo = new \DateTime('2026-05-02 23:59:59');
        $json = '{"success":true,"pagination":{"nextCursor":""},"appointments":[{"id":42,"externalId":"slot-1",'
            . '"customer":{"id":5,"externalId":"client-5","site":"shop","type":"customer"},"specialistId":3,'
            . '"site":"shop","currency":"USD","status":"confirmed","startAt":"2026-05-02 10:00:00",'
            . '"endAt":"2026-05-02 10:30:00","duration":30,"comment":"First visit","totalSum":19.5,'
            . '"services":[{"id":7,"offerId":20,"name":"Haircut","price":19.5,"duration":30},'
            . '{"id":8,"name":"Styling","price":0,"duration":15}],"createdAt":"2026-05-01 10:00:00",'
            . '"order":{"id":9,"number":"001","externalId":"order-9","site":"shop"}}]}';
        $mock = self::createApiMockBuilder('booking/appointments');
        $mock->matchMethod('GET')->matchQuery([
            'limit' => '50', 'cursor' => 'next+/=', 'filter' => [
                'ids' => ['42', '43'], 'specialistIds' => ['3'], 'statuses' => ['confirmed'],
                'orderNumbers' => ['001'], 'startAtFrom' => '2026-05-02 00:00:00', 'startAtTo' => '2026-05-02 23:59:59',
            ],
        ])->reply(200)->withBody($json);
        $client = TestClientFactory::createClient($mock->getClient());
        $response = $client->booking->appointments($request);

        self::assertSame('', $response->pagination->nextCursor);
        self::assertInstanceOf(\DateTime::class, $response->appointments[0]->startAt);
        self::assertModelEqualsToResponse($json, $response);
    }

    public function testAppointmentsGetById(): void
    {
        $mock = self::createApiMockBuilder('booking/appointments/42');
        $mock->matchMethod('GET')->matchQuery(['by' => 'id'])->reply(200)
            ->withBody('{"success":true,"appointment":{"id":42,"customer":null,"order":null}}');
        $client = TestClientFactory::createClient($mock->getClient());
        $item = $client->booking->appointmentsGet(42, new BySiteRequest('id'))->appointment;

        self::assertSame(42, $item->id);
        self::assertNull($item->customer);
        self::assertNull($item->order);
    }

    public function testAppointmentsGetByExternalId(): void
    {
        $mock = self::createApiMockBuilder('booking/appointments/slot%3A1');
        $mock->matchMethod('GET')->matchQuery(['site' => 'shop'])->reply(200)
            ->withBody('{"success":true,"appointment":{"id":42,"externalId":"slot:1"}}');
        $client = TestClientFactory::createClient($mock->getClient());
        $response = $client->booking->appointmentsGet('slot:1', new BySiteRequest('', 'shop'));

        self::assertSame('slot:1', $response->appointment->externalId);
    }

    public function testAppointmentsHistory(): void
    {
        $request = new AppointmentsHistoryRequest();
        $request->limit = 100;
        $request->page = 1;
        $request->filter = new AppointmentHistoryFilter();
        $request->filter->sinceId = 50;
        $request->filter->appointmentId = 42;
        $json = '{"success":true,"generatedAt":"2026-05-01 15:00:00",'
            . '"pagination":{"currentPage":1,"limit":100,"totalPageCount":1,"totalCount":2},"history":['
            . '{"id":51,"createdAt":"2026-05-01 12:00:00","source":"api","apiKey":{"id":1,"current":true},'
            . '"appointment":{"id":42,"externalId":"slot-1"},"field":"service","newValue":{"offerId":20},'
            . '"service":{"id":7,"offerId":20,"name":"Haircut","price":19.5,"duration":30}},'
            . '{"id":52,"appointment":{"id":42},"field":"status","oldValue":{"code":"new"},'
            . '"deleted":true,"user":{"id":8}}]}';
        $mock = self::createApiMockBuilder('booking/appointments/history');
        $mock->matchMethod('GET')->matchQuery([
            'limit' => '100', 'page' => '1', 'filter' => ['appointmentId' => '42', 'sinceId' => '50'],
        ])->reply(200)->withBody($json);
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertModelEqualsToResponse($json, $client->booking->appointmentsHistory($request));
    }

    public function testAppointmentsCreate(): void
    {
        $request = new AppointmentsCreateRequest();
        $request->site = 'shop';
        $request->appointment = new AppointmentInput();
        $request->appointment->customer = new CustomerInput();
        $request->appointment->customer->externalId = 'client-5';
        $request->appointment->order = new OrderInput();
        $request->appointment->order->number = '001';
        $request->appointment->specialistId = 3;
        $request->appointment->startAt = new \DateTime('2026-05-02 10:00:00');
        $service = new AppointmentServiceInput();
        $service->offerId = 20;
        $service->price = 0.0;
        $request->appointment->services = [$service];
        $mock = self::createApiMockBuilder('booking/appointments/create');
        $mock->matchMethod('POST')->matchExactFormData([
            'site' => 'shop',
            'appointment' => json_encode([
                'customer' => ['externalId' => 'client-5'], 'order' => ['number' => '001'], 'specialistId' => 3,
                'startAt' => '2026-05-02 10:00:00', 'services' => [['offerId' => 20, 'price' => 0]],
            ], JSON_THROW_ON_ERROR),
        ])->reply(201)->withBody('{"success":true,"id":42}');
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertSame(42, $client->booking->appointmentsCreate($request)->id);
    }

    public function testAppointmentsEditClearsComment(): void
    {
        $request = new AppointmentsEditRequest();
        $request->by = 'id';
        $request->appointment = ['comment' => null];
        $mock = self::createApiMockBuilder('booking/appointments/42/edit');
        $mock->matchMethod('POST')->matchQuery(['by' => 'id'])
            ->matchExactFormData(['appointment' => '{"comment":null}'])->reply(200)
            ->withBody('{"success":true,"id":42}');
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertSame(42, $client->booking->appointmentsEdit(42, $request)->id);
    }

    public function testAppointmentsEditByExternalId(): void
    {
        $request = new AppointmentsEditRequest();
        $request->site = 'shop';
        $request->appointment = new AppointmentInput();
        $request->appointment->status = 'confirmed';
        $mock = self::createApiMockBuilder('booking/appointments/slot-1/edit');
        $mock->matchMethod('POST')->matchExactFormData([
            'site' => 'shop', 'appointment' => '{"status":"confirmed"}',
        ])->reply(200)->withBody('{"success":true,"id":42}');
        $client = TestClientFactory::createClient($mock->getClient());

        self::assertSame(42, $client->booking->appointmentsEdit('slot-1', $request)->id);
    }

    public function testAppointmentsDelete(): void
    {
        $mock = self::createApiMockBuilder('booking/appointments/slot-1/delete');
        $mock->matchMethod('POST')->matchQuery(['by' => 'externalId', 'site' => 'shop'])
            ->reply(200)->withBody('{"success":true}');
        $client = TestClientFactory::createClient($mock->getClient());
        $request = new BySiteRequest('externalId', 'shop');

        self::assertTrue($client->booking->appointmentsDelete('slot-1', $request)->success);
    }

    public function testAppointmentNotFound(): void
    {
        $mock = self::createApiMockBuilder('booking/appointments/missing');
        $mock->matchMethod('GET')->reply(404)->withBody('{"success":false,"errorMsg":"Appointment not found"}');
        $client = TestClientFactory::createClient($mock->getClient());

        $this->expectException(ApiExceptionInterface::class);
        $client->booking->appointmentsGet('missing');
    }
}
