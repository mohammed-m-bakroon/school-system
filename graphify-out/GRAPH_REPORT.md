# Graph Report - school-system  (2026-11-20)

## Corpus Check
- 290 files · ~60,941 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 2039 nodes · 5087 edges · 126 communities (66 shown, 60 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 130 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `0f60501a`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- AdminResource
- React Student Portal
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- Student
- AnnouncementsTable.php
- Illuminate\Database\Schema\Blueprint
- Illuminate\Database\Eloquent\Model
- package.json
- Filament\Tables\Table
- Illuminate\Http\JsonResponse
- CourseStatusTest.php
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
- Admin
- AuditFixesTest
- VideoUploadTest
- Composer Config
- PaymentTest
- Messages.php
- Illuminate\Database\Eloquent\Builder
- Quiz
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- AdminPanelProvider.php
- QuizForm.php
- Announcement
- QuizResource
- ForwardVideoToVdoCipher
- SecurityFixesTest
- LectureVideoTest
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
- CLAUDE.md
- PaymentMethodResource.php
- Illuminate\Database\Eloquent\Model
- VideoUpload
- bootstrap/app.php
- PaymentMethod
- Conversation
- Controller
- QuizPolicy
- VideoUploadStatus
- 2026_11_17_100000_create_chat_tables.php
- AnnouncementTest
- AdminPolicy
- open
- AnnouncementTest.php
- Lecture.php
- Lecture
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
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
- BackupTest.php
- 2026_11_12_200000_add_video_to_lectures.php
- CourseMaterialTest
- ContactResource
- App\Services\VdoCipher
- CoursePolicy
- 2026_11_16_200000_add_issued_by_to_certificates.php
- Courses/CourseResource.php
- TeacherCoursesTest
- App\Models\LectureProgress
- QuizAttemptsRelationManager.php
- Teachers/TeacherResource.php
- LectureResource
- Backups
- App\Models\QuizAttempt
- StudentResetPassword
- LectureResource
- 2026_11_18_200000_create_course_teacher_table.php
- LectureProgressTest
- Filament/Resources/Lectures/Schemas/LectureForm.php
- LecturePolicy
- 2026_11_12_100000_add_email_verified_at_to_students.php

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
- `{closure#4}()` --references--> `Course`  [EXTRACTED]
  database/factories/TeacherFactory.php → app/Models/Course.php
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `CourseMaterialTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/CourseMaterialTest.php → app/Models/Course.php
- `CourseMaterialTest` --references--> `Lecture`  [EXTRACTED]
  tests/Feature/CourseMaterialTest.php → app/Models/Lecture.php
- `CourseMaterialTest` --references--> `Teacher`  [EXTRACTED]
  tests/Feature/CourseMaterialTest.php → app/Models/Teacher.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (126 total, 60 thin omitted)

### Community 0 - "AdminResource"
Cohesion: 0.11
Nodes (5): AdminResource, AdminForm, PaymentMethodResource, StudentForm, LectureForm

### Community 1 - "React Student Portal"
Cohesion: 0.06
Nodes (123): react, react-router-dom, AnnouncementsPage(), ensureCsrf(), errorText(), http, App(), AuthContext (+115 more)

### Community 2 - "AdminRole"
Cohesion: 0.12
Nodes (8): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.14
Nodes (13): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.12
Nodes (4): PaymentMethodPolicy, PaymentPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "Student"
Cohesion: 0.11
Nodes (11): AlreadyEnrolledException, CourseNotEnrollableException, Student, EnrollmentServiceInterface, StudentAccountServiceInterface, EnrollmentService, {closure#1}(), {closure#2}() (+3 more)

### Community 6 - "AnnouncementsTable.php"
Cohesion: 0.10
Nodes (13): ResetTwoFactorAction, AdminsTable, {closure#1}(), {closure#1}(), {closure#2}(), LecturesTable, StudentsTable, {closure#1}() (+5 more)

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
Cohesion: 0.12
Nodes (8): AnnouncementForm, CourseMaterialForm, AnnouncementResource, CourseMaterialResource, AnnouncementsTable, CourseMaterialsTable, AnnouncementResource, CourseMaterialResource

### Community 11 - "Illuminate\Http\JsonResponse"
Cohesion: 0.14
Nodes (7): {closure#3}(), StudentQuizController, QuizAttempt, {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (16): ListAdmins, ListAnnouncements, ListContacts, ListCourseMaterials, ListCourses, ListLectures, ListPaymentMethods, ListPayments (+8 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.07
Nodes (14): EditAdmin, EditAnnouncement, EditContact, EditCourseMaterial, EditCourse, EditLecture, EditPaymentMethod, EditQuiz (+6 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.08
Nodes (20): StudentMaterialController, SecurityHeaders, SetLocaleFromHeader, AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}() (+12 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.15
Nodes (4): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentRegisterRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.07
Nodes (15): {closure#2}(), QuizForm, CreateAdmin, CreateAnnouncement, CreateCourseMaterial, CreateCourse, CreateLecture, CreatePaymentMethod (+7 more)

### Community 22 - "UniqueAccountEmail"
Cohesion: 0.11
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
Cohesion: 0.07
Nodes (14): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), HasPublicPhoto, {closure#1}(), LowercasesEmail (+6 more)

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 33 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.06
Nodes (26): {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#3}(), {closure#4}(), {closure#5}() (+18 more)

### Community 34 - "Quiz"
Cohesion: 0.06
Nodes (5): {closure#2}(), {closure#1}(), Quiz, QuizTest, WatchProgressTest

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

### Community 51 - "QuizForm.php"
Cohesion: 0.14
Nodes (15): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 52 - "Announcement"
Cohesion: 0.14
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), SendAnnouncementEmails, Announcement, NewAnnouncement, AnnouncementService (+3 more)

### Community 53 - "QuizResource"
Cohesion: 0.14
Nodes (3): QuizResource, QuizzesTable, QuizResource

### Community 54 - "ForwardVideoToVdoCipher"
Cohesion: 0.14
Nodes (5): CleanVideoUploads, {closure#1}(), SendTestEmail, DeleteVdoCipherVideo, ForwardVideoToVdoCipher

### Community 57 - "AdminForm.php"
Cohesion: 0.15
Nodes (6): Gender, Female, Male, {closure#1}(), {closure#7}(), {closure#8}()

### Community 58 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.11
Nodes (4): CourseFactory, StudentFactory, TeacherFactory, UserFactory

### Community 59 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.07
Nodes (13): CourseStatus, Active, Expired, Soon, CreateLecture, ArabicApiTest, {closure#1}(), {closure#2}() (+5 more)

### Community 60 - "CourseMaterial"
Cohesion: 0.14
Nodes (6): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), CourseMaterial

### Community 61 - "App\Http\Controllers\Api\CatalogController"
Cohesion: 0.10
Nodes (5): CatalogController, CourseResource, LectureResource, PaymentResource, TeacherResource

### Community 62 - "PaymentResource"
Cohesion: 0.14
Nodes (3): PaymentResource, PaymentInfolist, PaymentsTable

### Community 63 - "Teacher/Resources/Students/Tables/StudentsTable.php"
Cohesion: 0.14
Nodes (10): {closure#10}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#7}(), {closure#8}() (+2 more)

### Community 65 - "App\Http\Controllers\Api\StudentAuthController"
Cohesion: 0.13
Nodes (4): StudentAuthController, {closure#1}(), StudentProfileUpdateRequest, StudentResource

### Community 70 - "PaymentMethodResource.php"
Cohesion: 0.11
Nodes (6): {closure#1}(), PhotoUpload, {closure#2}(), {closure#4}(), {closure#1}(), StudentForm

### Community 71 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.32
Nodes (3): {closure#1}(), {closure#2}(), {closure#1}()

### Community 72 - "VideoUpload"
Cohesion: 0.14
Nodes (6): {closure#1}(), VideoUploadController, {closure#1}(), VideoUpload, OffsetMismatch, VideoUploadService

### Community 73 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 74 - "PaymentMethod"
Cohesion: 0.14
Nodes (6): {closure#1}(), {closure#1}(), StudentPaymentController, {closure#1}(), PaymentMethod, PaymentService

### Community 76 - "Controller"
Cohesion: 0.09
Nodes (8): {closure#1}(), StudentAnnouncementController, {closure#1}(), StudentPasswordController, StudentVerificationController, CertificateController, Controller, StudentResetPasswordRequest

### Community 78 - "VideoUploadStatus"
Cohesion: 0.18
Nodes (7): VideoUploadStatus, Done, Failed, Received, Receiving, Sending, VdoCipherUpload

### Community 83 - "AnnouncementTest.php"
Cohesion: 0.17
Nodes (5): CertificateIssued, QueuedEmail, PaymentReviewed, StudentVerifyEmail, {closure#1}()

### Community 84 - "Lecture.php"
Cohesion: 0.14
Nodes (7): LearningProgressController, LecturePlaybackController, {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}()

### Community 85 - "Lecture"
Cohesion: 0.24
Nodes (3): Lecture, LectureServiceInterface, LectureService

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
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 100 - "Contact"
Cohesion: 0.16
Nodes (4): Contact, ContactPolicy, ContactService, ContactServiceInterface

### Community 105 - "ContactResource"
Cohesion: 0.17
Nodes (3): ContactResource, ContactForm, ContactsTable

### Community 109 - "Courses/CourseResource.php"
Cohesion: 0.20
Nodes (3): CourseResource, CourseForm, CoursesTable

### Community 113 - "Teachers/TeacherResource.php"
Cohesion: 0.20
Nodes (3): TeacherForm, TeachersTable, TeacherResource

### Community 115 - "Backups"
Cohesion: 0.40
Nodes (4): Backups, Off-site copy (strongly recommended), Restore, Setup

### Community 119 - "2026_11_18_200000_create_course_teacher_table.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#3}(), {closure#4}()

## Knowledge Gaps
- **28 isolated node(s):** `Active`, `Expired`, `Soon`, `Staff`, `SuperAdmin` (+23 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 523 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **60 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Teacher` connect `Admin` to `Illuminate\Contracts\Auth\Authenticatable`, `AnnouncementsTable.php`, `Filament\Tables\Table`, `Contact`, `ChatTest`, `UniqueAccountEmail`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `VideoUploadTest`, `Messages.php`, `Illuminate\Database\Eloquent\Builder`, `Quiz`, `AdminPanelProvider.php`, `QuizResource`, `Illuminate\Foundation\Testing\RefreshDatabase`, `App\Http\Controllers\Api\CatalogController`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `Course`, `PaymentMethodResource.php`, `Illuminate\Database\Eloquent\Model`, `AnnouncementTest.php`, `Lecture`, `CourseMaterialTest`, `TeacherCoursesTest`, `LectureResource`?**
  _High betweenness centrality (0.129) - this node is a cross-community bridge._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _28 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `AdminResource` be split into smaller, more focused modules?**
  _Cohesion score 0.1111111111111111 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `Student`, `Filament\Tables\Table`, `Illuminate\Http\JsonResponse`, `Contact`, `ChatTest`, `Admin`, `PaymentTest`, `Quiz`, `AdminPanelProvider.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `App\Http\Controllers\Api\CatalogController`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `App\Http\Controllers\Api\StudentAuthController`, `PaymentMethodResource.php`, `Illuminate\Database\Eloquent\Model`, `PaymentMethod`, `AnnouncementTest.php`, `Lecture.php`, `Lecture`, `CourseMaterialTest`, `CoursePolicy`, `TeacherCoursesTest`, `LectureProgressTest`?**
  _High betweenness centrality (0.096) - this node is a cross-community bridge._
- **Should `React Student Portal` be split into smaller, more focused modules?**
  _Cohesion score 0.05546955624355005 - nodes in this community are weakly interconnected._
- **Why does `Student` connect `Student` to `Filament\Tables\Table`, `Illuminate\Http\JsonResponse`, `UniqueAccountEmail`, `Admin`, `PaymentTest`, `Illuminate\Database\Eloquent\Builder`, `Quiz`, `AdminPanelProvider.php`, `Announcement`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Teacher/Resources/Students/Tables/StudentsTable.php`, `Course`, `App\Http\Controllers\Api\StudentAuthController`, `PaymentMethodResource.php`, `PaymentMethod`, `Controller`, `Lecture.php`, `App\Services\VdoCipher`, `CoursePolicy`, `App\Models\LectureProgress`, `StudentResetPassword`?**
  _High betweenness centrality (0.049) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.12183908045977011 - nodes in this community are weakly interconnected._