# Mini CRM built with Laravel and Filament

[Русская версия](README.md)

![Sales pipeline: deals on a board by stage](https://raw.githubusercontent.com/Mu7ic/laravel-mini-crm/main/art/pipeline.jpg)

A small CRM for a sales team: companies, contacts, deals on a pipeline board, tasks and a change
history. It runs on Laravel 13 and Filament 5 and shows how roles, access rules, drag-and-drop
stages, website lead capture and manager reports fit together in a real project.

**Demo:** [crm.devfolio.su](https://crm.devfolio.su). Sign in with one click as a sales manager
or as the head of sales. The data is shared and resets every night. The interface is in Russian.

## Features

- **Pipeline board.** Deals sit in stage columns. Drag a card to another column or reorder it
  within one. Dropping a deal into "Lost" asks for a reason. The head of sales can view any
  manager's board.
- **Deals.** Amount, source, expected close date and owner. "Won", "Lost" and "Reopen" actions.
  The close date and lost reason are kept in sync automatically.
- **History.** Every change of stage, amount or owner, every note and every completed task goes
  into the deal's timeline with the author and time.
- **Tasks.** Calls, meetings, emails and to-dos with due dates. Today, upcoming and done tabs,
  plus an overdue counter in the menu.
- **Companies and contacts.** Russian tax IDs (INN) are checked by checksum. Contacts belong to
  companies.
- **Dashboard.** Open pipeline value, a forecast weighted by stage probability, revenue won this
  month, the 90-day win rate, a monthly chart, lost reasons and today's tasks. The head of sales
  also sees team performance.
- **Website leads.** `POST /api/leads` creates a contact, a company, a deal in the first stage, a
  note with the message and a call-back task due within an hour. The lead goes to the manager with
  the fewest open deals.

## Screenshots

![Dashboard: open pipeline, forecast, revenue by month and lost reasons](https://raw.githubusercontent.com/Mu7ic/laravel-mini-crm/main/art/dashboard.jpg)

![A deal with its change history](https://raw.githubusercontent.com/Mu7ic/laravel-mini-crm/main/art/deal.jpg)

## Roles

| | Manager | Head of sales |
|---|---|---|
| Deals | own only | all, can reassign |
| Tasks | own only | all |
| Companies and contacts | sees all, edits own | all |
| Deleting deals, companies and contacts | — | yes |
| Pipeline stages and team | — | manages |

Access is enforced in policies, not just by hiding buttons, so a manager cannot open someone
else's deal even with a direct link.

## Installation

You need PHP 8.3 or newer, Composer and Node.js.

```bash
git clone https://github.com/Mu7ic/laravel-mini-crm.git
cd laravel-mini-crm
composer setup
php artisan db:seed
php artisan serve
```

SQLite is the default; set another database in `.env` if you prefer. After `db:seed` you can sign
in as the head of sales `head@example.com` or the manager `manager@example.com`, both with the
password `password`.

### With Docker

```bash
cp .env.example .env    # set APP_KEY, APP_URL and optionally CRM_DEMO=true
docker compose up -d --build
```

The CRM opens at http://localhost:8080 (change the port with `CRM_HTTP_PORT`). The SQLite
database lives in the `storage` volume. The first start creates the tables, plus demo data in demo
mode. A separate container runs the scheduler.

## Website leads

Set a token in `.env`:

```dotenv
CRM_LEAD_TOKEN=a-long-random-string
```

While the token is empty the endpoint returns 404. Example request:

```bash
curl -X POST https://crm.example.com/api/leads \
  -H "Authorization: Bearer $CRM_LEAD_TOKEN" \
  -H "Accept: application/json" \
  -d name="Anna Morozova" \
  -d email=anna@example.com \
  -d company="North LLC" \
  -d message="We need a dealer portal" \
  -d page=https://example.com/services
```

A name plus an email or a phone number is required. The response is `201` with
`{"deal_id": 39}`. Each IP can send up to 10 leads per minute. When the same person writes again,
the deal is attached to the existing contact instead of creating a duplicate.

Keep the token on the server that sends the lead, not in the page. Usually the website form posts
to its own backend, which then calls the CRM.

## Demo mode

`CRM_DEMO=true` turns on passwordless sign-in buttons, a banner at the top and a nightly database
reset at 04:00 (run `php artisan schedule:work` or a cron entry). The team cannot be edited in
demo mode. Keep `CRM_DEMO=false` on a real installation.

## Development

```bash
php artisan test
vendor/bin/phpstan analyse
vendor/bin/pint
```

PHPStan runs at the maximum level.

## Author

Built by [Mu7ic](https://devfolio.su), a Laravel developer who builds CRMs, customer portals, admin
panels and integrations for businesses. Need a system that fits your sales process? Get in touch at
[devfolio.su](https://devfolio.su/contact).

## License

MIT, see [LICENSE](LICENSE).
