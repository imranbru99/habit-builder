# Cuehabit

Cuehabit designs a habit before you track it: the cue, the tiny action, and the reward.

![List of Habit Builder records in Cuehabit](docs/screenshots/list.svg)

![New Build form in Cuehabit](docs/screenshots/form.svg)

![Pocket view of Cuehabit](docs/screenshots/pocket.svg)

Cuehabit is the Habit Builder for a person in Accra. The only working list in the admin is **Build**. Records live in `new_habits`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Cuehabit when they need habit written down before the day moves on. Cuehabit designs a habit before you track it: the cue, the tiny action, and the reward. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Build, and add a row. Each row is one habit builder entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Cuehabit screens, not a shared mock. The list shows saved rows. The form shows a new build entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Habit, Cue, Tiny action, Reward.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Habit | `habit` | string | free value |
| Cue | `cue` | string | free value |
| Tiny action | `tiny_action` | string | free value |
| Reward | `reward` | string | free value |

- **Habit** (`habit`) is the string a person fills when they are working in Cuehabit. On the Build screen it is not optional decoration. Example: Habit 1.
- **Cue** (`cue`) is the string a person fills when they are working in Cuehabit. On the Build screen it is not optional decoration. Example: Cue 1.
- **Tiny action** (`tiny_action`) is the string a person fills when they are working in Cuehabit. On the Build screen it is not optional decoration. Example: Tiny action 1.
- **Reward** (`reward`) is the string a person fills when they are working in Cuehabit. On the Build screen it is not optional decoration. Example: Reward 1.

## Three saved records

| Habit | Cue | Tiny action | Reward |
| --- | --- | --- | --- |
| Habit 1 | Cue 1 | Tiny action 1 | Reward 1 |
| Habit 2 | Cue 2 | Tiny action 2 | Reward 2 |
| Habit 3 | Cue 3 | Tiny action 3 | Reward 3 |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many build rows exist.
3. Open **Build**.
4. Create a row. Start with **Habit**.
5. Fill Cue, Tiny action, Reward.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Cuehabit does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on habit builder.

## What ships next

- Export the `new_habits` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Cue** falls due.
- Let two people share one Cuehabit login without overwriting each other's last edit.
- Add a quiet weekly email that lists open build rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

