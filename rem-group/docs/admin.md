# Admin Guide — REM Invest

## Accessing the Admin Panel

Log in with an `admin` role account at `/{locale}/invest/login`.
The sidebar shows an **Администрација / Administration** link only for admins.

## Dashboard

The admin home shows:
- Total investor count
- Number of plans pending review (status = `confirmed`)
- Total projects
- Recent audit log entries

## Reviewing an Investment Plan

1. Go to **Планови / Plans**
2. Filter by status = "Submitted" to see unreviewed plans
3. Click **Детали → / Details →** on a plan
4. Review the investor's capital allocation
5. Add an optional note in **Белешка / Note**
6. Click **Означи како прегледан / Mark as reviewed**

This changes the plan status to `reviewed`, timestamps `reviewed_at`, and writes an audit entry.

## Managing Users

Go to **Корисници / Users** to:

- **Create user** — fill name, email, password, role (Investor or Admin)
- **Reset password** — generates a new random password shown as a flash message; share it securely with the user
- **Toggle visibility** — controls whether the investor appears in any future investor directory

## Managing Projects

Go to **Проекти / Projects** to:

- **Add Project** — fill bilingual title (MK + EN), category, location, status, financial figures, and descriptions
- **Toggle status** — switches a project between `active` and `completed`

## Audit Log

**Дневник на промени / Audit log** records all admin actions with:
- Timestamp
- Admin who performed the action
- Action type (machine-readable code)
- Subject (model type + ID)
- Changes snapshot (expandable JSON)

The log is append-only and cannot be edited.
