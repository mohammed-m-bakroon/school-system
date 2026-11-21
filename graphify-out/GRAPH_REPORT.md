# Graph Report - school-system  (2026-11-21)

## Corpus Check
- 319 files · ~72,834 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 23 file(s) not represented in the graph (top: (none) 17, .example 2, .css 2)

## Summary
- 2329 nodes · 6024 edges · 138 communities (77 shown, 61 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 136 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `ff66b8c9`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Filament\Tables\Columns\TextColumn
- chat.jsx
- AdminRole
- Payment
- Illuminate\Contracts\Auth\Authenticatable
- PaymentService.php
- Gradebook.php
- Illuminate\Database\Schema\Blueprint
- StudentQuizController.php
- package.json
- Filament\Tables\Table
- QuizAttempt
- CourseStatusTest.php
- Filament List Pages
- Filament Edit Pages
- Contact
- Illuminate\Http\Request
- t
- Illuminate\Foundation\Http\FormRequest
- Laravel README Concepts
- Filament\Resources\Pages\CreateRecord
- StudentAuthController.php
- Shell.jsx
- Illuminate\Database\Eloquent\Model
- Composer Metadata
- Composer Scripts
- Composer Dev Dependencies
- Teacher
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
- QuizForm.php
- Illuminate\Database\Eloquent\Builder
- LectureResource
- SchoolException
- SecurityFixesTest
- api.js
- course-page.jsx
- Illuminate\Database\Eloquent\Factories\Factory
- CourseStatus
- CourseMaterial
- App\Http\Controllers\Api\CatalogController
- ListPayments.php
- Student
- Course
- GradebookTest
- DatabaseSeeder
- QuizTest
- CLAUDE.md
- AssignmentResource.php
- Quiz
- offline.js
- bootstrap/app.php
- App.jsx
- VideoUploadTest
- Illuminate\Http\JsonResponse
- ChatTest
- VideoUploadStatus
- 2026_11_17_100000_create_chat_tables.php
- AnnouncementTest
- AdminPolicy
- open
- AnnouncementTest.php
- CourseMaterialTest
- Lecture
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- QueryCountTest.php
- Illuminate\Database\Migrations\Migration
- AnnouncementPolicy
- LectureVideoTest
- CourseMaterialPolicy
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- Illuminate\Support\Facades\DB
- CatalogController.php
- 0001_01_01_000001_create_cache_table.php
- BackupTest.php
- 2026_11_12_200000_add_video_to_lectures.php
- GradebookService
- AssignmentResource
- VideoUploadService.php
- 2026_11_16_200000_add_issued_by_to_certificates.php
- PhotoCropper
- TeacherCoursesTest
- Assignment
- Announcement
- CourseResource
- TestCase
- Backups
- LectureProgress
- CleanVideoUploads.php
- Messages.php
- 2026_11_18_200000_create_course_teacher_table.php
- QuizAttemptPolicy
- LectureProgressTest
- VideoUploadController
- watch.js
- QuizAttemptsRelationManager.php
- LecturePolicy
- Updating the live server
- AssignmentPolicy
- StudentPolicy
- PaymentsTable
- ContactServiceInterface
- 2026_11_20_100000_create_assignments_tables.php
- QuizPolicy
- StudentResource
- sw.js
- AdminForm.php
- LectureResource
- StudentResource

## God Nodes (most connected - your core abstractions)
1. `Student` - 130 edges
2. `Teacher` - 127 edges
3. `Course` - 109 edges
4. `t()` - 80 edges
5. `Admin` - 74 edges
6. `Lecture` - 61 edges
7. `Assignment` - 48 edges
8. `errorText()` - 47 edges
9. `SchoolException` - 46 edges
10. `Payment` - 43 edges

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

## Communities (138 total, 61 thin omitted)

### Community 0 - "Filament\Tables\Columns\TextColumn"
Cohesion: 0.10
Nodes (8): ResetTwoFactorAction, AdminsTable, ContactsTable, CoursesTable, LecturesTable, StudentsTable, TeachersTable, LecturesTable

### Community 1 - "chat.jsx"
Cohesion: 0.35
Nodes (10): useAuth(), ChatThread(), retry(), send(), submit(), formatTime(), MessagesPage(), useVisiblePolling() (+2 more)

### Community 2 - "AdminRole"
Cohesion: 0.11
Nodes (9): AdminRole, Staff, SuperAdmin, PaymentStatus, Approved, Pending, Rejected, {closure#1}() (+1 more)

### Community 3 - "Payment"
Cohesion: 0.10
Nodes (15): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.11
Nodes (4): AssignmentSubmissionPolicy, PaymentMethodPolicy, PaymentPolicy, TeacherPolicy

### Community 5 - "PaymentService.php"
Cohesion: 0.12
Nodes (10): AlreadyEnrolledException, CourseNotEnrollableException, StudentPaymentController, EnrollmentServiceInterface, EnrollmentService, {closure#1}(), {closure#2}(), {closure#3}() (+2 more)

### Community 6 - "Gradebook.php"
Cohesion: 0.09
Nodes (6): {closure#1}(), {closure#18}(), {closure#2}(), {closure#4}(), {closure#6}(), Gradebook

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.18
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+3 more)

### Community 8 - "StudentQuizController.php"
Cohesion: 0.36
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 9 - "package.json"
Cohesion: 0.08
Nodes (32): dependencies, @fontsource/amiri@^5.3.0, @fontsource/ibm-plex-sans-arabic@^5.3.0, @fontsource/plus-jakarta-sans@^5.3.0, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1 (+24 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.06
Nodes (16): AnnouncementForm, CourseMaterialForm, AdminResource, AdminForm, AnnouncementResource, ContactResource, ContactForm, CourseMaterialResource (+8 more)

### Community 11 - "QuizAttempt"
Cohesion: 0.22
Nodes (6): {closure#3}(), QuizAttempt, {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (15): ListAdmins, ListAnnouncements, ListContacts, ListCourseMaterials, ListCourses, ListLectures, ListPaymentMethods, ListQuizzes (+7 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.07
Nodes (15): EditAdmin, EditAnnouncement, EditContact, EditCourseMaterial, EditCourse, EditLecture, EditPaymentMethod, EditQuiz (+7 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.11
Nodes (18): StudentMaterialController, AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}() (+10 more)

### Community 17 - "t"
Cohesion: 0.16
Nodes (30): ensureCsrf(), errorText(), isNetworkError(), AssignmentItem(), AssignmentStatus(), formatSize(), shrinkPhoto(), SubmitForm() (+22 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.11
Nodes (6): {closure#1}(), StudentPasswordController, StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.05
Nodes (18): {closure#2}(), QuizForm, CreateAdmin, CreateAnnouncement, CreateCourseMaterial, CreateCourse, CreateLecture, CreateQuiz (+10 more)

### Community 21 - "StudentAuthController.php"
Cohesion: 0.13
Nodes (6): StudentAuthController, {closure#1}(), StudentProfileUpdateRequest, StudentRegisterRequest, StudentResource, StudentAccountServiceInterface

### Community 22 - "Shell.jsx"
Cohesion: 0.19
Nodes (15): BlurText(), toWords(), setLang(), prefersReducedMotion(), scrollToTop(), useSectionReveal(), useSmoothScroll(), startNewPage() (+7 more)

### Community 23 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.06
Nodes (5): {closure#1}(), {closure#2}(), Certificate, Enrollment, {closure#4}()

### Community 24 - "Composer Metadata"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 25 - "Composer Scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 26 - "Composer Dev Dependencies"
Cohesion: 0.29
Nodes (7): require-dev, fakerphp/faker, laravel/pail, laravel/pint, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 27 - "Teacher"
Cohesion: 0.06
Nodes (14): {closure#2}(), {closure#1}(), Admin, {closure#1}(), {closure#2}(), {closure#1}(), LowercasesEmail, {closure#1}() (+6 more)

### Community 29 - "VideoUpload"
Cohesion: 0.19
Nodes (4): {closure#1}(), {closure#1}(), VideoUpload, OffsetMismatch

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 31 - "PaymentTest"
Cohesion: 0.12
Nodes (5): {closure#1}(), {closure#1}(), {closure#1}(), PaymentMethod, PaymentTest

### Community 33 - "ChatService"
Cohesion: 0.12
Nodes (12): {closure#1}(), {closure#2}(), {closure#4}(), StudentChatController, ChatMessage, Conversation, ChatService, {closure#1}() (+4 more)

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

### Community 50 - "TeacherPanelProvider.php"
Cohesion: 0.09
Nodes (6): TeacherOverview, SchoolOverview, AdminPanelProvider, {closure#2}(), {closure#1}(), TeacherPanelProvider

### Community 51 - "QuizForm.php"
Cohesion: 0.07
Nodes (20): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+12 more)

### Community 52 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.05
Nodes (31): {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), StudentForm, {closure#1}(), {closure#3}() (+23 more)

### Community 54 - "SchoolException"
Cohesion: 0.19
Nodes (3): SchoolException, VdoCipher, VideoUploadService

### Community 56 - "api.js"
Cohesion: 0.19
Nodes (10): react, http, RETRY_DELAYS_MS, CourseGrades(), STATUS, isRtl, lang, locale (+2 more)

### Community 57 - "course-page.jsx"
Cohesion: 0.17
Nodes (27): react-router-dom, CourseCertificate(), CourseNews(), CoursePage(), formatSize(), LectureTimeline(), onReport(), toggleDone() (+19 more)

### Community 58 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.12
Nodes (4): CourseFactory, StudentFactory, TeacherFactory, UserFactory

### Community 59 - "CourseStatus"
Cohesion: 0.10
Nodes (6): CourseStatus, Active, Expired, Soon, ArabicApiTest, StudentApiTest

### Community 60 - "CourseMaterial"
Cohesion: 0.10
Nodes (8): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}(), CourseMaterial

### Community 62 - "ListPayments.php"
Cohesion: 0.12
Nodes (5): {closure#1}(), {closure#2}(), {closure#4}(), ListPayments, PaymentResource

### Community 63 - "Student"
Cohesion: 0.15
Nodes (3): Student, CertificateService, StudentAccountService

### Community 64 - "Course"
Cohesion: 0.08
Nodes (5): HasPublicPhoto, {closure#1}(), {closure#2}(), Course, CoursePolicy

### Community 70 - "AssignmentResource.php"
Cohesion: 0.09
Nodes (6): PhotoUpload, LectureForm, CreatePaymentMethod, PaymentMethodResource, StudentForm, LectureForm

### Community 71 - "Quiz"
Cohesion: 0.13
Nodes (7): {closure#3}(), {closure#2}(), {closure#1}(), Quiz, {closure#2}(), {closure#5}(), {closure#6}()

### Community 72 - "offline.js"
Cohesion: 0.15
Nodes (20): CourseAssignments(), replace(), AuthContext, AuthProvider(), clearSavedData(), forgetProfile(), listeners, newerDataArrived() (+12 more)

### Community 73 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 74 - "App.jsx"
Cohesion: 0.14
Nodes (38): AnnouncementsPage(), AnnouncementsPage, App(), CoursePage, EnrollPage, GradesPage, MessagesPage, page() (+30 more)

### Community 76 - "Illuminate\Http\JsonResponse"
Cohesion: 0.13
Nodes (7): LearningProgressController, LecturePlaybackController, StudentAnnouncementController, StudentGradesController, StudentQuizController, StudentVerificationController, Controller

### Community 78 - "VideoUploadStatus"
Cohesion: 0.18
Nodes (7): VideoUploadStatus, Done, Failed, Received, Receiving, Sending, VdoCipherUpload

### Community 83 - "AnnouncementTest.php"
Cohesion: 0.12
Nodes (8): {closure#1}(), AssignmentGraded, CertificateIssued, QueuedEmail, NewAnnouncement, StudentResetPassword, {closure#1}(), {closure#1}()

### Community 85 - "Lecture"
Cohesion: 0.14
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), Lecture, LectureServiceInterface, LectureService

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

### Community 99 - "Illuminate\Support\Facades\DB"
Cohesion: 0.17
Nodes (5): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 100 - "CatalogController.php"
Cohesion: 0.25
Nodes (3): CatalogController, CourseResource, TeacherResource

### Community 106 - "VideoUploadService.php"
Cohesion: 0.22
Nodes (3): DeleteVdoCipherVideo, ForwardVideoToVdoCipher, {closure#1}()

### Community 109 - "PhotoCropper"
Cohesion: 0.39
Nodes (5): PhotoCropper(), changeZoom(), clamp(), onKeyDown(), onPointerMove()

### Community 111 - "Assignment"
Cohesion: 0.06
Nodes (25): {closure#4}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}() (+17 more)

### Community 112 - "Announcement"
Cohesion: 0.12
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), SendAnnouncementEmails, Announcement, AnnouncementService (+3 more)

### Community 114 - "TestCase"
Cohesion: 0.11
Nodes (9): CreateLecture, ListStudents, StudentVerifyEmail, {closure#1}(), {closure#2}(), PanelAccessTest, {closure#1}(), {closure#2}() (+1 more)

### Community 115 - "Backups"
Cohesion: 0.40
Nodes (4): Backups, Off-site copy (strongly recommended), Restore, Setup

### Community 117 - "CleanVideoUploads.php"
Cohesion: 0.24
Nodes (3): CleanVideoUploads, {closure#1}(), SendTestEmail

### Community 119 - "2026_11_18_200000_create_course_teacher_table.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#3}(), {closure#4}()

### Community 123 - "watch.js"
Cohesion: 0.23
Nodes (13): LecturePlayer(), attachVdoCipher(), attachVimeo(), attachYouTube(), formatClock(), loadScript(), playerSrc(), scripts (+5 more)

### Community 124 - "QuizAttemptsRelationManager.php"
Cohesion: 0.20
Nodes (3): {closure#2}(), QuizAttemptsRelationManager, SubmissionsRelationManager

### Community 126 - "Updating the live server"
Cohesion: 0.40
Nodes (4): Offline support (service worker), On your own computer (development), PHP must have OPcache on, Updating the live server

### Community 130 - "ContactServiceInterface"
Cohesion: 0.14
Nodes (6): {closure#1}(), {closure#2}(), Contact, ContactPolicy, ContactService, ContactServiceInterface

### Community 141 - "sw.js"
Cohesion: 0.26
Nodes (11): apiAnswer(), fetchWithin(), KEEP, lateAnswers, page(), pathOf(), SAVED_API, savedFirst() (+3 more)

### Community 145 - "AdminForm.php"
Cohesion: 0.07
Nodes (11): CreateSuperAdmin, Gender, Female, Male, {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}() (+3 more)

## Knowledge Gaps
- **28 isolated node(s):** `SuperAdmin`, `Staff`, `Soon`, `Active`, `Expired` (+23 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 593 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **61 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Course` connect `Course` to `PaymentService.php`, `Gradebook.php`, `StudentQuizController.php`, `Filament\Tables\Table`, `Contact`, `Illuminate\Http\Request`, `AdminForm.php`, `StudentAuthController.php`, `Illuminate\Database\Eloquent\Model`, `Teacher`, `PaymentTest`, `WatchProgressTest`, `TeacherPanelProvider.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `CourseStatus`, `ListPayments.php`, `Student`, `GradebookTest`, `QuizTest`, `Quiz`, `Illuminate\Http\JsonResponse`, `ChatTest`, `CourseMaterialTest`, `Lecture`, `QueryCountTest.php`, `CatalogController.php`, `GradebookService`, `TeacherCoursesTest`, `Assignment`, `TestCase`, `LectureProgressTest`?**
  _High betweenness centrality (0.102) - this node is a cross-community bridge._
- **What connects `SuperAdmin`, `Staff`, `Soon` to the rest of the system?**
  _28 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Filament\Tables\Columns\TextColumn` be split into smaller, more focused modules?**
  _Cohesion score 0.09663120567375887 - nodes in this community are weakly interconnected._
- **Why does `Student` connect `Student` to `StudentPolicy`, `PaymentService.php`, `StudentQuizController.php`, `Filament\Tables\Table`, `QuizAttempt`, `AdminForm.php`, `Illuminate\Foundation\Http\FormRequest`, `StudentAuthController.php`, `Teacher`, `AuditFixesTest`, `PaymentTest`, `Messages.php`, `ChatService`, `WatchProgressTest`, `TeacherPanelProvider.php`, `Illuminate\Database\Eloquent\Builder`, `SchoolException`, `Illuminate\Database\Eloquent\Factories\Factory`, `CourseStatus`, `ListPayments.php`, `Course`, `GradebookTest`, `QuizTest`, `AssignmentResource.php`, `Quiz`, `Illuminate\Http\JsonResponse`, `ChatTest`, `AnnouncementTest.php`, `CourseMaterialTest`, `Lecture`, `QueryCountTest.php`, `GradebookService`, `Assignment`, `Announcement`, `TestCase`, `LectureProgress`, `Messages.php`, `LectureProgressTest`?**
  _High betweenness centrality (0.094) - this node is a cross-community bridge._
- **Should `AdminRole` be split into smaller, more focused modules?**
  _Cohesion score 0.11491935483870967 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Filament\Tables\Columns\TextColumn`, `Illuminate\Contracts\Auth\Authenticatable`, `Gradebook.php`, `Filament\Tables\Table`, `Contact`, `AdminForm.php`, `Filament\Resources\Pages\CreateRecord`, `Illuminate\Database\Eloquent\Model`, `Messages.php`, `ChatService`, `WatchProgressTest`, `TeacherPanelProvider.php`, `Illuminate\Database\Eloquent\Builder`, `LectureResource`, `Student`, `Course`, `GradebookTest`, `AssignmentResource.php`, `VideoUploadTest`, `ChatTest`, `AnnouncementTest.php`, `CourseMaterialTest`, `Lecture`, `QueryCountTest.php`, `CatalogController.php`, `AssignmentResource`, `TeacherCoursesTest`, `Assignment`, `TestCase`, `Messages.php`?**
  _High betweenness centrality (0.089) - this node is a cross-community bridge._
- **Should `Payment` be split into smaller, more focused modules?**
  _Cohesion score 0.1032258064516129 - nodes in this community are weakly interconnected._