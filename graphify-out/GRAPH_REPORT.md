# Graph Report - school-system  (2026-11-12)

## Corpus Check
- 236 files · ~41,463 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1540 nodes · 3734 edges · 109 communities (59 shown, 50 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 63 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `b8d23e62`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Student.php
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- QuizService.php
- Filament\Tables\Table
- Illuminate\Database\Schema\Blueprint
- Panels & Dashboard Widgets
- package.json
- Filament\Tables\Table
- Filament\Schemas\Schema
- CourseStatus
- Filament List Pages
- Filament Edit Pages
- Contact
- Illuminate\Http\Request
- Announcement
- Illuminate\Foundation\Http\FormRequest
- Laravel README Concepts
- Filament\Resources\Pages\CreateRecord
- PaymentService
- Course
- Illuminate\Database\Eloquent\Model
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Teacher
- AuditFixesTest
- Announcement
- Composer Config
- PaymentTest
- Illuminate\Database\Eloquent\Model
- Teacher/Resources/Students/StudentResource.php
- Student
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- SchoolException
- LectureVideoFields.php
- PaymentReviewed
- QuizTest
- AuditFixesTest.php
- SecurityFixesTest
- LectureVideoTest
- CreateSuperAdmin.php
- LectureVideoTest.php
- ListPayments.php
- Filament/Resources/Students/Schemas/StudentForm.php
- Illuminate\Http\Resources\Json\JsonResource
- Teacher
- bootstrap/app.php
- App\Filament\Resources\Payments\Schemas\PaymentInfolist
- StudentAuthController
- DatabaseSeeder
- SecurityHeaders
- CLAUDE.md
- TeacherForm.php
- AdminForm.php
- SchoolOverview.php
- PaymentService.php
- AnnouncementPolicy
- Quiz
- StudentAuthController.php
- ArabicApiTest
- QuizAttempt
- Filament\Tables\Table
- Contact
- AnnouncementTest
- Illuminate\Database\Eloquent\Model
- CourseCatalogServiceInterface
- QuizAttemptsRelationManager.php
- StudentProfileUpdateRequest.php
- QuizPolicy
- VdoCipherUpload.php
- PaymentStatus
- PaymentMethod
- Illuminate\Database\Migrations\Migration
- .show
- 2026_11_10_100000_add_roles_and_two_factor_to_accounts.php
- .contact
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- LectureProgressTest
- 0001_01_01_000001_create_cache_table.php
- 2026_11_12_100000_add_email_verified_at_to_students.php
- 2026_11_12_200000_add_video_to_lectures.php
- PaymentsTable
- StudentVerificationController.php
- App\Jobs\DeleteVdoCipherVideo
- App\Http\Requests\Student\StudentRegisterRequest

## God Nodes (most connected - your core abstractions)
1. `Teacher` - 55 edges
2. `t()` - 51 edges
3. `Student` - 50 edges
4. `Admin` - 47 edges
5. `Course` - 41 edges
6. `Lecture` - 40 edges
7. `Payment` - 39 edges
8. `errorText()` - 30 edges
9. `Quiz` - 27 edges
10. `QuizAttempt` - 27 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php
- `QuizTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Course.php
- `PaymentTest` --references--> `PaymentMethod`  [EXTRACTED]
  tests/Feature/PaymentTest.php → app/Models/PaymentMethod.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (109 total, 50 thin omitted)

### Community 1 - "React Student Portal"
Cohesion: 0.10
Nodes (81): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+73 more)

### Community 2 - "AdminRole"
Cohesion: 0.20
Nodes (4): AdminRole, Staff, SuperAdmin, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.18
Nodes (11): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.12
Nodes (4): AdminPolicy, LecturePolicy, PaymentMethodPolicy, PaymentPolicy

### Community 5 - "QuizService.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 6 - "Filament\Tables\Table"
Cohesion: 0.10
Nodes (13): ResetTwoFactorAction, {closure#1}(), {closure#1}(), {closure#2}(), ContactsTable, CoursesTable, LecturesTable, StudentsTable (+5 more)

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.31
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 9 - "package.json"
Cohesion: 0.10
Nodes (26): dependencies, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies, axios@^1.11.0, concurrently@^9.0.1 (+18 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (8): AdminResource, ContactResource, CourseResource, LectureResource, PaymentResource, TeacherResource, QuizzesTable, QuizResource

### Community 11 - "Filament\Schemas\Schema"
Cohesion: 0.08
Nodes (10): PhotoUpload, AdminForm, ContactForm, CourseForm, LectureForm, PaymentMethodResource, StudentForm, TeacherForm (+2 more)

### Community 12 - "CourseStatus"
Cohesion: 0.08
Nodes (9): CourseStatus, Active, Expired, Soon, CourseFactory, StudentFactory, TeacherFactory, UserFactory (+1 more)

### Community 13 - "Filament List Pages"
Cohesion: 0.09
Nodes (12): ListAdmins, ListAnnouncements, ListContacts, ListCourses, ListLectures, ListPaymentMethods, ListQuizzes, ListStudents (+4 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.08
Nodes (12): EditAdmin, EditAnnouncement, EditContact, EditCourse, EditLecture, EditPaymentMethod, EditQuiz, EditStudent (+4 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.16
Nodes (11): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 17 - "Announcement"
Cohesion: 0.18
Nodes (5): {closure#1}(), SendAnnouncementEmails, AnnouncementService, {closure#1}(), {closure#2}()

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.15
Nodes (4): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.10
Nodes (10): QuizForm, CreateAdmin, CreateCourse, CreateLecture, CreatePaymentMethod, CreateQuiz, CreateStudent, StudentResource (+2 more)

### Community 24 - "Composer Metadata"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 25 - "Composer Scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 26 - "Composer Dev Dependencies"
Cohesion: 0.25
Nodes (8): require-dev, fakerphp/faker, laravel/pail, laravel/pint, laravel/sail, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 27 - "Teacher"
Cohesion: 0.13
Nodes (7): {closure#2}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, LowercasesEmail, User

### Community 29 - "Announcement"
Cohesion: 0.12
Nodes (8): AnnouncementForm, {closure#1}(), {closure#2}(), {closure#3}(), AnnouncementResource, CreateAnnouncement, {closure#1}(), Announcement

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 32 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.31
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.08
Nodes (9): LectureResource, CreateLecture, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), StudentResource (+1 more)

### Community 34 - "Student"
Cohesion: 0.14
Nodes (4): {closure#1}(), Student, StudentPolicy, StudentAccountServiceInterface

### Community 35 - "Composer Requirements"
Cohesion: 0.33
Nodes (6): require, filament/filament, laravel/framework, laravel/sanctum, laravel/tinker, php

### Community 36 - "PSR-4 Autoload"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 40 - "Test Autoload"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 41 - "Laravel Package Discovery"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

### Community 50 - "SchoolException"
Cohesion: 0.23
Nodes (3): SchoolException, VdoCipher, {closure#3}()

### Community 51 - "LectureVideoFields.php"
Cohesion: 0.11
Nodes (15): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 52 - "PaymentReviewed"
Cohesion: 0.22
Nodes (4): QueuedEmail, NewAnnouncement, PaymentReviewed, StudentVerifyEmail

### Community 54 - "AuditFixesTest.php"
Cohesion: 0.14
Nodes (4): CreateAnnouncement, StudentResetPassword, {closure#1}(), {closure#1}()

### Community 57 - "CreateSuperAdmin.php"
Cohesion: 0.19
Nodes (3): CreateSuperAdmin, {closure#1}(), SendTestEmail

### Community 58 - "LectureVideoTest.php"
Cohesion: 0.10
Nodes (7): ListQuizzes, {closure#1}(), {closure#2}(), {closure#3}(), PanelAccessTest, StudentApiTest, TestCase

### Community 59 - "ListPayments.php"
Cohesion: 0.22
Nodes (3): {closure#2}(), {closure#4}(), ListPayments

### Community 61 - "Illuminate\Http\Resources\Json\JsonResource"
Cohesion: 0.12
Nodes (5): CatalogController, CourseResource, LectureResource, PaymentResource, TeacherResource

### Community 62 - "Teacher"
Cohesion: 0.12
Nodes (9): {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), Lecture, Teacher, TeacherPolicy, LectureServiceInterface (+1 more)

### Community 63 - "bootstrap/app.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}()

### Community 64 - "App\Filament\Resources\Payments\Schemas\PaymentInfolist"
Cohesion: 0.25
Nodes (3): {closure#2}(), {closure#3}(), PaymentInfolist

### Community 67 - "SecurityHeaders"
Cohesion: 0.21
Nodes (3): SecurityHeaders, SetLocaleFromHeader, {closure#1}()

### Community 70 - "TeacherForm.php"
Cohesion: 0.22
Nodes (4): Gender, Female, Male, {closure#1}()

### Community 71 - "AdminForm.php"
Cohesion: 0.22
Nodes (4): {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}()

### Community 73 - "PaymentService.php"
Cohesion: 0.19
Nodes (8): AlreadyEnrolledException, CourseNotEnrollableException, EnrollmentServiceInterface, EnrollmentService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 75 - "Quiz"
Cohesion: 0.22
Nodes (3): {closure#2}(), {closure#1}(), Quiz

### Community 76 - "StudentAuthController.php"
Cohesion: 0.11
Nodes (8): LecturePlaybackController, StudentAnnouncementController, {closure#1}(), StudentPasswordController, {closure#1}(), StudentPaymentController, StudentQuizController, Controller

### Community 78 - "QuizAttempt"
Cohesion: 0.19
Nodes (3): {closure#3}(), QuizAttempt, QuizAttemptPolicy

### Community 79 - "Filament\Tables\Table"
Cohesion: 0.11
Nodes (5): AdminsTable, AnnouncementResource, QuizResource, TeachersTable, AnnouncementsTable

### Community 82 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.27
Nodes (3): {closure#1}(), {closure#2}(), LectureProgress

### Community 88 - "PaymentStatus"
Cohesion: 0.20
Nodes (5): PaymentStatus, Approved, Pending, Rejected, {closure#1}()

### Community 89 - "PaymentMethod"
Cohesion: 0.29
Nodes (3): {closure#1}(), {closure#1}(), PaymentMethod

### Community 93 - "2026_11_10_100000_add_roles_and_two_factor_to_accounts.php"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 95 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 96 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 97 - "2026_11_13_300000_create_quizzes_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 98 - "2026_11_13_400000_create_announcements_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 99 - "2026_11_14_100000_create_payment_methods_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **22 isolated node(s):** `Active`, `Expired`, `Soon`, `Staff`, `SuperAdmin` (+17 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 387 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **50 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Student.php`, `Filament\Tables\Table`, `CourseStatus`, `Announcement`, `Course`, `Teacher`, `AuditFixesTest`, `Announcement`, `Teacher/Resources/Students/StudentResource.php`, `PaymentReviewed`, `AuditFixesTest.php`, `LectureVideoTest.php`, `Filament/Resources/Students/Schemas/StudentForm.php`, `StudentAuthController`, `SchoolOverview.php`, `PaymentService.php`, `StudentAuthController.php`, `Illuminate\Database\Eloquent\Model`, `.show`, `LectureProgressTest`, `.courses`?**
  _High betweenness centrality (0.064) - this node is a cross-community bridge._
- **Are the 2 inferred relationships involving `Teacher` (e.g. with `.getEloquentQuery()` and `.getEloquentQuery()`) actually correct?**
  _`Teacher` has 2 INFERRED edges - model-reasoned connections that need verification._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.09503195217480932 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Teacher/Resources/Students/StudentResource.php`, `Student`, `Illuminate\Contracts\Auth\Authenticatable`, `TeacherForm.php`, `Filament\Tables\Table`, `Teacher`, `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `Quiz`, `CourseStatus`, `Illuminate\Http\Resources\Json\JsonResource`, `CourseCatalogServiceInterface`, `Illuminate\Database\Eloquent\Model`, `LectureVideoTest.php`, `.show`, `Announcement`?**
  _High betweenness centrality (0.059) - this node is a cross-community bridge._
- **Should `Illuminate\Contracts\Auth\Authenticatable` be split into smaller, more focused modules?**
  _Cohesion score 0.12121212121212122 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Student.php`, `StudentAuthController`, `SchoolOverview.php`, `PaymentService.php`, `Filament\Tables\Table`, `StudentAuthController.php`, `CourseStatus`, `Contact`, `Illuminate\Database\Eloquent\Model`, `CourseCatalogServiceInterface`, `QuizTest`, `AuditFixesTest.php`, `LectureVideoTest.php`, `Teacher`, `Illuminate\Http\Resources\Json\JsonResource`, `Teacher`?**
  _High betweenness centrality (0.051) - this node is a cross-community bridge._