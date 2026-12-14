# TEAM DEVELOPMENT PLAN — SKILLBRIDGE SMK (LARAVEL + MYSQL MIGRATION)

---

## 1. Project Overview

**SkillBridge SMK** is an Indonesian-language career-readiness platform for vocational high school (SMK) students, schools, and industry partners. Its core end-to-end user journey is:

`Competency Assessment → Skill Gap Identification → Learning Hub → Interview Simulation → Portfolio → ATS-Friendly CV → Job Application → Alumni Tracer Study`

This plan governs the incremental migration and enhancement of the existing client-side React SPA (`../lomba_ukri/`) into a full-stack **Laravel + MySQL** web application that preserves the existing product identity and business logic while fulfilling all academic/technical requirements in `challange.txt`.

---

## 2. Initial Project Analysis

### 2.1 Environment Findings
- **Local Runtime**: PHP 8.6.0 (`/opt/homebrew/Cellar/php/8.6.0/bin/php`), Composer 2.11.3, Node.js v26.13.1, npm 11.20.0.
- **PHP Extensions**: `pdo_mysql`, `mysqli`, `mysqlnd`, `pdo_sqlite` are installed.
- **Database Server**: `mysql` CLI is not currently in `PATH`; Docker Desktop is installed and can run a local MySQL 8 container (or Homebrew `mysql` can be started) during Phase 1 Feature 2.
- **Workspace Git State**: `/Users/urafi/Desktop/Codes/self_project/skillbridge` is not yet initialized as a Git repository (`git init` will be performed in Phase 1).

### 2.2 Technical Debt & Security Issues in Existing Code
1. **No Real Persistence**: All data (users, assessments, learning progress, badges, interviews, portfolios, CVs, jobs, applications, tracer studies) is stored in browser `localStorage` via `Mock*Repository` classes. Clearing browser cache erases all user data, and cross-user/cross-device collaboration (e.g., student applying to company vacancy, school viewing student tracer studies) is impossible across different browsers.
2. **Insecure Authentication**: `AuthService.login()` looks up users by email in `localStorage` without verifying passwords, and no password hashes exist.
3. **No Server-Side Authorization**: Role checks (`student`, `school`, `company`, `admin`) only control React UI rendering; there is no backend enforcement.
4. **Missing Admin Role & Dashboard**: `UserRole` includes `'admin'`, but no admin dashboard or management UI exists.
5. **No Real File Upload**: Portfolio `mediaUrls` and resume fields are plain text/URLs; no binary file upload or storage exists.
6. **Simulated Interview Evaluation**: `InterviewService.evaluateInterview()` uses answer length + `Math.random()` inside a range (0 for empty, 40–60 for `<25` chars, 80–95 for `>=25` chars) with a 1500ms timeout. Per project rules, this must be preserved honestly as rule-based evaluation (not falsely claimed as real AI).
7. **Incomplete Job Vacancy Lifecycle**: `MockJobRepository` supports `createJob`, `getJobs`, `applyJob`, `withdrawApplication`, `updateApplicationStatus`, but lacks vacancy edit/deactivate/delete and lacks server-side CV/eligibility checks.

---

## 3. Existing Project Architecture

- **Framework**: React 19.2.7 + TypeScript ~6.0.2 + Vite 8.1.1 + Tailwind CSS v4.3.2.
- **State & Data Fetching**: `@tanstack/react-query` v5, `react-hook-form` + `zod`, `AuthContext` (`src/context/AuthContext.tsx`).
- **UI & Charts**: `lucide-react`, `framer-motion`, `recharts` (for competency bar charts and school tracer analytics).
- **Layering**:
  - `src/features/*` — 12 feature directories (`landing`, `auth`, `dashboard`, `assessment`, `learning`, `interview`, `portfolio`, `resume`, `job`, `tracer`).
  - `src/hooks/*` — React Query hooks wrapping services.
  - `src/services/*` — Business logic (`assessment`, `auth`, `interview`, `job`, `learning`, `portfolio`, `resume`, `tracer`).
  - `src/repositories/interfaces.ts` & `src/repositories/mock/*` — `localStorage`-backed mock repositories.
  - `src/config/regions.ts` — Static Indonesian 38-province & city list.

---

## 4. Functional Feature Inventory

