# Booking

The `booking` resource group manages appointments through [RetailCRM REST API v5](https://rest-api-docs.retailcrm.ru/v5/#/operation/get_intaro_crm_api_booking_appointments_list_v5).
The API key needs `booking_read` for reads and `booking_write` to create, edit or delete appointments.

## Find a time

Use `specialists()` and `specialistsGet($id)` to find professionals and their service prices and durations.
Match each `offerId` to a service name from `services()`. Use `settings()` for the booking grid
and `statuses()` and `statusGroups()` for appointment statuses and their groups.

Pass the same `offerIds` to `availableDates()` and `availableTimes()` to find a slot for the selected services.
Use dates in the CRM time zone. The date range for `availableDates()` cannot exceed 62 days.

## Create and edit an appointment

Replace the sample IDs and time with a customer, a professional and an available slot in your test account.
Include at least one service. If you omit `endAt`, the CRM calculates it from the service durations.

```php
use RetailCrm\Api\Factory\SimpleClientFactory;
use RetailCrm\Api\Model\Entity\Booking\AppointmentInput;
use RetailCrm\Api\Model\Entity\Booking\AppointmentServiceInput;
use RetailCrm\Api\Model\Entity\Booking\CustomerInput;
use RetailCrm\Api\Model\Request\Booking\AppointmentsCreateRequest;
use RetailCrm\Api\Model\Request\Booking\AppointmentsEditRequest;
use RetailCrm\Api\Model\Request\BySiteRequest;

$client = SimpleClientFactory::createClient('https://example.retailcrm.ru', 'apiKey');

$service = new AppointmentServiceInput();
$service->offerId = 20;

$create = new AppointmentsCreateRequest();
$create->appointment = new AppointmentInput();
$create->appointment->customer = new CustomerInput();
$create->appointment->customer->id = 5;
$create->appointment->specialistId = 3;
$create->appointment->startAt = new \DateTime('2027-05-03 10:00:00');
$create->appointment->services = [$service];
$id = $client->booking->appointmentsCreate($create)->id;

$appointment = $client->booking->appointmentsGet($id, new BySiteRequest('id'))->appointment;
```

Lookups default to `externalId`. For keys with access to multiple sites, specify the site when
using an external ID, e.g. `new BySiteRequest('externalId', 'shop')`. For edits, set `$edit->site`.
Use `by = 'id'` for internal IDs.

If you send `startAt`, `specialistId` or `services` without `endAt`, the CRM recalculates the end time
from the start time and service durations. To keep a custom duration, set `endAt` explicitly.

When you switch professionals, the CRM applies the new professional's prices. To keep custom prices,
send the full `services` list with `offerId` and `price` for each item. This list replaces all services and cannot be empty.

Each appointment service has a `name`. When an offer is deleted from the catalog, its service stays in the appointment
without `offerId` and is kept when you send a new `services` list.

The client omits null properties of `AppointmentInput`. To clear a comment, set `comment` to `''`
or send `null` in an array. In arrays, pass dates as `Y-m-d H:i:s` strings instead of `\DateTime` objects.

```php
$edit = new AppointmentsEditRequest();
$edit->by = 'id';
$edit->appointment = [
    'startAt' => '2027-05-03 11:00:00',
    'endAt' => '2027-05-03 11:45:00',
    'comment' => null,
];
$client->booking->appointmentsEdit($id, $edit);
```

To delete the appointment, call `$client->booking->appointmentsDelete($id, new BySiteRequest('id'))`.

## Pagination and history

`specialists()`, `services()` and `appointments()` accept only `20` (default), `50` or `100` for `limit`.
Reuse the filters and set `$request->cursor` to `$response->pagination->nextCursor` until the cursor is empty.

For `appointmentsHistory()`, use `AppointmentsHistoryRequest` with an `AppointmentHistoryFilter`.
Set `$request->filter->sinceId` to the last successfully processed **history ID** and keep `page` at 1.
Use `AppointmentsRequest` with `AppointmentFilter` to fetch current details by appointment IDs
in `$request->filter->ids`. Handle changes marked `deleted` separately.
