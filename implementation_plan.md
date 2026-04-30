# ShieldX Database Schema — Implementation Plan

Based on the **Cahier des Charges** and the professor's feedback (phishing campaigns are the key differentiator, chatbot for platform questions, ISO 27001 enterprise context).

## Entity-Relationship Overview

```mermaid
erDiagram
    users ||--o{ progress : tracks
    users ||--o{ quiz_results : takes
    users ||--o{ notifications : receives
    users ||--o{ chat_messages : sends
    users ||--o{ activity_logs : generates
    users }o--o| teams : belongs_to
    teams ||--o{ users : has_members
    modules ||--o{ resources : contains
    modules ||--o{ quizzes : has
    modules ||--o{ progress : tracked_in
    modules }o--o{ users : assigned_to
    quizzes ||--o{ questions : contains
    quizzes ||--o{ quiz_results : produces
    questions ||--o{ answers : has
    phishing_campaigns ||--o{ phishing_emails : uses
    phishing_campaigns ||--o{ phishing_results : produces
    users ||--o{ phishing_results : targeted_by
```

---

## Proposed Changes

### Database Migrations

#### [MODIFY] [0001_01_01_000000_create_users_table.php](file:///c:/Users/Lenovo/OneDrive/Bureau/pfe_sitd/server/database/migrations/0001_01_01_000000_create_users_table.php)
- Add `role` enum column (`admin`, `manager`, `employee`) — default `employee`
- Add `team_id` foreign key (nullable)
- Add `is_active` boolean — default `true` (for suspend/reactivate)
- Add `avatar` string (nullable)

#### [NEW] `2026_04_28_000001_create_teams_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | auto-increment |
| name | string | team/department name |
| description | text | nullable |
| manager_id | FK → users | nullable |
| timestamps | | |

#### [NEW] `2026_04_28_000002_create_modules_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| title | string | |
| description | text | |
| type | enum | `obligatoire`, `optionnel` |
| deadline | datetime | nullable (for obligatoire) |
| is_active | boolean | default true |
| created_by | FK → users | admin who created it |
| thumbnail | string | nullable, module image |
| order | integer | display order, default 0 |
| timestamps | | |

#### [NEW] `2026_04_28_000003_create_module_user_table.php`
Pivot table for module assignments.

| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| user_id | FK → users | |
| module_id | FK → modules | |
| assigned_at | timestamp | |
| due_date | datetime | nullable, per-user override |
| timestamps | | |
| **unique** | (user_id, module_id) | |

#### [NEW] `2026_04_28_000004_create_resources_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| module_id | FK → modules | |
| type | enum | `video`, `pdf`, `fiche` |
| title | string | |
| file_path | string | |
| duration | integer | nullable, seconds (for videos) |
| order | integer | default 0 |
| timestamps | | |

#### [NEW] `2026_04_28_000005_create_resource_user_table.php`
Track which resources a user has viewed/read.

| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| user_id | FK → users | |
| resource_id | FK → resources | |
| viewed_at | timestamp | |
| progress_seconds | integer | nullable, for video progress |
| completed | boolean | default false |
| timestamps | | |
| **unique** | (user_id, resource_id) | |

#### [NEW] `2026_04_28_000006_create_quizzes_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| module_id | FK → modules | |
| title | string | |
| pass_score | integer | default 70 (percentage) |
| max_attempts | integer | default 3 |
| time_limit | integer | nullable, minutes |
| shuffle_questions | boolean | default true |
| timestamps | | |

#### [NEW] `2026_04_28_000007_create_questions_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| quiz_id | FK → questions | |
| text | text | question text |
| type | enum | `qcm`, `vrai_faux`, `reponse_unique` |
| explanation | text | nullable, shown after answer |
| order | integer | default 0 |
| timestamps | | |

#### [NEW] `2026_04_28_000008_create_answers_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| question_id | FK → questions | |
| text | string | answer text |
| is_correct | boolean | default false |
| order | integer | default 0 |
| timestamps | | |

#### [NEW] `2026_04_28_000009_create_quiz_results_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| user_id | FK → users | |
| quiz_id | FK → quizzes | |
| score | decimal(5,2) | percentage |
| passed | boolean | |
| attempt_number | integer | |
| answers_data | json | nullable, stores user's answers |
| started_at | timestamp | |
| completed_at | timestamp | nullable |
| timestamps | | |

#### [NEW] `2026_04_28_000010_create_progress_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| user_id | FK → users | |
| module_id | FK → modules | |
| status | enum | `not_started`, `in_progress`, `completed`, `failed` |
| completion_rate | decimal(5,2) | 0.00 to 100.00 |
| started_at | timestamp | nullable |
| completed_at | timestamp | nullable |
| timestamps | | |
| **unique** | (user_id, module_id) | |