| # | Feature | Current Status | Notes |
|---|---------|----------------|-------|
| 1 | Landing Page | **Implemented, Needs Adaptation** | 6 feature cards, hero CTA, benefits, stats; needs Laravel Blade + Vite integration and consistent header/footer. |
| 2 | Role-Based Dashboards | **Partially Implemented** | Student, School, Company dashboards exist in `DashboardPage.tsx`; **Admin dashboard is completely missing**. |
| 3 | Student Registration & Profile | **Implemented, Needs Adaptation** | Works in `localStorage` with `major` (RPL/TKJ), `province`, `city`, `schoolId`; needs MySQL + Laravel auth. |
| 4 | School Registration & Profile | **Implemented, Needs Adaptation** | Works in `localStorage` with unique `schoolName` check; needs MySQL + Laravel auth. |
| 5 | Company Registration & Profile | **Implemented, Needs Adaptation** | Works in `localStorage` with `companyName`, `industry`, `location`; needs MySQL + Laravel auth. |
| 6 | Admin Account & Capabilities | **Completely Missing** | `'admin'` exists in `UserRole` type only; no UI, routes, or management features exist. |
| 7 | Competency Assessment (RPL & TKJ) | **Implemented, Needs Adaptation** | 2 packages × 5 MCQs, 20-min timer, question navigation; needs MySQL persistence. |
| 8 | Assessment Scoring & Gap Detection | **Implemented, Needs Adaptation** | `(correct/total)*100`, `<70%` gap threshold; needs server-side calculation in Laravel Service. |
| 9 | Assessment Reports & Recommendations | **Implemented, Needs Adaptation** | Readiness score, skill chart, gap list, module links; needs MySQL-backed report pages. |
| 10 | Learning Hub & Missions | **Implemented, Needs Adaptation** | 10 modules (5 RPL, 5 TKJ), 2–3 missions each + quiz (`moduleContent.ts`); needs MySQL tables & progress tracking. |
| 11 | XP, Levels, Badges & Activity History | **Implemented, Needs Adaptation** | 100 XP/mission, +100 XP module quiz bonus, 500 XP/level, 150 XP interview, 4 badges; needs duplicate-claim guard & MySQL persistence. |
| 12 | Interview Simulation | **Implemented, Needs Adaptation** | 3 questions/major, step-by-step answers, rule-based scoring, 150 XP reward; needs MySQL persistence. |
| 13 | Portfolio Management | **Partially Implemented** | CRUD in `localStorage` with text `mediaUrls`; lacks real file upload (`Laravel Storage`). |
| 14 | ATS-Friendly CV Generator | **Implemented, Needs Adaptation** | Two-panel editor + live preview + print CSS; needs MySQL persistence & PDF/print export. |
| 15 | Job Portal & Vacancy Management | **Partially Implemented** | Student browse/filter/apply & company create/view applicants exist; lacks vacancy edit/deactivate/delete, pagination, and DB transactions. |
| 16 | Job Application Lifecycle & History | **Partially Implemented** | Statuses (`submitted`, `reviewed`, `interviewing`, `hired`, `rejected`, `withdrawn`) exist; lacks `DB::transaction()`, CV check enforcement, date/status filters, and status transition validation. |
| 17 | Alumni Tracer Study | **Implemented, Needs Adaptation** | Form + school analytics (`employed`, `seeking`, `continuing_education`, `entrepreneur`); needs MySQL persistence & export. |
| 18 | Search, Filters & UI Interactions | **Only UI / Partially Implemented** | Major filter exists on Job Portal; **global search bar, table pagination, and confirmation modals** are missing or incomplete. |

---

## 5. Challenge Compliance Analysis (`challange.txt`)

