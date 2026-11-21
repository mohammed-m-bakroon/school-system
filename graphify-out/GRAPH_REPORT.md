# Graph Report - school-system  (2026-11-21)

## Corpus Check
- 317 files · ~70,623 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 2291 nodes · 5937 edges · 154 communities (81 shown, 73 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 135 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `e748e138`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Filament\Tables\Columns\TextColumn
- ui.jsx
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- SchoolException
- Gradebook.php
- Illuminate\Database\Schema\Blueprint
- StudentQuizController.php
- package.json
- Filament\Tables\Table
- QuizAttempt
- CourseStatus
- Filament List Pages
- Filament Edit Pages
- Contact
- Illuminate\Http\Request
- t
- Illuminate\Foundation\Http\FormRequest
- Laravel README Concepts
- Filament\Resources\Pages\CreateRecord
- StudentAuthController.php
- PaymentMethodResource
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Admin
- AuditFixesTest
- VideoUpload
- Composer Config
- PaymentTest
- Messages.php
- ChatService
- WatchProgressTest
- Composer Requirements
- PSR-4 Autoload
- Test Autoload
- Laravel Package Discovery
- TeacherPanelProvider.php
- LectureVideoTest
- Illuminate\Database\Eloquent\Builder
- LectureResource
- pages.jsx
- SecurityFixesTest
- AssignmentSubmission
- course-page.jsx
- Illuminate\Database\Eloquent\Factories\Factory
- Illuminate\Foundation\Testing\RefreshDatabase
- CourseMaterial
- App\Http\Controllers\Api\CatalogController
- ListPayments.php
- Student
- Course
- GradebookTest
- DatabaseSeeder
- QuizTest
- CLAUDE.md
- Filament\Schemas\Schema
- Quiz
- offline.js
- bootstrap/app.php
- App.jsx
- CourseMaterialTest
- Illuminate\Http\JsonResponse
- ChatTest
- VideoUploadStatus
- 2026_11_17_100000_create_chat_tables.php
- AnnouncementTest
- Admin
- open
- AnnouncementTest.php
- AssignmentTest
- Lecture
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- Illuminate\Database\Eloquent\Model
- Illuminate\Database\Migrations\Migration
- AnnouncementPolicy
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
- StudentAssignmentController.php
- 2026_11_16_200000_add_issued_by_to_certificates.php
- PaymentService
- TeacherCoursesTest
- Assignment
- Announcement
- Certificate
- Alert
- Backups
- assignments.jsx
- CleanVideoUploads.php
- TeacherOverview.php
- 2026_11_18_200000_create_course_teacher_table.php
- LectureProgressTest
- UniqueAccountEmail
- VideoUploadController
- watch.js
- QuizAttemptsRelationManager.php
- LectureEngagement.php
- StudentProfileUpdateRequest.php
- AssignmentPolicy
- 2026_11_12_100000_add_email_verified_at_to_students.php
- CoursePolicy
- ContactServiceInterface
- PaymentStatus
- StudentRegisterRequest.php
- Illuminate\Validation\Rules\Password
- 2026_11_20_100000_create_assignments_tables.php
- AnnouncementService
- Filament\Panel
- QuizPolicy
- StudentResource
- web.php
- PaymentPolicy
- sw.js
- PhotoCropper
- AssignmentSubmissionPolicy
- LecturePolicy
- LectureResource
- StudentResource
- StudentAccountService
- PaymentReviewed
- AdminResource
- TeacherResource
- PaymentsTable

## God Nodes (most connected - your core abstractions)
1. `Student` - 129 edges
2. `Teacher` - 124 edges
3. `Course` - 108 edges
4. `t()` - 80 edges
5. `Admin` - 73 edges
6. `Lecture` - 60 edges
7. `Assignment` - 47 edges
8. `errorText()` - 47 edges
9. `SchoolException` - 46 edges
10. `Payment` - 42 edges

## Surprising Connections (you probably didn't know these)
- `{closure#4}()` --references--> `Course`  [EXTRACTED]
  database/factories/TeacherFactory.php → app/Models/Course.php
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `{closure#3}()` --references--> `SchoolException`  [EXTRACTED]
  bootstrap/app.php → app/Exceptions/SchoolException.php
- `GradebookTest` --references--> `Assignment`  [EXTRACTED]
  tests/Feature/GradebookTest.php → app/Models/Assignment.php
- `AssignmentTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/AssignmentTest.php → app/Models/Course.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (154 total, 73 thin omitted)

### Community 0 - "Filament\Tables\Columns\TextColumn"
Cohesion: 0.18
Nodes (3): ResetTwoFactorAction, AdminsTable, TeachersTable

### Community 1 - "ui.jsx"
Cohesion: 0.19
Nodes (15): react, react-router-dom, http, RETRY_DELAYS_MS, STEPS, STATUS, isRtl, lang (+7 more)

### Community 2 - "AdminRole"
Cohesion: 0.19
Nodes (5): AdminRole, Staff, SuperAdmin, {closure#1}(), RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+6 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.12
Nodes (4): PaymentMethodPolicy, QuizAttemptPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "SchoolException"
Cohesion: 0.08
Nodes (10): AlreadyEnrolledException, CourseNotEnrollableException, SchoolException, Enrollment, {closure#1}(), EnrollmentService, {closure#2}(), {closure#3}() (+2 more)

### Community 6 - "Gradebook.php"
Cohesion: 0.07
Nodes (8): {closure#1}(), {closure#18}(), {closure#2}(), {closure#4}(), {closure#6}(), Gradebook, Messages, GradebookService

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.18
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+3 more)

### Community 8 - "StudentQuizController.php"
Cohesion: 0.36
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 9 - "package.json"
Cohesion: 0.08
Nodes (30): dependencies, @fontsource/ibm-plex-sans-arabic@^5.3.0, @fontsource/plus-jakarta-sans@^5.3.0, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5 (+22 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (16): AnnouncementForm, CourseMaterialForm, AnnouncementResource, CourseMaterialResource, CourseResource, CoursesTable, LecturesTable, QuizResource (+8 more)

### Community 11 - "QuizAttempt"
Cohesion: 0.17
Nodes (6): {closure#3}(), QuizAttempt, {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 12 - "CourseStatus"
Cohesion: 0.14
Nodes (5): CourseStatus, Active, Expired, Soon, StudentApiTest

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (15): ListAdmins, ListAnnouncements, ListContacts, ListCourseMaterials, ListCourses, ListLectures, ListPaymentMethods, ListQuizzes (+7 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.07
Nodes (15): EditAdmin, EditAnnouncement, EditContact, EditCourseMaterial, EditCourse, EditLecture, EditPaymentMethod, EditQuiz (+7 more)

### Community 15 - "Contact"
Cohesion: 0.09
Nodes (4): CatalogController, TeacherResource, CourseCatalogServiceInterface, CourseCatalogService

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.13
Nodes (17): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+9 more)

### Community 17 - "t"
Cohesion: 0.17
Nodes (27): ensureCsrf(), errorText(), ChatThread(), retry(), send(), submit(), formatTime(), enroll() (+19 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.18
Nodes (3): StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.05
Nodes (19): {closure#2}(), QuizForm, CreateAdmin, CreateAnnouncement, CreateCourseMaterial, CreateCourse, CreateLecture, CreatePaymentMethod (+11 more)

### Community 21 - "StudentAuthController.php"
Cohesion: 0.19
Nodes (3): StudentAuthController, StudentResource, StudentAccountServiceInterface

### Community 24 - "Composer Metadata"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 25 - "Composer Scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 26 - "Composer Dev Dependencies"
Cohesion: 0.29
Nodes (7): require-dev, fakerphp/faker, laravel/pail, laravel/pint, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 27 - "Admin"
Cohesion: 0.08
Nodes (13): Gender, Female, Male, {closure#1}(), HasPublicPhoto, {closure#1}(), LowercasesEmail, Teacher (+5 more)

### Community 29 - "VideoUpload"
Cohesion: 0.08
Nodes (7): {closure#1}(), {closure#1}(), ForwardVideoToVdoCipher, VideoUpload, OffsetMismatch, VideoUploadService, VideoUploadTest

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 31 - "PaymentTest"
Cohesion: 0.13
Nodes (4): {closure#1}(), {closure#1}(), PaymentMethod, PaymentTest

### Community 33 - "ChatService"
Cohesion: 0.18
Nodes (6): {closure#1}(), {closure#3}(), StudentChatController, ChatMessage, ChatService, {closure#4}()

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

### Community 51 - "LectureVideoTest"
Cohesion: 0.06
Nodes (18): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+10 more)

### Community 52 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.10
Nodes (19): {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}() (+11 more)

### Community 54 - "pages.jsx"
Cohesion: 0.16
Nodes (19): BlurText(), toWords(), CountUp(), setLang(), prefersReducedMotion(), scrollToTop(), useSectionReveal(), useSmoothScroll() (+11 more)

### Community 56 - "AssignmentSubmission"
Cohesion: 0.12
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}() (+7 more)

### Community 57 - "course-page.jsx"
Cohesion: 0.20
Nodes (24): CourseCertificate(), CourseNews(), CoursePage(), formatSize(), LecturePlayer(), LectureTimeline(), onReport(), toggleDone() (+16 more)

### Community 58 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.12
Nodes (4): CourseFactory, StudentFactory, TeacherFactory, UserFactory

### Community 59 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.08
Nodes (10): CreateLecture, ListStudents, SendAnnouncementEmails, ArabicApiTest, {closure#1}(), {closure#2}(), PanelAccessTest, {closure#1}() (+2 more)

### Community 60 - "CourseMaterial"
Cohesion: 0.15
Nodes (7): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}(), CourseMaterial

### Community 62 - "ListPayments.php"
Cohesion: 0.10
Nodes (6): {closure#1}(), {closure#2}(), {closure#4}(), ListPayments, PaymentResource, PaymentInfolist

### Community 63 - "Student"
Cohesion: 0.09
Nodes (12): {closure#10}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#7}(), {closure#8}() (+4 more)

### Community 64 - "Course"
Cohesion: 0.13
Nodes (4): {closure#1}(), {closure#2}(), Course, {closure#1}()

### Community 70 - "Filament\Schemas\Schema"
Cohesion: 0.06
Nodes (13): LectureVideoFields, PhotoUpload, AdminForm, {closure#1}(), {closure#7}(), {closure#8}(), ContactForm, CourseForm (+5 more)

### Community 71 - "Quiz"
Cohesion: 0.13
Nodes (7): {closure#3}(), {closure#2}(), {closure#1}(), Quiz, {closure#2}(), {closure#3}(), {closure#4}()

### Community 72 - "offline.js"
Cohesion: 0.15
Nodes (19): CourseAssignments(), replace(), AuthContext, AuthProvider(), clearSavedData(), forgetProfile(), listeners, registerServiceWorker() (+11 more)

### Community 73 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 74 - "App.jsx"
Cohesion: 0.19
Nodes (19): AnnouncementsPage, App(), CoursePage, EnrollPage, GradesPage, MessagesPage, page(), privatePage() (+11 more)

### Community 76 - "Illuminate\Http\JsonResponse"
Cohesion: 0.10
Nodes (11): LearningProgressController, LecturePlaybackController, {closure#1}(), StudentAnnouncementController, StudentGradesController, {closure#2}(), StudentMaterialController, StudentPasswordController (+3 more)

### Community 78 - "VideoUploadStatus"
Cohesion: 0.18
Nodes (7): VideoUploadStatus, Done, Failed, Received, Receiving, Sending, VdoCipherUpload

### Community 81 - "Admin"
Cohesion: 0.18
Nodes (5): {closure#2}(), Admin, {closure#1}(), {closure#2}(), AdminPolicy

### Community 83 - "AnnouncementTest.php"
Cohesion: 0.17
Nodes (5): {closure#1}(), AssignmentGraded, QueuedEmail, NewAnnouncement, StudentVerifyEmail

### Community 85 - "Lecture"
Cohesion: 0.13
Nodes (8): DeleteVdoCipherVideo, {closure#1}(), {closure#2}(), {closure#3}(), Lecture, LectureServiceInterface, LectureService, {closure#1}()

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 88 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.15
Nodes (3): {closure#1}(), {closure#2}(), Conversation

### Community 90 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.13
Nodes (4): {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}()

### Community 93 - "StudentResetPassword"
Cohesion: 0.29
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

### Community 106 - "StudentAssignmentController.php"
Cohesion: 0.24
Nodes (3): {closure#2}(), StudentAssignmentController, AssignmentService

### Community 109 - "PaymentService"
Cohesion: 0.17
Nodes (5): {closure#1}(), StudentPaymentController, PaymentResource, EnrollmentServiceInterface, PaymentService

### Community 111 - "Assignment"
Cohesion: 0.23
Nodes (6): {closure#4}(), Assignment, {closure#1}(), {closure#2}(), {closure#3}(), {closure#5}()

### Community 112 - "Announcement"
Cohesion: 0.15
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), Announcement, {closure#1}()

### Community 114 - "Alert"
Cohesion: 0.35
Nodes (13): AnnouncementsPage(), useAuth(), MessagesPage(), GradesPage(), CoursesPage(), MyCoursesPage(), TeachersPage(), CourseQuizzes() (+5 more)

### Community 115 - "Backups"
Cohesion: 0.40
Nodes (4): Backups, Off-site copy (strongly recommended), Restore, Setup

### Community 116 - "assignments.jsx"
Cohesion: 0.29
Nodes (12): isNetworkError(), AssignmentItem(), AssignmentStatus(), formatSize(), shrinkPhoto(), SubmitForm(), choose(), send() (+4 more)

### Community 117 - "CleanVideoUploads.php"
Cohesion: 0.19
Nodes (4): CleanVideoUploads, CreateSuperAdmin, {closure#1}(), SendTestEmail

### Community 119 - "2026_11_18_200000_create_course_teacher_table.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#3}(), {closure#4}()

### Community 121 - "UniqueAccountEmail"
Cohesion: 0.20
Nodes (4): {closure#2}(), {closure#1}(), {closure#1}(), UniqueAccountEmail

### Community 123 - "watch.js"
Cohesion: 0.29
Nodes (10): attachVdoCipher(), attachVimeo(), attachYouTube(), loadScript(), scripts, SEGMENT_SECONDS, trackPlayer(), onStop() (+2 more)

### Community 124 - "QuizAttemptsRelationManager.php"
Cohesion: 0.20
Nodes (3): {closure#2}(), QuizAttemptsRelationManager, SubmissionsRelationManager

### Community 125 - "LectureEngagement.php"
Cohesion: 0.20
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), LectureEngagement

### Community 130 - "ContactServiceInterface"
Cohesion: 0.22
Nodes (5): {closure#1}(), {closure#2}(), Contact, ContactService, ContactServiceInterface

### Community 131 - "PaymentStatus"
Cohesion: 0.24
Nodes (4): PaymentStatus, Approved, Pending, Rejected

### Community 141 - "sw.js"
Cohesion: 0.36
Nodes (7): apiAnswer(), fetchWithin(), KEEP, page(), SAVED_API, savedFirst(), trim()

### Community 142 - "PhotoCropper"
Cohesion: 0.39
Nodes (5): PhotoCropper(), changeZoom(), clamp(), onKeyDown(), onPointerMove()

## Knowledge Gaps
- **28 isolated node(s):** `SuperAdmin`, `Staff`, `Soon`, `Active`, `Expired` (+23 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 579 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **73 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Teacher` connect `Admin` to `Filament\Tables\Columns\TextColumn`, `Illuminate\Contracts\Auth\Authenticatable`, `SchoolException`, `Gradebook.php`, `Filament\Panel`, `QuizPolicy`, `Filament\Tables\Table`, `Contact`, `AssignmentSubmissionPolicy`, `LecturePolicy`, `Filament\Resources\Pages\CreateRecord`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `VideoUpload`, `Messages.php`, `ChatService`, `WatchProgressTest`, `Illuminate\Database\Eloquent\Builder`, `LectureResource`, `AssignmentSubmission`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Student`, `GradebookTest`, `Filament\Schemas\Schema`, `CourseMaterialTest`, `ChatTest`, `AssignmentTest`, `Lecture`, `AnnouncementPolicy`, `CourseMaterialPolicy`, `TeacherCoursesTest`, `Certificate`, `TeacherOverview.php`, `UniqueAccountEmail`, `AssignmentPolicy`?**
  _High betweenness centrality (0.100) - this node is a cross-community bridge._
- **What connects `SuperAdmin`, `Staff`, `Soon` to the rest of the system?**
  _28 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Payment` be split into smaller, more focused modules?**
  _Cohesion score 0.13 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `CoursePolicy`, `SchoolException`, `Gradebook.php`, `StudentQuizController.php`, `Filament\Tables\Table`, `CourseStatus`, `Contact`, `StudentAuthController.php`, `Admin`, `PaymentTest`, `WatchProgressTest`, `TeacherPanelProvider.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `App\Http\Controllers\Api\CatalogController`, `ListPayments.php`, `Student`, `GradebookTest`, `QuizTest`, `Quiz`, `CourseMaterialTest`, `Illuminate\Http\JsonResponse`, `ChatTest`, `AssignmentTest`, `Lecture`, `Illuminate\Database\Eloquent\Model`, `StudentAssignmentController.php`, `PaymentService`, `TeacherCoursesTest`, `Certificate`, `TeacherOverview.php`, `LectureProgressTest`?**
  _High betweenness centrality (0.095) - this node is a cross-community bridge._
- **Should `Illuminate\Contracts\Auth\Authenticatable` be split into smaller, more focused modules?**
  _Cohesion score 0.11612903225806452 - nodes in this community are weakly interconnected._
- **Why does `Student` connect `Student` to `CoursePolicy`, `Illuminate\Contracts\Auth\Authenticatable`, `SchoolException`, `Gradebook.php`, `StudentQuizController.php`, `Filament\Tables\Table`, `QuizAttempt`, `CourseStatus`, `.courses`, `StudentAuthController.php`, `StudentAccountService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Admin`, `AuditFixesTest`, `PaymentTest`, `Messages.php`, `ChatService`, `WatchProgressTest`, `Illuminate\Database\Eloquent\Builder`, `Illuminate\Database\Eloquent\Factories\Factory`, `Illuminate\Foundation\Testing\RefreshDatabase`, `ListPayments.php`, `Course`, `GradebookTest`, `QuizTest`, `Quiz`, `CourseMaterialTest`, `Illuminate\Http\JsonResponse`, `ChatTest`, `AssignmentTest`, `StudentResetPassword`, `StudentAssignmentController.php`, `PaymentService`, `Assignment`, `Announcement`, `Certificate`, `TeacherOverview.php`, `LectureProgressTest`, `UniqueAccountEmail`?**
  _High betweenness centrality (0.085) - this node is a cross-community bridge._
- **Should `SchoolException` be split into smaller, more focused modules?**
  _Cohesion score 0.08392603129445235 - nodes in this community are weakly interconnected._