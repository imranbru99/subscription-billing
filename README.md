# Subbill

Subbill is a subscriber, the plan, the next bill date, and the amount.

![List of Subscription Billing records in Subbill](docs/screenshots/list.svg)

![New Subscriptions form in Subbill](docs/screenshots/form.svg)

![Pocket view of Subbill](docs/screenshots/pocket.svg)

Subbill is the Subscription Billing for a person in Edinburgh. The only working list in the admin is **Subscriptions**. Records live in `sub_bills`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Subbill when they need subscriber written down before the day moves on. Subbill is a subscriber, the plan, the next bill date, and the amount. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Subscriptions, and add a row. Each row is one subscription billing entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Subbill screens, not a shared mock. The list shows saved rows. The form shows a new subscriptions entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Subscriber, Plan, Next bill, Amount.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Subscriber | `subscriber` | string | free value |
| Plan | `plan` | string | free value |
| Next bill | `next_on` | date | free value |
| Amount | `amount` | decimal | free value |

- **Subscriber** (`subscriber`) is the string a person fills when they are working in Subbill. On the Subscriptions screen it is not optional decoration. Example: Subscriber 1.
- **Plan** (`plan`) is the string a person fills when they are working in Subbill. On the Subscriptions screen it is not optional decoration. Example: Plan 1.
- **Next bill** (`next_on`) is the date a person fills when they are working in Subbill. On the Subscriptions screen it is not optional decoration. Example: 2026-12-02.
- **Amount** (`amount`) is the decimal a person fills when they are working in Subbill. On the Subscriptions screen it is not optional decoration. Example: 18.50.

## Sample entries

| Subscriber | Plan | Next bill | Amount |
| --- | --- | --- | --- |
| Subscriber 1 | Plan 1 | 2026-12-02 | 18.50 |
| Subscriber 2 | Plan 2 | 2026-12-03 | 36.50 |
| Subscriber 3 | Plan 3 | 2026-12-04 | 54.50 |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many subscriptions rows exist.
3. Open **Subscriptions**.
4. Create a row. Start with **Subscriber**.
5. Fill Plan, Next bill, Amount.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Subbill does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on subscription billing.

## Later

- Export the `sub_bills` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Plan** falls due.
- Let two people share one Subbill login without overwriting each other's last edit.
- Add a quiet weekly email that lists open subscriptions rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