| Requirement | Classification | Action Required |
|---|---|---|
| MySQL: 1 database, >= 7 tables | **Missing — Must Be Implemented** | Design & migrate 18+ normalized MySQL tables. |
| Every table has PK, >= 5 attributes, >= 4 FK relations | **Missing — Must Be Implemented** | Enforce PKs, >=5 columns, and FKs in Laravel migrations. |
| >= 15 dummy records in Laravel Seeders | **Missing — Must Be Implemented** | Create comprehensive seeders for users, assessments, modules, badges, jobs, tracer studies. |
| All tables created via Laravel migrations | **Missing — Must Be Implemented** | Use `database/migrations/` exclusively. |
| Responsive UI, landing page, consistent header/content/footer | **Already Implemented, Needs Adaptation** | Port Tailwind UI to Blade layouts with responsive nav & footer. |
| Global search bar, pagination, modals | **Missing — Must Be Implemented** | Add global search endpoint/UI, Laravel pagination, and reusable modal components. |
| Laravel MVC + Eloquent ORM (`hasMany`, `belongsToMany`, etc.) | **Missing — Must Be Implemented** | Build full Laravel MVC + Eloquent models & relationships. |
| CRUD on >= 5 tables | **Missing — Must Be Implemented** | Implement full CRUD on Portfolios, Job Vacancies, Job Applications, Learning Modules/Users, Tracer Studies, Resumes. |
| > 3 user roles with distinct access | **Already Implemented, Needs Adaptation** | 4 roles (`student`, `school`, `company`, `admin`) enforced via Spatie Permission + middleware. |
| Error handling, FormRequest validation, flash messages | **Missing — Must Be Implemented** | Implement FormRequests, try/catch + DB rollback, and Blade flash alerts. |
| Login & registration with unique validation | **Already Implemented, Needs Adaptation** | Unique email/username validation + secure `Hash::make` passwords. *(Note: password uniqueness from challenge.txt is intentionally NOT enforced for security; see Section 6.1).* |
| Transaction workflow (submit, validate, filterable history) | **Missing — Must Be Implemented** | Implement via Job Application Lifecycle using `DB::transaction()`, status transitions, and date/status filters. |
| Optional 1: Graphical Admin Dashboard | **Optional Enhancement (Selected)** | Implement Chart.js admin dashboard with real MySQL aggregates. |
| Optional 2: File Upload with Storage Facade | **Optional Enhancement (Selected)** | Implement secure portfolio image & profile avatar uploads via `Storage`. |
| Optional 3: Email Notifications | **Optional Enhancement (Selected)** | Implement Laravel Notifications (`mail` + `database` channels) for application status & new applicants. |
| Optional 4: Export Data (CSV/PDF) | **Optional Enhancement (Selected)** | Implement CSV/Excel-compatible & print/PDF exports for Tracer Study, Vacancies, Applications, Admin Reports. |
| Optional 5: Detailed Role & Permission (Spatie) | **Optional Enhancement (Selected)** | Integrate `spatie/laravel-permission` for granular role & permission checks. |
| Optional 6: Custom Middleware | **Optional Enhancement (Selected)** | Implement `EnsureRole`, `EnsureProfileCompleted`, and `LogUserActivity` middleware. |

---

## 6. Gap Analysis & Security Clarifications

### 6.1 Authentication & Password Uniqueness Clarification
`challange.txt` states *"validasi data (username dan password harus unik)"*. Enforcing unique passwords across users is an anti-pattern that leaks whether another user uses the same password and is incompatible with secure salted hashing. Therefore:
- **Email and username** are enforced as `unique` in the `users` table and FormRequest validation.
- **Passwords** are validated for minimum strength (`min:8`, `confirmed`) and hashed with `Hash::make()` (bcrypt/argon2), never stored in plaintext or checked for global uniqueness.

### 6.2 Key Migration Gaps
- **Client-only `localStorage` → Server-side MySQL**: All 9 mock repositories must be replaced by Eloquent models and Laravel services.
- **SPA routing → Laravel Web Routes**: Multi-page Blade views (with Alpine.js / Chart.js / Tailwind CSS via Vite) for clean MVC separation, SEO-friendly landing page, and native Laravel session/CSRF/FormRequest integration.
- **Missing Admin Module**: Build full Admin Dashboard, User/Role management, Master Data monitoring, and Chart.js analytics.

---

## 7. Laravel Target Architecture