#### [NEW] `2026_04_28_000011_create_notifications_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| user_id | FK → users | |
| title | string | |
| message | text | |
| type | enum | `reminder`, `quiz_failed`, `alert`, `info`, `deadline` |
| link | string | nullable, URL to redirect |
| read_at | timestamp | nullable |
| timestamps | | |

#### [NEW] `2026_04_28_000012_create_chat_messages_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| user_id | FK → users | |
| session_id | string | to group conversations |
| message | text | user's message |
| response | text | chatbot's response |
| timestamps | | |

#### [NEW] `2026_04_28_000013_create_phishing_campaigns_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| title | string | |
| description | text | nullable |
| created_by | FK → users | admin |
| status | enum | `draft`, `scheduled`, `active`, `completed`, `cancelled` |
| redirect_module_id | FK → modules | nullable, training after click |
| scheduled_at | datetime | nullable |
| started_at | datetime | nullable |
| ended_at | datetime | nullable |
| timestamps | | |

#### [NEW] `2026_04_28_000014_create_phishing_emails_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| campaign_id | FK → phishing_campaigns | |
| subject | string | email subject |
| body | text | email HTML body |
| sender_name | string | fake sender name |
| sender_email | string | fake sender email |
| timestamps | | |

#### [NEW] `2026_04_28_000015_create_phishing_results_table.php`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| campaign_id | FK → phishing_campaigns | |
| user_id | FK → users | |
| phishing_email_id | FK → phishing_emails | |
| tracking_token | string | unique token per user |
| email_sent_at | timestamp | nullable |
| opened_at | timestamp | nullable |
| clicked_at | timestamp | nullable |
| reported_at | timestamp | nullable |
| redirected_to_training | boolean | default false |
| timestamps | | |

#### [NEW] `2026_04_28_000016_create_activity_logs_table.php`
For ISO 27001 audit trail (connexion, modification, suppression).

| Column | Type | Notes |
|--------|------|-------|
| id | bigint (PK) | |
| user_id | FK → users | nullable |
| action | string | e.g. `login`, `module.created`, `user.deleted` |
| description | text | nullable |
| properties | json | nullable, extra data |
| ip_address | string(45) | nullable |
| user_agent | string | nullable |
| created_at | timestamp | |

---

### Eloquent Models

All models will be created in `app/Models/` with proper relationships:

| Model | Relationships |
|-------|---------------|
| **User** | belongsTo Team, hasMany QuizResult, hasMany Progress, hasMany Notification, hasMany ChatMessage, hasMany ActivityLog, belongsToMany Module (pivot), hasMany PhishingResult |
| **Team** | belongsTo User (manager), hasMany User |
| **Module** | belongsTo User (creator), hasMany Resource, hasOne Quiz, hasMany Progress, belongsToMany User, belongsTo PhishingCampaign |
| **Resource** | belongsTo Module, belongsToMany User (pivot resource_user) |
| **Quiz** | belongsTo Module, hasMany Question, hasMany QuizResult |
| **Question** | belongsTo Quiz, hasMany Answer |
| **Answer** | belongsTo Question |
| **QuizResult** | belongsTo User, belongsTo Quiz |
| **Progress** | belongsTo User, belongsTo Module |
| **Notification** | belongsTo User |
| **ChatMessage** | belongsTo User |
| **PhishingCampaign** | belongsTo User (creator), hasMany PhishingEmail, hasMany PhishingResult, belongsTo Module (redirect) |
| **PhishingEmail** | belongsTo PhishingCampaign |
| **PhishingResult** | belongsTo PhishingCampaign, belongsTo User, belongsTo PhishingEmail |
| **ActivityLog** | belongsTo User |

---

### Database Seeder

Update `DatabaseSeeder.php` to create:
- 1 Admin user (`admin@shieldx.com`)
- 1 Manager user (`manager@shieldx.com`)
- 3 Employee users
- 1 Team
- 2 sample Modules (1 obligatoire, 1 optionnel) with Resources
- 1 Quiz with 5 Questions + Answers per module

---

## User Review Required

> [!IMPORTANT]
> This will run `php artisan migrate:fresh` which **drops all existing tables** and recreates them. The existing admin user will be recreated by the seeder. Is that acceptable?

> [!IMPORTANT]
> The phishing simulation tables are included as the professor highlighted this as the key differentiator. The chatbot tables are kept minimal (just message history).

## Verification Plan

### Automated Tests
- `php artisan migrate:fresh --seed` — verify all tables are created and seeded
- `php artisan tinker` — verify model relationships work
- Check the login flow still works with seeded admin user
