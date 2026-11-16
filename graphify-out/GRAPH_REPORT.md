# Graph Report - school-system  (2026-11-16)

## Corpus Check
- 269 files · ~56,019 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 1867 nodes · 4640 edges · 125 communities (63 shown, 62 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 104 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `95c17d95`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- QuizResource
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- SchoolException
- AnnouncementsTable.php
- Illuminate\Database\Schema\Blueprint
- App\Http\Controllers\Api\StudentQuizController
- package.json
- Filament\Schemas\Schema
- PaymentMethodResource.php
- CourseStatus
- Filament List Pages
- Filament Edit Pages
- Contact
- Illuminate\Http\Request
- StudentResource
- Illuminate\Foundation\Http\FormRequest
- Laravel README Concepts
- Filament\Resources\Pages\CreateRecord
- Lecture
- AdminForm.php
- Illuminate\Database\Eloquent\Model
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
- ContactResource
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- AdminPanelProvider.php
- LectureVideoType
- PaymentReviewed
- WatchProgressTest
- VideoUploadService.php
- SecurityFixesTest
- LectureVideoTest
- CreateSuperAdmin.php
- web.php
- VideoUploadTest.php
- VideoUpload
- App\Http\Controllers\Api\CatalogController
- api.php
- Teacher/Resources/Students/Tables/StudentsTable.php
- ListPayments.php
- StudentAuthController
- DatabaseSeeder
- AdminPolicy
- CLAUDE.md
- QuizForm.php
- QuizAttempt
- LectureVideoFields.php
- Course
- bootstrap/app.php
- Conversation
- Illuminate\Http\JsonResponse
- QuizPolicy
- VideoUploadStatus
- 2026_11_17_100000_create_chat_tables.php
- AnnouncementTest
- Student
- open
- PhotoUpload
- Quiz
- LecturePolicy
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- PaymentMethod
- Illuminate\Database\Migrations\Migration
- AnnouncementPolicy
- App\Http\Controllers\Api\CatalogController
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
- CourseStatusTest.php
- ChatMessage
- App\Services\VdoCipher
- CoursePolicy
- 2026_11_16_200000_add_issued_by_to_certificates.php
- TeacherForm.php
- Teacher/Resources/Lectures/Schemas/LectureForm.php
- QuizAttemptsRelationManager.php
- CourseResource
- TeacherResource
- StudentResource
- ContactServiceInterface
- QuizAttemptPolicy
- StudentApiTest
- LectureResource
- ArabicApiTest
- AppServiceProvider
- PanelAccessTest
- StudentsTable

## God Nodes (most connected - your core abstractions)
1. `Student` - 78 edges
2. `Teacher` - 70 edges
3. `Admin` - 66 edges
4. `Course` - 64 edges
5. `t()` - 61 edges
6. `Payment` - 42 edges
7. `VideoUpload` - 37 edges
8. `Lecture` - 35 edges
9. `SchoolException` - 34 edges
10. `errorText()` - 34 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `QuizTest` --references--> `Student`  [EXTRACTED]
  tests/Feature/QuizTest.php → app/Models/Student.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/AuditFixesTest.php → app/Notifications/StudentResetPassword.php
- `{closure#1}()` --references--> `StudentResetPassword`  [EXTRACTED]
  tests/Feature/SecurityFixesTest.php → app/Notifications/StudentResetPassword.php
- `PaymentTest` --references--> `PaymentMethod`  [EXTRACTED]
  tests/Feature/PaymentTest.php → app/Models/PaymentMethod.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (125 total, 62 thin omitted)

### Community 0 - "QuizResource"
Cohesion: 0.12
Nodes (5): QuizForm, QuizResource, QuizzesTable, CreateQuiz, QuizResource

### Community 1 - "React Student Portal"
Cohesion: 0.06
Nodes (119): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+111 more)

