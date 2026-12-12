# Access Control — REM Invest

## Roles

| Role | Description |
|------|-------------|
| `investor` | Regular investor; can view their own plan, projects, analytics, profile |
| `admin` | Full access; can manage users, review plans, manage projects, view audit log |

Roles are stored in `users.role` (enum). Set at creation time by an admin.

## Middleware

### `invest.auth` (InvestAuth)

Applied to all portal routes except login/logout.

- If not authenticated → redirect to `invest.login`
- If authenticated but role is neither `investor` nor `admin` → abort 403

### `invest.admin` (AdminOnly)

Applied in addition to `invest.auth` on all `/admin/*` routes.

- If role is not `admin` → abort 403

## Route Groups

```
{locale}/invest/
├── login, logout                   — public
├── home, investments, ...          — invest.auth
│   ├── confirmed                   — invest.auth
│   ├── projects, project/{id}      — invest.auth
│   ├── analytics                   — invest.auth
│   └── profile, password           — invest.auth
└── admin/                          — invest.auth + invest.admin
    ├── (home)                      — admin dashboard
    ├── users, users/{id}           — user management
    ├── plans, plans/{id}, review   — plan review
    ├── projects, projects/{id}     — project management
    └── audit                       — audit log
```

## Data Isolation

Investors can only access their own investment plan. The controller enforces:

```php
$plan = auth()->user()->investmentPlans()->findOrFail($id);
```

Attempting to access another investor's plan returns 404.

## Audit Trail

Every admin action writes to `audit_logs`:

- Plan reviewed (`review_plan`)
- User password reset (`reset_password`)
- User visibility toggled (`toggle_visible`)
- Project status toggled (`toggle_status`)
- Project created (`create_project`)
