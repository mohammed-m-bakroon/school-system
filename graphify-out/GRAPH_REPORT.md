# Graph Report - school-system  (2026-11-20)

## Corpus Check
- 311 files · ~68,130 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 2252 nodes · 5778 edges · 129 communities (69 shown, 60 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 155 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `b5fee949`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Filament\Tables\Table
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- Student
- Gradebook.php
- Illuminate\Database\Schema\Blueprint
- Illuminate\Database\Eloquent\Model
- package.json
- Filament\Schemas\Schema
- Illuminate\Http\JsonResponse
- StudentApiTest
- Filament List Pages
- Filament Edit Pages
- Contact
- Illuminate\Http\Request
- App\Models\Lecture
- Illuminate\Foundation\Http\FormRequest
- Laravel README Concepts
- Filament\Resources\Pages\CreateRecord
- Student
- CourseResource
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Admin
- AuditFixesTest
- VideoUploadTest
- Composer Config
- PaymentTest
- Messages.php
- ChatService
- WatchProgressTest
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- AdminPanelProvider.php
- LectureVideoTest
- Illuminate\Database\Eloquent\Builder
- App\Filament\Teacher\Resources\Lectures\LectureResource
- App\Models\Lecture
- SecurityFixesTest
- Assignment
- AdminForm.php
- Illuminate\Database\Eloquent\Factories\Factory
- Illuminate\Foundation\Testing\RefreshDatabase
- CourseMaterial
- App\Http\Controllers\Api\CatalogController
- ListPayments.php
- GradebookTest.php
- Course
- GradebookTest
- DatabaseSeeder
- QuizTest
- CLAUDE.md
- AssignmentResource.php
- App\Models\Course
- VideoUpload
- bootstrap/app.php
- PaymentMethod
- CourseMaterialTest
- Illuminate\Http\JsonResponse
- ChatTest
- VideoUploadStatus
- 2026_11_17_100000_create_chat_tables.php
- AnnouncementTest
- AdminPolicy
- open
- AnnouncementTest.php
- LectureVideoTest
- Lecture
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- Illuminate\Database\Migrations\Migration
- Announcement
- StudentResetPassword
- CourseMaterialPolicy
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- Contact
- 0001_01_01_000001_create_cache_table.php
- BackupTest.php
- 2026_11_12_200000_add_video_to_lectures.php
- CourseStatusTest.php
- ContactResource
- App\Services\VdoCipher
- 2026_11_16_200000_add_issued_by_to_certificates.php
- CourseCatalogServiceInterface
- TeacherCoursesTest
- App\Models\LectureProgress
- Backups
- App\Models\QuizAttempt
- CleanVideoUploads.php
- 2026_11_18_200000_create_course_teacher_table.php
- LectureProgressTest
- UniqueAccountEmail
- VideoUploadController
- AssignmentResource
- StudentProfileUpdateRequest.php
- AssignmentPolicy
- 2026_11_12_100000_add_email_verified_at_to_students.php
- ContactServiceInterface
- StudentRegisterRequest.php
- Illuminate\Validation\Rules\Password
- 2026_11_20_100000_create_assignments_tables.php

## God Nodes (most connected - your core abstractions)
1. `Teacher` - 111 edges
2. `Course` - 94 edges
3. `Student` - 75 edges
4. `t()` - 74 edges
5. `Admin` - 56 edges
6. `Lecture` - 45 edges
7. `Assignment` - 42 edges
8. `Payment` - 42 edges
9. `errorText()` - 40 edges
10. `AssignmentSubmission` - 38 edges

## Surprising Connections (you probably didn't know these)
- `{closure#4}()` --references--> `Course`  [EXTRACTED]
  database/factories/TeacherFactory.php → app/Models/Course.php
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `QuizTest` --references--> `Quiz`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Quiz.php
- `TeacherCoursesTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/TeacherCoursesTest.php → app/Models/Course.php
- `TeacherCoursesTest` --references--> `Teacher`  [EXTRACTED]
  tests/Feature/TeacherCoursesTest.php → app/Models/Teacher.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (129 total, 60 thin omitted)

### Community 0 - "Filament\Tables\Table"
Cohesion: 0.10
Nodes (7): AdminsTable, ContactsTable, CoursesTable, LecturesTable, StudentsTable, TeachersTable, QuizzesTable

### Community 1 - "React Student Portal"
Cohesion: 0.05
Nodes (134): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AssignmentItem() (+126 more)

### Community 2 - "AdminRole"
Cohesion: 0.12
Nodes (9): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, {closure#1}() (+1 more)

### Community 3 - "Payment"
Cohesion: 0.11
Nodes (15): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.09
Nodes (6): AssignmentSubmissionPolicy, LecturePolicy, PaymentPolicy, QuizPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "Student"
Cohesion: 0.10
Nodes (10): AlreadyEnrolledException, CourseNotEnrollableException, Enrollment, EnrollmentServiceInterface, EnrollmentService, {closure#1}(), {closure#2}(), {closure#3}() (+2 more)

### Community 6 - "Gradebook.php"
Cohesion: 0.10
Nodes (6): {closure#1}(), {closure#18}(), {closure#2}(), {closure#4}(), {closure#6}(), Gradebook

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.18
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+3 more)

### Community 8 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.19
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), QuizQuestion

### Community 9 - "package.json"
Cohesion: 0.09
Nodes (30): dependencies, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies (+22 more)

### Community 10 - "Filament\Schemas\Schema"
Cohesion: 0.06
Nodes (17): AnnouncementForm, CourseMaterialForm, AdminResource, AdminForm, AnnouncementResource, CourseMaterialResource, LectureResource, PaymentInfolist (+9 more)

### Community 11 - "Illuminate\Http\JsonResponse"
Cohesion: 0.11
Nodes (11): {closure#2}(), {closure#3}(), {closure#3}(), {closure#2}(), StudentQuizController, Quiz, QuizAttempt, {closure#1}() (+3 more)

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (16): ListAdmins, ListAnnouncements, ListContacts, ListCourseMaterials, ListCourses, ListLectures, ListPaymentMethods, ListQuizzes (+8 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.07
Nodes (14): EditAdmin, EditAnnouncement, EditContact, EditCourseMaterial, EditCourse, EditLecture, EditPaymentMethod, EditQuiz (+6 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.13
Nodes (17): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+9 more)

### Community 17 - "App\Models\Lecture"
Cohesion: 0.16
Nodes (6): {closure#1}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}()

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.19
Nodes (3): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.09
Nodes (11): CreateAdmin, CreateAnnouncement, CreateCourseMaterial, CreateCourse, CreateLecture, CreatePaymentMethod, CreateStudent, CreateTeacher (+3 more)

### Community 21 - "Student"
Cohesion: 0.12
Nodes (3): Student, StudentAccountServiceInterface, StudentAccountService

### Community 22 - "CourseResource"
Cohesion: 0.12
Nodes (5): CourseResource, CourseForm, LectureForm, PaymentMethodResource, StudentForm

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
Cohesion: 0.07
Nodes (14): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, {closure#1}(), LowercasesEmail (+6 more)

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 33 - "ChatService"
Cohesion: 0.11
Nodes (10): {closure#1}(), {closure#3}(), StudentChatController, ChatMessage, ChatService, {closure#1}(), {closure#3}(), {closure#4}() (+2 more)

### Community 35 - "Composer Requirements"
Cohesion: 0.29
Nodes (7): require, filament/filament, laravel/framework, laravel/sanctum, laravel/tinker, php, spatie/laravel-backup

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
Cohesion: 0.08
Nodes (6): TeacherOverview, SchoolOverview, AdminPanelProvider, {closure#2}(), {closure#1}(), TeacherPanelProvider

### Community 51 - "LectureVideoTest"
Cohesion: 0.07
Nodes (20): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+12 more)

### Community 52 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.04
Nodes (36): QuizForm, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#6}(), {closure#1}() (+28 more)

### Community 53 - "App\Filament\Teacher\Resources\Lectures\LectureResource"
Cohesion: 0.14
Nodes (4): LectureResource, EditLecture, LectureForm, LecturesTable

### Community 56 - "Assignment"
Cohesion: 0.05
Nodes (27): QuizAttemptsRelationManager, {closure#4}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}() (+19 more)

### Community 57 - "AdminForm.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#7}(), {closure#8}()

### Community 58 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.12
Nodes (4): CourseFactory, StudentFactory, TeacherFactory, UserFactory

### Community 59 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.09
Nodes (8): CourseStatus, Active, Expired, Soon, CreateLecture, ArabicApiTest, PanelAccessTest, TestCase

### Community 60 - "CourseMaterial"
Cohesion: 0.12
Nodes (8): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), CourseMaterial

### Community 61 - "App\Http\Controllers\Api\CatalogController"
Cohesion: 0.10
Nodes (3): StudentAuthController, LectureResource, StudentResource

### Community 62 - "ListPayments.php"
Cohesion: 0.12
Nodes (5): {closure#1}(), {closure#2}(), {closure#4}(), ListPayments, PaymentResource

### Community 64 - "Course"
Cohesion: 0.08
Nodes (4): {closure#1}(), {closure#1}(), Course, CoursePolicy

### Community 70 - "AssignmentResource.php"
Cohesion: 0.09
Nodes (4): ResetTwoFactorAction, LectureVideoFields, PhotoUpload, StudentForm

### Community 71 - "App\Models\Course"
Cohesion: 0.13
Nodes (7): StudentGradesController, StudentMaterialController, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), GradebookService

### Community 72 - "VideoUpload"
Cohesion: 0.21
Nodes (4): {closure#1}(), {closure#1}(), VideoUpload, OffsetMismatch

### Community 73 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 74 - "PaymentMethod"
Cohesion: 0.16
Nodes (4): {closure#1}(), {closure#1}(), PaymentMethod, PaymentMethodPolicy

### Community 76 - "Illuminate\Http\JsonResponse"
Cohesion: 0.11
Nodes (9): {closure#1}(), StudentAnnouncementController, {closure#1}(), StudentPasswordController, {closure#1}(), StudentPaymentController, StudentVerificationController, Controller (+1 more)

### Community 78 - "VideoUploadStatus"
Cohesion: 0.18
Nodes (7): VideoUploadStatus, Done, Failed, Received, Receiving, Sending, VdoCipherUpload

### Community 83 - "AnnouncementTest.php"
Cohesion: 0.14
Nodes (7): {closure#1}(), AssignmentGraded, CertificateIssued, QueuedEmail, NewAnnouncement, PaymentReviewed, StudentVerifyEmail

### Community 84 - "LectureVideoTest"
Cohesion: 0.11
Nodes (3): LearningProgressController, LecturePlaybackController, LectureVideoTest

### Community 85 - "Lecture"
Cohesion: 0.18
Nodes (6): {closure#2}(), {closure#2}(), {closure#3}(), Lecture, LectureServiceInterface, LectureService

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 90 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.13
Nodes (4): {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}()

### Community 91 - "Announcement"
Cohesion: 0.13
Nodes (10): {closure#1}(), {closure#2}(), {closure#3}(), SendAnnouncementEmails, Announcement, AnnouncementPolicy, AnnouncementService, {closure#1}() (+2 more)

### Community 93 - "StudentResetPassword"
Cohesion: 0.25
Nodes (3): StudentResetPassword, {closure#1}(), {closure#1}()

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
Cohesion: 0.19
Nodes (4): {closure#1}(), {closure#2}(), Contact, ContactPolicy

### Community 109 - "CourseCatalogServiceInterface"
Cohesion: 0.18
Nodes (4): CatalogController, CourseResource, TeacherResource, CourseCatalogServiceInterface

### Community 115 - "Backups"
Cohesion: 0.40
Nodes (4): Backups, Off-site copy (strongly recommended), Restore, Setup

### Community 117 - "CleanVideoUploads.php"
Cohesion: 0.24
Nodes (3): CleanVideoUploads, {closure#1}(), SendTestEmail

### Community 119 - "2026_11_18_200000_create_course_teacher_table.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#3}(), {closure#4}()

### Community 121 - "UniqueAccountEmail"
Cohesion: 0.18
Nodes (4): {closure#2}(), {closure#1}(), {closure#1}(), UniqueAccountEmail

### Community 132 - "StudentRegisterRequest.php"
Cohesion: 0.25
Nodes (4): Gender, Female, Male, StudentRegisterRequest

## Knowledge Gaps
- **28 isolated node(s):** `Active`, `Expired`, `Soon`, `Female`, `Male` (+23 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 571 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **60 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Course` connect `Course` to `Student`, `Illuminate\Database\Eloquent\Model`, `Filament\Schemas\Schema`, `Illuminate\Http\JsonResponse`, `Contact`, `App\Models\Lecture`, `Student`, `Admin`, `PaymentTest`, `WatchProgressTest`, `AdminPanelProvider.php`, `Assignment`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `App\Http\Controllers\Api\CatalogController`, `ListPayments.php`, `GradebookTest.php`, `QuizTest`, `App\Models\Course`, `CourseMaterialTest`, `Illuminate\Http\JsonResponse`, `ChatTest`, `Lecture`, `CourseCatalogServiceInterface`, `TeacherCoursesTest`, `LectureProgressTest`?**
  _High betweenness centrality (0.091) - this node is a cross-community bridge._
- **Are the 2 inferred relationships involving `Teacher` (e.g. with `.getEloquentQuery()` and `.getEloquentQuery()`) actually correct?**
  _`Teacher` has 2 INFERRED edges - model-reasoned connections that need verification._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _28 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Filament\Tables\Table` be split into smaller, more focused modules?**
  _Cohesion score 0.0960591133004926 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Admin` to `Illuminate\Contracts\Auth\Authenticatable`, `Student`, `Illuminate\Database\Eloquent\Model`, `Filament\Schemas\Schema`, `Contact`, `App\Models\Lecture`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `VideoUploadTest`, `Messages.php`, `ChatService`, `WatchProgressTest`, `AdminPanelProvider.php`, `Illuminate\Database\Eloquent\Builder`, `App\Filament\Teacher\Resources\Lectures\LectureResource`, `Illuminate\Foundation\Testing\RefreshDatabase`, `GradebookTest.php`, `AssignmentResource.php`, `CourseMaterialTest`, `ChatTest`, `Lecture`, `Announcement`, `CourseMaterialPolicy`, `CourseCatalogServiceInterface`, `TeacherCoursesTest`, `UniqueAccountEmail`, `AssignmentResource`?**
  _High betweenness centrality (0.070) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.05208859389654426 - nodes in this community are weakly interconnected._
- **Why does `Student` connect `Student` to `Student`, `Filament\Schemas\Schema`, `Illuminate\Http\JsonResponse`, `App\Models\Lecture`, `Admin`, `PaymentTest`, `AdminPanelProvider.php`, `Assignment`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `App\Http\Controllers\Api\CatalogController`, `ListPayments.php`, `Course`, `GradebookTest`, `Illuminate\Http\JsonResponse`, `LectureVideoTest`, `Announcement`, `StudentResetPassword`, `App\Services\VdoCipher`, `App\Models\LectureProgress`, `UniqueAccountEmail`?**
  _High betweenness centrality (0.053) - this node is a cross-community bridge._