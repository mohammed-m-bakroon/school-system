# Graph Report - school-system  (2026-11-16)

## Corpus Check
- 287 files · ~59,711 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 2007 nodes · 5055 edges · 130 communities (69 shown, 61 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 130 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `e304d1e7`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Filament\Schemas\Schema
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- Student
- AnnouncementsTable.php
- Illuminate\Database\Schema\Blueprint
- Illuminate\Database\Eloquent\Model
- package.json
- BackedEnum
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
- Teacher/Resources/Students/StudentResource.php
- Quiz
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
- web.php
- Teacher/Resources/Students/Tables/StudentsTable.php
- Course
- App\Http\Controllers\Api\StudentAuthController
- DatabaseSeeder
- Certificate
- CLAUDE.md
- PaymentMethodResource.php
- Teacher
- VideoUpload
- bootstrap/app.php
- PaymentService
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
- Teacher
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- PaymentReviewed
- Illuminate\Database\Migrations\Migration
- AnnouncementPolicy
- CourseMaterialPolicy
- Teacher/Resources/CourseMaterials/CourseMaterialResource.php
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- Contact
- 0001_01_01_000001_create_cache_table.php
- ContactServiceInterface
- 2026_11_12_200000_add_video_to_lectures.php
- CourseMaterialTest
- ChatMessage
- App\Services\VdoCipher
- CoursePolicy
- 2026_11_16_200000_add_issued_by_to_certificates.php
- Courses/CourseResource.php
- TeacherCoursesTest
- SchoolException
- AdminResource.php
- Teachers/TeacherResource.php
- ListPayments.php
- VideoUploadController
- App\Models\QuizAttempt
- StudentResetPassword
- LectureResource
- 2026_11_18_200000_create_course_teacher_table.php
- LectureProgressTest
- .make
- LecturePolicy
- StudentFactory.php
- ArabicApiTest
- 2026_11_12_100000_add_email_verified_at_to_students.php
- .enrollments

## God Nodes (most connected - your core abstractions)
1. `Teacher` - 108 edges
2. `Course` - 89 edges
3. `Student` - 66 edges
4. `t()` - 64 edges
5. `Admin` - 56 edges
6. `Lecture` - 45 edges
7. `Payment` - 42 edges
8. `CourseMaterial` - 37 edges
9. `TestCase` - 35 edges
10. `errorText()` - 34 edges

## Surprising Connections (you probably didn't know these)
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `{closure#4}()` --references--> `Course`  [EXTRACTED]
  database/factories/TeacherFactory.php → app/Models/Course.php
- `ChatTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/ChatTest.php → app/Models/Course.php
- `CourseMaterialTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/CourseMaterialTest.php → app/Models/Course.php
- `LectureProgressTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Course.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (130 total, 61 thin omitted)

### Community 0 - "Filament\Schemas\Schema"
Cohesion: 0.09
Nodes (8): AnnouncementForm, CourseMaterialForm, AdminForm, ContactForm, CourseForm, StudentForm, TeacherForm, StudentForm

### Community 1 - "React Student Portal"
Cohesion: 0.06
Nodes (123): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+115 more)

### Community 2 - "AdminRole"
Cohesion: 0.12
Nodes (8): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.11
Nodes (15): {closure#1}(), {closure#2}(), {closure#3}(), PaymentInfolist, {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}() (+7 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.12
Nodes (4): PaymentMethodPolicy, PaymentPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "Student"
Cohesion: 0.20
Nodes (3): Student, StudentAccountServiceInterface, StudentAccountService

### Community 6 - "AnnouncementsTable.php"
Cohesion: 0.07
Nodes (17): ResetTwoFactorAction, {closure#1}(), {closure#1}(), {closure#2}(), ContactsTable, LecturesTable, PaymentsTable, StudentsTable (+9 more)

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.18
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+3 more)

### Community 8 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.21
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), QuizQuestion

### Community 9 - "package.json"
Cohesion: 0.09
Nodes (30): dependencies, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5, @vitejs/plugin-react@^5.2.0, devDependencies (+22 more)

### Community 10 - "BackedEnum"
Cohesion: 0.06
Nodes (12): AnnouncementResource, EditAnnouncement, ContactResource, CourseMaterialResource, EditCourseMaterial, PaymentMethodResource, ListPayments, PaymentResource (+4 more)

### Community 11 - "CourseCatalogServiceInterface"
Cohesion: 0.18
Nodes (4): CatalogController, CourseResource, TeacherResource, CourseCatalogServiceInterface

### Community 12 - "CourseStatus"
Cohesion: 0.12
Nodes (6): CourseStatus, Active, Expired, Soon, StudentApiTest, CourseStatusTest

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (15): ListAdmins, ListAnnouncements, ListContacts, ListCourseMaterials, ListCourses, ListLectures, ListPaymentMethods, ListQuizzes (+7 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.10
Nodes (10): EditAdmin, EditContact, EditCourse, EditLecture, EditPaymentMethod, EditQuiz, EditStudent, EditAnnouncement (+2 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.13
Nodes (16): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+8 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.11
Nodes (6): {closure#1}(), StudentPasswordController, StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.09
Nodes (9): QuizForm, QuizAttemptsRelationManager, CreateAnnouncement, CreateCourseMaterial, CreatePaymentMethod, CreateQuiz, QuizResource, CreateQuiz (+1 more)

### Community 22 - "AdminForm.php"
Cohesion: 0.07
Nodes (12): Gender, Female, Male, {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}(), {closure#1}() (+4 more)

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
Nodes (8): {closure#2}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, {closure#1}(), LowercasesEmail, User

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 31 - "PaymentTest"
Cohesion: 0.12
Nodes (5): {closure#1}(), {closure#1}(), {closure#1}(), PaymentMethod, PaymentTest

### Community 33 - "Teacher/Resources/Students/StudentResource.php"
Cohesion: 0.12
Nodes (16): {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#1}(), {closure#2}(), {closure#3}() (+8 more)

### Community 34 - "Quiz"
Cohesion: 0.06
Nodes (11): {closure#2}(), {closure#3}(), {closure#2}(), {closure#1}(), Quiz, QuizAttempt, {closure#1}(), {closure#2}() (+3 more)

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
Cohesion: 0.09
Nodes (6): TeacherOverview, SchoolOverview, AdminPanelProvider, {closure#2}(), {closure#1}(), TeacherPanelProvider

### Community 51 - "QuizForm.php"
Cohesion: 0.13
Nodes (15): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 52 - "Announcement"
Cohesion: 0.17
Nodes (10): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), SendAnnouncementEmails, Announcement, AnnouncementService, {closure#1}() (+2 more)

### Community 54 - "VideoUploadService.php"
Cohesion: 0.20
Nodes (3): DeleteVdoCipherVideo, ForwardVideoToVdoCipher, {closure#1}()

### Community 57 - "CreateSuperAdmin.php"
Cohesion: 0.17
Nodes (4): CleanVideoUploads, CreateSuperAdmin, {closure#1}(), SendTestEmail

### Community 58 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.16
Nodes (3): CourseFactory, TeacherFactory, UserFactory

### Community 59 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.11
Nodes (7): CreateLecture, {closure#1}(), {closure#2}(), PanelAccessTest, {closure#1}(), {closure#2}(), TestCase

### Community 60 - "CourseMaterial"
Cohesion: 0.15
Nodes (5): {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}(), CourseMaterial

### Community 62 - "web.php"
Cohesion: 0.15
Nodes (4): CertificateController, SecurityHeaders, SetLocaleFromHeader, {closure#1}()

### Community 63 - "Teacher/Resources/Students/Tables/StudentsTable.php"
Cohesion: 0.12
Nodes (14): {closure#10}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}(), {closure#4}() (+6 more)

### Community 64 - "Course"
Cohesion: 0.13
Nodes (3): {closure#1}(), Course, {closure#4}()

### Community 70 - "PaymentMethodResource.php"
Cohesion: 0.18
Nodes (3): LectureVideoFields, PhotoUpload, {closure#1}()

### Community 71 - "Teacher"
Cohesion: 0.15
Nodes (4): Teacher, {closure#1}(), {closure#2}(), {closure#3}()

### Community 72 - "VideoUpload"
Cohesion: 0.17
Nodes (5): {closure#1}(), {closure#1}(), VideoUpload, OffsetMismatch, VideoUploadService

### Community 73 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 74 - "PaymentService"
Cohesion: 0.19
Nodes (4): CourseNotEnrollableException, EnrollmentServiceInterface, EnrollmentService, PaymentService

### Community 76 - "Illuminate\Http\JsonResponse"
Cohesion: 0.17
Nodes (5): StudentAnnouncementController, StudentPaymentController, StudentQuizController, StudentVerificationController, Controller

### Community 78 - "VideoUploadStatus"
Cohesion: 0.18
Nodes (7): VideoUploadStatus, Done, Failed, Received, Receiving, Sending, VdoCipherUpload

### Community 83 - "AnnouncementTest.php"
Cohesion: 0.29
Nodes (4): {closure#1}(), QueuedEmail, NewAnnouncement, StudentVerifyEmail

### Community 84 - "Course.php"
Cohesion: 0.15
Nodes (3): LearningProgressController, {closure#2}(), StudentMaterialController

### Community 85 - "Teacher"
Cohesion: 0.12
Nodes (8): LecturePlaybackController, {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), Lecture, LectureServiceInterface, LectureService

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 90 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.13
Nodes (4): {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}()

### Community 94 - "Teacher/Resources/CourseMaterials/CourseMaterialResource.php"
Cohesion: 0.09
Nodes (6): {closure#2}(), CourseMaterialResource, CreateCourseMaterial, EditCourseMaterial, StudentResource, StudentsTable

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
Cohesion: 0.19
Nodes (5): {closure#1}(), {closure#3}(), StudentChatController, ChatMessage, ChatService

### Community 109 - "Courses/CourseResource.php"
Cohesion: 0.24
Nodes (3): CourseResource, CreateCourse, CoursesTable

### Community 111 - "SchoolException"
Cohesion: 0.29
Nodes (6): AlreadyEnrolledException, SchoolException, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 112 - "AdminResource.php"
Cohesion: 0.24
Nodes (3): AdminResource, CreateAdmin, AdminsTable

### Community 113 - "Teachers/TeacherResource.php"
Cohesion: 0.19
Nodes (4): CreateTeacher, EditTeacher, TeachersTable, TeacherResource

### Community 114 - "ListPayments.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#2}(), {closure#4}()

### Community 117 - "StudentResetPassword"
Cohesion: 0.25
Nodes (3): StudentResetPassword, {closure#1}(), {closure#1}()

### Community 119 - "2026_11_18_200000_create_course_teacher_table.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#3}(), {closure#4}()

## Knowledge Gaps
- **28 isolated node(s):** `Active`, `Expired`, `Soon`, `Staff`, `SuperAdmin` (+23 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 495 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **61 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Teacher` connect `Teacher` to `Illuminate\Contracts\Auth\Authenticatable`, `AnnouncementsTable.php`, `BackedEnum`, `CourseCatalogServiceInterface`, `Contact`, `Filament\Resources\Pages\CreateRecord`, `ChatTest`, `AdminForm.php`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Admin`, `VideoUploadTest`, `Messages.php`, `Teacher/Resources/Students/StudentResource.php`, `AdminPanelProvider.php`, `WatchProgressTest`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `PaymentMethodResource.php`, `AnnouncementTest.php`, `Teacher`, `Teacher/Resources/CourseMaterials/CourseMaterialResource.php`, `CourseMaterialTest`, `ChatMessage`, `TeacherCoursesTest`, `Teachers/TeacherResource.php`?**
  _High betweenness centrality (0.115) - this node is a cross-community bridge._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _28 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Filament\Schemas\Schema` be split into smaller, more focused modules?**
  _Cohesion score 0.09274193548387097 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Student`, `Illuminate\Database\Eloquent\Model`, `CourseCatalogServiceInterface`, `CourseStatus`, `Contact`, `ChatTest`, `Admin`, `PaymentTest`, `Quiz`, `AdminPanelProvider.php`, `WatchProgressTest`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `App\Http\Controllers\Api\StudentAuthController`, `Teacher`, `PaymentService`, `Illuminate\Http\JsonResponse`, `AnnouncementTest.php`, `Course.php`, `Teacher`, `CourseMaterialTest`, `CoursePolicy`, `Courses/CourseResource.php`, `TeacherCoursesTest`, `SchoolException`, `ListPayments.php`, `LectureProgressTest`?**
  _High betweenness centrality (0.101) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.05546955624355005 - nodes in this community are weakly interconnected._
- **Why does `Student` connect `Student` to `.enrollments`, `CourseStatus`, `StudentResource`, `Illuminate\Foundation\Http\FormRequest`, `ChatTest`, `AdminForm.php`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Admin`, `PaymentTest`, `Quiz`, `AdminPanelProvider.php`, `Announcement`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `Course`, `App\Http\Controllers\Api\StudentAuthController`, `PaymentService`, `Illuminate\Http\JsonResponse`, `Course.php`, `Teacher`, `App\Services\VdoCipher`, `CoursePolicy`, `SchoolException`, `ListPayments.php`, `StudentResetPassword`, `StudentFactory.php`?**
  _High betweenness centrality (0.067) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.12183908045977011 - nodes in this community are weakly interconnected._