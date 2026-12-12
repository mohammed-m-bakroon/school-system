# School System

**One platform for a whole school, built Arabic-first.** Admins run the school, teachers run their courses, and
students watch lectures, take quizzes, hand in assignments and pay. All of it runs as three apps on one Laravel
codebase.

Laravel 12 · Filament 4 · React 19 · Sanctum · MySQL · VdoCipher · PHPUnit

![Student site home page, in Arabic](docs/screenshots/school-1.jpg)

## Three apps, one codebase

| App | For | Built with | What it does |
|---|---|---|---|
| **Admin panel** (`/admin`) | School staff | Filament 4 | Students, teachers, admins, courses, lectures, quizzes, course files, announcements, messages, payment methods and payment review |
| **Teacher panel** (`/teacher`) | Teachers | Filament 4 | Their own courses only: lectures, quizzes, assignments, materials, announcements, a gradebook, lecture engagement and chat with students |
| **Student site** (`/`) | Students | React 19 on a Sanctum API | Course catalog, enrolment and payment, protected video lectures, quizzes, assignments, grades, certificates, announcements and chat, in Arabic or English, with offline support |

## Screenshots

| | |
|---|---|
| ![Admin dashboard](docs/screenshots/school-2.jpg) | ![Quizzes with results and averages](docs/screenshots/school-3.jpg) |
| Admin dashboard: people, unread messages, payments to review, revenue | Quizzes with results and averages |
| ![Teacher page on the student site, Arabic, offline banner](docs/screenshots/school-4.jpg) | ![Student site home page](docs/screenshots/school-1.jpg) |
| Teacher page on the student site, right to left, shown from the offline copy | Student site home page |

## Features

**Learning**
- Courses with lectures, course files and announcements; a course is shown as coming soon, open or expired.
- Protected video through **VdoCipher**: playback credentials are requested each time the student presses play, so
  access ends as soon as the enrolment does. Large uploads go to VdoCipher from a dedicated, long-running queue.
- Watch progress per lecture, with a limit on how much one watch report can add.
- Quizzes **graded on the server**: correct answers never reach the browser while a quiz is open, with a short grace
  period after the deadline for slow connections.
- Assignments with submissions and grading, plus email notifications when work is graded.
- Certificates issued by the teacher, each with a short code that cannot be misread (`K7QM-4XPA-9RTD`) and a public
  verification page. A revoked certificate's link stops working.
- One-to-one chat between a student and the teachers of their courses; it ends when the enrolment ends.

**Running the school**
- Manual payments: the student pays by bank transfer, e-wallet or cash and uploads proof; an admin approves or
  rejects it. Approval is the only way into a paid course, apart from an admin enrolling the student directly.
- Teacher gradebook: lectures completed, best quiz scores, assignment grades and certificate per student, with
  "behind" and "inactive" flags.
- Admin roles (super admin, staff) and two-factor sign-in for the panels.
- Nightly encrypted backups of the database and private files, with cleanup and an email if a backup is missing
  ([`docs/backups.md`](docs/backups.md)).

## Decisions worth knowing

- **Rules live in the database.** "One enrolment per student per course" is a unique index, not only a PHP check.
  The database decides, so a double click or two requests at the same moment cannot create a duplicate.
  ([`EnrollmentService`](app/Services/EnrollmentService.php))
- **No N+1 queries, and a test proves it.** `QueryCountTest` seeds 2 and then 6 of everything and fails if any
  student API endpoint or panel page runs more queries with more data. The gradebook loads one grouped query per kind
  of work for the whole course, never one per student.
- **Thin controllers, logic in services.** Each area has a service (`PaymentService`, `QuizService`,
  `CertificateService`, ...) and access is checked by a policy per model, so the API and both panels share the same
  rules.
- **Concurrency handled where money and grades change.** Payment approval and quiz submission lock the row first,
  so two clicks or two admins cannot apply the same change twice.
- **Strict security headers.** The React site runs under a Content Security Policy that only allows its own built
  scripts and the video players; HSTS is sent over HTTPS only.
- **Arabic first.** The panels and the student site are bilingual, right to left included, and the API answers in
  the language the app asks for.
- **Works on a weak connection.** A service worker keeps the student site and the student's last-seen data on the
  phone, so pages still open offline.

## Run it locally

Requires PHP 8.2+, Composer, Node.js and MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
npm install
php artisan school:create-admin   # creates the first super admin; the password is asked at a hidden prompt
composer run dev                  # web server, both queues, logs and Vite together
```

| URL | Serves |
|---|---|
| `http://127.0.0.1:8000` | Student site |
| `http://127.0.0.1:8000/admin` | Admin panel |
| `http://127.0.0.1:8000/teacher` | Teacher panel |

Video playback and uploads need a VdoCipher key (`VDOCIPHER_API_SECRET` in `.env`). Emails need the `MAIL_*`
settings; locally any SMTP catcher works.

## Tests

```bash
composer test
```

200+ feature tests cover enrolment, payments, quizzes, assignments, the gradebook, chat, video upload and playback,
watch progress, roles and two-factor sign-in, panel access, the Arabic API, backups, security fixes and query counts.

## Deployment

[`docs/deployment.md`](docs/deployment.md) lists the commands to run on every update, why OPcache must be on
(about 1.2 s per request without it, about 0.25 s with it and the cache commands), and how the offline service
worker is versioned.
