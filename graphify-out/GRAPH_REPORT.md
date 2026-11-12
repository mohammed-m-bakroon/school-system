# Graph Report - school-system  (2026-11-12)

## Corpus Check
- 232 files · ~41,048 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1520 nodes · 3691 edges · 106 communities (59 shown, 47 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 63 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `02034736`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- UniqueAccountEmail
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
- TeacherResource
- CourseStatus
- Filament List Pages
- Filament Edit Pages
- Contact
- Illuminate\Http\Request
- Announcement
- App\Http\Controllers\Api\StudentPasswordController
- Laravel README Concepts
- Filament\Resources\Pages\CreateRecord
- Illuminate\Http\JsonResponse
- Course
- Illuminate\Database\Eloquent\Model
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Teacher
- AuditFixesTest
- LectureService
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
- ContactResource
- LectureVideoTest.php
- ListPayments.php
- Filament/Resources/Students/Schemas/StudentForm.php
- Illuminate\Http\Resources\Json\JsonResource
- App\Models\Lecture
- bootstrap/app.php
- App\Filament\Resources\Payments\Schemas\PaymentInfolist
- StudentAuthController
- DatabaseSeeder
- App\Enums\LectureVideoType
- CLAUDE.md
- PaymentMethodResource.php
- AdminForm.php
- AdminPolicy
- PaymentService.php
- AnnouncementPolicy
- Quiz
- StudentAuthController.php
- ArabicApiTest
- QuizAttempt
- LectureResource
- Contact
- AnnouncementTest
- Illuminate\Database\Eloquent\Model
- Teacher/Resources/Quizzes/QuizResource.php
- QuizAttemptsRelationManager.php
- StudentPolicy
- QuizPolicy
- VdoCipherUpload.php
- PaymentStatus
- LecturePolicy
- Illuminate\Database\Migrations\Migration
- 2026_11_10_100000_add_roles_and_two_factor_to_accounts.php
- StudentApiTest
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
- StudentForm

## God Nodes (most connected - your core abstractions)
1. `Teacher` - 56 edges
2. `t()` - 51 edges
3. `Student` - 49 edges
4. `Admin` - 48 edges
5. `Payment` - 42 edges
6. `Course` - 42 edges
7. `Lecture` - 41 edges
8. `errorText()` - 30 edges
9. `QuizAttempt` - 27 edges
10. `Quiz` - 27 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `QuizTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Course.php
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php
- `QuizTest` --references--> `Quiz`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Quiz.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (106 total, 47 thin omitted)

### Community 0 - "UniqueAccountEmail"
Cohesion: 0.09
Nodes (4): CreateSuperAdmin, {closure#1}(), UniqueAccountEmail, StudentAccountService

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
Cohesion: 0.14
Nodes (3): PaymentMethodPolicy, PaymentPolicy, TeacherPolicy

### Community 5 - "QuizService.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 6 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (19): ResetTwoFactorAction, AdminsTable, {closure#1}(), {closure#1}(), {closure#2}(), ContactsTable, CoursesTable, LecturesTable (+11 more)

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.31
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 8 - "Panels & Dashboard Widgets"
Cohesion: 0.10
Nodes (4): TeacherOverview, SchoolOverview, AdminPanelProvider, TeacherPanelProvider

### Community 9 - "package.json"
Cohesion: 0.10
Nodes (26): dependencies, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies, axios@^1.11.0, concurrently@^9.0.1 (+18 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.09
Nodes (10): AnnouncementForm, AdminResource, AdminForm, AnnouncementResource, CourseResource, CourseForm, PaymentResource, QuizResource (+2 more)

### Community 11 - "TeacherResource"
Cohesion: 0.10
Nodes (6): LectureForm, PaymentMethodResource, StudentForm, TeacherForm, TeacherResource, LectureForm

### Community 12 - "CourseStatus"
Cohesion: 0.09
Nodes (9): CourseStatus, Active, Expired, Soon, CourseFactory, StudentFactory, TeacherFactory, UserFactory (+1 more)

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (14): ListAdmins, ListAnnouncements, ListContacts, ListCourses, ListLectures, ListPaymentMethods, ListPayments, ListQuizzes (+6 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.08
Nodes (12): EditAdmin, EditAnnouncement, EditContact, EditCourse, EditLecture, EditPaymentMethod, EditQuiz, EditStudent (+4 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.09
Nodes (14): SecurityHeaders, SetLocaleFromHeader, AppServiceProvider, {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 17 - "Announcement"
Cohesion: 0.15
Nodes (6): {closure#1}(), Announcement, AnnouncementService, {closure#1}(), {closure#2}(), {closure#3}()

### Community 18 - "App\Http\Controllers\Api\StudentPasswordController"
Cohesion: 0.08
Nodes (8): StudentPasswordController, StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, {closure#1}(), StudentProfileUpdateRequest, StudentRegisterRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.08
Nodes (11): CreateAdmin, CreateAnnouncement, CreateCourse, CreateLecture, CreatePaymentMethod, CreateQuiz, CreateStudent, StudentResource (+3 more)

### Community 21 - "Illuminate\Http\JsonResponse"
Cohesion: 0.15
Nodes (3): StudentPaymentController, PaymentResource, PaymentService

### Community 22 - "Course"
Cohesion: 0.12
Nodes (3): {closure#1}(), Course, CoursePolicy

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
Nodes (7): {closure#2}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, LowercasesEmail, Teacher

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 31 - "PaymentTest"
Cohesion: 0.12
Nodes (5): {closure#1}(), {closure#1}(), {closure#1}(), PaymentMethod, PaymentTest

### Community 32 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.31
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.09
Nodes (8): LectureResource, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), StudentResource, StudentsTable

### Community 34 - "Student"
Cohesion: 0.19
Nodes (3): Student, User, StudentAccountServiceInterface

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
Cohesion: 0.16
Nodes (14): LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 54 - "AuditFixesTest.php"
Cohesion: 0.24
Nodes (3): StudentResetPassword, {closure#1}(), {closure#1}()

### Community 58 - "LectureVideoTest.php"
Cohesion: 0.15
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), PanelAccessTest, TestCase

### Community 60 - "Filament/Resources/Students/Schemas/StudentForm.php"
Cohesion: 0.22
Nodes (4): Gender, Female, Male, {closure#1}()

### Community 61 - "Illuminate\Http\Resources\Json\JsonResource"
Cohesion: 0.15
Nodes (4): CatalogController, CourseResource, LectureResource, TeacherResource

### Community 62 - "App\Models\Lecture"
Cohesion: 0.16
Nodes (7): DeleteVdoCipherVideo, {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), Lecture, LectureServiceInterface

### Community 63 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 64 - "App\Filament\Resources\Payments\Schemas\PaymentInfolist"
Cohesion: 0.25
Nodes (3): {closure#2}(), {closure#3}(), PaymentInfolist

### Community 67 - "App\Enums\LectureVideoType"
Cohesion: 0.20
Nodes (3): {closure#1}(), LectureVideoFields, {closure#1}()

### Community 71 - "AdminForm.php"
Cohesion: 0.22
Nodes (4): {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}()

### Community 73 - "PaymentService.php"
Cohesion: 0.18
Nodes (9): AlreadyEnrolledException, CourseNotEnrollableException, SchoolException, EnrollmentServiceInterface, EnrollmentService, {closure#1}(), {closure#2}(), {closure#3}() (+1 more)

### Community 75 - "Quiz"
Cohesion: 0.23
Nodes (3): {closure#2}(), {closure#1}(), Quiz

### Community 76 - "StudentAuthController.php"
Cohesion: 0.13
Nodes (5): LecturePlaybackController, StudentAnnouncementController, StudentQuizController, StudentVerificationController, Controller

### Community 78 - "QuizAttempt"
Cohesion: 0.21
Nodes (3): {closure#3}(), QuizAttempt, QuizAttemptPolicy

### Community 80 - "Contact"
Cohesion: 0.18
Nodes (4): Contact, ContactPolicy, ContactService, ContactServiceInterface

### Community 82 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), Enrollment

### Community 83 - "Teacher/Resources/Quizzes/QuizResource.php"
Cohesion: 0.19
Nodes (3): QuizForm, CreateQuiz, QuizResource

### Community 88 - "PaymentStatus"
Cohesion: 0.22
Nodes (5): PaymentStatus, Approved, Pending, Rejected, {closure#1}()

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
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 382 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **47 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `CourseStatus`, `Announcement`, `Illuminate\Http\JsonResponse`, `Course`, `Illuminate\Database\Eloquent\Model`, `Teacher`, `AuditFixesTest`, `Teacher/Resources/Students/StudentResource.php`, `QuizTest`, `AuditFixesTest.php`, `LectureVideoTest.php`, `Filament/Resources/Students/Schemas/StudentForm.php`, `StudentAuthController`, `PaymentService.php`, `StudentAuthController.php`, `StudentPolicy`, `LectureProgressTest`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Are the 2 inferred relationships involving `Teacher` (e.g. with `.getEloquentQuery()` and `.getEloquentQuery()`) actually correct?**
  _`Teacher` has 2 INFERRED edges - model-reasoned connections that need verification._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `UniqueAccountEmail` be split into smaller, more focused modules?**
  _Cohesion score 0.09425287356321839 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Illuminate\Contracts\Auth\Authenticatable`, `Filament\Tables\Table`, `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `CourseStatus`, `Contact`, `Announcement`, `Illuminate\Database\Eloquent\Model`, `LectureService`, `Teacher/Resources/Students/StudentResource.php`, `Student`, `AuditFixesTest.php`, `LectureVideoTest.php`, `Illuminate\Http\Resources\Json\JsonResource`, `App\Models\Lecture`, `PaymentMethodResource.php`, `Quiz`, `Illuminate\Database\Eloquent\Model`, `Teacher/Resources/Quizzes/QuizResource.php`?**
  _High betweenness centrality (0.056) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.09503195217480932 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Student`, `Panels & Dashboard Widgets`, `PaymentService.php`, `Filament\Tables\Table`, `StudentAuthController.php`, `CourseStatus`, `Contact`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Http\JsonResponse`, `QuizTest`, `AuditFixesTest.php`, `LectureVideoTest.php`, `Illuminate\Http\Resources\Json\JsonResource`, `App\Models\Lecture`?**
  _High betweenness centrality (0.041) - this node is a cross-community bridge._