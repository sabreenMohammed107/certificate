# DevOps Certificate — Project Details

## 1. Overview

**DevOps Certificate** is a Laravel 13 application for managing and publicly verifying certificates issued by *Senior Academy*.

- **Public site:** anyone can enter a certificate ID (e.g. `CERT-10224`) and see the verified certificate page. The page shows the course, issue details, the holder's contact links, performance report, interview feedback, downloadable PDFs and a "Next courses" slider.
- **Admin panel** (`/admin`): administrators manage students, courses and certificates, including performance reports, interview notes and PDF uploads. They can also revoke a certificate.

The UI was converted from the static template in `des-html/`.

| Stack | |
|---|---|
| Framework | Laravel 13 (PHP 8.3+) |
| Database | SQLite by default (any Laravel-supported DB works) |
| CSS | Tailwind CSS v4 browser build (CDN), same as the template |
| Fonts | Inter + Playfair Display (Google Fonts) |
| Tests | PHPUnit feature tests |

---

## 2. Template analysis (`des-html/`)

The template contains **two self-contained HTML files**. All CSS and JS is inline, and every image and PDF is embedded as base64. There are no separate asset files.

| File | Content | Area |
|---|---|---|
| `certificate-standalone.html` | Certificate page: header, course card, profile, performance, interview | Frontend |
| `certificate-standalone_3.html` | Same page **plus** the "Next courses" slider (6 courses with logos and syllabus PDFs) | Frontend |

The template has **no admin pages and no search page**. Its comments do refer to a search route (`certificates.search`) and to PDF download routes. Those pages, and the whole admin panel, were built for this project in the same design language.

### Extracted assets

| Original (embedded base64) | Extracted to |
|---|---|
| Header logo (PNG 528×176) | `public/assets/images/logo.png` |
| Interview video poster (JPEG 1280×720) | `public/assets/images/interview-poster.jpg` |
| 6 course logos (JPEG 256×256) | `public/assets/images/courses/*.jpg` |
| 6 syllabus PDFs | `public/assets/files/syllabi/*-syllabus.pdf` |
| Inline `.bg-grid` CSS | `public/assets/css/app.css` |
| Inline slider `<script>` | `public/assets/js/courses-slider.js` |
| — (new) | `public/admin-assets/css/admin.css`, `public/admin-assets/js/admin.js` |

The Tailwind `@theme` block (fonts plus the `ink` / `crimson` / `crimson-deep` colors) stays inline in `layouts/partials/head.blade.php`, because the Tailwind browser build only reads `<style type="text/tailwindcss">` tags.

The template's mock script, which read `?id=` from the URL and printed it, was dropped. All values are now rendered server-side.

---

## 3. Database schema

```
users ─┐ (is_admin flag; admins log into /admin)
       
students 1 ──── * certificates * ──── 1 courses
                       │
                       1
                       │
                       1
               performance_reports
```

### `students`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| full_name | varchar(255) | Initials (first two names) shown when no avatar |
| email | varchar(255) null, **unique** | |
| phone | varchar(30) null | Used for the WhatsApp link (`wa.me/<digits>`) |
| linkedin_url | varchar(255) null | |
| github_url | varchar(255) null | |
| avatar_path | varchar(255) null | `public` disk, `avatars/` |
| cv_path | varchar(255) null | **private** `local` disk, `cvs/` |
| created_at / updated_at | timestamp | |

### `courses`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| title | varchar(255) | |
| slug | varchar(255) **unique** | Generated from the title when left empty |
| logo_path | varchar(255) null | `public` disk, `course-logos/` |
| syllabus_path | varchar(255) null | `public` disk, `syllabi/` |
| starts_on | date null | Start date shown on the "Next courses" card |
| whatsapp_number | varchar(30) null | Enquiry number for this course; falls back to `academy.whatsapp_number` |
| is_offered | boolean, default `true` | Offered courses appear in "Next courses" |
| sort_order | smallint unsigned, default 0 | Slider and list order |
| created_at / updated_at | timestamp | |
| | index (`is_offered`, `sort_order`) | Serves the "Next courses" query |

### `certificates`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| code | varchar(32) **unique** | Public certificate ID; stored upper-case |
| student_id | FK → students.id | **cascade on delete** |
| course_id | FK → courses.id | **restrict on delete** (a course with certificates cannot be removed) |
| cycle_number | smallint unsigned | "Cycle no." |
| issued_on | date | "Issue date" |
| certificate_path | varchar(255) null | private `local` disk, `certificates/` |
| report_path | varchar(255) null | *Legacy:* uploaded report PDFs. Reports are now generated (see below), and this column is no longer written |
| revoked_at | timestamp null | `null` = verified; set = revoked (red badge, downloads disabled) |
| created_at / updated_at | timestamp | |

