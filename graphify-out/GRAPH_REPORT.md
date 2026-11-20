# Graph Report - school-system  (2026-11-20)

## Corpus Check
- 305 files · ~65,582 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 2189 nodes · 5595 edges · 135 communities (70 shown, 65 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 149 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `9ce6e757`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- AdminResource
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- Student
- PaymentMethodResource.php
- Illuminate\Database\Schema\Blueprint
- Illuminate\Database\Eloquent\Model
- package.json
- Filament\Tables\Table
- Illuminate\Http\JsonResponse
- CourseStatus
- Filament List Pages
- Filament Edit Pages
- Contact
- Illuminate\Http\Request
- StudentResource
- Illuminate\Foundation\Http\FormRequest
- Laravel README Concepts
- Filament\Resources\Pages\CreateRecord
- Student
- UniqueAccountEmail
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
- Quiz
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- AdminPanelProvider.php
- LectureVideoTest
- Illuminate\Database\Eloquent\Builder
- QuizResource
- App\Models\Lecture
- SecurityFixesTest
- AssignmentSubmission
- AdminForm.php
- Illuminate\Database\Eloquent\Factories\Factory
- Illuminate\Foundation\Testing\RefreshDatabase
- CourseMaterial
- App\Http\Controllers\Api\CatalogController
- PaymentResource
- Teacher/Resources/Students/Tables/StudentsTable.php
- Course
- App\Http\Controllers\Api\StudentAuthController
- DatabaseSeeder
- Teacher
- CLAUDE.md
- Filament\Schemas\Schema
- Illuminate\Database\Eloquent\Model
- VideoUpload
- bootstrap/app.php
- PaymentMethod
- Conversation
- Illuminate\Http\JsonResponse
- QuizPolicy
- VideoUploadStatus
- 2026_11_17_100000_create_chat_tables.php
- AnnouncementTest
- AdminPolicy
- open
- AnnouncementTest.php
- Course.php
- Lecture
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- Illuminate\Database\Migrations\Migration
- AnnouncementPolicy
- AssignmentTest
- Teacher/Resources/Students/StudentResource.php
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- Contact
- 0001_01_01_000001_create_cache_table.php
- BackupTest.php
- 2026_11_12_200000_add_video_to_lectures.php
- Assignment
- ContactResource
- App\Services\VdoCipher
- CoursePolicy
- 2026_11_16_200000_add_issued_by_to_certificates.php
- CourseCatalogServiceInterface
- TeacherCoursesTest
- App\Models\LectureProgress
- QuizAttemptsRelationManager.php
- Teachers/TeacherResource.php
- StudentAssignmentController.php
- Backups
- App\Models\QuizAttempt
- CleanVideoUploads.php
- LectureResource
- 2026_11_18_200000_create_course_teacher_table.php
- LectureProgressTest
- Filament/Resources/Students/Schemas/StudentForm.php
- VideoUploadController
- AssignmentResource
- StudentProfileUpdateRequest.php
- AssignmentPolicy
- 2026_11_12_100000_add_email_verified_at_to_students.php
- TeacherFactory.php
- ContactServiceInterface
- AssignmentSubmissionPolicy
- StudentRegisterRequest.php
- Illuminate\Validation\Rules\Password
- 2026_11_20_100000_create_assignments_tables.php

## God Nodes (most connected - your core abstractions)
1. `Teacher` - 111 edges
2. `Course` - 94 edges
3. `Student` - 75 edges
4. `t()` - 71 edges
5. `Admin` - 56 edges
6. `Lecture` - 45 edges
7. `Assignment` - 42 edges
8. `Payment` - 42 edges
9. `AssignmentSubmission` - 38 edges
10. `errorText()` - 38 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --references--> `Teacher`  [EXTRACTED]
  database/factories/TeacherFactory.php → app/Models/Teacher.php
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `{closure#4}()` --references--> `Course`  [EXTRACTED]
  database/factories/TeacherFactory.php → app/Models/Course.php
- `AssignmentTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/AssignmentTest.php → app/Models/Course.php
- `ChatTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/ChatTest.php → app/Models/Course.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (135 total, 65 thin omitted)

### Community 1 - "React Student Portal"
Cohesion: 0.05
Nodes (131): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AssignmentItem() (+123 more)

### Community 2 - "AdminRole"
Cohesion: 0.12
Nodes (9): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, {closure#1}() (+1 more)

### Community 3 - "Payment"
Cohesion: 0.14
Nodes (13): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.09
Nodes (5): CourseMaterialPolicy, PaymentMethodPolicy, PaymentPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "Student"
Cohesion: 0.13
Nodes (10): AlreadyEnrolledException, CourseNotEnrollableException, SchoolException, EnrollmentServiceInterface, EnrollmentService, {closure#1}(), {closure#2}(), {closure#3}() (+2 more)

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.18
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+3 more)

### Community 8 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.31
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 9 - "package.json"
Cohesion: 0.09
Nodes (30): dependencies, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies (+22 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (15): AnnouncementForm, CourseMaterialForm, AnnouncementResource, CourseMaterialResource, CourseResource, CoursesTable, LecturesTable, StudentsTable (+7 more)

### Community 11 - "Illuminate\Http\JsonResponse"
Cohesion: 0.11
Nodes (9): {closure#3}(), {closure#3}(), {closure#2}(), Quiz, QuizAttempt, {closure#1}(), {closure#2}(), {closure#3}() (+1 more)

### Community 12 - "CourseStatus"
Cohesion: 0.08
Nodes (7): CourseStatus, Active, Expired, Soon, ArabicApiTest, StudentApiTest, CourseStatusTest

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (16): ListAdmins, ListAnnouncements, ListContacts, ListCourseMaterials, ListCourses, ListLectures, ListPaymentMethods, ListQuizzes (+8 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.07
Nodes (15): EditAdmin, EditAnnouncement, EditContact, EditCourseMaterial, EditCourse, EditLecture, EditPaymentMethod, EditQuiz (+7 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.13
Nodes (17): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+9 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.19
Nodes (3): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.08
Nodes (12): CreateAdmin, CreateAnnouncement, CreateCourseMaterial, CreateCourse, CreateLecture, CreatePaymentMethod, CreateQuiz, CreateStudent (+4 more)

### Community 21 - "Student"
Cohesion: 0.09
Nodes (5): {closure#1}(), {closure#1}(), Student, StudentAccountServiceInterface, StudentAccountService

### Community 22 - "UniqueAccountEmail"
Cohesion: 0.24
Nodes (4): CreateSuperAdmin, {closure#2}(), {closure#1}(), UniqueAccountEmail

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
Nodes (7): {closure#2}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, LowercasesEmail, User

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 33 - "ChatService"
Cohesion: 0.17
Nodes (6): {closure#1}(), {closure#3}(), StudentChatController, ChatMessage, ChatService, {closure#4}()

### Community 34 - "Quiz"
Cohesion: 0.06
Nodes (3): ChatTest, QuizTest, WatchProgressTest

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
Cohesion: 0.09
Nodes (6): TeacherOverview, SchoolOverview, AdminPanelProvider, {closure#2}(), {closure#1}(), TeacherPanelProvider

### Community 51 - "LectureVideoTest"
Cohesion: 0.05
Nodes (20): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+12 more)

### Community 52 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.10
Nodes (18): {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+10 more)

### Community 53 - "QuizResource"
Cohesion: 0.12
Nodes (4): QuizForm, QuizResource, CreateQuiz, QuizResource

### Community 54 - "App\Models\Lecture"
Cohesion: 0.16
Nodes (7): DeleteVdoCipherVideo, ForwardVideoToVdoCipher, {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}()

### Community 56 - "AssignmentSubmission"
Cohesion: 0.12
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}() (+7 more)

### Community 57 - "AdminForm.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#7}(), {closure#8}()

### Community 58 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.16
Nodes (3): CourseFactory, StudentFactory, UserFactory

### Community 59 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.12
Nodes (7): CreateLecture, {closure#1}(), {closure#2}(), PanelAccessTest, {closure#1}(), {closure#2}(), TestCase

### Community 60 - "CourseMaterial"
Cohesion: 0.05
Nodes (17): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), SendAnnouncementEmails, Announcement (+9 more)

### Community 63 - "Teacher/Resources/Students/Tables/StudentsTable.php"
Cohesion: 0.13
Nodes (11): {closure#10}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#7}(), {closure#8}() (+3 more)

### Community 64 - "Course"
Cohesion: 0.12
Nodes (3): {closure#1}(), Course, {closure#4}()

### Community 67 - "Teacher"
Cohesion: 0.18
Nodes (4): {closure#1}(), Teacher, {closure#2}(), {closure#3}()

### Community 70 - "Filament\Schemas\Schema"
Cohesion: 0.05
Nodes (19): {closure#1}(), {closure#2}(), LectureVideoFields, PhotoUpload, AdminForm, ContactForm, CourseForm, LectureForm (+11 more)

### Community 71 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}()

### Community 72 - "VideoUpload"
Cohesion: 0.17
Nodes (5): {closure#1}(), {closure#1}(), VideoUpload, OffsetMismatch, VideoUploadService

### Community 73 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 74 - "PaymentMethod"
Cohesion: 0.19
Nodes (5): {closure#1}(), {closure#1}(), StudentPaymentController, {closure#1}(), PaymentMethod

### Community 76 - "Illuminate\Http\JsonResponse"
Cohesion: 0.17
Nodes (6): {closure#1}(), StudentAnnouncementController, StudentPasswordController, StudentQuizController, StudentVerificationController, Controller

### Community 78 - "VideoUploadStatus"
Cohesion: 0.18
Nodes (7): VideoUploadStatus, Done, Failed, Received, Receiving, Sending, VdoCipherUpload

### Community 83 - "AnnouncementTest.php"
Cohesion: 0.09
Nodes (10): {closure#1}(), AssignmentGraded, CertificateIssued, QueuedEmail, NewAnnouncement, PaymentReviewed, StudentResetPassword, StudentVerifyEmail (+2 more)

### Community 84 - "Course.php"
Cohesion: 0.12
Nodes (4): LearningProgressController, LecturePlaybackController, {closure#2}(), StudentMaterialController

### Community 85 - "Lecture"
Cohesion: 0.15
Nodes (4): Lecture, LecturePolicy, LectureServiceInterface, LectureService

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 90 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.13
Nodes (4): {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}()

### Community 94 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.12
Nodes (7): {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), StudentResource, StudentsTable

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

### Community 104 - "Assignment"
Cohesion: 0.18
Nodes (6): {closure#4}(), Assignment, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}()

### Community 109 - "CourseCatalogServiceInterface"
Cohesion: 0.18
Nodes (4): CatalogController, CourseResource, TeacherResource, CourseCatalogServiceInterface

### Community 112 - "QuizAttemptsRelationManager.php"
Cohesion: 0.20
Nodes (3): {closure#2}(), QuizAttemptsRelationManager, SubmissionsRelationManager

### Community 114 - "StudentAssignmentController.php"
Cohesion: 0.24
Nodes (3): {closure#2}(), StudentAssignmentController, AssignmentService

### Community 115 - "Backups"
Cohesion: 0.40
Nodes (4): Backups, Off-site copy (strongly recommended), Restore, Setup

### Community 117 - "CleanVideoUploads.php"
Cohesion: 0.24
Nodes (3): CleanVideoUploads, {closure#1}(), SendTestEmail

### Community 119 - "2026_11_18_200000_create_course_teacher_table.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#3}(), {closure#4}()

### Community 121 - "Filament/Resources/Students/Schemas/StudentForm.php"
Cohesion: 0.20
Nodes (4): Gender, Female, Male, {closure#1}()

## Knowledge Gaps
- **28 isolated node(s):** `Staff`, `SuperAdmin`, `Approved`, `Pending`, `Rejected` (+23 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 543 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **65 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Course` connect `Course` to `TeacherFactory.php`, `Student`, `Filament\Tables\Table`, `Illuminate\Http\JsonResponse`, `CourseStatus`, `Contact`, `Admin`, `PaymentTest`, `Quiz`, `AdminPanelProvider.php`, `App\Models\Lecture`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `CourseMaterial`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `App\Http\Controllers\Api\StudentAuthController`, `Filament\Schemas\Schema`, `Illuminate\Database\Eloquent\Model`, `PaymentMethod`, `Illuminate\Http\JsonResponse`, `Course.php`, `Lecture`, `AssignmentTest`, `CoursePolicy`, `CourseCatalogServiceInterface`, `TeacherCoursesTest`, `StudentAssignmentController.php`, `LectureProgressTest`?**
  _High betweenness centrality (0.103) - this node is a cross-community bridge._
- **Are the 2 inferred relationships involving `Teacher` (e.g. with `.getEloquentQuery()` and `.getEloquentQuery()`) actually correct?**
  _`Teacher` has 2 INFERRED edges - model-reasoned connections that need verification._
- **What connects `Staff`, `SuperAdmin`, `Approved` to the rest of the system?**
  _28 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.0525638112550178 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `TeacherFactory.php`, `Illuminate\Contracts\Auth\Authenticatable`, `PaymentMethodResource.php`, `Filament\Tables\Table`, `Contact`, `Student`, `UniqueAccountEmail`, `Admin`, `VideoUploadTest`, `Messages.php`, `ChatService`, `Quiz`, `AdminPanelProvider.php`, `Illuminate\Database\Eloquent\Builder`, `QuizResource`, `Illuminate\Foundation\Testing\RefreshDatabase`, `CourseMaterial`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `Filament\Schemas\Schema`, `QuizPolicy`, `Lecture`, `AnnouncementPolicy`, `Assignment`, `CourseCatalogServiceInterface`, `TeacherCoursesTest`, `App\Models\QuizAttempt`, `AssignmentResource`?**
  _High betweenness centrality (0.100) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.11612903225806452 - nodes in this community are weakly interconnected._
- **Why does `Student` connect `Student` to `Student`, `Filament\Tables\Table`, `Illuminate\Http\JsonResponse`, `CourseStatus`, `UniqueAccountEmail`, `Admin`, `PaymentTest`, `Quiz`, `AdminPanelProvider.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `CourseMaterial`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `Course`, `App\Http\Controllers\Api\StudentAuthController`, `Filament\Schemas\Schema`, `Illuminate\Http\JsonResponse`, `AnnouncementTest.php`, `Course.php`, `AssignmentTest`, `Assignment`, `App\Services\VdoCipher`, `CoursePolicy`, `App\Models\LectureProgress`, `StudentAssignmentController.php`, `Filament/Resources/Students/Schemas/StudentForm.php`?**
  _High betweenness centrality (0.065) - this node is a cross-community bridge._