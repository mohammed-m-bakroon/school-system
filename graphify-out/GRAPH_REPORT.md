# Graph Report - school-system  (2026-11-12)

## Corpus Check
- 176 files · ~28,022 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1170 nodes · 2657 edges · 62 communities (37 shown, 25 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 33 edges (avg confidence: 0.84)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `4e2accb0`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Illuminate\Support\Str
- React Student Portal
- LectureVideoTest
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- Course
- Filament Tables & Actions
- Database Migrations
- Panels & Dashboard Widgets
- PaymentService.php
- Filament\Schemas\Schema
- CourseResource
- Course Status & Factories
- Filament List Pages
- Filament Edit Pages
- Course Catalog Service
- Illuminate\Http\Request
- Student
- App\Http\Controllers\Api\StudentPasswordController
- Laravel README Concepts
- Filament Create Pages
- PaymentService
- PaymentTest
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Admin
- AuditFixesTest
- AuditFixesTest.php
- Composer Config
- PaymentStatus
- SecurityFixesTest
- LectureResource
- App\Http\Controllers\Api\CatalogController
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- Illuminate\Http\JsonResponse
- LectureVideoFields.php
- PaymentReviewed
- Illuminate\Database\Eloquent\Model
- AdminForm.php
- SecurityHeaders
- ContactResource
- StudentResource
- Lecture
- DatabaseSeeder
- CLAUDE.md

## God Nodes (most connected - your core abstractions)
1. `Teacher` - 58 edges
2. `Student` - 57 edges
3. `Course` - 55 edges
4. `Admin` - 49 edges
5. `Payment` - 41 edges
6. `Lecture` - 35 edges
7. `AuditFixesTest` - 26 edges
8. `LectureVideoTest` - 23 edges
9. `errorText()` - 23 edges
10. `AdminRole` - 22 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `{closure#5}()` --calls--> `SchoolException`  [INFERRED]
  app/Services/PaymentService.php → app/Exceptions/SchoolException.php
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

## Communities (62 total, 25 thin omitted)

### Community 1 - "React Student Portal"
Cohesion: 0.07
Nodes (89): dependencies, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies, axios@^1.11.0, concurrently@^9.0.1 (+81 more)

### Community 2 - "LectureVideoTest"
Cohesion: 0.05
Nodes (11): AdminRole, Staff, SuperAdmin, {closure#1}(), {closure#2}(), {closure#3}(), LectureVideoTest, PanelAccessTest (+3 more)

### Community 3 - "Payment"
Cohesion: 0.14
Nodes (13): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.05
Nodes (12): {closure#1}(), {closure#2}(), Contact, AdminPolicy, ContactPolicy, CoursePolicy, LecturePolicy, PaymentPolicy (+4 more)

### Community 5 - "Course"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), Course

### Community 6 - "Filament Tables & Actions"
Cohesion: 0.10
Nodes (9): AdminsTable, {closure#1}(), CoursesTable, LecturesTable, PaymentsTable, StudentsTable, TeachersTable, LecturesTable (+1 more)

### Community 7 - "Database Migrations"
Cohesion: 0.07
Nodes (24): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+16 more)

### Community 8 - "Panels & Dashboard Widgets"
Cohesion: 0.10
Nodes (4): TeacherOverview, SchoolOverview, AdminPanelProvider, TeacherPanelProvider

### Community 9 - "PaymentService.php"
Cohesion: 0.14
Nodes (8): AlreadyEnrolledException, CourseNotEnrollableException, EnrollmentServiceInterface, EnrollmentService, {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 10 - "Filament\Schemas\Schema"
Cohesion: 0.11
Nodes (7): AdminResource, AdminForm, ContactForm, PaymentResource, PaymentInfolist, TeacherForm, TeacherResource

### Community 11 - "CourseResource"
Cohesion: 0.13
Nodes (5): PhotoUpload, CourseResource, CourseForm, LectureForm, StudentForm

### Community 12 - "Course Status & Factories"
Cohesion: 0.09
Nodes (9): CourseStatus, Active, Expired, Soon, CourseFactory, StudentFactory, TeacherFactory, UserFactory (+1 more)

### Community 13 - "Filament List Pages"
Cohesion: 0.12
Nodes (8): ListAdmins, ListContacts, ListCourses, ListLectures, ListStudents, ListTeachers, ListLectures, ListStudents

### Community 14 - "Filament Edit Pages"
Cohesion: 0.13
Nodes (7): EditAdmin, EditContact, EditCourse, EditLecture, EditStudent, EditTeacher, EditLecture

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.10
Nodes (14): CourseResource, LectureResource, PaymentResource, StudentResource, AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}() (+6 more)

### Community 17 - "Student"
Cohesion: 0.14
Nodes (3): Student, StudentAccountServiceInterface, StudentAccountService

### Community 18 - "App\Http\Controllers\Api\StudentPasswordController"
Cohesion: 0.10
Nodes (7): {closure#1}(), StudentPasswordController, StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentRegisterRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament Create Pages"
Cohesion: 0.14
Nodes (6): CreateAdmin, CreateCourse, LectureResource, CreateLecture, CreateStudent, CreateTeacher

### Community 21 - "PaymentService"
Cohesion: 0.18
Nodes (3): LecturePlaybackController, StudentPaymentController, PaymentService

### Community 24 - "Composer Metadata"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 25 - "Composer Scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 26 - "Composer Dev Dependencies"
Cohesion: 0.25
Nodes (8): require-dev, fakerphp/faker, laravel/pail, laravel/pint, laravel/sail, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 27 - "Admin"
Cohesion: 0.11
Nodes (9): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, LowercasesEmail, Teacher (+1 more)

### Community 29 - "AuditFixesTest.php"
Cohesion: 0.21
Nodes (3): StudentResetPassword, {closure#1}(), {closure#1}()

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 31 - "PaymentStatus"
Cohesion: 0.22
Nodes (5): PaymentStatus, Approved, Pending, Rejected, {closure#1}()

### Community 33 - "LectureResource"
Cohesion: 0.10
Nodes (4): LectureResource, CreateLecture, {closure#1}(), StudentResource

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
Cohesion: 0.23
Nodes (3): StudentAuthController, StudentVerificationController, Controller

### Community 51 - "LectureVideoFields.php"
Cohesion: 0.07
Nodes (19): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+11 more)

### Community 53 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.36
Nodes (3): {closure#1}(), {closure#2}(), ResetTwoFactorAction

### Community 54 - "AdminForm.php"
Cohesion: 0.07
Nodes (11): CreateSuperAdmin, Gender, Female, Male, {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}() (+3 more)

### Community 62 - "Lecture"
Cohesion: 0.06
Nodes (13): SchoolException, VdoCipherUpload, DeleteVdoCipherVideo, {closure#1}(), {closure#2}(), {closure#3}(), Lecture, LectureServiceInterface (+5 more)

## Knowledge Gaps
- **22 isolated node(s):** `Pending`, `Approved`, `Rejected`, `Staff`, `SuperAdmin` (+17 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 301 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **25 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `LectureResource`, `LectureVideoTest`, `Illuminate\Contracts\Auth\Authenticatable`, `Course`, `Panels & Dashboard Widgets`, `PaymentService.php`, `Filament\Schemas\Schema`, `Course Status & Factories`, `Illuminate\Http\Request`, `Illuminate\Http\JsonResponse`, `LectureVideoFields.php`, `App\Http\Controllers\Api\StudentPasswordController`, `PaymentService`, `AdminForm.php`, `PaymentTest`, `Admin`, `AuditFixesTest`, `AuditFixesTest.php`?**
  _High betweenness centrality (0.125) - this node is a cross-community bridge._
- **What connects `Pending`, `Approved`, `Rejected` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Support\Str` be split into smaller, more focused modules?**
  _Cohesion score 0.13333333333333333 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `App\Http\Controllers\Api\CatalogController`, `LectureVideoTest`, `Illuminate\Contracts\Auth\Authenticatable`, `PaymentService.php`, `Filament\Schemas\Schema`, `Course Status & Factories`, `Course Catalog Service`, `Illuminate\Http\Request`, `Student`, `Illuminate\Http\JsonResponse`, `LectureVideoFields.php`, `PaymentService`, `Illuminate\Database\Eloquent\Model`, `PaymentTest`, `Admin`, `AuditFixesTest.php`?**
  _High betweenness centrality (0.100) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.06594059405940594 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Admin` to `LectureResource`, `App\Http\Controllers\Api\CatalogController`, `LectureVideoTest`, `Illuminate\Contracts\Auth\Authenticatable`, `Filament Tables & Actions`, `Panels & Dashboard Widgets`, `Filament\Schemas\Schema`, `Course Status & Factories`, `Course Catalog Service`, `Student`, `AdminForm.php`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `AuditFixesTest.php`, `Lecture`?**
  _High betweenness centrality (0.060) - this node is a cross-community bridge._
- **Should `LectureVideoTest` be split into smaller, more focused modules?**
  _Cohesion score 0.05328218243819267 - nodes in this community are weakly interconnected._