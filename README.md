# Sakhikids

Sakhikids holds a sakhi for children, the guru it speaks of, the moral, and the day it was told.

![List in Sakhikids](docs/screenshots/list.svg)

![Form in Sakhikids](docs/screenshots/form.svg)

![Pocket view of Sakhikids](docs/screenshots/pocket.svg)

Sakhikids is a Sikhism desk for **Sikh Kids Stories**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Stories** and **Families**.

## Why it exists now

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Sakhikids, that week is not a banner. You open **Stories** and write **Sakhi** while the date is still true. Sakhikids holds a sakhi for children, the guru it speaks of, the moral, and the day it was told.

## Pictures

The three pictures are this product. The list shows saved stories rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Sakhi | `story_title` | string | written by the steward |
| Guru | `guru_name` | string | written by the steward |
| Moral | `moral_line` | string | written by the steward |
| Age | `age_band` | select | 4to6, 7to9, 10to12 |
| Told | `told_on` | date | written by the steward |
| Told | `told` | bool | written by the steward |
| Script | `script` | text | written by the steward |

**Sakhi.** On the Stories form this is the string a steward fills for Sakhikids. A saved example from the seeder looks like: Sakhi 1.

**Guru.** On the Stories form this is the string a steward fills for Sakhikids. A saved example from the seeder looks like: Guru 1.

**Moral.** On the Stories form this is the string a steward fills for Sakhikids. A saved example from the seeder looks like: Moral 1.

**Age.** On the Stories form this is the select a steward fills for Sakhikids. A saved example from the seeder looks like: 4to6.

**Told.** On the Stories form this is the date a steward fills for Sakhikids. A saved example from the seeder looks like: 2026-12-02.

**Told.** On the Stories form this is the bool a steward fills for Sakhikids. A saved example from the seeder looks like: yes.

**Script.** On the Stories form this is the text a steward fills for Sakhikids. A saved example from the seeder looks like: Notes for script on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Sakhi | Guru | Moral | Age | Told | Told | Script |
| --- | --- | --- | --- | --- | --- | --- |
| Sakhi 1 | Guru 1 | Moral 1 | 4to6 | 2026-12-02 | yes | Notes for script on record 1. |
| Sakhi 2 | Guru 2 | Moral 2 | 7to9 | 2026-12-03 | no | Notes for script on record 2. |
| Sakhi 3 | Guru 3 | Moral 3 | 10to12 | 2026-12-04 | yes | Notes for script on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Stories can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts stories rows and families.
3. Open **Stories**. Edit a seeded row or create one.
4. Fill Sakhi, Guru, Moral, Age, Told, Told, Script.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## What it will not decide

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Sakhikids does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `child_sakhis` when a household asks for its own copy.
- Remind stewards the day before a dated **Guru** falls due.
- Let two people edit the same Sakhikids row without overwriting each other’s last note.
- Keep a weekly digest that lists open stories rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

