# Graph Report - school-system  (2026-11-12)

## Corpus Check
- 162 files · ~24,313 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1015 nodes · 2252 edges · 70 communities (40 shown, 30 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 16 edges (avg confidence: 0.83)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `84eaed18`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- App\Http\Controllers\Api\StudentAuthController
- React Student Portal
- AdminRole
- UniqueAccountEmail
- Illuminate\Contracts\Auth\Authenticatable
- Contact
- Filament Tables & Actions
- Database Migrations
- Panels & Dashboard Widgets
- Teacher
- Filament\Schemas\Schema
- Frontend Dependencies
- Course Status & Factories
- Filament List Pages
- Filament Edit Pages
- Course Catalog Service
- App Service Provider & Routes
- StudentAuthController
- Form Request Validation
- Laravel README Concepts
- Filament Create Pages
- App\Http\Controllers\Api\CatalogController
- TeacherResource
- VdoCipherUpload.php
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Admin
- AuditFixesTest
- AuditFixesTest.php
- Composer Config
- Admin Lecture Resource
- SecurityFixesTest
- LectureResource
- CourseResource
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- Filament\Schemas\Schema
- LectureVideoFields.php
- Filament/Resources/Students/Schemas/StudentForm.php
- CourseStatus
- Gender
- PhotoUpload
- AdminForm.php
- ContactResource
- StudentApiTest
- StudentResource
- App\Http\Controllers\Api\CatalogController
- Enrollment
- Lecture
- LectureVideoTest.php
- Course
- DatabaseSeeder
- PanelAccessTest
- CLAUDE.md

## God Nodes (most connected - your core abstractions)
1. `Teacher` - 59 edges
2. `Admin` - 52 edges
3. `Student` - 49 edges
4. `Course` - 38 edges
5. `Lecture` - 31 edges
6. `AuditFixesTest` - 26 edges
7. `AdminRole` - 23 edges
8. `errorText()` - 21 edges
9. `RolesAndTwoFactorTest` - 19 edges
10. `UniqueAccountEmail` - 19 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/SecurityFixesTest.php → app/Notifications/StudentResetPassword.php
- `{closure#1}()` --references_constant--> `AdminRole`  [EXTRACTED]
  app/Filament/Resources/Admins/Tables/AdminsTable.php → app/Enums/AdminRole.php
- `{closure#1}()` --references--> `Admin`  [EXTRACTED]
  app/Filament/Resources/Admins/Schemas/AdminForm.php → app/Models/Admin.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (70 total, 30 thin omitted)

### Community 0 - "App\Http\Controllers\Api\StudentAuthController"
Cohesion: 0.16
Nodes (4): StudentAuthController, StudentProfileUpdateRequest, StudentResource, EnrollmentServiceInterface

### Community 1 - "React Student Portal"
Cohesion: 0.11
Nodes (61): react, react-router-dom, ensureCsrf(), errorText(), http, App(), AuthContext, AuthProvider() (+53 more)

### Community 2 - "AdminRole"
Cohesion: 0.18
Nodes (4): AdminRole, Staff, SuperAdmin, RolesAndTwoFactorTest

### Community 3 - "UniqueAccountEmail"
Cohesion: 0.18
Nodes (5): CreateSuperAdmin, {closure#2}(), {closure#1}(), StudentRegisterRequest, UniqueAccountEmail

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.15
Nodes (3): AdminPolicy, CoursePolicy, StudentPolicy

### Community 5 - "Contact"
Cohesion: 0.13
Nodes (5): {closure#1}(), {closure#2}(), Contact, Enrollment, ContactPolicy

### Community 6 - "Filament Tables & Actions"
Cohesion: 0.11
Nodes (11): ResetTwoFactorAction, AdminsTable, {closure#1}(), {closure#1}(), {closure#2}(), ContactsTable, CoursesTable, LecturesTable (+3 more)

### Community 7 - "Database Migrations"
Cohesion: 0.07
Nodes (23): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+15 more)

### Community 8 - "Panels & Dashboard Widgets"
Cohesion: 0.10
Nodes (4): TeacherOverview, SchoolOverview, AdminPanelProvider, TeacherPanelProvider

### Community 9 - "Teacher"
Cohesion: 0.22
Nodes (3): {closure#1}(), Teacher, TeacherPolicy

### Community 10 - "Filament\Schemas\Schema"
Cohesion: 0.19
Nodes (4): AdminResource, AdminForm, StudentForm, LecturesTable

### Community 11 - "Frontend Dependencies"
Cohesion: 0.10
Nodes (26): dependencies, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies, axios@^1.11.0, concurrently@^9.0.1 (+18 more)

### Community 12 - "Course Status & Factories"
Cohesion: 0.13
Nodes (4): CourseFactory, StudentFactory, TeacherFactory, UserFactory

### Community 13 - "Filament List Pages"
Cohesion: 0.12
Nodes (8): ListAdmins, ListContacts, ListCourses, ListLectures, ListStudents, ListTeachers, ListLectures, ListStudents

### Community 14 - "Filament Edit Pages"
Cohesion: 0.13
Nodes (7): EditAdmin, EditContact, EditCourse, EditLecture, EditStudent, EditTeacher, EditLecture

### Community 16 - "App Service Provider & Routes"
Cohesion: 0.11
Nodes (11): CourseResource, LectureResource, AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+3 more)

### Community 18 - "Form Request Validation"
Cohesion: 0.15
Nodes (4): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament Create Pages"
Cohesion: 0.19
Nodes (6): CreateAdmin, CreateCourse, CreateLecture, CreateStudent, CreateTeacher, CreateLecture

### Community 21 - "App\Http\Controllers\Api\CatalogController"
Cohesion: 0.13
Nodes (5): LecturePlaybackController, {closure#1}(), StudentPasswordController, StudentVerificationController, Controller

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
Cohesion: 0.12
Nodes (8): {closure#2}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, LowercasesEmail, Student, User

### Community 29 - "AuditFixesTest.php"
Cohesion: 0.20
Nodes (3): StudentResetPassword, {closure#1}(), {closure#1}()

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 33 - "LectureResource"
Cohesion: 0.12
Nodes (3): LectureResource, {closure#1}(), StudentResource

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
Cohesion: 0.06
Nodes (17): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+9 more)

### Community 53 - "CourseStatus"
Cohesion: 0.22
Nodes (5): CourseStatus, Active, Expired, Soon, CourseStatusTest

### Community 54 - "Gender"
Cohesion: 0.24
Nodes (4): Gender, Female, Male, {closure#1}()

### Community 55 - "PhotoUpload"
Cohesion: 0.20
Nodes (3): PhotoUpload, LectureForm, LectureForm

### Community 56 - "AdminForm.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#7}(), {closure#8}()

### Community 60 - "App\Http\Controllers\Api\CatalogController"
Cohesion: 0.19
Nodes (4): CatalogController, TeacherResource, ContactService, ContactServiceInterface

### Community 61 - "Enrollment"
Cohesion: 0.32
Nodes (3): AlreadyEnrolledException, CourseNotEnrollableException, EnrollmentService

### Community 62 - "Lecture"
Cohesion: 0.08
Nodes (10): SchoolException, {closure#1}(), Lecture, LecturePolicy, LectureServiceInterface, LectureService, VdoCipher, {closure#1}() (+2 more)

### Community 64 - "LectureVideoTest.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), TestCase

## Knowledge Gaps
- **19 isolated node(s):** `Staff`, `SuperAdmin`, `Url`, `VdoCipher`, `Active` (+14 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 267 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **30 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Teacher` connect `Teacher` to `LectureVideoTest.php`, `LectureResource`, `UniqueAccountEmail`, `Illuminate\Contracts\Auth\Authenticatable`, `Contact`, `Filament Tables & Actions`, `Panels & Dashboard Widgets`, `Filament\Schemas\Schema`, `Course Status & Factories`, `Course Catalog Service`, `Filament\Schemas\Schema`, `Admin`, `App\Http\Controllers\Api\CatalogController`, `AuditFixesTest.php`, `Lecture`?**
  _High betweenness centrality (0.120) - this node is a cross-community bridge._
- **What connects `Staff`, `SuperAdmin`, `Url` to the rest of the system?**
  _19 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.11187122736418512 - nodes in this community are weakly interconnected._
- **Why does `Student` connect `Admin` to `App\Http\Controllers\Api\StudentAuthController`, `Course`, `Illuminate\Contracts\Auth\Authenticatable`, `Contact`, `Panels & Dashboard Widgets`, `Filament\Schemas\Schema`, `Course Status & Factories`, `StudentAuthController`, `Enrollment`, `Filament/Resources/Students/Schemas/StudentForm.php`, `App\Http\Controllers\Api\CatalogController`, `AuditFixesTest`, `AuditFixesTest.php`?**
  _High betweenness centrality (0.079) - this node is a cross-community bridge._
- **Should `Contact` be split into smaller, more focused modules?**
  _Cohesion score 0.12666666666666668 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `App\Http\Controllers\Api\StudentAuthController`, `Illuminate\Contracts\Auth\Authenticatable`, `Contact`, `Panels & Dashboard Widgets`, `Filament\Schemas\Schema`, `Course Status & Factories`, `Course Catalog Service`, `App Service Provider & Routes`, `AuditFixesTest.php`, `Admin`, `App\Http\Controllers\Api\CatalogController`, `Enrollment`?**
  _High betweenness centrality (0.070) - this node is a cross-community bridge._
- **Should `Filament Tables & Actions` be split into smaller, more focused modules?**
  _Cohesion score 0.10661268556005399 - nodes in this community are weakly interconnected._