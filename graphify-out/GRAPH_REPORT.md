# Graph Report - school-system  (2026-11-12)

## Corpus Check
- 179 files · ~28,905 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1205 nodes · 2738 edges · 80 communities (41 shown, 39 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 34 edges (avg confidence: 0.84)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `9c376a57`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- Course
- Filament Tables & Actions
- Database Migrations
- Panels & Dashboard Widgets
- package.json
- BackedEnum
- .make
- Illuminate\Database\Eloquent\Factories\Factory
- Filament List Pages
- Filament Edit Pages
- Course Catalog Service
- Illuminate\Http\Request
- AuditFixesTest.php
- App\Http\Controllers\Api\StudentPasswordController
- Laravel README Concepts
- Filament Create Pages
- PaymentService
- PaymentTest
- Illuminate\Database\Eloquent\Model
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Student
- AuditFixesTest
- PaymentTest.php
- Composer Config
- PaymentStatus
- SecurityFixesTest
- Teacher/Resources/Students/StudentResource.php
- App\Http\Controllers\Api\CatalogController
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- Illuminate\Http\JsonResponse
- LectureVideoFields.php
- PaymentReviewed
- ListPayments.php
- AdminForm.php
- SecurityHeaders
- LectureVideoTest
- ContactResource
- Illuminate\Foundation\Testing\RefreshDatabase
- StudentResource
- UniqueAccountEmail
- Illuminate\Http\Resources\Json\JsonResource
- Lecture
- Filament\Schemas\Schema
- PaymentResource
- StudentAuthController.php
- DatabaseSeeder
- Course
- CLAUDE.md
- Filament\Forms\Components\TextInput
- SchoolOverview.php
- CourseStatus
- StudentResetPassword
- LectureResource
- LectureResource
- UserFactory.php
- LectureProgressTest
- LectureVideoTest.php

## God Nodes (most connected - your core abstractions)
1. `Student` - 63 edges
2. `Teacher` - 55 edges
3. `Admin` - 49 edges
4. `Course` - 49 edges
5. `Lecture` - 41 edges
6. `Payment` - 41 edges
7. `AuditFixesTest` - 26 edges
8. `LectureVideoTest` - 23 edges
9. `errorText()` - 23 edges
10. `AdminRole` - 22 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php
- `{closure#2}()` --references--> `Student`  [EXTRACTED]
  app/Filament/Resources/Payments/Pages/ListPayments.php → app/Models/Student.php
- `{closure#1}()` --references--> `Student`  [EXTRACTED]
  app/Http/Controllers/Api/StudentPasswordController.php → app/Models/Student.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (80 total, 39 thin omitted)

### Community 1 - "React Student Portal"
Cohesion: 0.10
Nodes (70): dependencies, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, react, react-dom, react-router-dom, ensureCsrf() (+62 more)

### Community 2 - "AdminRole"
Cohesion: 0.20
Nodes (4): AdminRole, Staff, SuperAdmin, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.14
Nodes (13): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.07
Nodes (9): Contact, AdminPolicy, ContactPolicy, LecturePolicy, PaymentPolicy, StudentPolicy, TeacherPolicy, ContactService (+1 more)

### Community 6 - "Filament Tables & Actions"
Cohesion: 0.10
Nodes (11): ResetTwoFactorAction, AdminsTable, {closure#1}(), {closure#1}(), {closure#2}(), CoursesTable, LecturesTable, StudentsTable (+3 more)

### Community 7 - "Database Migrations"
Cohesion: 0.06
Nodes (25): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+17 more)

### Community 9 - "package.json"
Cohesion: 0.12
Nodes (21): @vitejs/plugin-react@^5.2.0, devDependencies, axios@^1.11.0, concurrently@^9.0.1, laravel-vite-plugin@^2.0.0, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^7.0.7 (+13 more)

### Community 10 - "BackedEnum"
Cohesion: 0.15
Nodes (4): AdminResource, CourseResource, StudentForm, TeacherResource

### Community 11 - ".make"
Cohesion: 0.20
Nodes (3): PhotoUpload, LectureForm, LectureForm

### Community 12 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.19
Nodes (3): CourseFactory, StudentFactory, TeacherFactory

### Community 13 - "Filament List Pages"
Cohesion: 0.11
Nodes (9): ListAdmins, ListContacts, ListCourses, ListLectures, ListPayments, ListStudents, ListTeachers, ListLectures (+1 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.13
Nodes (7): EditAdmin, EditContact, EditCourse, EditLecture, EditStudent, EditTeacher, EditLecture

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.15
Nodes (10): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+2 more)

### Community 18 - "App\Http\Controllers\Api\StudentPasswordController"
Cohesion: 0.10
Nodes (6): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, {closure#1}(), StudentProfileUpdateRequest, StudentRegisterRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament Create Pages"
Cohesion: 0.24
Nodes (5): CreateAdmin, CreateCourse, CreateLecture, CreateStudent, CreateTeacher

### Community 21 - "PaymentService"
Cohesion: 0.18
Nodes (3): LecturePlaybackController, StudentPaymentController, PaymentService

### Community 23 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), Enrollment, LectureProgress

### Community 24 - "Composer Metadata"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 25 - "Composer Scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 26 - "Composer Dev Dependencies"
Cohesion: 0.25
Nodes (8): require-dev, fakerphp/faker, laravel/pail, laravel/pint, laravel/sail, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 27 - "Student"
Cohesion: 0.06
Nodes (20): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, {closure#1}(), LowercasesEmail (+12 more)

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 31 - "PaymentStatus"
Cohesion: 0.22
Nodes (5): PaymentStatus, Approved, Pending, Rejected, {closure#1}()

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.21
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), StudentResource

### Community 34 - "App\Http\Controllers\Api\CatalogController"
Cohesion: 0.27
Nodes (3): CatalogController, TeacherResource, CourseCatalogServiceInterface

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

### Community 50 - "Illuminate\Http\JsonResponse"
Cohesion: 0.15
Nodes (5): {closure#1}(), StudentPasswordController, StudentVerificationController, Controller, StudentResetPasswordRequest

### Community 51 - "LectureVideoFields.php"
Cohesion: 0.20
Nodes (12): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+4 more)

### Community 54 - "AdminForm.php"
Cohesion: 0.12
Nodes (6): Gender, Female, Male, {closure#1}(), {closure#7}(), {closure#8}()

### Community 58 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.14
Nodes (3): PanelAccessTest, StudentApiTest, TestCase

### Community 60 - "UniqueAccountEmail"
Cohesion: 0.14
Nodes (5): CreateSuperAdmin, {closure#2}(), {closure#1}(), {closure#1}(), UniqueAccountEmail

### Community 61 - "Illuminate\Http\Resources\Json\JsonResource"
Cohesion: 0.14
Nodes (4): CourseResource, LectureResource, PaymentResource, StudentResource

### Community 62 - "Lecture"
Cohesion: 0.06
Nodes (15): AlreadyEnrolledException, CourseNotEnrollableException, SchoolException, VdoCipherUpload, DeleteVdoCipherVideo, EnrollmentServiceInterface, EnrollmentService, {closure#3}() (+7 more)

### Community 63 - "Filament\Schemas\Schema"
Cohesion: 0.17
Nodes (5): AdminForm, ContactForm, CourseForm, TeacherForm, StudentForm

### Community 64 - "PaymentResource"
Cohesion: 0.14
Nodes (3): PaymentResource, PaymentInfolist, PaymentsTable

### Community 72 - "CourseStatus"
Cohesion: 0.25
Nodes (5): CourseStatus, Active, Expired, Soon, CourseStatusTest

### Community 78 - "LectureVideoTest.php"
Cohesion: 0.70
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **22 isolated node(s):** `Active`, `Expired`, `Soon`, `Staff`, `SuperAdmin` (+17 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 316 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **39 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Illuminate\Contracts\Auth\Authenticatable`, `Course`, `BackedEnum`, `Illuminate\Database\Eloquent\Factories\Factory`, `AuditFixesTest.php`, `PaymentService`, `PaymentTest`, `Illuminate\Database\Eloquent\Model`, `AuditFixesTest`, `PaymentTest.php`, `Teacher/Resources/Students/StudentResource.php`, `Illuminate\Http\JsonResponse`, `ListPayments.php`, `Illuminate\Foundation\Testing\RefreshDatabase`, `UniqueAccountEmail`, `Lecture`, `StudentAuthController.php`, `SchoolOverview.php`, `StudentResetPassword`, `LectureProgressTest`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`?**
  _High betweenness centrality (0.145) - this node is a cross-community bridge._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.09556962025316455 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `StudentAuthController.php`, `App\Http\Controllers\Api\CatalogController`, `Course`, `SchoolOverview.php`, `BackedEnum`, `Illuminate\Database\Eloquent\Factories\Factory`, `LectureVideoTest.php`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `Course Catalog Service`, `AuditFixesTest.php`, `PaymentService`, `ListPayments.php`, `Illuminate\Database\Eloquent\Model`, `PaymentTest`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Student`, `PaymentTest.php`, `Lecture`?**
  _High betweenness centrality (0.086) - this node is a cross-community bridge._
- **Should `Payment` be split into smaller, more focused modules?**
  _Cohesion score 0.13768115942028986 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Student` to `App\Http\Controllers\Api\CatalogController`, `Illuminate\Contracts\Auth\Authenticatable`, `Filament Tables & Actions`, `Panels & Dashboard Widgets`, `BackedEnum`, `LectureResource`, `Illuminate\Database\Eloquent\Factories\Factory`, `Course Catalog Service`, `AuditFixesTest.php`, `AdminForm.php`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Foundation\Testing\RefreshDatabase`, `UniqueAccountEmail`, `PaymentTest.php`?**
  _High betweenness centrality (0.067) - this node is a cross-community bridge._
- **Should `Illuminate\Contracts\Auth\Authenticatable` be split into smaller, more focused modules?**
  _Cohesion score 0.06868686868686869 - nodes in this community are weakly interconnected._