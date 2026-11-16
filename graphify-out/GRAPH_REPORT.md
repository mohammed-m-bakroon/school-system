# Graph Report - school-system  (2026-11-16)

## Corpus Check
- 260 files · ~52,486 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1781 nodes · 4388 edges · 106 communities (59 shown, 47 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 77 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `31d3263c`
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
- Filament\Schemas\Schema
- TeacherResource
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
- AdminForm.php
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Teacher
- AuditFixesTest
- StudentResetPassword
- Composer Config
- PaymentTest
- Messages.php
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
- web.php
- App\Models\Course
- Announcement
- App\Http\Controllers\Api\CatalogController
- api.php
- Teacher/Resources/Students/Tables/StudentsTable.php
- ListPayments.php
- StudentAuthController
- DatabaseSeeder
- AdminPolicy
- CLAUDE.md
- TeacherForm.php
- Quiz
- App\Http\Controllers\Api\StudentPaymentController
- Course
- bootstrap/app.php
- Conversation
- Controller
- QuizPolicy
- ChatService.php
- 2026_11_17_100000_create_chat_tables.php
- AnnouncementTest
- TestCase
- open
- Teacher/Resources/Lectures/LectureResource.php
- LecturePolicy
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- PaymentMethod
- Illuminate\Database\Migrations\Migration
- AnnouncementPolicy
- 2026_11_10_100000_add_roles_and_two_factor_to_accounts.php
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- Contact
- 0001_01_01_000001_create_cache_table.php
- 2026_11_12_100000_add_email_verified_at_to_students.php
- 2026_11_12_200000_add_video_to_lectures.php
- CourseStatusTest.php
- ChatMessage
- LectureProgressTest
- 2026_11_16_200000_add_issued_by_to_certificates.php

## God Nodes (most connected - your core abstractions)
1. `Student` - 79 edges
2. `Teacher` - 70 edges
3. `Admin` - 66 edges
4. `Course` - 65 edges
5. `t()` - 61 edges
6. `Payment` - 42 edges
7. `Lecture` - 38 edges
8. `errorText()` - 34 edges
9. `SchoolException` - 30 edges
10. `Announcement` - 29 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php
- `QuizTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Student.php
- `LectureProgressTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Course.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (106 total, 47 thin omitted)

### Community 0 - "Student"
Cohesion: 0.12
Nodes (3): {closure#1}(), Student, StudentAccountService

### Community 1 - "React Student Portal"
Cohesion: 0.06
Nodes (119): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+111 more)

### Community 2 - "AdminRole"
Cohesion: 0.12
Nodes (8): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.12
Nodes (4): CoursePolicy, PaymentPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "Lecture"
Cohesion: 0.08
Nodes (12): AlreadyEnrolledException, CourseNotEnrollableException, SchoolException, VdoCipherUpload, EnrollmentServiceInterface, EnrollmentService, {closure#1}(), {closure#2}() (+4 more)

### Community 6 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (13): QuizAttemptsRelationManager, AdminsTable, {closure#1}(), ContactsTable, CoursesTable, LecturesTable, PaymentsTable, StudentsTable (+5 more)

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.31
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 8 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.18
Nodes (6): {closure#1}(), {closure#2}(), ResetTwoFactorAction, {closure#3}(), {closure#4}(), QuizQuestion

### Community 9 - "package.json"
Cohesion: 0.09
Nodes (30): dependencies, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies (+22 more)

### Community 10 - "Filament\Schemas\Schema"
Cohesion: 0.08
Nodes (12): AnnouncementForm, AdminResource, AdminForm, AnnouncementResource, ContactForm, CourseResource, CourseForm, PaymentResource (+4 more)

### Community 11 - "TeacherResource"
Cohesion: 0.11
Nodes (5): PaymentMethodResource, StudentForm, TeacherForm, TeacherResource, LectureForm

### Community 12 - "CourseStatus"
Cohesion: 0.07
Nodes (9): CourseStatus, Active, Expired, Soon, CourseFactory, StudentFactory, TeacherFactory, UserFactory (+1 more)

### Community 13 - "Filament List Pages"
Cohesion: 0.08
Nodes (13): ListAdmins, ListAnnouncements, ListContacts, ListCourses, ListLectures, ListPaymentMethods, ListQuizzes, ListStudents (+5 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.09
Nodes (11): EditAdmin, EditAnnouncement, EditContact, EditCourse, EditLecture, EditPaymentMethod, EditQuiz, EditStudent (+3 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.13
Nodes (14): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}() (+6 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.12
Nodes (5): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentRegisterRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.06
Nodes (14): QuizForm, CreateAdmin, CreateAnnouncement, CreateCourse, LectureResource, CreateLecture, CreatePaymentMethod, CreateQuiz (+6 more)

### Community 21 - "Lecture"
Cohesion: 0.12
Nodes (8): DeleteVdoCipherVideo, {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), Lecture, LectureServiceInterface, LectureService

### Community 22 - "AdminForm.php"
Cohesion: 0.08
Nodes (11): CreateSuperAdmin, Gender, Female, Male, {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}() (+3 more)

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

### Community 29 - "StudentResetPassword"
Cohesion: 0.29
Nodes (3): StudentResetPassword, {closure#1}(), {closure#1}()

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.08
Nodes (17): {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), StudentResource, {closure#3}(), {closure#4}() (+9 more)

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

### Community 50 - "AdminPanelProvider.php"
Cohesion: 0.09
Nodes (4): TeacherOverview, SchoolOverview, AdminPanelProvider, TeacherPanelProvider

### Community 51 - "QuizForm.php"
Cohesion: 0.11
Nodes (15): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 52 - "PaymentReviewed"
Cohesion: 0.14
Nodes (5): CertificateIssued, QueuedEmail, NewAnnouncement, PaymentReviewed, StudentVerifyEmail

### Community 58 - "web.php"
Cohesion: 0.15
Nodes (4): CertificateController, SecurityHeaders, SetLocaleFromHeader, {closure#1}()

### Community 60 - "Announcement"
Cohesion: 0.14
Nodes (10): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), SendAnnouncementEmails, Announcement, {closure#1}(), AnnouncementService (+2 more)

### Community 61 - "App\Http\Controllers\Api\CatalogController"
Cohesion: 0.12
Nodes (4): CatalogController, CourseResource, LectureResource, TeacherResource

### Community 63 - "Teacher/Resources/Students/Tables/StudentsTable.php"
Cohesion: 0.20
Nodes (9): {closure#10}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#7}(), {closure#8}() (+1 more)

### Community 64 - "ListPayments.php"
Cohesion: 0.22
Nodes (3): {closure#2}(), {closure#4}(), ListPayments

### Community 65 - "StudentAuthController"
Cohesion: 0.16
Nodes (4): StudentAuthController, StudentProfileUpdateRequest, StudentResource, StudentAccountServiceInterface

### Community 70 - "TeacherForm.php"
Cohesion: 0.13
Nodes (5): LectureVideoFields, PhotoUpload, LectureForm, {closure#1}(), StudentForm

### Community 71 - "Quiz"
Cohesion: 0.05
Nodes (12): {closure#2}(), {closure#3}(), {closure#2}(), {closure#1}(), Quiz, QuizAttempt, QuizAttemptPolicy, {closure#1}() (+4 more)

### Community 72 - "App\Http\Controllers\Api\StudentPaymentController"
Cohesion: 0.22
Nodes (3): {closure#1}(), StudentPaymentController, PaymentResource

### Community 74 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 76 - "Controller"
Cohesion: 0.14
Nodes (6): {closure#1}(), StudentAnnouncementController, StudentPasswordController, StudentQuizController, StudentVerificationController, Controller

### Community 78 - "ChatService.php"
Cohesion: 0.33
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 81 - "TestCase"
Cohesion: 0.11
Nodes (6): ArabicApiTest, {closure#1}(), {closure#2}(), {closure#3}(), PanelAccessTest, TestCase

### Community 83 - "Teacher/Resources/Lectures/LectureResource.php"
Cohesion: 0.17
Nodes (3): LectureResource, CreateLecture, EditLecture

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 87 - "PaymentMethod"
Cohesion: 0.16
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

### Community 100 - "Contact"
Cohesion: 0.14
Nodes (6): {closure#1}(), {closure#2}(), Contact, ContactPolicy, ContactService, ContactServiceInterface

### Community 105 - "ChatMessage"
Cohesion: 0.15
Nodes (5): {closure#1}(), {closure#3}(), StudentChatController, ChatMessage, ChatService

## Knowledge Gaps
- **23 isolated node(s):** `open`, `Staff`, `SuperAdmin`, `Approved`, `Pending` (+18 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 447 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **47 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Illuminate\Contracts\Auth\Authenticatable`, `Lecture`, `Filament\Schemas\Schema`, `CourseStatus`, `AdminForm.php`, `Teacher`, `AuditFixesTest`, `StudentResetPassword`, `PaymentTest`, `AdminPanelProvider.php`, `WatchProgressTest`, `LectureProgress`, `Announcement`, `api.php`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `ListPayments.php`, `StudentAuthController`, `Quiz`, `Course`, `Controller`, `TestCase`, `ChatMessage`, `LectureProgressTest`?**
  _High betweenness centrality (0.099) - this node is a cross-community bridge._
- **What connects `open`, `Staff`, `SuperAdmin` to the rest of the system?**
  _23 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Student` be split into smaller, more focused modules?**
  _Cohesion score 0.11965811965811966 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Student`, `Teacher/Resources/Students/StudentResource.php`, `Illuminate\Contracts\Auth\Authenticatable`, `TeacherForm.php`, `Filament\Tables\Table`, `Quiz`, `Filament\Schemas\Schema`, `CourseStatus`, `Contact`, `TestCase`, `AdminPanelProvider.php`, `QuizForm.php`, `Teacher/Resources/Lectures/LectureResource.php`, `Filament\Resources\Pages\CreateRecord`, `Lecture`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Announcement`, `App\Http\Controllers\Api\CatalogController`?**
  _High betweenness centrality (0.058) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.05695628514420461 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Student`, `Illuminate\Contracts\Auth\Authenticatable`, `Lecture`, `Illuminate\Database\Eloquent\Model`, `Filament\Schemas\Schema`, `CourseStatus`, `Contact`, `Lecture`, `Teacher`, `PaymentTest`, `AdminPanelProvider.php`, `App\Models\Course`, `App\Http\Controllers\Api\CatalogController`, `ListPayments.php`, `StudentAuthController`, `Quiz`, `App\Http\Controllers\Api\StudentPaymentController`, `Controller`, `TestCase`, `LectureProgressTest`?**
  _High betweenness centrality (0.057) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.12043010752688173 - nodes in this community are weakly interconnected._