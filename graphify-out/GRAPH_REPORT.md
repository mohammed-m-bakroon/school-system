# Graph Report - school-system  (2026-11-16)

## Corpus Check
- 249 files · ~47,862 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1662 nodes · 4035 edges · 102 communities (59 shown, 43 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 61 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `9c6f6733`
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
- Contact
- package.json
- Filament\Tables\Table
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
- web.php
- CoursePolicy
- Illuminate\Database\Eloquent\Model
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Teacher
- AuditFixesTest
- Illuminate\Support\Str
- Composer Config
- PaymentTest
- QuizQuestion
- Teacher/Resources/Students/StudentResource.php
- ContactResource
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- QuizForm.php
- LectureVideoFields.php
- Announcement
- QuizTest
- LectureProgress
- SecurityFixesTest
- LectureVideoTest
- CreateSuperAdmin.php
- AdminResource
- Filament/Resources/Students/Schemas/StudentForm.php
- AdminForm.php
- CourseCatalogServiceInterface
- api.php
- bootstrap/app.php
- PaymentResource
- StudentAuthController
- DatabaseSeeder
- AdminPolicy
- CLAUDE.md
- Filament\Forms\Components\TextInput
- UniqueAccountEmail
- ListPayments.php
- Course
- PaymentPolicy
- Quiz
- StudentAuthController.php
- QuizPolicy
- QuizAttempt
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
- 2026_11_10_100000_add_roles_and_two_factor_to_accounts.php
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- 0001_01_01_000001_create_cache_table.php
- 2026_11_12_100000_add_email_verified_at_to_students.php
- 2026_11_12_200000_add_video_to_lectures.php
- CourseStatusTest.php

## God Nodes (most connected - your core abstractions)
1. `Student` - 87 edges
2. `Course` - 73 edges
3. `Teacher` - 72 edges
4. `Admin` - 66 edges
5. `t()` - 57 edges
6. `Payment` - 42 edges
7. `Lecture` - 39 edges
8. `errorText()` - 32 edges
9. `Announcement` - 29 edges
10. `SchoolException` - 27 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `LectureProgressTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Course.php
- `QuizTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Course.php
- `WatchProgressTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/WatchProgressTest.php → app/Models/Course.php
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (102 total, 43 thin omitted)

### Community 0 - "Student"
Cohesion: 0.13
Nodes (3): {closure#1}(), Student, StudentAccountService

### Community 1 - "React Student Portal"
Cohesion: 0.06
Nodes (112): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+104 more)

### Community 2 - "AdminRole"
Cohesion: 0.05
Nodes (12): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, TeacherOverview (+4 more)

### Community 3 - "Payment"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.16
Nodes (3): PaymentMethodPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "Lecture"
Cohesion: 0.05
Nodes (19): AlreadyEnrolledException, CourseNotEnrollableException, SchoolException, VdoCipherUpload, DeleteVdoCipherVideo, {closure#1}(), {closure#2}(), {closure#3}() (+11 more)

### Community 6 - "Filament\Tables\Table"
Cohesion: 0.10
Nodes (12): ResetTwoFactorAction, {closure#1}(), LecturesTable, StudentsTable, {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}() (+4 more)

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.31
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 8 - "Contact"
Cohesion: 0.14
Nodes (6): {closure#1}(), {closure#2}(), Contact, ContactPolicy, ContactService, ContactServiceInterface

### Community 9 - "package.json"
Cohesion: 0.09
Nodes (30): dependencies, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies (+22 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.12
Nodes (7): AnnouncementForm, AnnouncementResource, CourseResource, CourseForm, CoursesTable, AnnouncementsTable, AnnouncementResource

### Community 11 - "TeacherResource"
Cohesion: 0.10
Nodes (6): PaymentMethodResource, StudentForm, TeacherForm, TeachersTable, TeacherResource, LectureForm

### Community 12 - "CourseStatus"
Cohesion: 0.10
Nodes (8): CourseStatus, Active, Expired, Soon, CourseFactory, StudentFactory, TeacherFactory, UserFactory

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (14): ListAdmins, ListAnnouncements, ListContacts, ListCourses, ListLectures, ListPaymentMethods, ListPayments, ListQuizzes (+6 more)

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
Cohesion: 0.10
Nodes (10): CreateAdmin, CreateAnnouncement, CreateCourse, CreateLecture, CreatePaymentMethod, CreateQuiz, CreateStudent, CreateTeacher (+2 more)

### Community 21 - "web.php"
Cohesion: 0.15
Nodes (4): CertificateController, SecurityHeaders, SetLocaleFromHeader, {closure#1}()

### Community 23 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.10
Nodes (4): {closure#1}(), {closure#2}(), Certificate, Enrollment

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
Nodes (8): {closure#2}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, LowercasesEmail, Teacher, User

### Community 29 - "Illuminate\Support\Str"
Cohesion: 0.18
Nodes (3): Gender, Female, Male

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 32 - "QuizQuestion"
Cohesion: 0.43
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.10
Nodes (13): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), StudentResource, StudentsTable, {closure#1}() (+5 more)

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

### Community 50 - "QuizForm.php"
Cohesion: 0.22
Nodes (6): {closure#3}(), {closure#4}(), {closure#7}(), {closure#1}(), {closure#3}(), {closure#4}()

### Community 51 - "LectureVideoFields.php"
Cohesion: 0.21
Nodes (9): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#5}(), {closure#6}() (+1 more)

### Community 52 - "Announcement"
Cohesion: 0.06
Nodes (15): {closure#1}(), SendAnnouncementEmails, Announcement, {closure#1}(), QueuedEmail, NewAnnouncement, PaymentReviewed, StudentResetPassword (+7 more)

### Community 58 - "AdminResource"
Cohesion: 0.20
Nodes (3): AdminResource, AdminForm, AdminsTable

### Community 60 - "AdminForm.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#7}(), {closure#8}()

### Community 61 - "CourseCatalogServiceInterface"
Cohesion: 0.18
Nodes (4): CatalogController, CourseResource, TeacherResource, CourseCatalogServiceInterface

### Community 62 - "api.php"
Cohesion: 0.15
Nodes (3): {closure#8}(), LearningProgressController, LecturePlaybackController

### Community 63 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 64 - "PaymentResource"
Cohesion: 0.14
Nodes (3): PaymentResource, PaymentInfolist, PaymentsTable

### Community 65 - "StudentAuthController"
Cohesion: 0.15
Nodes (5): StudentAuthController, {closure#1}(), StudentProfileUpdateRequest, StudentResource, StudentAccountServiceInterface

### Community 70 - "Filament\Forms\Components\TextInput"
Cohesion: 0.18
Nodes (3): ContactForm, LectureForm, StudentForm

### Community 71 - "UniqueAccountEmail"
Cohesion: 0.11
Nodes (5): CreateSuperAdmin, {closure#2}(), {closure#1}(), StudentRegisterRequest, UniqueAccountEmail

### Community 73 - "Course"
Cohesion: 0.09
Nodes (4): {closure#1}(), {closure#2}(), Course, CertificateService

### Community 75 - "Quiz"
Cohesion: 0.23
Nodes (3): {closure#2}(), {closure#1}(), Quiz

### Community 76 - "StudentAuthController.php"
Cohesion: 0.17
Nodes (6): {closure#1}(), StudentAnnouncementController, StudentPaymentController, StudentQuizController, StudentVerificationController, Controller

### Community 78 - "QuizAttempt"
Cohesion: 0.13
Nodes (7): {closure#3}(), QuizAttempt, QuizAttemptPolicy, {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 79 - "QuizResource"
Cohesion: 0.12
Nodes (5): QuizForm, QuizResource, QuizzesTable, CreateQuiz, QuizResource

### Community 81 - "TestCase"
Cohesion: 0.07
Nodes (8): ArabicApiTest, LectureProgressTest, {closure#1}(), {closure#2}(), {closure#3}(), PanelAccessTest, StudentApiTest, TestCase

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 87 - "PaymentMethod"
Cohesion: 0.27
Nodes (4): {closure#1}(), {closure#1}(), {closure#1}(), PaymentMethod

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
- **22 isolated node(s):** `Staff`, `SuperAdmin`, `Approved`, `Pending`, `Rejected` (+17 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 423 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **43 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `AdminRole`, `Illuminate\Contracts\Auth\Authenticatable`, `Lecture`, `Filament\Tables\Table`, `CourseStatus`, `Illuminate\Foundation\Http\FormRequest`, `Teacher`, `AuditFixesTest`, `Illuminate\Support\Str`, `PaymentTest`, `Teacher/Resources/Students/StudentResource.php`, `Announcement`, `QuizTest`, `LectureProgress`, `Filament/Resources/Students/Schemas/StudentForm.php`, `api.php`, `StudentAuthController`, `ListPayments.php`, `Course`, `Quiz`, `StudentAuthController.php`, `QuizAttempt`, `TestCase`?**
  _High betweenness centrality (0.115) - this node is a cross-community bridge._
- **What connects `Staff`, `SuperAdmin`, `Approved` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Student` be split into smaller, more focused modules?**
  _Cohesion score 0.12535612535612536 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Student`, `StudentAuthController`, `AdminRole`, `Lecture`, `ListPayments.php`, `Filament\Tables\Table`, `StudentAuthController.php`, `CourseStatus`, `Contact`, `TestCase`, `Illuminate\Database\Eloquent\Model`, `QuizTest`, `CoursePolicy`, `PaymentMethod`, `Teacher`, `CourseCatalogServiceInterface`, `api.php`, `PaymentTest`?**
  _High betweenness centrality (0.105) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.05815602836879433 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Student`, `AdminRole`, `Illuminate\Contracts\Auth\Authenticatable`, `Lecture`, `Filament\Tables\Table`, `Filament\Tables\Table`, `CourseStatus`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Support\Str`, `Teacher/Resources/Students/StudentResource.php`, `QuizForm.php`, `Announcement`, `CourseCatalogServiceInterface`, `UniqueAccountEmail`, `Course`, `Quiz`, `QuizResource`, `TestCase`, `LectureResource`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.051560379918588875 - nodes in this community are weakly interconnected._