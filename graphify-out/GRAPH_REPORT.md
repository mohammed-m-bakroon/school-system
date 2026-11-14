# Graph Report - school-system  (2026-11-14)

## Corpus Check
- 240 files · ~43,335 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1569 nodes · 3803 edges · 91 communities (53 shown, 38 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 48 edges (avg confidence: 0.84)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `bed290b6`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Student
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- SchoolException
- Filament\Tables\Table
- Illuminate\Database\Schema\Blueprint
- Panels & Dashboard Widgets
- package.json
- Filament\Tables\Table
- PaymentMethodResource
- CourseStatus
- Filament List Pages
- Filament Edit Pages
- Contact
- Illuminate\Http\Request
- StudentResource
- Illuminate\Foundation\Http\FormRequest
- Laravel README Concepts
- Filament\Resources\Pages\CreateRecord
- LowercasesEmail.php
- CoursePolicy
- Illuminate\Database\Eloquent\Model
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Teacher
- AuditFixesTest
- Composer Config
- PaymentTest
- Illuminate\Database\Eloquent\Model
- Teacher/Resources/Students/StudentResource.php
- ContactResource
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- SchoolException
- LectureVideoFields.php
- Announcement
- QuizTest
- SecurityFixesTest
- LectureVideoTest
- CreateSuperAdmin.php
- TestCase
- Illuminate\Http\Resources\Json\JsonResource
- Lecture
- bootstrap/app.php
- PaymentResource
- StudentAuthController
- DatabaseSeeder
- AdminPolicy
- CLAUDE.md
- Filament\Schemas\Schema
- AdminForm.php
- Course
- Quiz
- StudentAuthController.php
- QuizAttempt
- QuizResource
- TestCase
- StudentPolicy
- QuizAttemptsRelationManager.php
- PaymentMethod
- PaymentMethod
- Illuminate\Database\Migrations\Migration
- 2026_11_10_100000_add_roles_and_two_factor_to_accounts.php
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- 0001_01_01_000001_create_cache_table.php
- 2026_11_12_100000_add_email_verified_at_to_students.php
- 2026_11_12_200000_add_video_to_lectures.php
- CourseStatusTest.php
- App\Jobs\DeleteVdoCipherVideo

## God Nodes (most connected - your core abstractions)
1. `Student` - 80 edges
2. `Teacher` - 75 edges
3. `Admin` - 68 edges
4. `Course` - 64 edges
5. `t()` - 54 edges
6. `Lecture` - 45 edges
7. `Payment` - 42 edges
8. `errorText()` - 30 edges
9. `Announcement` - 29 edges
10. `Quiz` - 27 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php
- `QuizTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Student.php
- `LectureProgressTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Course.php
- `PaymentTest` --references--> `PaymentMethod`  [EXTRACTED]
  tests/Feature/PaymentTest.php → app/Models/PaymentMethod.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (91 total, 38 thin omitted)

### Community 0 - "Student"
Cohesion: 0.15
Nodes (3): {closure#1}(), Student, StudentAccountService

### Community 1 - "React Student Portal"
Cohesion: 0.07
Nodes (94): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+86 more)

### Community 2 - "AdminRole"
Cohesion: 0.12
Nodes (8): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.10
Nodes (5): ContactPolicy, LecturePolicy, PaymentMethodPolicy, PaymentPolicy, TeacherPolicy

### Community 5 - "SchoolException"
Cohesion: 0.13
Nodes (9): AlreadyEnrolledException, CourseNotEnrollableException, SchoolException, Enrollment, EnrollmentService, {closure#1}(), {closure#2}(), {closure#3}() (+1 more)

### Community 6 - "Filament\Tables\Table"
Cohesion: 0.09
Nodes (14): ResetTwoFactorAction, {closure#1}(), {closure#1}(), {closure#2}(), CoursesTable, LecturesTable, StudentsTable, {closure#1}() (+6 more)

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.31
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 8 - "Panels & Dashboard Widgets"
Cohesion: 0.11
Nodes (4): TeacherOverview, SchoolOverview, AdminPanelProvider, TeacherPanelProvider

### Community 9 - "package.json"
Cohesion: 0.09
Nodes (30): dependencies, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies (+22 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.10
Nodes (9): AnnouncementForm, AdminResource, AdminsTable, AnnouncementResource, LectureResource, TeachersTable, TeacherResource, AnnouncementsTable (+1 more)

### Community 12 - "CourseStatus"
Cohesion: 0.15
Nodes (4): CourseFactory, StudentFactory, TeacherFactory, UserFactory

### Community 13 - "Filament List Pages"
Cohesion: 0.06
Nodes (16): ListAdmins, ListAnnouncements, ListContacts, ListCourses, ListLectures, ListPaymentMethods, {closure#2}(), {closure#4}() (+8 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.08
Nodes (12): EditAdmin, EditAnnouncement, EditContact, EditCourse, EditLecture, EditPaymentMethod, EditQuiz, EditStudent (+4 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.09
Nodes (14): SecurityHeaders, SetLocaleFromHeader, AppServiceProvider, {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.10
Nodes (7): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest, Contact, ContactService, ContactServiceInterface

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.10
Nodes (10): CreateAdmin, CreateAnnouncement, CourseResource, CreateCourse, CreateLecture, CreatePaymentMethod, CreateQuiz, CreateStudent (+2 more)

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
Cohesion: 0.11
Nodes (9): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, LowercasesEmail, Teacher (+1 more)

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 32 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.18
Nodes (6): {closure#1}(), {closure#2}(), CreateLecture, {closure#3}(), {closure#4}(), QuizQuestion

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.11
Nodes (8): LectureResource, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), StudentResource, StudentsTable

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

### Community 51 - "LectureVideoFields.php"
Cohesion: 0.11
Nodes (15): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 52 - "Announcement"
Cohesion: 0.08
Nodes (11): {closure#1}(), SendAnnouncementEmails, Announcement, QueuedEmail, NewAnnouncement, PaymentReviewed, StudentVerifyEmail, AnnouncementPolicy (+3 more)

### Community 58 - "TestCase"
Cohesion: 0.09
Nodes (10): CourseStatus, Active, Expired, Soon, StudentResetPassword, {closure#1}(), {closure#1}(), {closure#2}() (+2 more)

### Community 61 - "Illuminate\Http\Resources\Json\JsonResource"
Cohesion: 0.13
Nodes (4): CatalogController, CourseResource, LectureResource, TeacherResource

### Community 62 - "Lecture"
Cohesion: 0.15
Nodes (4): {closure#8}(), Lecture, LectureServiceInterface, LectureService

### Community 63 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 65 - "StudentAuthController"
Cohesion: 0.14
Nodes (5): StudentAuthController, StudentProfileUpdateRequest, StudentRegisterRequest, StudentResource, StudentAccountServiceInterface

### Community 70 - "Filament\Schemas\Schema"
Cohesion: 0.07
Nodes (11): PhotoUpload, AdminForm, ContactForm, CourseForm, LectureForm, PaymentInfolist, StudentForm, {closure#1}() (+3 more)

### Community 71 - "AdminForm.php"
Cohesion: 0.07
Nodes (11): CreateSuperAdmin, Gender, Female, Male, {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}() (+3 more)

### Community 73 - "Course"
Cohesion: 0.18
Nodes (3): {closure#1}(), {closure#2}(), Course

### Community 75 - "Quiz"
Cohesion: 0.18
Nodes (4): {closure#2}(), {closure#1}(), Quiz, QuizPolicy

### Community 76 - "StudentAuthController.php"
Cohesion: 0.11
Nodes (9): LecturePlaybackController, {closure#1}(), StudentAnnouncementController, StudentPasswordController, StudentPaymentController, StudentQuizController, StudentVerificationController, Controller (+1 more)

### Community 78 - "QuizAttempt"
Cohesion: 0.13
Nodes (6): {closure#3}(), QuizAttempt, QuizAttemptPolicy, {closure#1}(), {closure#2}(), {closure#3}()

### Community 79 - "QuizResource"
Cohesion: 0.12
Nodes (5): QuizForm, QuizResource, QuizzesTable, CreateQuiz, QuizResource

### Community 81 - "TestCase"
Cohesion: 0.06
Nodes (6): AnnouncementTest, ArabicApiTest, LectureProgressTest, PanelAccessTest, StudentApiTest, TestCase

### Community 87 - "PaymentMethod"
Cohesion: 0.14
Nodes (5): VdoCipherUpload, {closure#1}(), {closure#1}(), {closure#1}(), PaymentMethod

### Community 89 - "PaymentMethod"
Cohesion: 0.20
Nodes (3): PaymentResource, EnrollmentServiceInterface, PaymentService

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

### Community 106 - "App\Jobs\DeleteVdoCipherVideo"
Cohesion: 0.25
Nodes (4): DeleteVdoCipherVideo, {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **22 isolated node(s):** `Staff`, `SuperAdmin`, `Approved`, `Pending`, `Rejected` (+17 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 399 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **38 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `SchoolException`, `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `CourseStatus`, `Filament List Pages`, `LowercasesEmail.php`, `Illuminate\Database\Eloquent\Model`, `Teacher`, `AuditFixesTest`, `PaymentTest`, `Teacher/Resources/Students/StudentResource.php`, `SchoolException`, `Announcement`, `QuizTest`, `TestCase`, `Lecture`, `StudentAuthController`, `AdminForm.php`, `Course`, `Quiz`, `StudentAuthController.php`, `QuizAttempt`, `TestCase`, `StudentPolicy`, `PaymentMethod`?**
  _High betweenness centrality (0.114) - this node is a cross-community bridge._
- **What connects `Staff`, `SuperAdmin`, `Approved` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.07148760330578513 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Illuminate\Contracts\Auth\Authenticatable`, `SchoolException`, `Filament\Tables\Table`, `Filament\Tables\Table`, `CourseStatus`, `Contact`, `LowercasesEmail.php`, `Illuminate\Database\Eloquent\Model`, `Teacher/Resources/Students/StudentResource.php`, `LectureVideoFields.php`, `Announcement`, `TestCase`, `Illuminate\Http\Resources\Json\JsonResource`, `Lecture`, `Filament\Schemas\Schema`, `AdminForm.php`, `Quiz`, `QuizAttempt`, `QuizResource`, `TestCase`?**
  _High betweenness centrality (0.075) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.12043010752688173 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Illuminate\Database\Eloquent\Model`, `StudentAuthController`, `Student`, `SchoolException`, `Filament\Tables\Table`, `StudentAuthController.php`, `Filament List Pages`, `CourseStatus`, `Contact`, `TestCase`, `QuizTest`, `CoursePolicy`, `PaymentMethod`, `PaymentMethod`, `TestCase`, `Teacher`, `Illuminate\Http\Resources\Json\JsonResource`, `PaymentTest`?**
  _High betweenness centrality (0.072) - this node is a cross-community bridge._
- **Should `Payment` be split into smaller, more focused modules?**
  _Cohesion score 0.12615384615384614 - nodes in this community are weakly interconnected._