# Graph Report - school-system  (2026-11-12)

## Corpus Check
- 154 files · ~21,596 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 945 nodes · 2085 edges · 69 communities (35 shown, 34 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 11 edges (avg confidence: 0.82)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `f5aadda4`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Student
- React Student Portal
- AdminRole
- UniqueAccountEmail
- Models & Policies
- Illuminate\Database\Eloquent\Builder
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
- Student Auth Controller
- Form Request Validation
- Laravel README Concepts
- Filament Create Pages
- Illuminate\Http\JsonResponse
- Catalog API Controller
- API JSON Resources
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Admin
- AuditFixesTest
- AuditFixesTest.php
- Composer Config
- Admin Lecture Resource
- SecurityFixesTest
- Teacher/Resources/Lectures/LectureResource.php
- Teacher Student Resource
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- Filament\Forms\Components\TextInput
- SecurityHeaders
- Illuminate\Database\Eloquent\Factories\HasFactory
- CourseStatus
- Gender
- PhotoUpload
- AdminForm.php
- ContactResource
- Illuminate\Foundation\Testing\RefreshDatabase
- TeacherForm.php
- ContactServiceInterface
- StudentResetPassword
- bootstrap/app.php
- SchoolException
- PanelAccessTest
- HasPublicPhoto
- DatabaseSeeder
- StudentRegisterRequest
- CLAUDE.md

## God Nodes (most connected - your core abstractions)
1. `Teacher` - 59 edges
2. `Admin` - 53 edges
3. `Student` - 49 edges
4. `Course` - 38 edges
5. `AuditFixesTest` - 26 edges
6. `Lecture` - 25 edges
7. `AdminRole` - 23 edges
8. `errorText()` - 20 edges
9. `UniqueAccountEmail` - 19 edges
10. `App()` - 19 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/SecurityFixesTest.php → app/Notifications/StudentResetPassword.php
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `{closure#1}()` --references_constant--> `AdminRole`  [EXTRACTED]
  app/Filament/Resources/Admins/Tables/AdminsTable.php → app/Enums/AdminRole.php
- `{closure#3}()` --references--> `SchoolException`  [EXTRACTED]
  bootstrap/app.php → app/Exceptions/SchoolException.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (69 total, 34 thin omitted)

### Community 0 - "Student"
Cohesion: 0.10
Nodes (4): {closure#1}(), {closure#1}(), Student, StudentAccountService

### Community 1 - "React Student Portal"
Cohesion: 0.11
Nodes (60): react, react-router-dom, ensureCsrf(), errorText(), http, App(), AuthContext, AuthProvider() (+52 more)

### Community 2 - "AdminRole"
Cohesion: 0.18
Nodes (4): AdminRole, Staff, SuperAdmin, RolesAndTwoFactorTest

### Community 3 - "UniqueAccountEmail"
Cohesion: 0.18
Nodes (3): CreateSuperAdmin, {closure#1}(), UniqueAccountEmail

### Community 4 - "Models & Policies"
Cohesion: 0.05
Nodes (15): AlreadyEnrolledException, CourseNotEnrollableException, {closure#1}(), {closure#2}(), Contact, Course, Enrollment, AdminPolicy (+7 more)

### Community 6 - "Filament Tables & Actions"
Cohesion: 0.11
Nodes (10): ResetTwoFactorAction, AdminsTable, {closure#1}(), ContactsTable, CoursesTable, LecturesTable, StudentsTable, TeachersTable (+2 more)

### Community 7 - "Database Migrations"
Cohesion: 0.08
Nodes (21): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+13 more)

### Community 8 - "Panels & Dashboard Widgets"
Cohesion: 0.10
Nodes (4): TeacherOverview, SchoolOverview, AdminPanelProvider, TeacherPanelProvider

### Community 9 - "Teacher"
Cohesion: 0.22
Nodes (5): {closure#1}(), Lecture, Teacher, LectureServiceInterface, LectureService

### Community 10 - "Filament\Schemas\Schema"
Cohesion: 0.11
Nodes (8): AdminResource, CreateAdmin, AdminForm, CourseResource, CourseForm, TeacherForm, TeacherResource, StudentForm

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
Cohesion: 0.16
Nodes (6): EditAdmin, EditContact, EditCourse, EditLecture, EditStudent, EditTeacher

### Community 16 - "App Service Provider & Routes"
Cohesion: 0.16
Nodes (8): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 17 - "Student Auth Controller"
Cohesion: 0.16
Nodes (4): StudentAuthController, StudentProfileUpdateRequest, StudentResource, StudentAccountServiceInterface

### Community 18 - "Form Request Validation"
Cohesion: 0.15
Nodes (4): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament Create Pages"
Cohesion: 0.16
Nodes (5): CreateCourse, CreateLecture, CreateStudent, StudentResource, CreateTeacher

### Community 22 - "Catalog API Controller"
Cohesion: 0.29
Nodes (3): CatalogController, Controller, TeacherResource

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
Cohesion: 0.17
Nodes (5): {closure#2}(), Admin, {closure#1}(), {closure#2}(), LowercasesEmail

### Community 29 - "AuditFixesTest.php"
Cohesion: 0.21
Nodes (3): {closure#1}(), {closure#1}(), TestCase

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 33 - "Teacher/Resources/Lectures/LectureResource.php"
Cohesion: 0.15
Nodes (5): {closure#1}(), {closure#2}(), LectureResource, CreateLecture, EditLecture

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

### Community 53 - "CourseStatus"
Cohesion: 0.22
Nodes (5): CourseStatus, Active, Expired, Soon, CourseStatusTest

### Community 54 - "Gender"
Cohesion: 0.24
Nodes (4): Gender, Female, Male, {closure#1}()

### Community 55 - "PhotoUpload"
Cohesion: 0.25
Nodes (3): PhotoUpload, LectureForm, StudentForm

### Community 56 - "AdminForm.php"
Cohesion: 0.22
Nodes (4): {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}()

## Knowledge Gaps
- **17 isolated node(s):** `SuperAdmin`, `Staff`, `Soon`, `Active`, `Expired` (+12 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 256 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **34 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Teacher` connect `Teacher` to `Student`, `Teacher/Resources/Lectures/LectureResource.php`, `HasPublicPhoto`, `Models & Policies`, `Illuminate\Database\Eloquent\Builder`, `Filament Tables & Actions`, `Panels & Dashboard Widgets`, `Admin`, `Filament\Schemas\Schema`, `Course Status & Factories`, `Course Catalog Service`, `Illuminate\Database\Eloquent\Factories\HasFactory`, `Catalog API Controller`, `TeacherForm.php`, `AuditFixesTest.php`?**
  _High betweenness centrality (0.118) - this node is a cross-community bridge._
- **What connects `SuperAdmin`, `Staff`, `Soon` to the rest of the system?**
  _17 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Student` be split into smaller, more focused modules?**
  _Cohesion score 0.10098522167487685 - nodes in this community are weakly interconnected._
- **Why does `Student` connect `Student` to `HasPublicPhoto`, `UniqueAccountEmail`, `Models & Policies`, `Panels & Dashboard Widgets`, `Filament\Schemas\Schema`, `Course Status & Factories`, `Student Auth Controller`, `AuditFixesTest.php`, `Illuminate\Database\Eloquent\Factories\HasFactory`, `Illuminate\Http\JsonResponse`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Admin`, `AuditFixesTest`, `StudentResetPassword`?**
  _High betweenness centrality (0.111) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.11262939958592133 - nodes in this community are weakly interconnected._
- **Why does `Admin` connect `Admin` to `Student`, `HasPublicPhoto`, `AdminRole`, `UniqueAccountEmail`, `Models & Policies`, `SecurityFixesTest`, `Filament Tables & Actions`, `Panels & Dashboard Widgets`, `Teacher`, `Filament\Schemas\Schema`, `App Service Provider & Routes`, `Illuminate\Database\Eloquent\Factories\HasFactory`, `AdminForm.php`, `AuditFixesTest.php`?**
  _High betweenness centrality (0.106) - this node is a cross-community bridge._
- **Should `Models & Policies` be split into smaller, more focused modules?**
  _Cohesion score 0.0528169014084507 - nodes in this community are weakly interconnected._