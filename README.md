# Planroom

Planroom writes the outcome, the first week, and the risk before work starts.

![List of Project Planner records in Planroom](docs/screenshots/list.svg)

![New Plans form in Planroom](docs/screenshots/form.svg)

![Pocket view of Planroom](docs/screenshots/pocket.svg)

Planroom is the Project Planner for a person in Valencia. The only working list in the admin is **Plans**. Records live in `project_plans`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Planroom when they need project written down before the day moves on. Planroom writes the outcome, the first week, and the risk before work starts. The city on the home page is Valencia because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Plans, and add a row. Each row is one project planner entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Planroom screens, not a shared mock. The list shows saved rows. The form shows a new plans entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Project, Outcome, First week, Risk.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Project | `project` | string | free value |
| Outcome | `outcome` | string | free value |
| First week | `first_week` | text | free value |
| Risk | `risk` | string | free value |

- **Project** (`project`) is the string a person fills when they are working in Planroom. On the Plans screen it is not optional decoration. Example: Project 1.
- **Outcome** (`outcome`) is the string a person fills when they are working in Planroom. On the Plans screen it is not optional decoration. Example: Outcome 1.
- **First week** (`first_week`) is the text a person fills when they are working in Planroom. On the Plans screen it is not optional decoration. Example: Notes for first week on record 1..
- **Risk** (`risk`) is the string a person fills when they are working in Planroom. On the Plans screen it is not optional decoration. Example: Risk 1.

## Sample entries

| Project | Outcome | First week | Risk |
| --- | --- | --- | --- |
| Project 1 | Outcome 1 | Notes for first week on record 1. | Risk 1 |
| Project 2 | Outcome 2 | Notes for first week on record 2. | Risk 2 |
| Project 3 | Outcome 3 | Notes for first week on record 3. | Risk 3 |

Read the first row as a real entry a person in Valencia would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many plans rows exist.
3. Open **Plans**.
4. Create a row. Start with **Project**.
5. Fill Outcome, First week, Risk.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Planroom does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on project planner.

## Later

- Export the `project_plans` table when a person asks for their own copy.
- Remind Valencia users the day before a dated **Outcome** falls due.
- Let two people share one Planroom login without overwriting each other's last edit.
- Add a quiet weekly email that lists open plans rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

