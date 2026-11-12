# Graph Report - school-system  (2026-11-12)

## Corpus Check
- 218 files · ~34,808 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1447 nodes · 3444 edges · 83 communities (49 shown, 34 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 59 edges (avg confidence: 0.84)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `9b0f2d2b`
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
- Contact
- LectureVideoFields.php
- PaymentReviewed
- Quiz
- QuizResource
- SecurityHeaders
- LectureVideoTest
- ContactResource
- LectureVideoTest.php
- ListPayments.php
- UniqueAccountEmail
- Illuminate\Http\Resources\Json\JsonResource
- App\Http\Requests\Student\StudentProfileUpdateRequest
- AdminResource
- PaymentResource
- StudentAuthController
- DatabaseSeeder
- CourseResource
- CLAUDE.md
- Filament\Forms\Components\TextInput
- AdminForm.php
- AdminPolicy
- PaymentService.php
- AnnouncementPolicy
- LectureResource
- App\Http\Controllers\Api\StudentVerificationController
- Course.php
- QuizAttemptPolicy
- LectureResource
- StudentResource
- AnnouncementTest
- PanelAccessTest

## God Nodes (most connected - your core abstractions)
1. `Student` - 67 edges
2. `Teacher` - 59 edges
3. `Course` - 54 edges
4. `Admin` - 49 edges
5. `Lecture` - 41 edges
6. `Payment` - 41 edges
7. `errorText()` - 29 edges
8. `QuizAttempt` - 27 edges
9. `Quiz` - 27 edges
10. `Announcement` - 26 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php
- `QuizTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Course.php
- `{closure#5}()` --calls--> `SchoolException`  [INFERRED]
  app/Services/PaymentService.php → app/Exceptions/SchoolException.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (83 total, 34 thin omitted)

### Community 1 - "React Student Portal"
Cohesion: 0.10
Nodes (74): dependencies, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, react, react-dom, react-router-dom, AnnouncementsPage() (+66 more)

### Community 2 - "AdminRole"
Cohesion: 0.12
Nodes (8): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.16
Nodes (3): PaymentPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "QuizAttempt"
Cohesion: 0.12
Nodes (8): {closure#2}(), {closure#3}(), StudentQuizController, QuizAttempt, {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 6 - "Filament Tables & Actions"
Cohesion: 0.10
Nodes (10): {closure#1}(), {closure#1}(), {closure#2}(), CoursesTable, LecturesTable, StudentsTable, {closure#1}(), {closure#2}() (+2 more)

### Community 7 - "Database Migrations"
Cohesion: 0.05
Nodes (31): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+23 more)

### Community 8 - "Panels & Dashboard Widgets"
Cohesion: 0.10
Nodes (4): TeacherOverview, SchoolOverview, AdminPanelProvider, TeacherPanelProvider

### Community 9 - "package.json"
Cohesion: 0.12
Nodes (21): @vitejs/plugin-react@^5.2.0, devDependencies, axios@^1.11.0, concurrently@^9.0.1, laravel-vite-plugin@^2.0.0, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^7.0.7 (+13 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.13
Nodes (7): AnnouncementForm, QuizAttemptsRelationManager, AnnouncementResource, QuizResource, AnnouncementsTable, QuizzesTable, AnnouncementResource

### Community 11 - "TeacherResource"
Cohesion: 0.20
Nodes (3): TeacherForm, TeachersTable, TeacherResource

### Community 12 - "CourseStatus"
Cohesion: 0.09
Nodes (9): CourseStatus, Active, Expired, Soon, CourseFactory, StudentFactory, TeacherFactory, UserFactory (+1 more)

### Community 13 - "Filament List Pages"
Cohesion: 0.08
Nodes (13): ListAdmins, ListAnnouncements, ListContacts, ListCourses, ListLectures, ListPayments, ListQuizzes, ListStudents (+5 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.09
Nodes (11): EditAdmin, EditAnnouncement, EditContact, EditCourse, EditLecture, EditQuiz, EditStudent, EditTeacher (+3 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.15
Nodes (11): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 17 - "Announcement"
Cohesion: 0.14
Nodes (9): {closure#1}(), {closure#2}(), {closure#3}(), Announcement, {closure#1}(), AnnouncementService, {closure#1}(), {closure#2}() (+1 more)

### Community 18 - "App\Http\Controllers\Api\StudentPasswordController"
Cohesion: 0.13
Nodes (5): StudentPasswordController, StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.11
Nodes (9): CreateAdmin, CreateAnnouncement, CreateCourse, CreateLecture, CreateQuiz, CreateStudent, CreateTeacher, CreateAnnouncement (+1 more)

### Community 21 - "Illuminate\Http\JsonResponse"
Cohesion: 0.12
Nodes (6): LecturePlaybackController, {closure#1}(), StudentAnnouncementController, StudentPaymentController, PaymentResource, PaymentService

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
Cohesion: 0.11
Nodes (9): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, LowercasesEmail, Teacher (+1 more)

### Community 28 - "AuditFixesTest"
Cohesion: 0.06
Nodes (5): StudentResetPassword, AuditFixesTest, {closure#1}(), {closure#1}(), SecurityFixesTest

### Community 29 - "Lecture"
Cohesion: 0.05
Nodes (16): SchoolException, {closure#8}(), VdoCipherUpload, DeleteVdoCipherVideo, {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+8 more)

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 32 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.18
Nodes (6): {closure#1}(), {closure#2}(), ResetTwoFactorAction, {closure#3}(), {closure#4}(), QuizQuestion

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.16
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), StudentResource, StudentsTable

### Community 34 - "Student"
Cohesion: 0.14
Nodes (4): {closure#1}(), Student, StudentAccountServiceInterface, StudentAccountService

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

### Community 50 - "Contact"
Cohesion: 0.19
Nodes (4): Contact, ContactPolicy, ContactService, ContactServiceInterface

### Community 51 - "LectureVideoFields.php"
Cohesion: 0.12
Nodes (15): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 53 - "Quiz"
Cohesion: 0.08
Nodes (5): {closure#2}(), {closure#1}(), Quiz, QuizPolicy, QuizTest

### Community 54 - "QuizResource"
Cohesion: 0.18
Nodes (3): QuizForm, CreateQuiz, QuizResource

### Community 57 - "ContactResource"
Cohesion: 0.17
Nodes (3): ContactResource, ContactForm, ContactsTable

### Community 58 - "LectureVideoTest.php"
Cohesion: 0.14
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), StudentApiTest, TestCase

### Community 60 - "UniqueAccountEmail"
Cohesion: 0.12
Nodes (5): CreateSuperAdmin, {closure#2}(), {closure#1}(), StudentRegisterRequest, UniqueAccountEmail

### Community 61 - "Illuminate\Http\Resources\Json\JsonResource"
Cohesion: 0.11
Nodes (5): CatalogController, CourseResource, LectureResource, StudentResource, TeacherResource

### Community 63 - "AdminResource"
Cohesion: 0.20
Nodes (3): AdminResource, AdminForm, AdminsTable

### Community 64 - "PaymentResource"
Cohesion: 0.15
Nodes (3): PaymentResource, PaymentInfolist, PaymentsTable

### Community 67 - "CourseResource"
Cohesion: 0.12
Nodes (5): CourseResource, CourseForm, LectureForm, StudentForm, LectureForm

### Community 70 - "Filament\Forms\Components\TextInput"
Cohesion: 0.16
Nodes (4): LectureVideoFields, PhotoUpload, {closure#1}(), StudentForm

### Community 71 - "AdminForm.php"
Cohesion: 0.17
Nodes (6): Gender, Female, Male, {closure#1}(), {closure#7}(), {closure#8}()

### Community 73 - "PaymentService.php"
Cohesion: 0.13
Nodes (8): AlreadyEnrolledException, CourseNotEnrollableException, EnrollmentServiceInterface, EnrollmentService, {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

## Knowledge Gaps
- **22 isolated node(s):** `Active`, `Expired`, `Soon`, `Staff`, `SuperAdmin` (+17 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 364 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **34 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Illuminate\Support\Str`, `Illuminate\Contracts\Auth\Authenticatable`, `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `CourseStatus`, `Announcement`, `Illuminate\Http\JsonResponse`, `Course`, `Illuminate\Database\Eloquent\Model`, `Teacher`, `AuditFixesTest`, `Lecture`, `PaymentTest`, `Teacher/Resources/Students/StudentResource.php`, `Quiz`, `LectureVideoTest.php`, `ListPayments.php`, `UniqueAccountEmail`, `StudentAuthController`, `PaymentService.php`, `App\Http\Controllers\Api\StudentVerificationController`, `Course.php`?**
  _High betweenness centrality (0.107) - this node is a cross-community bridge._
- **Are the 2 inferred relationships involving `Teacher` (e.g. with `.getEloquentQuery()` and `.getEloquentQuery()`) actually correct?**
  _`Teacher` has 2 INFERRED edges - model-reasoned connections that need verification._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.09596364608393478 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Illuminate\Database\Eloquent\Model`, `Student`, `QuizAttempt`, `Panels & Dashboard Widgets`, `PaymentService.php`, `Filament\Tables\Table`, `Teacher`, `CourseStatus`, `Course.php`, `Contact`, `Lecture`, `Illuminate\Http\JsonResponse`, `Quiz`, `LectureVideoTest.php`, `ListPayments.php`, `Illuminate\Http\Resources\Json\JsonResource`, `PaymentTest`?**
  _High betweenness centrality (0.094) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.12413793103448276 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Illuminate\Support\Str`, `Teacher/Resources/Students/StudentResource.php`, `Student`, `Illuminate\Contracts\Auth\Authenticatable`, `Filament\Forms\Components\TextInput`, `Filament Tables & Actions`, `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `LectureResource`, `CourseStatus`, `Contact`, `Announcement`, `Lecture`, `Quiz`, `QuizResource`, `Illuminate\Database\Eloquent\Model`, `LectureVideoTest.php`, `Illuminate\Http\Resources\Json\JsonResource`?**
  _High betweenness centrality (0.067) - this node is a cross-community bridge._