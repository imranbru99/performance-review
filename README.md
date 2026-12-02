# Reviewnote

Reviewnote is a review period, the person, the rating word, and the one ask.

![List of Performance Review records in Reviewnote](docs/screenshots/list.svg)

![New Reviews form in Reviewnote](docs/screenshots/form.svg)

![Pocket view of Reviewnote](docs/screenshots/pocket.svg)

Reviewnote is the Performance Review for a person in Montreal. The only working list in the admin is **Reviews**. Records live in `review_notes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Reviewnote when they need person written down before the day moves on. Reviewnote is a review period, the person, the rating word, and the one ask. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Reviews, and add a row. Each row is one performance review entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Reviewnote screens, not a shared mock. The list shows saved rows. The form shows a new reviews entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Person, Period, Rating, One ask.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `person` | string | free value |
| Period | `period` | string | free value |
| Rating | `rating` | select | below, solid, strong |
| One ask | `ask` | text | free value |

- **Person** (`person`) is the string a person fills when they are working in Reviewnote. On the Reviews screen it is not optional decoration. Example: Person 1.
- **Period** (`period`) is the string a person fills when they are working in Reviewnote. On the Reviews screen it is not optional decoration. Example: Period 1.
- **Rating** (`rating`) is the select a person fills when they are working in Reviewnote. On the Reviews screen it is not optional decoration. Example: below.
- **One ask** (`ask`) is the text a person fills when they are working in Reviewnote. On the Reviews screen it is not optional decoration. Example: Notes for one ask on record 1..

## A worked week

| Person | Period | Rating | One ask |
| --- | --- | --- | --- |
| Person 1 | Period 1 | below | Notes for one ask on record 1. |
| Person 2 | Period 2 | solid | Notes for one ask on record 2. |
| Person 3 | Period 3 | strong | Notes for one ask on record 3. |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many reviews rows exist.
3. Open **Reviews**.
4. Create a row. Start with **Person**.
5. Fill Period, Rating, One ask.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Reviewnote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on performance review.

## Road ahead

- Export the `review_notes` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **Period** falls due.
- Let two people share one Reviewnote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open reviews rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