- **Stack**: Laravel 12 (or latest compatible with PHP 8.6), MySQL 8, Blade Templates, Tailwind CSS v4 + Vite, Alpine.js (for modals/tabs/interactive CV preview/assessment timer), Chart.js (for student competency & admin/school analytics), `spatie/laravel-permission`.
- **Directory Structure**:
  - `app/Http/Controllers/` — Thin controllers per domain (`Auth`, `Dashboard`, `Assessment`, `Learning`, `Interview`, `Portfolio`, `Resume`, `JobVacancy`, `JobApplication`, `TracerStudy`, `Admin/*`, `Search`, `Export`).
  - `app/Http/Requests/` — Dedicated `FormRequest` classes for all mutations.
  - `app/Http/Middleware/` — `EnsureUserRole`, `EnsureProfileCompleted`, `ActivityLogger`.
  - `app/Models/` — Eloquent models with `hasOne`, `hasMany`, `belongsTo`, `belongsToMany` relationships.
  - `app/Services/` — `AssessmentService`, `GamificationService`, `LearningService`, `InterviewService`, `JobApplicationService`, `TracerAnalyticsService`, `AdminAnalyticsService`.
  - `app/Notifications/` — `NewJobApplicationNotification`, `ApplicationStatusChangedNotification`.
  - `resources/views/` — `layouts/app.blade.php`, `layouts/guest.blade.php`, shared partials (`header`, `footer`, `flash`, `modal`), and role/feature views.

---

## 8. Proposed Database Design (MySQL)

Every table has a primary key (`id`), at least 5 meaningful attributes, timestamps, and proper foreign keys:

1. `users`: `id`, `name`, `username` (unique), `email` (unique), `password`, `role` (`student|school|company|admin`), `avatar_path`, `email_verified_at`, `remember_token`, `timestamps`.
2. `student_profiles`: `id`, `user_id` (FK → `users`), `school_id` (FK → `school_profiles`), `major` (`RPL|TKJ`), `province`, `city`, `skills` (JSON), `bio`, `employment_status`, `xp` (int), `level` (int), `timestamps`.
3. `school_profiles`: `id`, `user_id` (FK → `users`), `school_name` (unique), `npsn`, `province`, `city`, `address`, `phone`, `timestamps`.
4. `company_profiles`: `id`, `user_id` (FK → `users`), `company_name`, `industry`, `province`, `city`, `location`, `description`, `website`, `timestamps`.
5. `assessments`: `id`, `title`, `slug`, `description`, `major`, `duration_minutes`, `is_active`, `timestamps`.
6. `assessment_questions`: `id`, `assessment_id` (FK → `assessments`), `question_text`, `options` (JSON), `correct_answer_index`, `skill_tested`, `weight`, `order_index`, `timestamps`.
7. `assessment_attempts`: `id`, `user_id` (FK → `users`), `assessment_id` (FK → `assessments`), `score`, `competency_gaps` (JSON), `recommended_learning` (JSON), `started_at`, `completed_at`, `timestamps`.
8. `assessment_answers`: `id`, `attempt_id` (FK → `assessment_attempts`), `question_id` (FK → `assessment_questions`), `selected_index`, `is_correct`, `skill_tested`, `timestamps`.
9. `learning_modules`: `id`, `slug` (unique), `title`, `description`, `major`, `skill`, `points_xp_total`, `order_index`, `timestamps`.
10. `learning_missions`: `id`, `module_id` (FK → `learning_modules`), `title`, `description`, `content_markdown`, `quiz_data` (JSON), `points_xp`, `order_index`, `timestamps`.
11. `user_mission_progress`: `id`, `user_id` (FK → `users`), `module_id` (FK → `learning_modules`), `mission_id` (FK → `learning_missions`, nullable for module quiz), `status`, `xp_earned`, `completed_at`, `timestamps`.
12. `badges`: `id`, `slug` (unique), `name`, `description`, `icon_name`, `requirement_type`, `requirement_count`, `timestamps`.
13. `user_badges`: `id`, `user_id` (FK → `users`), `badge_id` (FK → `badges`), `award_context`, `earned_at`, `timestamps`.
14. `user_activities`: `id`, `user_id` (FK → `users`), `type`, `description`, `xp_earned`, `metadata` (JSON), `created_at`, `updated_at`.
15. `interview_sessions`: `id`, `user_id` (FK → `users`), `major`, `status`, `questions` (JSON), `answers` (JSON), `overall_score`, `feedback_data` (JSON), `completed_at`, `timestamps`.
16. `portfolios`: `id`, `user_id` (FK → `users`), `title`, `description`, `tech_stack` (JSON), `project_url`, `repo_url`, `image_path`, `timestamps`.
17. `cvs`: `id`, `user_id` (FK → `users`), `full_name`, `email`, `phone`, `address`, `summary`, `major`, `skills` (JSON), `education` (JSON), `experience` (JSON), `projects` (JSON), `timestamps`.
18. `job_vacancies`: `id`, `company_id` (FK → `company_profiles`), `title`, `description`, `requirements` (JSON), `location`, `salary_range`, `major_required`, `is_active`, `deadline_at`, `timestamps`.
19. `job_applications`: `id`, `job_vacancy_id` (FK → `job_vacancies`), `user_id` (FK → `users`), `cv_id` (FK → `cvs`), `status` (`submitted|reviewed|interviewing|hired|rejected|withdrawn`), `cover_letter`, `reviewer_notes`, `applied_at`, `reviewed_at`, `timestamps`.
20. `tracer_studies`: `id`, `user_id` (FK → `users`), `school_id` (FK → `school_profiles`), `full_name`, `major`, `graduation_year`, `employment_status`, `company_name`, `role`, `monthly_salary`, `feedback_for_school`, `submitted_at`, `timestamps`.
21. Plus Laravel `notifications`, `jobs` (queue), `sessions`, and Spatie Permission tables (`roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`).

