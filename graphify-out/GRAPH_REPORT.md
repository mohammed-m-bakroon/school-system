# Graph Report - school-system  (2026-11-16)

## Corpus Check
- 269 files · ~56,166 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1868 nodes · 4644 edges · 122 communities (63 shown, 59 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 104 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `08a230fb`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- QuizResource
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- Course
- AnnouncementsTable.php
- Illuminate\Database\Schema\Blueprint
- App\Http\Controllers\Api\StudentQuizController
- package.json
- Filament\Schemas\Schema
- AdminForm.php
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
- UniqueAccountEmail
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Teacher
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
- web.php
- VideoUploadTest.php
- VideoUpload
- App\Http\Controllers\Api\CatalogController
- Teacher/Resources/Students/Tables/StudentsTable.php
- Student
- StudentAuthController
- DatabaseSeeder
- Illuminate\Contracts\Queue\ShouldQueueAfterCommit
- CLAUDE.md
- QuizForm.php
- Quiz
- VideoUploadService
- App\Filament\Teacher\Widgets\TeacherOverview
- PaymentStatus
- Conversation
- Illuminate\Http\JsonResponse
- QuizPolicy
- VideoUploadStatus
- 2026_11_17_100000_create_chat_tables.php
- AnnouncementTest
- AuditFixesTest.php
- open
- .make
- ChatService.php
- LecturePolicy
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- PaymentReviewed
- Illuminate\Database\Migrations\Migration
- AnnouncementPolicy
- PaymentResource
- AdminResource
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- Contact
- 0001_01_01_000001_create_cache_table.php
- 2026_11_12_100000_add_email_verified_at_to_students.php
- 2026_11_12_200000_add_video_to_lectures.php
- PaymentInfolist.php
- ChatMessage
- App\Services\VdoCipher
- CoursePolicy
- 2026_11_16_200000_add_issued_by_to_certificates.php
- TeacherForm.php
- Filament\Panel
- QuizAttemptsRelationManager.php
- LectureProgressTest.php
- TeacherResource
- LectureProgress
- LectureResource
- QuizAttempt
- Illuminate\Foundation\Testing\RefreshDatabase
- LectureResource
- PaymentsTable

## God Nodes (most connected - your core abstractions)
1. `Student` - 78 edges
2. `Teacher` - 70 edges
3. `Admin` - 66 edges
4. `Course` - 64 edges
5. `t()` - 62 edges
6. `Payment` - 42 edges
7. `VideoUpload` - 37 edges
8. `Lecture` - 35 edges
9. `SchoolException` - 34 edges
10. `errorText()` - 34 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `{closure#3}()` --references--> `SchoolException`  [EXTRACTED]
  bootstrap/app.php → app/Exceptions/SchoolException.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/SecurityFixesTest.php → app/Notifications/StudentResetPassword.php
- `QuizTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Course.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (122 total, 59 thin omitted)

### Community 1 - "React Student Portal"
Cohesion: 0.06
Nodes (120): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+112 more)

### Community 2 - "AdminRole"
Cohesion: 0.20
Nodes (4): AdminRole, Staff, SuperAdmin, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.16
Nodes (12): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+4 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.12
Nodes (4): AdminPolicy, PaymentMethodPolicy, PaymentPolicy, TeacherPolicy

### Community 5 - "Course"
Cohesion: 0.09
Nodes (12): AlreadyEnrolledException, CourseNotEnrollableException, StudentPaymentController, {closure#1}(), Course, EnrollmentServiceInterface, EnrollmentService, {closure#1}() (+4 more)

### Community 6 - "AnnouncementsTable.php"
Cohesion: 0.10
Nodes (15): {closure#1}(), {closure#2}(), ResetTwoFactorAction, {closure#1}(), {closure#1}(), {closure#2}(), LecturesTable, StudentsTable (+7 more)

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.18
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+3 more)

### Community 8 - "App\Http\Controllers\Api\StudentQuizController"
Cohesion: 0.27
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 9 - "package.json"
Cohesion: 0.09
Nodes (30): dependencies, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies (+22 more)

### Community 10 - "Filament\Schemas\Schema"
Cohesion: 0.10
Nodes (9): AnnouncementForm, AnnouncementResource, ContactResource, ContactsTable, CourseResource, CoursesTable, AnnouncementsTable, QuizzesTable (+1 more)

### Community 11 - "AdminForm.php"
Cohesion: 0.13
Nodes (7): Gender, Female, Male, {closure#1}(), {closure#7}(), {closure#8}(), {closure#1}()

### Community 12 - "CourseStatus"
Cohesion: 0.22
Nodes (5): CourseStatus, Active, Expired, Soon, CourseStatusTest

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (14): ListAdmins, ListAnnouncements, ListContacts, ListCourses, ListLectures, ListPaymentMethods, ListPayments, ListQuizzes (+6 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.08
Nodes (12): EditAdmin, EditAnnouncement, EditContact, EditCourse, EditLecture, EditPaymentMethod, EditQuiz, EditStudent (+4 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.08
Nodes (21): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+13 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.19
Nodes (3): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.08
Nodes (13): QuizForm, CreateAdmin, CreateAnnouncement, CreateCourse, CreateLecture, CreatePaymentMethod, PaymentMethodResource, CreateQuiz (+5 more)

### Community 22 - "UniqueAccountEmail"
Cohesion: 0.10
Nodes (5): CreateSuperAdmin, {closure#2}(), {closure#1}(), StudentRegisterRequest, UniqueAccountEmail

### Community 23 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.10
Nodes (3): Certificate, Enrollment, CertificateService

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
Cohesion: 0.05
Nodes (18): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, {closure#1}(), LowercasesEmail (+10 more)

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 31 - "PaymentTest"
Cohesion: 0.13
Nodes (4): {closure#1}(), {closure#1}(), PaymentMethod, PaymentTest

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.10
Nodes (14): {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), StudentResource, {closure#1}(), {closure#2}() (+6 more)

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

### Community 51 - "QuizForm.php"
Cohesion: 0.11
Nodes (16): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+8 more)

### Community 52 - "Announcement"
Cohesion: 0.18
Nodes (7): {closure#1}(), SendAnnouncementEmails, Announcement, NewAnnouncement, AnnouncementService, {closure#1}(), {closure#2}()

### Community 54 - "VideoUploadService.php"
Cohesion: 0.16
Nodes (6): DeleteVdoCipherVideo, ForwardVideoToVdoCipher, {closure#2}(), {closure#2}(), {closure#3}(), {closure#1}()

### Community 57 - "CreateSuperAdmin.php"
Cohesion: 0.27
Nodes (3): CleanVideoUploads, {closure#1}(), SendTestEmail

### Community 58 - "web.php"
Cohesion: 0.24
Nodes (3): CertificateController, SecurityHeaders, {closure#1}()

### Community 59 - "VideoUploadTest.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}()

### Community 60 - "VideoUpload"
Cohesion: 0.18
Nodes (4): {closure#1}(), {closure#1}(), VideoUpload, OffsetMismatch

### Community 61 - "App\Http\Controllers\Api\CatalogController"
Cohesion: 0.10
Nodes (5): CatalogController, CourseResource, LectureResource, PaymentResource, TeacherResource

### Community 63 - "Teacher/Resources/Students/Tables/StudentsTable.php"
Cohesion: 0.12
Nodes (14): {closure#10}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}(), {closure#4}() (+6 more)

### Community 64 - "Student"
Cohesion: 0.11
Nodes (5): {closure#2}(), {closure#4}(), Student, StudentPolicy, StudentAccountService

### Community 65 - "StudentAuthController"
Cohesion: 0.15
Nodes (4): StudentAuthController, StudentProfileUpdateRequest, StudentResource, StudentAccountServiceInterface

### Community 67 - "Illuminate\Contracts\Queue\ShouldQueueAfterCommit"
Cohesion: 0.23
Nodes (3): CertificateIssued, QueuedEmail, StudentVerifyEmail

### Community 70 - "QuizForm.php"
Cohesion: 0.19
Nodes (4): PhotoUpload, ContactForm, CourseForm, StudentForm

### Community 71 - "Quiz"
Cohesion: 0.15
Nodes (7): {closure#2}(), {closure#1}(), Quiz, {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 74 - "PaymentStatus"
Cohesion: 0.24
Nodes (4): PaymentStatus, Approved, Pending, Rejected

### Community 76 - "Illuminate\Http\JsonResponse"
Cohesion: 0.09
Nodes (11): LearningProgressController, LecturePlaybackController, {closure#1}(), StudentAnnouncementController, {closure#1}(), StudentPasswordController, {closure#1}(), StudentQuizController (+3 more)

### Community 78 - "VideoUploadStatus"
Cohesion: 0.18
Nodes (7): VideoUploadStatus, Done, Failed, Received, Receiving, Sending, VdoCipherUpload

### Community 81 - "AuditFixesTest.php"
Cohesion: 0.18
Nodes (3): StudentResetPassword, {closure#1}(), {closure#1}()

### Community 83 - ".make"
Cohesion: 0.11
Nodes (5): LectureVideoFields, AdminForm, LectureForm, StudentForm, LectureForm

### Community 84 - "ChatService.php"
Cohesion: 0.22
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 90 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.16
Nodes (3): {closure#1}(), {closure#1}(), {closure#1}()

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
Cohesion: 0.16
Nodes (4): Contact, ContactPolicy, ContactService, ContactServiceInterface

### Community 104 - "PaymentInfolist.php"
Cohesion: 0.25
Nodes (3): {closure#2}(), {closure#3}(), PaymentInfolist

### Community 105 - "ChatMessage"
Cohesion: 0.17
Nodes (5): {closure#1}(), {closure#3}(), StudentChatController, ChatMessage, ChatService

### Community 116 - "QuizAttempt"
Cohesion: 0.18
Nodes (3): {closure#3}(), QuizAttempt, QuizAttemptPolicy

### Community 117 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.11
Nodes (4): ArabicApiTest, PanelAccessTest, StudentApiTest, TestCase

## Knowledge Gaps
- **28 isolated node(s):** `Active`, `Expired`, `Soon`, `Staff`, `SuperAdmin` (+23 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 463 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **59 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Course`, `App\Http\Controllers\Api\StudentQuizController`, `Filament\Schemas\Schema`, `ChatTest`, `UniqueAccountEmail`, `Teacher`, `AuditFixesTest`, `PaymentTest`, `QuizTest`, `Announcement`, `VideoUploadTest.php`, `.show`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `StudentAuthController`, `Quiz`, `App\Filament\Teacher\Widgets\TeacherOverview`, `Illuminate\Http\JsonResponse`, `AnnouncementTest`, `AuditFixesTest.php`, `App\Services\VdoCipher`, `CoursePolicy`, `LectureProgressTest.php`, `LectureProgress`, `Illuminate\Foundation\Testing\RefreshDatabase`?**
  _High betweenness centrality (0.108) - this node is a cross-community bridge._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _28 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.056554809843400444 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `App\Http\Controllers\Api\StudentQuizController`, `Filament\Schemas\Schema`, `Contact`, `ChatTest`, `Teacher`, `PaymentTest`, `QuizTest`, `VideoUploadService.php`, `VideoUploadTest.php`, `App\Http\Controllers\Api\CatalogController`, `Student`, `StudentAuthController`, `App\Filament\Teacher\Widgets\TeacherOverview`, `Illuminate\Http\JsonResponse`, `AnnouncementTest`, `AuditFixesTest.php`, `CoursePolicy`, `LectureProgressTest.php`, `Illuminate\Foundation\Testing\RefreshDatabase`?**
  _High betweenness centrality (0.080) - this node is a cross-community bridge._
- **Should `Illuminate\Contracts\Auth\Authenticatable` be split into smaller, more focused modules?**
  _Cohesion score 0.11742424242424243 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `QuizResource`, `Illuminate\Contracts\Auth\Authenticatable`, `AnnouncementsTable.php`, `Filament\Schemas\Schema`, `Contact`, `UniqueAccountEmail`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `QuizForm.php`, `Announcement`, `VideoUploadTest.php`, `App\Http\Controllers\Api\CatalogController`, `Student`, `Quiz`, `App\Filament\Teacher\Widgets\TeacherOverview`, `AnnouncementTest`, `AuditFixesTest.php`, `TeacherForm.php`, `Filament\Panel`, `LectureProgressTest.php`, `LectureResource`, `QuizAttempt`, `Illuminate\Foundation\Testing\RefreshDatabase`?**
  _High betweenness centrality (0.058) - this node is a cross-community bridge._
- **Should `Course` be split into smaller, more focused modules?**
  _Cohesion score 0.08658536585365853 - nodes in this community are weakly interconnected._