### Community 2 - "AdminRole"
Cohesion: 0.12
Nodes (8): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.11
Nodes (15): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.16
Nodes (3): PaymentPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "SchoolException"
Cohesion: 0.14
Nodes (10): AlreadyEnrolledException, CourseNotEnrollableException, SchoolException, EnrollmentServiceInterface, EnrollmentService, {closure#1}(), {closure#2}(), {closure#3}() (+2 more)

### Community 6 - "AnnouncementsTable.php"
Cohesion: 0.11
Nodes (13): ResetTwoFactorAction, {closure#1}(), {closure#1}(), {closure#2}(), LecturesTable, StudentsTable, {closure#1}(), {closure#2}() (+5 more)

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.18
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+3 more)

### Community 8 - "App\Http\Controllers\Api\StudentQuizController"
Cohesion: 0.36
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 9 - "package.json"
Cohesion: 0.09
Nodes (30): dependencies, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies (+22 more)

### Community 10 - "Filament\Schemas\Schema"
Cohesion: 0.10
Nodes (8): AnnouncementForm, AnnouncementResource, LectureForm, PaymentResource, PaymentInfolist, AnnouncementsTable, AnnouncementResource, LectureResource

### Community 11 - "PaymentMethodResource.php"
Cohesion: 0.22
Nodes (3): CreatePaymentMethod, {closure#1}(), PaymentMethodResource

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
Cohesion: 0.16
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}() (+7 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.19
Nodes (3): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.11
Nodes (9): CreateAdmin, CreateAnnouncement, CreateCourse, CreateLecture, CreateQuiz, CreateStudent, CreateTeacher, CreateAnnouncement (+1 more)

### Community 21 - "Lecture"
Cohesion: 0.19
Nodes (4): {closure#1}(), Lecture, LectureServiceInterface, LectureService

### Community 22 - "AdminForm.php"
Cohesion: 0.07
Nodes (11): CreateSuperAdmin, Gender, Female, Male, {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}() (+3 more)

### Community 23 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.09
Nodes (5): {closure#1}(), {closure#2}(), Certificate, Enrollment, LectureProgress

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
Cohesion: 0.10
Nodes (10): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, {closure#1}(), LowercasesEmail (+2 more)

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.12
Nodes (16): {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#1}(), {closure#2}(), {closure#3}() (+8 more)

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

### Community 51 - "LectureVideoType"
Cohesion: 0.21
Nodes (9): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#5}(), {closure#6}() (+1 more)

### Community 52 - "PaymentReviewed"
Cohesion: 0.07
Nodes (14): {closure#1}(), SendAnnouncementEmails, Announcement, CertificateIssued, QueuedEmail, NewAnnouncement, PaymentReviewed, StudentResetPassword (+6 more)

### Community 53 - "WatchProgressTest"
Cohesion: 0.06
Nodes (3): ChatTest, QuizTest, WatchProgressTest

### Community 54 - "VideoUploadService.php"
Cohesion: 0.19
Nodes (3): DeleteVdoCipherVideo, ForwardVideoToVdoCipher, {closure#1}()

### Community 58 - "web.php"
Cohesion: 0.24
Nodes (3): CertificateController, SecurityHeaders, {closure#1}()

### Community 59 - "VideoUploadTest.php"
Cohesion: 0.16
Nodes (5): CertificateService, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}()

### Community 60 - "VideoUpload"
Cohesion: 0.12
Nodes (6): CleanVideoUploads, {closure#1}(), {closure#1}(), VideoUpload, OffsetMismatch, VideoUploadService

### Community 62 - "api.php"
Cohesion: 0.16
Nodes (5): LearningProgressController, LecturePlaybackController, {closure#2}(), {closure#2}(), {closure#3}()

### Community 63 - "Teacher/Resources/Students/Tables/StudentsTable.php"
Cohesion: 0.15
Nodes (13): {closure#10}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}(), {closure#4}() (+5 more)

### Community 65 - "StudentAuthController"
Cohesion: 0.14
Nodes (5): StudentAuthController, StudentProfileUpdateRequest, StudentRegisterRequest, StudentResource, StudentAccountServiceInterface

### Community 70 - "QuizForm.php"
Cohesion: 0.15
Nodes (4): {closure#3}(), {closure#4}(), ContactForm, StudentForm

### Community 71 - "QuizAttempt"
Cohesion: 0.14
Nodes (7): {closure#3}(), StudentQuizController, QuizAttempt, {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 72 - "LectureVideoFields.php"
Cohesion: 0.26
Nodes (5): {closure#3}(), {closure#4}(), {closure#7}(), {closure#8}(), SetLocaleFromHeader

### Community 74 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 76 - "Illuminate\Http\JsonResponse"
Cohesion: 0.09
Nodes (10): {closure#1}(), StudentAnnouncementController, {closure#1}(), StudentPasswordController, {closure#1}(), StudentPaymentController, StudentVerificationController, Controller (+2 more)

### Community 78 - "VideoUploadStatus"
Cohesion: 0.18
Nodes (7): VideoUploadStatus, Done, Failed, Received, Receiving, Sending, VdoCipherUpload

### Community 81 - "Student"
Cohesion: 0.09
Nodes (5): Course, Student, StudentAccountService, LectureProgressTest, TestCase

### Community 83 - "PhotoUpload"
Cohesion: 0.20
Nodes (3): PhotoUpload, CourseForm, StudentForm

### Community 84 - "Quiz"
Cohesion: 0.23
Nodes (3): {closure#2}(), {closure#1}(), Quiz

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 87 - "PaymentMethod"
Cohesion: 0.17
Nodes (3): {closure#1}(), PaymentMethod, PaymentMethodPolicy

### Community 90 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.16
Nodes (3): {closure#1}(), {closure#1}(), {closure#1}()

### Community 93 - "App\Http\Controllers\Api\CatalogController"
Cohesion: 0.25
Nodes (3): CatalogController, CourseResource, TeacherResource

### Community 94 - "AdminResource"
Cohesion: 0.20
Nodes (3): AdminResource, AdminForm, AdminsTable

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

### Community 105 - "ChatMessage"
Cohesion: 0.17
Nodes (5): {closure#1}(), {closure#3}(), StudentChatController, ChatMessage, ChatService

## Knowledge Gaps
- **28 isolated node(s):** `Receiving`, `Received`, `Sending`, `Done`, `Failed` (+23 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 463 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **62 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Illuminate\Contracts\Auth\Authenticatable`, `SchoolException`, `App\Http\Controllers\Api\StudentQuizController`, `Filament\Schemas\Schema`, `CourseStatus`, `AdminForm.php`, `Illuminate\Database\Eloquent\Model`, `Teacher`, `AuditFixesTest`, `PaymentTest`, `AdminPanelProvider.php`, `PaymentReviewed`, `WatchProgressTest`, `api.php`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `ListPayments.php`, `StudentAuthController`, `QuizAttempt`, `Course`, `Illuminate\Http\JsonResponse`, `Quiz`, `App\Services\VdoCipher`?**
  _High betweenness centrality (0.084) - this node is a cross-community bridge._
- **What connects `Receiving`, `Received`, `Sending` to the rest of the system?**
  _28 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `QuizResource` be split into smaller, more focused modules?**
  _Cohesion score 0.11578947368421053 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Student` to `ListPayments.php`, `StudentAuthController`, `SchoolException`, `QuizAttempt`, `App\Http\Controllers\Api\StudentQuizController`, `Course`, `Filament\Schemas\Schema`, `Teacher`, `Illuminate\Http\JsonResponse`, `CoursePolicy`, `CourseStatus`, `Contact`, `WatchProgressTest`, `Illuminate\Database\Eloquent\Model`, `VideoUploadTest.php`, `App\Http\Controllers\Api\CatalogController`, `api.php`, `PaymentTest`?**
  _High betweenness centrality (0.074) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.05695628514420461 - nodes in this community are weakly interconnected._
- **Why does `Admin` connect `Teacher` to `ListPayments.php`, `AdminRole`, `Payment`, `AdminPolicy`, `Contact`, `AnnouncementsTable.php`, `Illuminate\Contracts\Auth\Authenticatable`, `SchoolException`, `Filament\Schemas\Schema`, `Student`, `AdminPanelProvider.php`, `PaymentReviewed`, `SecurityFixesTest`, `AdminForm.php`, `PaymentMethod`, `PaymentTest`?**
  _High betweenness centrality (0.056) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.12043010752688173 - nodes in this community are weakly interconnected._