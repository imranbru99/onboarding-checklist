# Onboard

Onboard is a step for a new person, the day it is due, and whether it is done.

![List of Onboarding Checklist records in Onboard](docs/screenshots/list.svg)

![New Onboarding form in Onboard](docs/screenshots/form.svg)

![Pocket view of Onboard](docs/screenshots/pocket.svg)

Onboard is the Onboarding Checklist for a person in Helsinki. The only working list in the admin is **Onboarding**. Records live in `onboard_steps`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Onboard when they need person written down before the day moves on. Onboard is a step for a new person, the day it is due, and whether it is done. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Onboarding, and add a row. Each row is one onboarding checklist entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Onboard screens, not a shared mock. The list shows saved rows. The form shows a new onboarding entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Person, Step, Due, Done.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `person` | string | free value |
| Step | `step` | string | free value |
| Due | `due_on` | date | free value |
| Done | `done` | bool | free value |

- **Person** (`person`) is the string a person fills when they are working in Onboard. On the Onboarding screen it is not optional decoration. Example: Person 1.
- **Step** (`step`) is the string a person fills when they are working in Onboard. On the Onboarding screen it is not optional decoration. Example: Step 1.
- **Due** (`due_on`) is the date a person fills when they are working in Onboard. On the Onboarding screen it is not optional decoration. Example: 2026-12-02.
- **Done** (`done`) is the bool a person fills when they are working in Onboard. On the Onboarding screen it is not optional decoration. Example: yes.

## Three saved records

| Person | Step | Due | Done |
| --- | --- | --- | --- |
| Person 1 | Step 1 | 2026-12-02 | yes |
| Person 2 | Step 2 | 2026-12-03 | no |
| Person 3 | Step 3 | 2026-12-04 | yes |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many onboarding rows exist.
3. Open **Onboarding**.
4. Create a row. Start with **Person**.
5. Fill Step, Due, Done.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Onboard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on onboarding checklist.

## What ships next

- Export the `onboard_steps` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Step** falls due.
- Let two people share one Onboard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open onboarding rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

