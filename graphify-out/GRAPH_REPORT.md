# Graph Report - school-system  (2026-11-12)

## Corpus Check
- 200 files · ~33,048 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1357 nodes · 3174 edges · 84 communities (51 shown, 33 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 57 edges (avg confidence: 0.84)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `57beaf92`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Illuminate\Support\Str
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
- AuditFixesTest.php
- App\Http\Controllers\Api\StudentPasswordController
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
- Lecture
- Composer Config
- PaymentStatus
- SecurityFixesTest
- Teacher/Resources/Students/StudentResource.php
- Student
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- Illuminate\Http\JsonResponse
- LectureVideoFields.php
- PaymentReviewed
- QuizTest
- AdminForm.php
- SecurityHeaders
- LectureVideoTest
- ContactResource
- LectureVideoTest.php
- Quiz
- UniqueAccountEmail
- Illuminate\Http\Resources\Json\JsonResource
- SchoolException
- AdminResource
- PaymentResource
- StudentAuthController.php
- DatabaseSeeder
- CourseResource
- CLAUDE.md
- Filament\Forms\Components\TextInput
- AdminForm.php
- AdminPolicy
- App\Services\EnrollmentService
- QuizAttemptsRelationManager.php
- LectureResource
- PaymentService
- Course.php
- QuizPolicy
- PaymentService.php
- bootstrap/app.php
- VdoCipherUpload.php
- .show
- LecturePolicy

## God Nodes (most connected - your core abstractions)
1. `Student` - 63 edges
2. `Teacher` - 57 edges
3. `Course` - 54 edges
4. `Admin` - 49 edges
5. `Lecture` - 41 edges
6. `Payment` - 41 edges
7. `Quiz` - 27 edges
8. `QuizAttempt` - 27 edges
9. `errorText()` - 27 edges
10. `AuditFixesTest` - 26 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `QuizTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Course.php
- `QuizTest` --references--> `Quiz`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Quiz.php
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php
- `{closure#5}()` --calls--> `SchoolException`  [INFERRED]
  app/Services/PaymentService.php → app/Exceptions/SchoolException.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (84 total, 33 thin omitted)

### Community 1 - "React Student Portal"
Cohesion: 0.09
Nodes (73): dependencies, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, react, react-dom, react-router-dom, ensureCsrf() (+65 more)

### Community 2 - "AdminRole"
Cohesion: 0.20
Nodes (4): AdminRole, Staff, SuperAdmin, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.12
Nodes (4): ContactPolicy, PaymentPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "QuizAttempt"
Cohesion: 0.13
Nodes (6): {closure#3}(), QuizAttempt, QuizAttemptPolicy, {closure#1}(), {closure#2}(), {closure#3}()

### Community 6 - "Filament Tables & Actions"
Cohesion: 0.11
Nodes (8): ResetTwoFactorAction, {closure#1}(), LecturesTable, StudentsTable, {closure#1}(), {closure#2}(), {closure#3}(), LecturesTable

### Community 7 - "Database Migrations"
Cohesion: 0.06
Nodes (28): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+20 more)

### Community 8 - "Panels & Dashboard Widgets"
Cohesion: 0.10
Nodes (4): TeacherOverview, SchoolOverview, AdminPanelProvider, TeacherPanelProvider

### Community 9 - "package.json"
Cohesion: 0.12
Nodes (21): @vitejs/plugin-react@^5.2.0, devDependencies, axios@^1.11.0, concurrently@^9.0.1, laravel-vite-plugin@^2.0.0, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^7.0.7 (+13 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.17
Nodes (3): LectureResource, StudentResource, QuizzesTable

### Community 11 - "TeacherResource"
Cohesion: 0.13
Nodes (4): StudentForm, TeacherForm, TeachersTable, TeacherResource

### Community 12 - "CourseStatus"
Cohesion: 0.09
Nodes (9): CourseStatus, Active, Expired, Soon, CourseFactory, StudentFactory, TeacherFactory, UserFactory (+1 more)

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (13): ListAdmins, ListContacts, ListCourses, ListLectures, {closure#2}(), {closure#4}(), ListPayments, ListQuizzes (+5 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.11
Nodes (9): EditAdmin, EditContact, EditCourse, EditLecture, EditQuiz, EditStudent, EditTeacher, EditLecture (+1 more)

### Community 15 - "Contact"
Cohesion: 0.07
Nodes (9): {closure#1}(), {closure#2}(), CatalogController, TeacherResource, Contact, ContactService, ContactServiceInterface, CourseCatalogServiceInterface (+1 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.15
Nodes (11): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 17 - "AuditFixesTest.php"
Cohesion: 0.10
Nodes (5): CreateLecture, StudentResetPassword, {closure#1}(), {closure#1}(), StudentApiTest

### Community 18 - "App\Http\Controllers\Api\StudentPasswordController"
Cohesion: 0.14
Nodes (4): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.10
Nodes (9): QuizForm, CreateAdmin, CreateCourse, CreateLecture, CreateQuiz, CreateStudent, CreateTeacher, CreateQuiz (+1 more)

### Community 21 - "PaymentService"
Cohesion: 0.15
Nodes (4): LecturePlaybackController, StudentPaymentController, StudentVerificationController, Controller

### Community 22 - "Course"
Cohesion: 0.08
Nodes (4): {closure#1}(), Course, CoursePolicy, PaymentTest

### Community 23 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.08
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), Enrollment, LectureProgress, {closure#1}(), QuizQuestion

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

### Community 29 - "Lecture"
Cohesion: 0.18
Nodes (7): {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), Lecture, LectureServiceInterface, LectureService

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 31 - "PaymentStatus"
Cohesion: 0.28
Nodes (4): PaymentStatus, Approved, Pending, Rejected

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.15
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), StudentResource, StudentsTable

### Community 34 - "Student"
Cohesion: 0.19
Nodes (3): Student, StudentAccountServiceInterface, StudentAccountService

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
Nodes (16): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+8 more)

### Community 54 - "AdminForm.php"
Cohesion: 0.18
Nodes (4): Gender, Female, Male, {closure#1}()

### Community 58 - "LectureVideoTest.php"
Cohesion: 0.15
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), PanelAccessTest, TestCase

### Community 59 - "Quiz"
Cohesion: 0.27
Nodes (3): {closure#2}(), Quiz, QuizService

### Community 60 - "UniqueAccountEmail"
Cohesion: 0.14
Nodes (4): CreateSuperAdmin, {closure#1}(), StudentRegisterRequest, UniqueAccountEmail

### Community 61 - "Illuminate\Http\Resources\Json\JsonResource"
Cohesion: 0.14
Nodes (4): CourseResource, LectureResource, PaymentResource, StudentResource

### Community 63 - "AdminResource"
Cohesion: 0.20
Nodes (3): AdminResource, AdminForm, AdminsTable

### Community 64 - "PaymentResource"
Cohesion: 0.12
Nodes (4): PaymentResource, PaymentInfolist, PaymentsTable, QuizResource

### Community 65 - "StudentAuthController.php"
Cohesion: 0.16
Nodes (3): StudentAuthController, {closure#1}(), StudentProfileUpdateRequest

### Community 67 - "CourseResource"
Cohesion: 0.20
Nodes (3): CourseResource, CourseForm, CoursesTable

### Community 70 - "Filament\Forms\Components\TextInput"
Cohesion: 0.18
Nodes (5): PhotoUpload, ContactForm, LectureForm, LectureForm, StudentForm

### Community 71 - "AdminForm.php"
Cohesion: 0.22
Nodes (4): {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}()

### Community 73 - "App\Services\EnrollmentService"
Cohesion: 0.36
Nodes (4): AlreadyEnrolledException, CourseNotEnrollableException, EnrollmentServiceInterface, EnrollmentService

### Community 79 - "PaymentService.php"
Cohesion: 0.29
Nodes (4): {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 80 - "bootstrap/app.php"
Cohesion: 0.32
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **22 isolated node(s):** `Staff`, `SuperAdmin`, `Approved`, `Pending`, `Rejected` (+17 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 345 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **33 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Illuminate\Support\Str`, `Illuminate\Contracts\Auth\Authenticatable`, `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `CourseStatus`, `Filament List Pages`, `AuditFixesTest.php`, `PaymentService`, `Course`, `Illuminate\Database\Eloquent\Model`, `Teacher`, `AuditFixesTest`, `Teacher/Resources/Students/StudentResource.php`, `LectureVideoTest.php`, `UniqueAccountEmail`, `StudentAuthController.php`, `App\Services\EnrollmentService`, `PaymentService`, `Course.php`, `PaymentService.php`, `.show`?**
  _High betweenness centrality (0.099) - this node is a cross-community bridge._
- **What connects `Staff`, `SuperAdmin`, `Approved` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.09439775910364145 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `CourseStatus`, `Filament List Pages`, `Contact`, `AuditFixesTest.php`, `PaymentService`, `Illuminate\Database\Eloquent\Model`, `Teacher`, `Lecture`, `Student`, `Illuminate\Http\JsonResponse`, `QuizTest`, `LectureVideoTest.php`, `Quiz`, `App\Services\EnrollmentService`, `PaymentService`, `Course.php`, `PaymentService.php`?**
  _High betweenness centrality (0.080) - this node is a cross-community bridge._
- **Should `Payment` be split into smaller, more focused modules?**
  _Cohesion score 0.12615384615384614 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Illuminate\Support\Str`, `Teacher/Resources/Students/StudentResource.php`, `Student`, `Illuminate\Contracts\Auth\Authenticatable`, `Filament Tables & Actions`, `Panels & Dashboard Widgets`, `Filament\Tables\Table`, `LectureResource`, `CourseStatus`, `Contact`, `AuditFixesTest.php`, `LecturePolicy`, `Filament\Resources\Pages\CreateRecord`, `AdminForm.php`, `Illuminate\Database\Eloquent\Model`, `LectureVideoTest.php`, `Lecture`?**
  _High betweenness centrality (0.075) - this node is a cross-community bridge._
- **Should `Illuminate\Contracts\Auth\Authenticatable` be split into smaller, more focused modules?**
  _Cohesion score 0.12169312169312169 - nodes in this community are weakly interconnected._