---

## 9. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o| student_profiles : has
    users ||--o| school_profiles : has
    users ||--o| company_profiles : has
    school_profiles ||--o{ student_profiles : enrolls
    school_profiles ||--o{ tracer_studies : receives
    users ||--o{ tracer_studies : submits

    assessments ||--o{ assessment_questions : contains
    users ||--o{ assessment_attempts : takes
    assessments ||--o{ assessment_attempts : generates
    assessment_attempts ||--o{ assessment_answers : records
    assessment_questions ||--o{ assessment_answers : answered_in

    learning_modules ||--o{ learning_missions : contains
    users ||--o{ user_mission_progress : tracks
    learning_modules ||--o{ user_mission_progress : has
    learning_missions ||--o{ user_mission_progress : completed_in

    users ||--o{ user_badges : earns
    badges ||--o{ user_badges : awarded_to
    users ||--o{ user_activities : logs
    users ||--o{ interview_sessions : practices
    users ||--o{ portfolios : owns
    users ||--o| cvs : creates

    company_profiles ||--o{ job_vacancies : posts
    job_vacancies ||--o{ job_applications : receives
    users ||--o{ job_applications : submits
    cvs ||--o{ job_applications : attached_to
```

---

## 10. Team Responsibility Matrix (5 Phases)

| Member | Owned Phase | Primary Scope |
|---|---|---|
| **Member 1** | Phase 1: Project Foundation & Laravel Setup | Git init, Laravel installation, MySQL config, Tailwind/Vite setup, shared layouts, routes, auth foundation, baseline tests. |
| **Member 2** | Phase 2: Database Architecture & Backend Foundation | Migrations, Eloquent models & relations, Seeders (>=15 records), Spatie Roles/Permissions, Custom Middleware, FormRequests, Core Services. |
| **Member 3** | Phase 3: Core Student Features Development | Competency Assessment & Scoring, Report & Recommendations, Learning Hub & Missions, Gamification (XP/Levels/Badges), Interview Simulation, Portfolio (with Storage upload), ATS CV Generator. |
| **Member 4** | Phase 4: Job Portal, School Features & Integration | Company Job Vacancy CRUD, Student Job Application Lifecycle (`DB::transaction()`), Application History & Filters, School Dashboard & Tracer Study, Global Search & Pagination. |
| **Member 5** | Phase 5: Admin Dashboard, Testing & Finalization | Admin Dashboard & Chart.js Graphics, User/Role/Master Data Management, CSV/PDF Exports, Email Notifications, Cross-module QA & Security Review, Final Docs. |

---

## 11. Five Development Phases & Feature Breakdown

### Phase 1 — Project Foundation & Laravel Setup (Member 1)
- **P1-F1**: Initialize Git repository and create Laravel project (`composer create-project laravel/laravel`).
- **P1-F2**: Configure `.env` and MySQL database connection (verify connection & migrations).
- **P1-F3**: Configure Tailwind CSS + Vite + Alpine.js + Chart.js frontend assets.
- **P1-F4**: Create base layouts (`app.blade.php`, `guest.blade.php`), consistent header, footer, flash messages, and modal partial, plus Landing Page.
- **P1-F5**: Implement Authentication foundation (Registration with role selection + profile fields, Login, Logout, password hashing, unique email/username validation, baseline auth tests).

### Phase 2 — Database Architecture & Backend Foundation (Member 2)
- **P2-F1**: Create migrations for profiles (`student_profiles`, `school_profiles`, `company_profiles`) and core domain tables (assessments, learning, badges, portfolios, cvs, jobs, applications, tracer).
- **P2-F2**: Create Eloquent models with `hasOne`, `hasMany`, `belongsTo`, `belongsToMany` relationships.
- **P2-F3**: Install and configure `spatie/laravel-permission` + custom middleware (`EnsureRole`, `EnsureProfileCompleted`, `LogUserActivity`).
- **P2-F4**: Create Database Seeders (>=15 realistic records across users, assessments, 10 learning modules, 4 badges, sample jobs, and tracer studies).
- **P2-F5**: Implement `GamificationService` and core profile management CRUD + authorization tests.

### Phase 3 — Core Student Features Development (Member 3)
- **P3-F1**: Competency Assessment (RPL & TKJ 5-MCQ packages, 20-min timer, submission, `(correct/total)*100` scoring, `<70%` gap detection).
- **P3-F2**: Assessment Report & Learning Recommendations (competency chart, gap list, module links) + Student Dashboard integration.
- **P3-F3**: Learning Hub (10 modules, missions, reading material, quizzes, 100 XP/mission + 100 XP quiz bonus, duplicate-claim prevention, 4 badges, activity history).
- **P3-F4**: Interview Simulation (3 questions/major, step-by-step submission, rule-based evaluation, 150 XP reward).
- **P3-F5**: Portfolio Management CRUD with secure `Laravel Storage` image upload.
- **P3-F6**: ATS-Friendly CV Generator (two-panel editor + live preview + print/PDF export).

### Phase 4 — Job Portal, School Features & Application Integration (Member 4)
- **P4-F1**: Company Job Vacancy CRUD (create, edit, activate/deactivate, delete, view company-owned vacancies).
- **P4-F2**: Student Job Portal & Transactional Application Workflow (`DB::transaction()`, CV check, duplicate check, status transitions, withdrawal).
- **P4-F3**: Company Applicant Review & Application History with date/status filters and pagination.
- **P4-F4**: Alumni Tracer Study submission & School Dashboard (real tracer records, employment stats, Chart.js).
- **P4-F5**: Global Search Bar across vacancies, modules, and portfolios + pagination standardization.

### Phase 5 — Admin Dashboard, Testing & Finalization (Member 5)
- **P5-F1**: Admin Dashboard with Chart.js graphical statistics (users by role, assessments, readiness avg, jobs, applications, tracer outcomes).
- **P5-F2**: Admin User, Role/Permission, and Platform Data Management CRUD.
- **P5-F3**: Export Data (CSV/PDF exports for Tracer Study, Vacancies, Applications, Admin Reports with authorization).
- **P5-F4**: Email Notifications (Application status changes & new applicant alerts via Laravel Notifications).
- **P5-F5**: Full regression testing, security & responsiveness audit, and final README/setup documentation.

---

## 12. Feature Dependencies

- Phase 2 depends on Phase 1 (Laravel + MySQL + `users` table).
- Phase 3 depends on Phase 2 (models, seeders, `GamificationService`, student profile).
- Phase 4 Job Application depends on Phase 3 (`cvs` table) and Phase 2 (`job_vacancies`, `company_profiles`).
- Phase 5 depends on Phases 2–4 (all domain tables populated and functional).

---

## 13. Development Roadmap

1. **Session 1**: Phase 0 Analysis + Phase 1 (`P1-F1` through `P1-F5`).
2. **Session 2**: Phase 2 (`P2-F1` through `P2-F5`).
3. **Session 3**: Phase 3 (`P3-F1` through `P3-F6`).
4. **Session 4**: Phase 4 (`P4-F1` through `P4-F5`).
5. **Session 5**: Phase 5 (`P5-F1` through `P5-F5`) + Final Verification.

---

## 14. Requirement Traceability Matrix

| Req ID | Requirement Description | Source | Phase | Member | Status | Files / Modules | Test Evidence | Commit Hash |
|---|---|---|---|---|---|---|---|---|
| REQ-01 | Laravel MVC + MySQL (>=7 tables, >=5 cols, >=4 FKs) | Challenge | P2 | M2 | Not Started | `database/migrations/` | — | — |
| REQ-02 | Seeders >= 15 dummy records | Challenge | P2 | M2 | Not Started | `database/seeders/` | — | — |
| REQ-03 | 4 User Roles + Spatie Permission + Custom Middleware | Challenge + Desc | P1/P2 | M1/M2 | Not Started | `app/Http/Middleware/` | — | — |
| REQ-04 | Auth (Register, Login, Logout, Hash, Unique Email/Username) | Challenge + Desc | P1 | M1 | Committed | `AuthController`, `RegisterRequest`, `LoginRequest` | `AuthTest` (5 tests passed) | `acf4ed6` |
| REQ-05 | Landing Page + Consistent Header/Footer + Responsive UI | Challenge + Desc | P1 | M1 | Committed | `resources/views/layouts/app.blade.php`, `landing.blade.php` | `LandingPageTest` (1 test passed) | `90be0f7` |
| REQ-06 | Competency Assessment (RPL/TKJ, 5 MCQ, 20m, <70% gap) | Desc | P3 | M3 | Not Started | `AssessmentController` | — | — |
| REQ-07 | Assessment Report & Recommendations | Desc | P3 | M3 | Not Started | `AssessmentService` | — | — |
| REQ-08 | Learning Hub (10 modules, XP, Levels, 4 Badges) | Desc | P3 | M3 | Not Started | `LearningController` | — | — |
| REQ-09 | Interview Simulation (3 Qs/major, rule-based, +150 XP) | Desc | P3 | M3 | Not Started | `InterviewController` | — | — |
| REQ-10 | Portfolio CRUD + Laravel Storage Upload | Desc + Challenge | P3 | M3 | Not Started | `PortfolioController` | — | — |
| REQ-11 | ATS CV Generator + Print/PDF Export | Desc | P3 | M3 | Not Started | `ResumeController` | — | — |
| REQ-12 | Job Vacancy CRUD + Transactional Application (`DB::transaction`) | Desc + Challenge | P4 | M4 | Not Started | `JobApplicationService` | — | — |
| REQ-13 | Application History with Date & Status Filters + Pagination | Challenge + Desc | P4 | M4 | Not Started | `JobApplicationController` | — | — |
| REQ-14 | Alumni Tracer Study + School Dashboard | Desc | P4 | M4 | Not Started | `TracerStudyController` | — | — |
| REQ-15 | Global Search Bar + Modals | Challenge | P4 | M4 | Not Started | `SearchController` | — | — |
| REQ-16 | Graphical Admin Dashboard (Chart.js) + User Management | Challenge + Desc | P5 | M5 | Not Started | `AdminDashboardController` | — | — |
| REQ-17 | Export Data (CSV/PDF) with Authorization | Challenge | P5 | M5 | Not Started | `ExportController` | — | — |
| REQ-18 | Email Notifications (Laravel Notifications) | Challenge | P5 | M5 | Not Started | `app/Notifications/` | — | — |

---

## 15. Selected Optional Features (6 Selected)

1. **Graphical Admin Dashboard** (Chart.js backed by real MySQL queries).
2. **File Upload with Laravel Storage** (Portfolio project images & user avatars).
3. **Email Notifications** (Laravel `Notification` for application submission & status updates).
4. **Export Data** (CSV/PDF exports for Tracer Study, Vacancies, Applications, Admin Reports).
5. **Detailed Role & Permission Management** (`spatie/laravel-permission`).
6. **Custom Middleware** (`EnsureUserRole`, `EnsureProfileCompleted`, `LogUserActivity`).

---

## 16. Testing & Quality Assurance Strategy

- **Automated Feature & Unit Tests** (`php artisan test`) written per feature covering:
  - Authentication, duplicate prevention, password hashing, role authorization (403 checks).
  - Assessment scoring accuracy, `<70%` gap detection, and latest readiness score.
  - Gamification XP/level math, duplicate XP claim prevention, badge auto-awarding.
  - Portfolio file upload validation and Storage persistence.
  - Job application `DB::transaction()` consistency, CV requirement, duplicate prevention, valid status transitions, and date/status filtering.
  - Tracer study analytics, Admin dashboard queries, Export authorization, and Notification dispatching (`Notification::fake()`).

---

## 17. Final Acceptance Criteria

- All 18 requirements in the Traceability Matrix reach **Tested** and **Committed** status.
- `php artisan migrate:fresh --seed` and `php artisan test` pass cleanly against MySQL.
- All 4 roles (`student`, `school`, `company`, `admin`) function end-to-end with server-side authorization.
- Every completed feature has a dedicated, clean Git commit.
