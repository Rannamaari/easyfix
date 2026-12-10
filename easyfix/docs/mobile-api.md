# EasyFix mobile app API

Base address: `https://easyfix.mv/api/v1`. Send `Accept: application/json` on every call.
After login, send `Authorization: Bearer <token>` on the calls marked "signed in".

Errors always look like this, so the app reads one format:

```json
{ "message": "Human readable message", "errors": { "field": ["Human readable message"] } }
```

## Login by code (no password)

| Call | Send | Get back |
|---|---|---|
| `POST /auth/code` | `phone` or `email` | `verification_token`, `channel` |
| `POST /auth/verify` | `verification_token`, `code`, optional `device_name` | existing customer: `token`, `user`. New person: `needs_profile: true` |
| `POST /auth/register` | `verification_token`, `name`, `terms: true`, optional `phone` (email sign-ups) | `token`, `user` |
| `GET /me` (signed in) | | `user` |
| `POST /auth/logout` (signed in) | | signs out this device |

The rules are the website's: codes last 10 minutes, 5 wrong tries, the same hourly and daily limits,
and admin accounts cannot log in by code.

## Services

`GET /services` (no login needed): categories in website order, each with `icon` and its `services`.
Also `booking.urgent_surcharge`, the extra charge for an urgent visit.

## Addresses (signed in)

`GET /addresses` and `POST /addresses` (`label`: home, work or other; `custom_label`; `address`).

## Requests (signed in)

| Call | What it does |
|---|---|
| `GET /requests` | My requests, newest first, 20 per page |
| `POST /requests` | Send a request. Same fields as the website form (below) |
| `GET /requests/{id}` | One request with its history, quote and update requests |
| `POST /requests/{id}/update-requests` | "Ask for an update". Optional `message`. 409 if one is already open |
| `POST /requests/{id}/quote/approve` | Accept the quote that is waiting. 409 if there is none |
| `POST /requests/{id}/quote/reject` | Decline the quote. This closes the request, as on the website |

Fields for `POST /requests`: `service_category_id`, optional `service_id`, `description`,
`address_mode` (`saved` with `address_id`, or `new` with `new_address_label` and `new_address`),
optional `preferred_date` + `preferred_time_slot`, `urgent_service`, `photos[]` (up to 5 images).

Each request carries `stage` (1 Received, 2 Confirmed, 3 Technician, 4 Done, 0 cancelled) and
`stage_message`, the sentence to show the customer.
