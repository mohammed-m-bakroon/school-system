# Graph Report - school-system  (2026-11-16)

## Corpus Check
- 285 files · ~58,738 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1967 nodes · 4951 edges · 120 communities (65 shown, 55 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 110 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `87090222`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- QuizResource
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- Student
- AnnouncementsTable.php
- Illuminate\Database\Schema\Blueprint
- App\Http\Controllers\Api\StudentQuizController
- package.json
- Filament\Schemas\Schema
- CourseCatalogServiceInterface
- CourseStatus
- Filament List Pages
- Filament Edit Pages
- Contact
- Illuminate\Http\Request
- StudentResource
- Illuminate\Foundation\Http\FormRequest
- Laravel README Concepts
- Filament\Resources\Pages\CreateRecord
- ChatTest
- AdminForm.php
- Illuminate\Database\Eloquent\Model
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Admin
- AuditFixesTest
- VideoUploadTest
- Composer Config
- PaymentTest
- Messages.php
- Teacher/Resources/Students/StudentResource.php
- QuizTest
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- AdminPanelProvider.php
- QuizForm.php
- Announcement
- WatchProgressTest
- VideoUploadService.php
- SecurityFixesTest
- LectureVideoTest
- CreateSuperAdmin.php
- Illuminate\Database\Eloquent\Factories\Factory
- Illuminate\Foundation\Testing\RefreshDatabase
- CourseMaterial
- App\Http\Controllers\Api\CatalogController
- PaymentMethod
- Teacher/Resources/Students/Tables/StudentsTable.php
- Course
- StudentAuthController
- DatabaseSeeder
- Illuminate\Contracts\Queue\ShouldQueueAfterCommit
- CLAUDE.md
- ListPayments.php
- Quiz
- VideoUpload
- bootstrap/app.php
- QuizService.php
- Conversation
- Illuminate\Http\JsonResponse
- QuizPolicy
- VideoUploadStatus
- 2026_11_17_100000_create_chat_tables.php
- AnnouncementTest
- AdminPolicy
- open
- PaymentMethodResource
- Certificate
- Teacher
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- PaymentService
- Illuminate\Database\Migrations\Migration
- AnnouncementPolicy
- CourseMaterialPolicy
- StudentResource
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- Contact
- 0001_01_01_000001_create_cache_table.php
- ContactServiceInterface
- 2026_11_12_200000_add_video_to_lectures.php
- 2026_11_10_100000_add_roles_and_two_factor_to_accounts.php
- ChatMessage
- App\Services\VdoCipher
- PanelAccessTest
- 2026_11_16_200000_add_issued_by_to_certificates.php
- CourseResource
- QuizAttemptsRelationManager.php
- TeacherResource
- LectureProgress
- Illuminate\Support\Facades\Auth
- QuizAttempt
- StudentApiTest
- LectureResource
- PaymentsTable

## God Nodes (most connected - your core abstractions)
1. `Student` - 78 edges
2. `Teacher` - 72 edges
3. `Admin` - 66 edges
4. `Course` - 64 edges
5. `t()` - 64 edges
6. `Payment` - 42 edges
7. `CourseMaterial` - 37 edges
8. `VideoUpload` - 37 edges
9. `Lecture` - 35 edges
10. `SchoolException` - 34 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `{closure#3}()` --references--> `SchoolException`  [EXTRACTED]
  bootstrap/app.php → app/Exceptions/SchoolException.php
- `LectureProgressTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Course.php
- `LectureProgressTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Student.php
- `PaymentTest` --references--> `PaymentMethod`  [EXTRACTED]
  tests/Feature/PaymentTest.php → app/Models/PaymentMethod.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (120 total, 55 thin omitted)

### Community 0 - "QuizResource"
Cohesion: 0.12
Nodes (6): {closure#2}(), QuizForm, QuizResource, QuizzesTable, CreateQuiz, QuizResource

### Community 1 - "React Student Portal"
Cohesion: 0.06
Nodes (123): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+115 more)

### Community 2 - "AdminRole"
Cohesion: 0.11
Nodes (9): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, {closure#1}() (+1 more)

### Community 3 - "Payment"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.08
Nodes (5): CoursePolicy, PaymentPolicy, QuizAttemptPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "Student"
Cohesion: 0.10
Nodes (11): AlreadyEnrolledException, CourseNotEnrollableException, {closure#1}(), Student, EnrollmentServiceInterface, EnrollmentService, {closure#1}(), {closure#2}() (+3 more)

### Community 6 - "AnnouncementsTable.php"
Cohesion: 0.09
Nodes (8): ResetTwoFactorAction, AdminsTable, ContactsTable, CoursesTable, LecturesTable, StudentsTable, TeachersTable, LecturesTable

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.31
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 8 - "App\Http\Controllers\Api\StudentQuizController"
Cohesion: 0.36
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 9 - "package.json"
Cohesion: 0.09
Nodes (30): dependencies, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies (+22 more)

### Community 10 - "Filament\Schemas\Schema"
Cohesion: 0.07
Nodes (15): AnnouncementForm, CourseMaterialForm, AdminResource, AdminForm, AnnouncementResource, ContactResource, ContactForm, CourseMaterialResource (+7 more)

### Community 11 - "CourseCatalogServiceInterface"
Cohesion: 0.15
Nodes (4): CatalogController, CourseResource, TeacherResource, CourseCatalogServiceInterface

### Community 12 - "CourseStatus"
Cohesion: 0.12
Nodes (6): CourseStatus, Active, Expired, Soon, ArabicApiTest, CourseStatusTest

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (15): ListAdmins, ListAnnouncements, ListContacts, ListCourseMaterials, ListCourses, ListLectures, ListPaymentMethods, ListQuizzes (+7 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.08
Nodes (13): EditAdmin, EditAnnouncement, EditContact, EditCourseMaterial, EditCourse, EditLecture, EditPaymentMethod, EditQuiz (+5 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.13
Nodes (16): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+8 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.19
Nodes (3): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.09
Nodes (11): CreateAdmin, CreateAnnouncement, CreateCourseMaterial, CreateCourse, CreateLecture, CreatePaymentMethod, CreateQuiz, CreateStudent (+3 more)

### Community 22 - "AdminForm.php"
Cohesion: 0.06
Nodes (12): CreateSuperAdmin, Gender, Female, Male, {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}() (+4 more)

### Community 23 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.11
Nodes (3): {closure#1}(), {closure#2}(), Enrollment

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
Nodes (8): {closure#2}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, {closure#1}(), LowercasesEmail, User

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.10
Nodes (16): {closure#1}(), {closure#2}(), {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#1}() (+8 more)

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

### Community 50 - "AdminPanelProvider.php"
Cohesion: 0.08
Nodes (6): TeacherOverview, SchoolOverview, AdminPanelProvider, {closure#2}(), {closure#1}(), TeacherPanelProvider

### Community 51 - "QuizForm.php"
Cohesion: 0.07
Nodes (20): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+12 more)

### Community 52 - "Announcement"
Cohesion: 0.13
Nodes (10): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), SendAnnouncementEmails, Announcement, NewAnnouncement, AnnouncementService (+2 more)

### Community 54 - "VideoUploadService.php"
Cohesion: 0.18
Nodes (6): DeleteVdoCipherVideo, ForwardVideoToVdoCipher, {closure#2}(), {closure#2}(), {closure#3}(), {closure#1}()

### Community 55 - "SecurityFixesTest"
Cohesion: 0.13
Nodes (4): StudentResetPassword, {closure#1}(), {closure#1}(), SecurityFixesTest

### Community 57 - "CreateSuperAdmin.php"
Cohesion: 0.27
Nodes (3): CleanVideoUploads, {closure#1}(), SendTestEmail

### Community 58 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.13
Nodes (4): CourseFactory, StudentFactory, TeacherFactory, UserFactory

### Community 59 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.16
Nodes (5): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), TestCase

### Community 60 - "CourseMaterial"
Cohesion: 0.07
Nodes (11): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), StudentMaterialController, {closure#1}(), {closure#2}(), {closure#3}() (+3 more)

### Community 62 - "PaymentMethod"
Cohesion: 0.16
Nodes (4): {closure#1}(), {closure#1}(), PaymentMethod, PaymentMethodPolicy

### Community 63 - "Teacher/Resources/Students/Tables/StudentsTable.php"
Cohesion: 0.13
Nodes (14): {closure#10}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}(), {closure#4}() (+6 more)

### Community 65 - "StudentAuthController"
Cohesion: 0.13
Nodes (5): StudentAuthController, StudentProfileUpdateRequest, StudentRegisterRequest, StudentResource, StudentAccountServiceInterface

### Community 67 - "Illuminate\Contracts\Queue\ShouldQueueAfterCommit"
Cohesion: 0.20
Nodes (3): CertificateIssued, QueuedEmail, StudentVerifyEmail

### Community 70 - "ListPayments.php"
Cohesion: 0.10
Nodes (9): {closure#1}(), PhotoUpload, CourseForm, LectureForm, {closure#2}(), {closure#4}(), ListPayments, LectureForm (+1 more)

### Community 71 - "Quiz"
Cohesion: 0.21
Nodes (4): {closure#3}(), {closure#2}(), {closure#1}(), Quiz

### Community 72 - "VideoUpload"
Cohesion: 0.14
Nodes (6): {closure#1}(), VideoUploadController, {closure#1}(), VideoUpload, OffsetMismatch, VideoUploadService

### Community 73 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 74 - "QuizService.php"
Cohesion: 0.31
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 76 - "Illuminate\Http\JsonResponse"
Cohesion: 0.08
Nodes (10): LearningProgressController, {closure#1}(), StudentAnnouncementController, {closure#1}(), StudentPasswordController, {closure#1}(), StudentPaymentController, StudentVerificationController (+2 more)

### Community 78 - "VideoUploadStatus"
Cohesion: 0.15
Nodes (7): VideoUploadStatus, Done, Failed, Received, Receiving, Sending, VdoCipherUpload

### Community 85 - "Teacher"
Cohesion: 0.14
Nodes (7): {closure#1}(), {closure#1}(), Lecture, Teacher, LecturePolicy, LectureServiceInterface, LectureService

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 90 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.13
Nodes (4): {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}()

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
Cohesion: 0.17
Nodes (5): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 100 - "Contact"
Cohesion: 0.19
Nodes (4): {closure#1}(), {closure#2}(), Contact, ContactPolicy

### Community 104 - "2026_11_10_100000_add_roles_and_two_factor_to_accounts.php"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 105 - "ChatMessage"
Cohesion: 0.20
Nodes (5): {closure#1}(), {closure#3}(), StudentChatController, ChatMessage, ChatService

### Community 106 - "App\Services\VdoCipher"
Cohesion: 0.19
Nodes (3): SchoolException, LecturePlaybackController, VdoCipher

### Community 115 - "Illuminate\Support\Facades\Auth"
Cohesion: 0.23
Nodes (3): LectureResource, CreateLecture, EditLecture

### Community 116 - "QuizAttempt"
Cohesion: 0.26
Nodes (3): {closure#3}(), StudentQuizController, QuizAttempt

## Knowledge Gaps
- **28 isolated node(s):** `Female`, `Male`, `Active`, `Expired`, `Soon` (+23 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 478 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **55 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Illuminate\Contracts\Auth\Authenticatable`, `App\Http\Controllers\Api\StudentQuizController`, `Filament\Schemas\Schema`, `CourseStatus`, `ChatTest`, `AdminForm.php`, `Admin`, `AuditFixesTest`, `PaymentTest`, `QuizTest`, `AdminPanelProvider.php`, `Announcement`, `SecurityFixesTest`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `Course`, `StudentAuthController`, `ListPayments.php`, `Quiz`, `QuizService.php`, `Illuminate\Http\JsonResponse`, `PaymentService`, `App\Services\VdoCipher`, `LectureProgress`, `QuizAttempt`, `StudentApiTest`?**
  _High betweenness centrality (0.075) - this node is a cross-community bridge._
- **What connects `Female`, `Male`, `Active` to the rest of the system?**
  _28 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `QuizResource` be split into smaller, more focused modules?**
  _Cohesion score 0.11688311688311688 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Illuminate\Contracts\Auth\Authenticatable`, `Student`, `App\Http\Controllers\Api\StudentQuizController`, `Filament\Schemas\Schema`, `CourseCatalogServiceInterface`, `CourseStatus`, `Contact`, `ChatTest`, `Illuminate\Database\Eloquent\Model`, `Admin`, `PaymentTest`, `QuizTest`, `AdminPanelProvider.php`, `VideoUploadService.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `StudentAuthController`, `ListPayments.php`, `Illuminate\Http\JsonResponse`, `PaymentService`, `StudentApiTest`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.05546955624355005 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `QuizResource`, `Illuminate\Contracts\Auth\Authenticatable`, `AnnouncementsTable.php`, `Filament\Schemas\Schema`, `CourseCatalogServiceInterface`, `Contact`, `AdminForm.php`, `Illuminate\Database\Eloquent\Model`, `Admin`, `Teacher/Resources/Students/StudentResource.php`, `AdminPanelProvider.php`, `QuizForm.php`, `Announcement`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `CourseMaterial`, `Quiz`, `QuizPolicy`, `AnnouncementPolicy`, `Illuminate\Support\Facades\Auth`?**
  _High betweenness centrality (0.057) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.11491935483870967 - nodes in this community are weakly interconnected._