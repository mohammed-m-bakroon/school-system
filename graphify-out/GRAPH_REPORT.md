# Graph Report - school-system  (2026-11-16)

## Corpus Check
- 251 files · ~48,377 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1692 nodes · 4111 edges · 111 communities (56 shown, 55 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 64 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `53dc897c`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Student
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- Lecture
- Filament\Tables\Table
- Illuminate\Database\Schema\Blueprint
- Illuminate\Database\Eloquent\Model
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
- Lecture
- CoursePolicy
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Teacher
- AuditFixesTest
- AuditFixesTest.php
- Composer Config
- PaymentTest
- QuizQuestion
- Teacher/Resources/Students/StudentResource.php
- ContactResource
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- AdminPanelProvider.php
- QuizForm.php
- PaymentReviewed
- WatchProgressTest
- LectureProgress
- SecurityFixesTest
- LectureVideoTest
- CreateSuperAdmin.php
- AdminResource
- Certificate
- Announcement
- CourseCatalogServiceInterface
- api.php
- Teacher/Resources/Students/Tables/StudentsTable.php
- PaymentResource
- StudentAuthController
- DatabaseSeeder
- AdminPolicy
- CLAUDE.md
- Filament\Schemas\Schema
- QuizTest
- PaymentService
- Course
- App\Filament\Teacher\Widgets\TeacherOverview
- Quiz
- Controller
- QuizPolicy
- Illuminate\Http\JsonResponse
- QuizResource
- AnnouncementTest
- TestCase
- LectureResource
- LectureResource
- QuizAttemptsRelationManager.php
- LecturePolicy
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- PaymentMethod
- Illuminate\Database\Migrations\Migration
- AnnouncementPolicy
- 2026_11_10_100000_add_roles_and_two_factor_to_accounts.php
- StudentResource
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- ContactServiceInterface
- 0001_01_01_000001_create_cache_table.php
- 2026_11_12_100000_add_email_verified_at_to_students.php
- 2026_11_12_200000_add_video_to_lectures.php
- CourseStatusTest.php
- .enrollments
- QuizAttemptPolicy
- LectureProgressTest
- 2026_11_16_200000_add_issued_by_to_certificates.php
- Announcement.php
- StudentsTable

## God Nodes (most connected - your core abstractions)
1. `Student` - 79 edges
2. `Teacher` - 70 edges
3. `Admin` - 66 edges
4. `Course` - 65 edges
5. `t()` - 57 edges
6. `Payment` - 42 edges
7. `Lecture` - 38 edges
8. `errorText()` - 30 edges
9. `Announcement` - 29 edges
10. `SchoolException` - 28 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php
- `QuizTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Student.php
- `PaymentTest` --references--> `PaymentMethod`  [EXTRACTED]
  tests/Feature/PaymentTest.php → app/Models/PaymentMethod.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (111 total, 55 thin omitted)

### Community 0 - "Student"
Cohesion: 0.09
Nodes (6): CreateSuperAdmin, {closure#2}(), Student, UniqueAccountEmail, StudentAccountServiceInterface, StudentAccountService

### Community 1 - "React Student Portal"
Cohesion: 0.06
Nodes (111): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+103 more)

### Community 2 - "AdminRole"
Cohesion: 0.12
Nodes (8): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.15
Nodes (3): ContactPolicy, PaymentPolicy, TeacherPolicy

### Community 5 - "Lecture"
Cohesion: 0.06
Nodes (17): AlreadyEnrolledException, CourseNotEnrollableException, SchoolException, VdoCipherUpload, EnrollmentService, {closure#1}(), {closure#2}(), {closure#3}() (+9 more)

### Community 6 - "Filament\Tables\Table"
Cohesion: 0.15
Nodes (8): {closure#1}(), CoursesTable, LecturesTable, StudentsTable, {closure#1}(), {closure#2}(), {closure#3}(), LecturesTable

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.31
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 8 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.17
Nodes (6): {closure#1}(), {closure#2}(), ResetTwoFactorAction, {closure#1}(), {closure#2}(), Contact

### Community 9 - "package.json"
Cohesion: 0.09
Nodes (30): dependencies, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies (+22 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.10
Nodes (10): AnnouncementForm, AdminsTable, AnnouncementResource, ContactsTable, CourseResource, TeachersTable, TeacherResource, AnnouncementsTable (+2 more)

### Community 12 - "CourseStatus"
Cohesion: 0.15
Nodes (4): CourseFactory, StudentFactory, TeacherFactory, UserFactory

### Community 13 - "Filament List Pages"
Cohesion: 0.08
Nodes (13): ListAdmins, ListAnnouncements, ListContacts, ListCourses, ListLectures, ListPaymentMethods, ListQuizzes, ListStudents (+5 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.08
Nodes (12): EditAdmin, EditAnnouncement, EditContact, EditCourse, EditLecture, EditPaymentMethod, EditQuiz, EditStudent (+4 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.08
Nodes (14): LectureResource, PaymentResource, AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}() (+6 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.11
Nodes (6): {closure#1}(), StudentPasswordController, StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.12
Nodes (9): CreateAdmin, CreateAnnouncement, CreateCourse, CreateLecture, CreatePaymentMethod, CreateQuiz, CreateStudent, CreateTeacher (+1 more)

### Community 21 - "Lecture"
Cohesion: 0.13
Nodes (7): DeleteVdoCipherVideo, {closure#1}(), {closure#2}(), {closure#3}(), Lecture, LectureServiceInterface, LectureService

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
Cohesion: 0.10
Nodes (10): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, {closure#1}(), LowercasesEmail (+2 more)

### Community 29 - "AuditFixesTest.php"
Cohesion: 0.09
Nodes (9): CourseStatus, Active, Expired, Soon, CreateLecture, StudentResetPassword, {closure#1}(), {closure#1}() (+1 more)

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 32 - "QuizQuestion"
Cohesion: 0.43
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#3}(), {closure#4}(), {closure#6}() (+6 more)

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

### Community 51 - "QuizForm.php"
Cohesion: 0.08
Nodes (19): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+11 more)

### Community 52 - "PaymentReviewed"
Cohesion: 0.15
Nodes (5): {closure#1}(), QueuedEmail, NewAnnouncement, PaymentReviewed, StudentVerifyEmail

### Community 59 - "Certificate"
Cohesion: 0.16
Nodes (3): Certificate, CertificateIssued, CertificateService

### Community 60 - "Announcement"
Cohesion: 0.20
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), SendAnnouncementEmails, Announcement, AnnouncementService, {closure#1}(), {closure#2}()

### Community 61 - "CourseCatalogServiceInterface"
Cohesion: 0.18
Nodes (4): CatalogController, CourseResource, TeacherResource, CourseCatalogServiceInterface

### Community 62 - "api.php"
Cohesion: 0.18
Nodes (3): {closure#8}(), LearningProgressController, LecturePlaybackController

### Community 63 - "Teacher/Resources/Students/Tables/StudentsTable.php"
Cohesion: 0.18
Nodes (10): {closure#10}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#5}(), {closure#7}() (+2 more)

### Community 64 - "PaymentResource"
Cohesion: 0.09
Nodes (6): {closure#2}(), {closure#4}(), ListPayments, PaymentResource, PaymentInfolist, PaymentsTable

### Community 65 - "StudentAuthController"
Cohesion: 0.13
Nodes (5): StudentAuthController, {closure#1}(), StudentProfileUpdateRequest, StudentRegisterRequest, StudentResource

### Community 70 - "Filament\Schemas\Schema"
Cohesion: 0.06
Nodes (16): Gender, Female, Male, PhotoUpload, {closure#1}(), {closure#7}(), {closure#8}(), ContactForm (+8 more)

### Community 72 - "PaymentService"
Cohesion: 0.20
Nodes (4): {closure#1}(), StudentPaymentController, EnrollmentServiceInterface, PaymentService

### Community 73 - "Course"
Cohesion: 0.14
Nodes (3): {closure#1}(), {closure#2}(), Course

### Community 75 - "Quiz"
Cohesion: 0.29
Nodes (3): {closure#2}(), {closure#1}(), Quiz

### Community 76 - "Controller"
Cohesion: 0.17
Nodes (4): {closure#1}(), StudentAnnouncementController, StudentVerificationController, Controller

### Community 78 - "Illuminate\Http\JsonResponse"
Cohesion: 0.17
Nodes (5): {closure#3}(), StudentQuizController, QuizAttempt, {closure#3}(), QuizService

### Community 79 - "QuizResource"
Cohesion: 0.12
Nodes (4): QuizForm, QuizResource, CreateQuiz, QuizResource

### Community 81 - "TestCase"
Cohesion: 0.11
Nodes (6): ArabicApiTest, {closure#1}(), {closure#2}(), {closure#3}(), PanelAccessTest, TestCase

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 87 - "PaymentMethod"
Cohesion: 0.17
Nodes (4): {closure#1}(), {closure#1}(), PaymentMethod, PaymentMethodPolicy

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
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 427 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **55 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Lecture`, `Filament\Tables\Table`, `CourseStatus`, `Illuminate\Foundation\Http\FormRequest`, `Teacher`, `AuditFixesTest`, `AuditFixesTest.php`, `PaymentTest`, `WatchProgressTest`, `LectureProgress`, `Announcement`, `api.php`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `PaymentResource`, `StudentAuthController`, `Filament\Schemas\Schema`, `QuizTest`, `PaymentService`, `Course`, `App\Filament\Teacher\Widgets\TeacherOverview`, `Quiz`, `Controller`, `Illuminate\Http\JsonResponse`, `TestCase`, `.enrollments`, `LectureProgressTest`?**
  _High betweenness centrality (0.103) - this node is a cross-community bridge._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Student` be split into smaller, more focused modules?**
  _Cohesion score 0.09206349206349207 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Student`, `Illuminate\Contracts\Auth\Authenticatable`, `Filament\Tables\Table`, `Filament\Tables\Table`, `CourseStatus`, `Contact`, `Lecture`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `AuditFixesTest.php`, `Teacher/Resources/Students/StudentResource.php`, `AdminPanelProvider.php`, `QuizForm.php`, `Announcement`, `CourseCatalogServiceInterface`, `Filament\Schemas\Schema`, `App\Filament\Teacher\Widgets\TeacherOverview`, `Quiz`, `QuizResource`, `TestCase`, `LectureResource`?**
  _High betweenness centrality (0.075) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.058478931140801646 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Student`, `Lecture`, `Illuminate\Database\Eloquent\Model`, `Filament\Tables\Table`, `CourseStatus`, `Contact`, `CoursePolicy`, `Teacher`, `AuditFixesTest.php`, `PaymentTest`, `CourseCatalogServiceInterface`, `PaymentResource`, `StudentAuthController`, `QuizTest`, `PaymentService`, `App\Filament\Teacher\Widgets\TeacherOverview`, `Illuminate\Http\JsonResponse`, `TestCase`, `LectureProgressTest`?**
  _High betweenness centrality (0.071) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.12043010752688173 - nodes in this community are weakly interconnected._