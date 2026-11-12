# Graph Report - school-system  (2026-11-12)

## Corpus Check
- 224 files · ~39,150 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1472 nodes · 3542 edges · 93 communities (51 shown, 42 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 59 edges (avg confidence: 0.84)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `6c33b465`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- QuizAttempt
- Filament Tables & Actions
- Database Migrations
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
- Lecture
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
- PaymentResource
- StudentAuthController
- DatabaseSeeder
- .make
- CLAUDE.md
- Filament\Forms\Components\TextInput
- AdminForm.php
- AdminPolicy
- PaymentService.php
- AnnouncementPolicy
- Quiz
- StudentAuthController.php
- Course.php
- QuizAttemptPolicy
- LectureResource
- StudentResource
- AnnouncementTest
- Illuminate\Database\Eloquent\Model
- CourseResource
- QuizAttemptsRelationManager.php
- StudentPolicy
- QuizPolicy
- VdoCipherUpload.php
- TeacherForm.php
- LecturePolicy
- CreateSuperAdmin.php
- .show

## God Nodes (most connected - your core abstractions)
1. `Student` - 57 edges
2. `Teacher` - 56 edges
3. `Course` - 52 edges
4. `Admin` - 48 edges
5. `t()` - 47 edges
6. `Lecture` - 41 edges
7. `Payment` - 41 edges
8. `errorText()` - 29 edges
9. `QuizAttempt` - 27 edges
10. `Quiz` - 27 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `QuizTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Course.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php
- `{closure#5}()` --calls--> `SchoolException`  [INFERRED]
  app/Services/PaymentService.php → app/Exceptions/SchoolException.php
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (93 total, 42 thin omitted)

### Community 1 - "React Student Portal"
Cohesion: 0.10
Nodes (76): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+68 more)

### Community 2 - "AdminRole"
Cohesion: 0.12
Nodes (8): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.15
Nodes (3): ContactPolicy, PaymentPolicy, TeacherPolicy

### Community 5 - "QuizAttempt"
Cohesion: 0.16
Nodes (7): {closure#3}(), StudentQuizController, QuizAttempt, {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 6 - "Filament Tables & Actions"
Cohesion: 0.12
Nodes (8): {closure#1}(), LecturesTable, StudentsTable, {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}(), LecturesTable

### Community 7 - "Database Migrations"
Cohesion: 0.05
Nodes (31): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+23 more)

### Community 8 - "Panels & Dashboard Widgets"
Cohesion: 0.10
Nodes (4): TeacherOverview, SchoolOverview, AdminPanelProvider, TeacherPanelProvider

### Community 9 - "package.json"
Cohesion: 0.10
Nodes (26): dependencies, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies, axios@^1.11.0, concurrently@^9.0.1 (+18 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.12
Nodes (8): AnnouncementForm, AdminResource, AdminForm, AdminsTable, AnnouncementResource, AnnouncementsTable, QuizzesTable, AnnouncementResource

### Community 11 - "TeacherResource"
Cohesion: 0.20
Nodes (3): TeacherForm, TeachersTable, TeacherResource

### Community 12 - "CourseStatus"
Cohesion: 0.09
Nodes (9): CourseStatus, Active, Expired, Soon, CourseFactory, StudentFactory, TeacherFactory, UserFactory (+1 more)

### Community 13 - "Filament List Pages"
Cohesion: 0.09
Nodes (12): ListAdmins, ListAnnouncements, ListContacts, ListCourses, ListLectures, ListQuizzes, ListStudents, ListTeachers (+4 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.09
Nodes (11): EditAdmin, EditAnnouncement, EditContact, EditCourse, EditLecture, EditQuiz, EditStudent, EditTeacher (+3 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.09
Nodes (14): SecurityHeaders, SetLocaleFromHeader, AppServiceProvider, {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 17 - "Announcement"
Cohesion: 0.20
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), Announcement, AnnouncementService

### Community 18 - "App\Http\Controllers\Api\StudentPasswordController"
Cohesion: 0.08
Nodes (11): {closure#1}(), {closure#2}(), {closure#1}(), StudentPasswordController, StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest (+3 more)

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.08
Nodes (11): QuizForm, CreateAdmin, CreateAnnouncement, CreateCourse, CreateLecture, CreateQuiz, CreateStudent, CreateTeacher (+3 more)

### Community 21 - "Illuminate\Http\JsonResponse"
Cohesion: 0.20
Nodes (3): StudentPaymentController, PaymentResource, PaymentService

### Community 22 - "Course"
Cohesion: 0.11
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

### Community 29 - "Lecture"
Cohesion: 0.23
Nodes (3): Lecture, LectureServiceInterface, LectureService

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 32 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.31
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.11
Nodes (8): LectureResource, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), StudentResource, StudentsTable

### Community 34 - "Student"
Cohesion: 0.14
Nodes (4): Student, User, StudentAccountServiceInterface, StudentAccountService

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
Cohesion: 0.13
Nodes (15): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 52 - "PaymentReviewed"
Cohesion: 0.16
Nodes (5): NewAnnouncement, PaymentReviewed, {closure#1}(), {closure#2}(), {closure#3}()

### Community 54 - "AuditFixesTest.php"
Cohesion: 0.19
Nodes (3): StudentResetPassword, {closure#1}(), {closure#1}()

### Community 57 - "ContactResource"
Cohesion: 0.17
Nodes (3): ContactResource, ContactForm, ContactsTable

### Community 58 - "LectureVideoTest.php"
Cohesion: 0.11
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), PanelAccessTest, StudentApiTest, TestCase

### Community 59 - "ListPayments.php"
Cohesion: 0.20
Nodes (3): {closure#2}(), {closure#4}(), ListPayments

### Community 61 - "Illuminate\Http\Resources\Json\JsonResource"
Cohesion: 0.15
Nodes (4): CatalogController, CourseResource, LectureResource, TeacherResource

### Community 62 - "App\Models\Lecture"
Cohesion: 0.23
Nodes (5): DeleteVdoCipherVideo, {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 63 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 64 - "PaymentResource"
Cohesion: 0.12
Nodes (4): PaymentResource, PaymentInfolist, PaymentsTable, QuizResource

### Community 67 - ".make"
Cohesion: 0.22
Nodes (3): PhotoUpload, LectureForm, LectureForm

### Community 71 - "AdminForm.php"
Cohesion: 0.09
Nodes (11): Gender, Female, Male, {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}(), {closure#1}() (+3 more)

### Community 73 - "PaymentService.php"
Cohesion: 0.15
Nodes (8): AlreadyEnrolledException, CourseNotEnrollableException, EnrollmentServiceInterface, EnrollmentService, {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 75 - "Quiz"
Cohesion: 0.24
Nodes (3): {closure#2}(), {closure#1}(), Quiz

### Community 76 - "StudentAuthController.php"
Cohesion: 0.13
Nodes (5): LecturePlaybackController, {closure#1}(), StudentAnnouncementController, StudentVerificationController, Controller

### Community 82 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#2}(), ResetTwoFactorAction, CreateLecture

### Community 83 - "CourseResource"
Cohesion: 0.20
Nodes (3): CourseResource, CourseForm, CoursesTable

## Knowledge Gaps
- **22 isolated node(s):** `Active`, `Expired`, `Soon`, `Staff`, `SuperAdmin` (+17 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 373 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **42 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Illuminate\Support\Str`, `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `CourseStatus`, `Announcement`, `Illuminate\Http\JsonResponse`, `Course`, `Illuminate\Database\Eloquent\Model`, `Teacher`, `AuditFixesTest`, `Lecture`, `PaymentTest`, `Teacher/Resources/Students/StudentResource.php`, `PaymentReviewed`, `QuizTest`, `AuditFixesTest.php`, `LectureVideoTest.php`, `ListPayments.php`, `Filament/Resources/Students/Schemas/StudentForm.php`, `PaymentService.php`, `StudentAuthController.php`, `Course.php`, `StudentPolicy`?**
  _High betweenness centrality (0.097) - this node is a cross-community bridge._
- **Are the 2 inferred relationships involving `Teacher` (e.g. with `.getEloquentQuery()` and `.getEloquentQuery()`) actually correct?**
  _`Teacher` has 2 INFERRED edges - model-reasoned connections that need verification._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.10057333970377448 - nodes in this community are weakly interconnected._
- **Why does `Admin` connect `Teacher` to `Illuminate\Support\Str`, `Student`, `AdminRole`, `Illuminate\Contracts\Auth\Authenticatable`, `LectureVideoTest.php`, `Filament Tables & Actions`, `AdminForm.php`, `Panels & Dashboard Widgets`, `AdminPolicy`, `Filament\Tables\Table`, `AuditFixesTest.php`, `CreateSuperAdmin.php`?**
  _High betweenness centrality (0.053) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.12413793103448276 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Illuminate\Support\Str`, `Teacher/Resources/Students/StudentResource.php`, `Student`, `Illuminate\Contracts\Auth\Authenticatable`, `Filament Tables & Actions`, `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `Quiz`, `CourseStatus`, `Contact`, `Announcement`, `Lecture`, `Filament\Resources\Pages\CreateRecord`, `AuditFixesTest.php`, `Illuminate\Database\Eloquent\Model`, `TeacherForm.php`, `LectureVideoTest.php`, `Illuminate\Http\Resources\Json\JsonResource`?**
  _High betweenness centrality (0.043) - this node is a cross-community bridge._