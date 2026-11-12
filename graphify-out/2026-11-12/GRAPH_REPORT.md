# Graph Report - school-system  (2026-11-10)

## Corpus Check
- Corpus is ~19,164 words - fits in a single context window. You may not need a graph.

## Summary
- 879 nodes · 1945 edges · 50 communities (29 shown, 21 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 11 edges (avg confidence: 0.82)
- Token cost: 52,222 input · 0 output

## Community Hubs (Navigation)
- Admin Model & Auth
- React Student Portal
- Roles & Security Tests
- Enums & Filament Forms
- Models & Policies
- Enrollment & Domain Exceptions
- Filament Tables & Actions
- Database Migrations
- Panels & Dashboard Widgets
- Lecture Service & Policy
- Contact Resource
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
- Student Password Reset
- Catalog API Controller
- API JSON Resources
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Admin Resource
- Course Resource
- Teacher Resource
- Composer Config
- Admin Lecture Resource
- Admin Student Resource
- Teacher Lecture Resource
- Teacher Student Resource
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery

## God Nodes (most connected - your core abstractions)
1. `Teacher` - 59 edges
2. `Admin` - 52 edges
3. `Student` - 44 edges
4. `Course` - 38 edges
5. `Lecture` - 25 edges
6. `AdminRole` - 22 edges
7. `Contact` - 19 edges
8. `App()` - 19 edges
9. `RolesAndTwoFactorTest` - 19 edges
10. `CourseCatalogServiceInterface` - 18 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/SecurityFixesTest.php → app/Notifications/StudentResetPassword.php
- `{closure#1}()` --references_constant--> `AdminRole`  [EXTRACTED]
  app/Filament/Resources/Admins/Tables/AdminsTable.php → app/Enums/AdminRole.php
- `{closure#3}()` --references--> `SchoolException`  [EXTRACTED]
  bootstrap/app.php → app/Exceptions/SchoolException.php
- `{closure#1}()` --references--> `Admin`  [EXTRACTED]
  app/Filament/Resources/Admins/Schemas/AdminForm.php → app/Models/Admin.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (50 total, 21 thin omitted)

### Community 0 - "Admin Model & Auth"
Cohesion: 0.06
Nodes (14): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, {closure#1}(), LowercasesEmail (+6 more)

### Community 1 - "React Student Portal"
Cohesion: 0.11
Nodes (58): react, react-router-dom, ensureCsrf(), errorText(), http, App(), AuthContext, AuthProvider() (+50 more)

### Community 2 - "Roles & Security Tests"
Cohesion: 0.05
Nodes (10): AdminRole, Staff, SuperAdmin, StudentResetPassword, PanelAccessTest, RolesAndTwoFactorTest, {closure#1}(), SecurityFixesTest (+2 more)

### Community 3 - "Enums & Filament Forms"
Cohesion: 0.07
Nodes (11): Gender, Female, Male, {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}(), {closure#1}() (+3 more)

### Community 4 - "Models & Policies"
Cohesion: 0.08
Nodes (6): Course, AdminPolicy, ContactPolicy, CoursePolicy, StudentPolicy, TeacherPolicy

### Community 5 - "Enrollment & Domain Exceptions"
Cohesion: 0.07
Nodes (13): AlreadyEnrolledException, CourseNotEnrollableException, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), Contact (+5 more)

### Community 6 - "Filament Tables & Actions"
Cohesion: 0.10
Nodes (10): ResetTwoFactorAction, AdminsTable, {closure#1}(), ContactsTable, CoursesTable, LecturesTable, StudentsTable, TeachersTable (+2 more)

### Community 7 - "Database Migrations"
Cohesion: 0.09
Nodes (19): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+11 more)

### Community 8 - "Panels & Dashboard Widgets"
Cohesion: 0.10
Nodes (4): TeacherOverview, SchoolOverview, AdminPanelProvider, TeacherPanelProvider

### Community 9 - "Lecture Service & Policy"
Cohesion: 0.11
Nodes (8): SchoolException, Lecture, LecturePolicy, LectureServiceInterface, LectureService, {closure#1}(), {closure#2}(), {closure#3}()

### Community 10 - "Contact Resource"
Cohesion: 0.14
Nodes (6): ContactResource, ContactForm, LectureForm, StudentForm, LectureForm, StudentForm

### Community 11 - "Frontend Dependencies"
Cohesion: 0.10
Nodes (26): dependencies, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies, axios@^1.11.0, concurrently@^9.0.1 (+18 more)

### Community 12 - "Course Status & Factories"
Cohesion: 0.09
Nodes (9): CourseStatus, Active, Expired, Soon, CourseFactory, StudentFactory, TeacherFactory, UserFactory (+1 more)

### Community 13 - "Filament List Pages"
Cohesion: 0.12
Nodes (8): ListAdmins, ListContacts, ListCourses, ListLectures, ListStudents, ListTeachers, ListLectures, ListStudents

### Community 14 - "Filament Edit Pages"
Cohesion: 0.13
Nodes (7): EditAdmin, EditContact, EditCourse, EditLecture, EditStudent, EditTeacher, EditLecture

### Community 16 - "App Service Provider & Routes"
Cohesion: 0.14
Nodes (8): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#1}()

### Community 17 - "Student Auth Controller"
Cohesion: 0.15
Nodes (4): StudentAuthController, StudentProfileUpdateRequest, StudentRegisterRequest, StudentResource

### Community 18 - "Form Request Validation"
Cohesion: 0.15
Nodes (4): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament Create Pages"
Cohesion: 0.21
Nodes (6): CreateAdmin, CreateCourse, CreateLecture, CreateStudent, CreateTeacher, CreateLecture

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

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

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

## Knowledge Gaps
- **17 isolated node(s):** `SuperAdmin`, `Staff`, `Soon`, `Active`, `Expired` (+12 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 234 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **21 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Teacher` connect `Admin Model & Auth` to `Teacher Lecture Resource`, `Roles & Security Tests`, `Enums & Filament Forms`, `Models & Policies`, `Enrollment & Domain Exceptions`, `Filament Tables & Actions`, `Panels & Dashboard Widgets`, `Lecture Service & Policy`, `Contact Resource`, `Course Status & Factories`, `Course Catalog Service`, `Catalog API Controller`?**
  _High betweenness centrality (0.128) - this node is a cross-community bridge._
- **What connects `SuperAdmin`, `Staff`, `Soon` to the rest of the system?**
  _17 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Admin Model & Auth` be split into smaller, more focused modules?**
  _Cohesion score 0.06 - nodes in this community are weakly interconnected._
- **Why does `Admin` connect `Admin Model & Auth` to `Roles & Security Tests`, `Enums & Filament Forms`, `Models & Policies`, `Filament Tables & Actions`, `Panels & Dashboard Widgets`, `Lecture Service & Policy`, `Contact Resource`, `App Service Provider & Routes`?**
  _High betweenness centrality (0.110) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.11325724319578578 - nodes in this community are weakly interconnected._
- **Why does `Student` connect `Admin Model & Auth` to `Roles & Security Tests`, `Enums & Filament Forms`, `Models & Policies`, `Enrollment & Domain Exceptions`, `Panels & Dashboard Widgets`, `Contact Resource`, `Course Status & Factories`, `Student Password Reset`?**
  _High betweenness centrality (0.080) - this node is a cross-community bridge._
- **Should `Roles & Security Tests` be split into smaller, more focused modules?**
  _Cohesion score 0.05110809588421529 - nodes in this community are weakly interconnected._