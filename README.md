# Dusknote

Dusknote closes the day with what finished, what slipped, and one line for tomorrow.

![List of Evening Review records in Dusknote](docs/screenshots/list.svg)

![New Evening form in Dusknote](docs/screenshots/form.svg)

![Pocket view of Dusknote](docs/screenshots/pocket.svg)

Dusknote is the Evening Review for a person in Nairobi. The only working list in the admin is **Evening**. Records live in `evening_notes`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Dusknote when they need date written down before the day moves on. Dusknote closes the day with what finished, what slipped, and one line for tomorrow. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Evening, and add a row. Each row is one evening review entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Dusknote screens, not a shared mock. The list shows saved rows. The form shows a new evening entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Finished, Slipped, Tomorrow.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Finished | `finished` | text | free value |
| Slipped | `slipped` | text | free value |
| Tomorrow | `tomorrow` | string | free value |
| Closed | `closed` | bool | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Dusknote. On the Evening screen it is not optional decoration. Example: 2026-12-02.
- **Finished** (`finished`) is the text a person fills when they are working in Dusknote. On the Evening screen it is not optional decoration. Example: Notes for finished on record 1..
- **Slipped** (`slipped`) is the text a person fills when they are working in Dusknote. On the Evening screen it is not optional decoration. Example: Notes for slipped on record 1..
- **Tomorrow** (`tomorrow`) is the string a person fills when they are working in Dusknote. On the Evening screen it is not optional decoration. Example: Tomorrow 1.
- **Closed** (`closed`) is the bool a person fills when they are working in Dusknote. On the Evening screen it is not optional decoration. Example: yes.

## Sample entries

| Date | Finished | Slipped | Tomorrow | Closed |
| --- | --- | --- | --- | --- |
| 2026-12-02 | Notes for finished on record 1. | Notes for slipped on record 1. | Tomorrow 1 | yes |
| 2026-12-03 | Notes for finished on record 2. | Notes for slipped on record 2. | Tomorrow 2 | no |
| 2026-12-04 | Notes for finished on record 3. | Notes for slipped on record 3. | Tomorrow 3 | yes |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many evening rows exist.
3. Open **Evening**.
4. Create a row. Start with **Date**.
5. Fill Finished, Slipped, Tomorrow, Closed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Dusknote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on evening review.

## Later

- Export the `evening_notes` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Finished** falls due.
- Let two people share one Dusknote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open evening rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

