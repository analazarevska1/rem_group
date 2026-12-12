# Database Schema — REM Invest

All tables live in the shared SQLite database alongside the main REM Group site.

## users (extended)

| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| name | string | |
| email | string unique | |
| password | string | bcrypt |
| role | enum('investor','admin') | default: investor |
| is_visible | boolean | default: true; controls investor directory visibility |
| created_at / updated_at | timestamp | |

## categories

Investment categories (Buy-to-let, Renovation, Equities, etc.)

| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| name_mk | string | Macedonian name |
| name_en | string | English name |
| slug | string unique | |

## projects

| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| category_id | FK → categories | |
| title_mk / title_en | string | |
| description_mk / description_en | text | |
| location | string | |
| status | enum('active','completed') | |
| invested_amount | decimal(15,2) | EUR |
| target_value | decimal(15,2) | EUR |
| target_return_percent | decimal(5,2) | |
| progress_percent | decimal(5,2) | 0–100 |
| is_demo | boolean | labels figures as simulated |

## project_updates

| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| project_id | FK → projects | cascade delete |
| body_mk / body_en | text | |
| published_at | timestamp | |

## category_performance

Historical/simulated annual return figures per category.

| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| category_id | FK → categories | |
| year | smallint | |
| return_percent | decimal(5,2) | |
| figure_type | enum('historical','simulated','target','actual') | |
| unique(category_id, year) | | |

## investment_plans

One plan per investor at most (enforced in controller logic).

| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| user_id | FK → users | cascade delete |
| total_capital | decimal(15,2) | EUR |
| status | enum('draft','confirmed','reviewed') | |
| confirmed_at | timestamp nullable | |
| reviewed_at | timestamp nullable | |
| admin_note | text nullable | set on review |

## plan_allocations

| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| investment_plan_id | FK → investment_plans | cascade delete |
| category_id | FK → categories | |
| percent | decimal(5,2) | must sum to 100 per plan |
| unique(investment_plan_id, category_id) | | |

## audit_logs

Immutable event log — never updated, only inserted.

| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| user_id | FK → users nullable | who performed the action |
| action | string | e.g. `review_plan`, `toggle_visible` |
| subject_type | string | e.g. `InvestmentPlan` |
| subject_id | bigint | |
| changes | json nullable | before/after snapshot |
| created_at | timestamp | |