### `performance_reports` (one per certificate)
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| certificate_id | FK → certificates.id, **unique** | cascade on delete |
| attendance | tinyint unsigned null | 0–100 % (progress bar) |
| lab_assignments | tinyint unsigned null | 0–100 % (progress bar) |
| case_study_assignments | tinyint unsigned null | 0–100 % (progress bar) |
| mid_exam | tinyint unsigned null | 0–100 % (score card) |
| final_exam | tinyint unsigned null | 0–100 % (score card) |
| interview_grade | varchar(20) null | `App\Enums\InterviewGrade`: `perfect`, `excellent`, `very_good`, `good`, `pass`, `failed`. Each grade has its own card color; **Perfect** gets an animated gold halo |
| interview_note | text null | Interview quote |
| interviewer_name | varchar(255) null | |
| interviewer_title | varchar(255) null | |
| interview_video_url | varchar(255) null | **YouTube link** (watch, youtu.be, shorts, embed, live), validated by `App\Rules\YoutubeUrl`. It renders as a click-to-play `youtube-nocookie.com` embed |
| interview_poster_path | varchar(255) null | `public` disk; optional video cover. Falls back to the YouTube thumbnail |
| created_at / updated_at | timestamp | |

Every section of the certificate page is optional. A progress bar, score card, contact link, interview block or download button renders only when its data exists.

### `users` (modified)
A new migration adds `is_admin` (boolean, default `false`). It is **not** mass-assignable. Only users with `is_admin = true` can log in to `/admin`.

### Models
| Model | Relationships | Helpers |
|---|---|---|
| `Student` | `hasMany certificates` | `initials`, `avatar_url`, `whatsapp_url` |
| `Course` | `hasMany certificates` | `offered()` scope, `logo_url`, `syllabus_url`, `enquiryUrl()` |
| `Certificate` | `belongsTo student`, `belongsTo course`, `hasOne report` | `isRevoked()`, upper-cases `code` |
| `PerformanceReport` | `belongsTo certificate` | `hasScores()`, `hasInterview()`, `interview_poster_url` |

Deleting a model also deletes its stored files.

---

## 4. Views

### Layouts and partials
```
resources/views/
├── layouts/
│   ├── app.blade.php              Frontend master (grid background, header, footer)
│   ├── admin.blade.php            Admin master (sidebar + navbar when logged in; bare for login)
│   └── partials/
│       ├── head.blade.php         Meta, title, fonts, Tailwind CDN + @theme (shared)
│       ├── header.blade.php       Frontend header (logo, "Back to search", @yield('header-actions'))
│       ├── footer.blade.php       Frontend footer
│       ├── admin-sidebar.blade.php
│       ├── admin-navbar.blade.php
│       └── flash.blade.php        status / error / validation messages
├── components/admin/              <x-admin.input>, <x-admin.select>, <x-admin.checkbox>,
│                                  <x-admin.card>, <x-admin.delete-button>
├── frontend/certificates/
│   ├── search.blade.php
│   ├── show.blade.php
│   └── partials/{course,profile,performance,interview,next-courses}.blade.php
└── admin/
    ├── auth/login.blade.php
    ├── dashboard.blade.php
    ├── certificates/{index,create,edit}.blade.php + partials/{form,table}.blade.php
    ├── students/{index,create,edit}.blade.php + partials/form.blade.php
    └── courses/{index,create,edit}.blade.php + partials/form.blade.php
```

### Mapping from the original HTML
| Original HTML section | Blade file |
|---|---|
| `<head>` (fonts, Tailwind, `@theme`) | `layouts/partials/head.blade.php` |
| `.bg-grid` style | `public/assets/css/app.css` |
| `<header>` (logo, back link) | `layouts/partials/header.blade.php` |
| Header "Download Report / Certificate" buttons | `frontend/certificates/show.blade.php` → `@section('header-actions')` |
| "Course & credential" section | `frontend/certificates/partials/course.blade.php` |
| "Personal data" section | `frontend/certificates/partials/profile.blade.php` |
| "Performance report" section | `frontend/certificates/partials/performance.blade.php` |
| "Interview" section | `frontend/certificates/partials/interview.blade.php` |
| "Next courses" slider (`_3` only) | `frontend/certificates/partials/next-courses.blade.php` + `public/assets/js/courses-slider.js` |
| `certificate-standalone.html` vs `_3.html` | A single `show.blade.php`; the slider renders whenever other offered courses exist |
| "Back to search" target (`index.html`) | `frontend/certificates/search.blade.php` (**new**) |
| — | All `admin/*` views (**new**, same design language) |

All local asset references use `{{ asset('…') }}`. Uploaded files use `Storage::disk('public')->url(…)`.

---

## 5. Routes

### Public
| Method | URI | Name | Action |
|---|---|---|---|
| GET | `/` | `certificates.search` | `CertificateController@search` (form; `?code=` redirects to the certificate) |
| GET | `/certificates/{code}` | `certificates.show` | `CertificateController@show` |
| GET | `/certificates/{code}/certificate.pdf` | `certificates.pdf` | `CertificateController@downloadCertificate` |
| GET | `/certificates/{code}/report.pdf` | `certificates.report.pdf` | `CertificateController@downloadReport` |
| GET | `/certificates/{code}/cv` | `certificates.cv` | `CertificateController@downloadCv` |

Downloads return 404 when the certificate is revoked or the file is missing.

### Admin (`/admin`, `auth` + `admin` middleware)
| Method | URI | Name |
|---|---|---|
| GET / POST | `/admin/login` | `admin.login` / `admin.login.store` (guest only, throttled 5/min) |
| POST | `/admin/logout` | `admin.logout` |
| GET | `/admin` | `admin.dashboard` |
| GET | `/admin/certificates/{certificate}/certificate.pdf` | `admin.certificates.pdf` (opens the uploaded certificate PDF inline, even if revoked) |
| GET | `/admin/certificates/{certificate}/report.pdf` | `admin.certificates.report` (previews the generated report inline, even if revoked) |
| GET | `/admin/students/{student}/cv` | `admin.students.cv` (opens the private CV inline) |
| Resource (no `show`) | `/admin/certificates` | `admin.certificates.{index,create,store,edit,update,destroy}` |
| Resource (no `show`) | `/admin/students` | `admin.students.{index,create,store,edit,update,destroy}` |
| Resource (no `show`) | `/admin/courses` | `admin.courses.{index,create,store,edit,update,destroy}` |

### Controllers, requests and middleware
- `App\Http\Controllers\CertificateController`: public search, page and downloads.
- `App\Http\Controllers\Admin\{AuthController, DashboardController, CertificateController, StudentController, CourseController}`
- `App\Http\Controllers\Admin\Concerns\ReplacesUploads`: stores a new upload and deletes the file it replaces.
- `App\Http\Requests\Admin\{CertificateRequest, StudentRequest, CourseRequest}`: validation plus admin authorization.
- `App\Http\Middleware\EnsureUserIsAdmin`: aliased as `admin` in `bootstrap/app.php`.

### File storage
| Disk | Contents | Served via |
|---|---|---|
| `public` (`storage/app/public`) | avatars, course logos, syllabi, interview posters | `public/storage` symlink |
| `local` (`storage/app/private`) | certificate PDFs, report PDFs, CVs | Download routes only |

---

## 6. Configuration

`config/academy.php` (values come from `.env`):

| Key | Env | Default | Purpose |
|---|---|---|---|
| `academy.name` | `ACADEMY_NAME` | `Senior Academy` | Page titles, logo alt text, footer |
| `academy.whatsapp_number` | `ACADEMY_WHATSAPP_NUMBER` | `201090873748` | "Next courses" WhatsApp button (empty = hidden) |

---

## 7. Setup and running

```bash
# 1. Install PHP dependencies
composer install

# 2. Environment
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

# 3. Database (SQLite by default)
touch database/database.sqlite   # Windows: type nul > database\database.sqlite
php artisan migrate --seed

# 4. Expose public uploads (course logos, syllabi, avatars, posters)
php artisan storage:link

# 5. Run
php artisan serve
```

Then open:
- **Public site:** http://localhost:8000. Try ID `CERT-10224`, the template's sample certificate.
- **Admin:** http://localhost:8000/admin/login, as **admin@example.com / password**. *Change this password before deploying.*

To use MySQL instead (e.g. XAMPP), set `DB_CONNECTION=mysql` and the `DB_*` values in `.env`, create the database, then run `php artisan migrate --seed`.

### Seed data
| Seeder | Creates |
|---|---|
| `AdminUserSeeder` | `admin@example.com` (is_admin) |
| `CourseSeeder` | "Full-Stack Web Development" (not offered) and the template's 6 courses, with logos and syllabi copied to the public disk |
| `StudentSeeder` | Mariam Adel Hassan (template data) + 8 random students |
| `CertificateSeeder` | `CERT-10224` with the template's scores and interview note, plus one random certificate per remaining student |

The seeded certificates have **no certificate, report or CV PDFs**, because the template had none. The related download buttons stay hidden until you upload PDFs in the admin panel.

### Tests and formatting
```bash
php artisan test --compact       # 32 feature tests
vendor/bin/pint --format agent   # code style
```

---

## 8. Notes and next steps

- **Tailwind via CDN:** the template used the Tailwind browser build, and that is kept here. For production, consider compiling Tailwind through the project's existing Vite setup (`resources/css/app.css`). The browser build is intended for prototyping.
- **Performance report PDF** is generated on demand with `barryvdh/laravel-dompdf` from `resources/views/pdf/certificate-report.blade.php`. The view is A4, built with tables because dompdf has no flexbox or grid, and uses the white-background `assets/images/logo-print.png`. The public route `certificates.report.pdf` downloads it (404 when revoked); the admin route `admin.certificates.report` previews it inline. The certificate PDF itself is still uploaded. dompdf's DejaVu fonts do not shape Arabic text, so keep report data in English.
- **Interview video** is YouTube-only. The page shows the cover image and loads the YouTube player only when the visitor clicks play (`public/assets/js/youtube-embed.js`). Some videos, often music videos, are blocked from embedding by their owner and will show "Video unavailable" inside the player.
- `resources/views/welcome.blade.php` is no longer routed and can be deleted.
