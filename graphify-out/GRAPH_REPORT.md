# Graph Report - school-system  (2026-11-21)

## Corpus Check
- 318 files · ~71,686 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 22 file(s) not represented in the graph (top: (none) 17, .example 2, .xml 1)

## Summary
- 2305 nodes · 5963 edges · 144 communities (82 shown, 62 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 135 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `7c5cea2d`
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
- AuditFixesTest.php
- Filament List Pages
- Filament Edit Pages
- Contact
- Illuminate\Http\Request
- t
- Illuminate\Foundation\Http\FormRequest
- Laravel README Concepts
- Filament\Resources\Pages\CreateRecord
- StudentAuthController.php
- AdminResource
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
- QuizForm.php
- Illuminate\Database\Eloquent\Builder
- LectureResource
- SchoolException
- SecurityFixesTest
- AssignmentSubmission
- course-page.jsx
- Illuminate\Database\Eloquent\Factories\Factory
- TestCase
- CourseMaterial
- App\Http\Controllers\Api\CatalogController
- PaymentResource
- Student
- Course
- GradebookTest
- DatabaseSeeder
- QuizTest
- CLAUDE.md
- ListPayments.php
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
- AssignmentTest
- Lecture
- 2026_11_16_100000_add_watch_tracking_to_lecture_progress.php
- LectureVideoType
- Illuminate\Database\Migrations\Migration
- AnnouncementPolicy
- LectureVideoTest
- CourseMaterialPolicy
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_13_300000_create_quizzes_tables.php
- 2026_11_13_400000_create_announcements_table.php
- 2026_11_14_100000_create_payment_methods_table.php
- Filament/Resources/Quizzes/QuizResource.php
- 0001_01_01_000001_create_cache_table.php
- BackupTest.php
- 2026_11_12_200000_add_video_to_lectures.php
- GradebookTest.php
- ContactResource
- VideoUploadService.php
- 2026_11_16_200000_add_issued_by_to_certificates.php
- PaymentMethod
- TeacherCoursesTest
- Assignment
- Announcement
- .issue
- VideoUploadTest.php
- Backups
- LectureProgress
- CleanVideoUploads.php
- TeacherOverview.php
- 2026_11_18_200000_create_course_teacher_table.php
- TeacherFactory
- Filament/Resources/Students/Schemas/StudentForm.php
- VideoUploadController
- watch.js
- QuizAttemptsRelationManager.php
- LowercasesEmail.php
- Updating the live server
- AssignmentPolicy
- 2026_11_12_100000_add_email_verified_at_to_students.php
- ContactServiceInterface
- PaymentStatus
- 2026_11_20_100000_create_assignments_tables.php
- AnnouncementService
- Teacher
- QuizPolicy
- StudentResource
- web.php
- sw.js
- AssignmentSubmissionPolicy
- Illuminate\Support\Str
- LectureResource
- StudentResource
- TeacherResource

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
- `robots.txt Allow-All Crawler Policy` --conceptually_related_to--> `Laravel Framework`  [INFERRED]
  public/robots.txt → README.md
- `TeacherCoursesTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/TeacherCoursesTest.php → app/Models/Course.php
- `TeacherCoursesTest` --references--> `Teacher`  [EXTRACTED]
  tests/Feature/TeacherCoursesTest.php → app/Models/Teacher.php
- `GradebookTest` --references--> `Assignment`  [EXTRACTED]
  tests/Feature/GradebookTest.php → app/Models/Assignment.php
- `LectureProgressTest` --references--> `Course`  [EXTRACTED]
  tests/Feature/LectureProgressTest.php → app/Models/Course.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Features** — readme_routing_engine, readme_dependency_injection_container, readme_session_storage, readme_cache_storage, readme_eloquent_orm, readme_schema_migrations, readme_queues, readme_event_broadcasting [EXTRACTED 1.00]

## Communities (144 total, 62 thin omitted)

### Community 0 - "Filament\Tables\Columns\TextColumn"
Cohesion: 0.10
Nodes (8): ResetTwoFactorAction, AdminsTable, ContactsTable, CoursesTable, LecturesTable, StudentsTable, TeachersTable, LecturesTable

### Community 1 - "chat.jsx"
Cohesion: 0.44
Nodes (8): ChatThread(), retry(), send(), submit(), formatTime(), MessagesPage(), useVisiblePolling(), Avatar()

### Community 2 - "AdminRole"
Cohesion: 0.18
Nodes (5): AdminRole, Staff, SuperAdmin, {closure#1}(), RolesAndTwoFactorTest

### Community 3 - "Payment"
Cohesion: 0.14
Nodes (13): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 4 - "Illuminate\Contracts\Auth\Authenticatable"
Cohesion: 0.12
Nodes (4): PaymentPolicy, QuizAttemptPolicy, StudentPolicy, TeacherPolicy

### Community 5 - "PaymentService.php"
Cohesion: 0.11
Nodes (10): AlreadyEnrolledException, CourseNotEnrollableException, Enrollment, EnrollmentServiceInterface, EnrollmentService, {closure#1}(), {closure#2}(), {closure#3}() (+2 more)

### Community 6 - "Gradebook.php"
Cohesion: 0.10
Nodes (6): {closure#1}(), {closure#18}(), {closure#2}(), {closure#4}(), {closure#6}(), Gradebook

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.18
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+3 more)

### Community 8 - "StudentQuizController.php"
Cohesion: 0.31
Nodes (3): {closure#3}(), {closure#4}(), QuizQuestion

### Community 9 - "package.json"
Cohesion: 0.07
Nodes (37): dependencies, @fontsource/ibm-plex-sans-arabic@^5.3.0, @fontsource/plus-jakarta-sans@^5.3.0, gsap@^3.15.1, lenis@^1.3.27, react@^19.3.1, react-dom@^19.3.1, react-router-dom@^7.18.5 (+29 more)

### Community 10 - "Filament\Tables\Table"
Cohesion: 0.09
Nodes (12): AnnouncementForm, CourseMaterialForm, AnnouncementResource, ContactForm, CourseMaterialResource, CourseResource, CourseForm, PaymentInfolist (+4 more)

### Community 11 - "QuizAttempt"
Cohesion: 0.13
Nodes (7): {closure#3}(), StudentQuizController, QuizAttempt, {closure#1}(), {closure#2}(), {closure#3}(), QuizService

### Community 12 - "AuditFixesTest.php"
Cohesion: 0.10
Nodes (10): CourseStatus, Active, Expired, Soon, ListPayments, TeacherOverview, StudentResetPassword, {closure#1}() (+2 more)

### Community 13 - "Filament List Pages"
Cohesion: 0.07
Nodes (15): ListAdmins, ListAnnouncements, ListContacts, ListCourseMaterials, ListCourses, ListLectures, ListPaymentMethods, ListQuizzes (+7 more)

### Community 14 - "Filament Edit Pages"
Cohesion: 0.08
Nodes (13): EditAdmin, EditAnnouncement, EditContact, EditCourseMaterial, EditCourse, EditLecture, EditPaymentMethod, EditQuiz (+5 more)

### Community 16 - "Illuminate\Http\Request"
Cohesion: 0.14
Nodes (17): AppServiceProvider, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+9 more)

### Community 17 - "t"
Cohesion: 0.12
Nodes (36): ensureCsrf(), errorText(), isNetworkError(), AssignmentItem(), AssignmentStatus(), CourseAssignments(), replace(), formatSize() (+28 more)

### Community 18 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.11
Nodes (6): {closure#1}(), StudentPasswordController, StoreContactRequest, StudentForgotPasswordRequest, StudentLoginRequest, StudentResetPasswordRequest

### Community 19 - "Laravel README Concepts"
Cohesion: 0.14
Nodes (15): robots.txt Allow-All Crawler Policy, Cache Storage, Code of Conduct, Dependency Injection Container, Eloquent ORM, Real-time Event Broadcasting, Laracasts, Laravel Framework (+7 more)

### Community 20 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.05
Nodes (19): {closure#2}(), QuizForm, CreateAdmin, CreateAnnouncement, CreateCourseMaterial, CreateCourse, CreateLecture, CreatePaymentMethod (+11 more)

### Community 21 - "StudentAuthController.php"
Cohesion: 0.14
Nodes (5): StudentAuthController, StudentProfileUpdateRequest, StudentRegisterRequest, StudentResource, StudentAccountServiceInterface

### Community 22 - "AdminResource"
Cohesion: 0.11
Nodes (5): AdminResource, AdminForm, LectureForm, PaymentMethodResource, StudentForm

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
Cohesion: 0.09
Nodes (11): {closure#1}(), {closure#2}(), {closure#7}(), {closure#8}(), {closure#2}(), Admin, {closure#1}(), {closure#2}() (+3 more)

### Community 29 - "VideoUpload"
Cohesion: 0.19
Nodes (5): {closure#1}(), {closure#1}(), VideoUpload, OffsetMismatch, VideoUploadService

### Community 30 - "Composer Config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 33 - "ChatService"
Cohesion: 0.10
Nodes (9): {closure#1}(), {closure#2}(), {closure#1}(), {closure#3}(), StudentChatController, ChatMessage, Conversation, ChatService (+1 more)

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
Cohesion: 0.13
Nodes (4): AdminPanelProvider, {closure#2}(), {closure#1}(), TeacherPanelProvider

### Community 51 - "QuizForm.php"
Cohesion: 0.12
Nodes (9): {closure#3}(), {closure#4}(), {closure#7}(), {closure#8}(), {closure#1}(), {closure#3}(), {closure#4}(), SecurityHeaders (+1 more)

### Community 52 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.07
Nodes (26): {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}() (+18 more)

### Community 54 - "SchoolException"
Cohesion: 0.17
Nodes (3): SchoolException, LecturePlaybackController, VdoCipher

### Community 56 - "AssignmentSubmission"
Cohesion: 0.12
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}() (+7 more)

### Community 57 - "course-page.jsx"
Cohesion: 0.13
Nodes (40): AnnouncementsPage(), CourseCertificate(), CourseNews(), CoursePage(), formatSize(), LecturePlayer(), LectureTimeline(), onReport() (+32 more)

### Community 58 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.15
Nodes (3): CourseFactory, StudentFactory, UserFactory

### Community 59 - "TestCase"
Cohesion: 0.08
Nodes (5): ArabicApiTest, LectureProgressTest, PanelAccessTest, StudentApiTest, TestCase

### Community 60 - "CourseMaterial"
Cohesion: 0.09
Nodes (8): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}(), CourseMaterial, CourseMaterialTest

### Community 61 - "App\Http\Controllers\Api\CatalogController"
Cohesion: 0.10
Nodes (5): CatalogController, CourseResource, LectureResource, PaymentResource, TeacherResource

### Community 63 - "Student"
Cohesion: 0.12
Nodes (11): {closure#10}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#7}(), {closure#8}() (+3 more)

### Community 64 - "Course"
Cohesion: 0.09
Nodes (5): {closure#1}(), {closure#2}(), Course, CoursePolicy, {closure#4}()

### Community 70 - "ListPayments.php"
Cohesion: 0.13
Nodes (6): {closure#1}(), PhotoUpload, {closure#2}(), {closure#4}(), LectureForm, StudentForm

### Community 71 - "Quiz"
Cohesion: 0.23
Nodes (4): {closure#3}(), {closure#2}(), {closure#1}(), Quiz

### Community 72 - "offline.js"
Cohesion: 0.12
Nodes (31): http, RETRY_DELAYS_MS, AuthContext, AuthProvider(), useAuth(), setLang(), scrollToTop(), clearSavedData() (+23 more)

### Community 73 - "bootstrap/app.php"
Cohesion: 0.23
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 74 - "App.jsx"
Cohesion: 0.14
Nodes (32): react-router-dom, AnnouncementsPage, App(), CoursePage, EnrollPage, GradesPage, MessagesPage, page() (+24 more)

### Community 76 - "Illuminate\Http\JsonResponse"
Cohesion: 0.10
Nodes (10): LearningProgressController, {closure#1}(), StudentAnnouncementController, StudentGradesController, {closure#2}(), StudentMaterialController, {closure#1}(), StudentPaymentController (+2 more)

### Community 78 - "VideoUploadStatus"
Cohesion: 0.15
Nodes (7): VideoUploadStatus, Done, Failed, Received, Receiving, Sending, VdoCipherUpload

### Community 83 - "AnnouncementTest.php"
Cohesion: 0.13
Nodes (5): AssignmentGraded, CertificateIssued, QueuedEmail, PaymentReviewed, StudentVerifyEmail

### Community 85 - "Lecture"
Cohesion: 0.13
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), Lecture, LecturePolicy, LectureServiceInterface, LectureService

### Community 86 - "2026_11_16_100000_add_watch_tracking_to_lecture_progress.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 88 - "LectureVideoType"
Cohesion: 0.20
Nodes (9): {closure#1}(), LectureVideoType, Url, VdoCipher, {closure#1}(), {closure#2}(), {closure#5}(), {closure#6}() (+1 more)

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

### Community 100 - "Filament/Resources/Quizzes/QuizResource.php"
Cohesion: 0.14
Nodes (4): CreateQuiz, QuizResource, QuizzesTable, QuizResource

### Community 104 - "GradebookTest.php"
Cohesion: 0.15
Nodes (4): {closure#2}(), {closure#3}(), {closure#4}(), GradebookService

### Community 106 - "VideoUploadService.php"
Cohesion: 0.22
Nodes (3): DeleteVdoCipherVideo, ForwardVideoToVdoCipher, {closure#1}()

### Community 109 - "PaymentMethod"
Cohesion: 0.18
Nodes (3): {closure#1}(), PaymentMethod, PaymentMethodPolicy

### Community 111 - "Assignment"
Cohesion: 0.14
Nodes (10): {closure#4}(), {closure#2}(), StudentAssignmentController, Assignment, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}() (+2 more)

### Community 112 - "Announcement"
Cohesion: 0.14
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), EditAssignment, {closure#1}(), SendAnnouncementEmails, Announcement, NewAnnouncement

### Community 114 - "VideoUploadTest.php"
Cohesion: 0.23
Nodes (5): ListQuizzes, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}()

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
Cohesion: 0.14
Nodes (5): Gender, Female, Male, {closure#1}(), {closure#1}()

### Community 123 - "watch.js"
Cohesion: 0.16
Nodes (14): isRtl, lang, locale, AR, attachVdoCipher(), attachVimeo(), attachYouTube(), loadScript() (+6 more)

### Community 124 - "QuizAttemptsRelationManager.php"
Cohesion: 0.20
Nodes (3): {closure#2}(), QuizAttemptsRelationManager, SubmissionsRelationManager

### Community 126 - "Updating the live server"
Cohesion: 0.40
Nodes (4): Offline support (service worker), On your own computer (development), PHP must have OPcache on, Updating the live server

### Community 130 - "ContactServiceInterface"
Cohesion: 0.14
Nodes (6): {closure#1}(), {closure#2}(), Contact, ContactPolicy, ContactService, ContactServiceInterface

### Community 131 - "PaymentStatus"
Cohesion: 0.20
Nodes (5): PaymentStatus, Approved, Pending, Rejected, {closure#1}()

### Community 135 - "AnnouncementService"
Cohesion: 0.23
Nodes (3): AnnouncementService, AssignmentService, CourseMaterialService

### Community 136 - "Teacher"
Cohesion: 0.17
Nodes (5): {closure#1}(), Teacher, {closure#1}(), {closure#2}(), {closure#3}()

### Community 141 - "sw.js"
Cohesion: 0.26
Nodes (11): apiAnswer(), fetchWithin(), KEEP, lateAnswers, page(), pathOf(), SAVED_API, savedFirst() (+3 more)

### Community 145 - "Illuminate\Support\Str"
Cohesion: 0.12
Nodes (3): CreateSuperAdmin, {closure#1}(), UniqueAccountEmail

## Knowledge Gaps
- **28 isolated node(s):** `Active`, `Expired`, `Soon`, `Approved`, `Pending` (+23 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 585 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **62 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Student` connect `Student` to `Illuminate\Contracts\Auth\Authenticatable`, `PaymentService.php`, `Teacher`, `Filament\Tables\Table`, `QuizAttempt`, `AuditFixesTest.php`, `Illuminate\Support\Str`, `Illuminate\Foundation\Http\FormRequest`, `.courses`, `StudentAuthController.php`, `Admin`, `AuditFixesTest`, `PaymentTest`, `Messages.php`, `ChatService`, `WatchProgressTest`, `Illuminate\Database\Eloquent\Builder`, `SchoolException`, `Illuminate\Database\Eloquent\Factories\Factory`, `TestCase`, `CourseMaterial`, `Course`, `GradebookTest`, `QuizTest`, `ListPayments.php`, `Quiz`, `Illuminate\Http\JsonResponse`, `ChatTest`, `AssignmentTest`, `GradebookTest.php`, `TeacherCoursesTest`, `Assignment`, `Announcement`, `.issue`, `VideoUploadTest.php`, `LectureProgress`, `TeacherOverview.php`, `Filament/Resources/Students/Schemas/StudentForm.php`, `LowercasesEmail.php`?**
  _High betweenness centrality (0.120) - this node is a cross-community bridge._
- **What connects `Active`, `Expired`, `Soon` to the rest of the system?**
  _28 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Filament\Tables\Columns\TextColumn` be split into smaller, more focused modules?**
  _Cohesion score 0.10241545893719807 - nodes in this community are weakly interconnected._
- **Why does `Teacher` connect `Teacher` to `Filament\Tables\Columns\TextColumn`, `AdminRole`, `Illuminate\Contracts\Auth\Authenticatable`, `PaymentService.php`, `QuizPolicy`, `Filament\Tables\Table`, `AuditFixesTest.php`, `AssignmentSubmissionPolicy`, `Contact`, `Illuminate\Support\Str`, `Filament\Resources\Pages\CreateRecord`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Admin`, `Messages.php`, `ChatService`, `WatchProgressTest`, `Illuminate\Database\Eloquent\Builder`, `LectureResource`, `AssignmentSubmission`, `TestCase`, `CourseMaterial`, `App\Http\Controllers\Api\CatalogController`, `Student`, `GradebookTest`, `VideoUploadTest`, `ChatTest`, `AnnouncementTest.php`, `AssignmentTest`, `Lecture`, `AnnouncementPolicy`, `CourseMaterialPolicy`, `GradebookTest.php`, `TeacherCoursesTest`, `Assignment`, `Announcement`, `.issue`, `VideoUploadTest.php`, `TeacherOverview.php`, `LowercasesEmail.php`, `AssignmentPolicy`?**
  _High betweenness centrality (0.104) - this node is a cross-community bridge._
- **Should `Payment` be split into smaller, more focused modules?**
  _Cohesion score 0.1422924901185771 - nodes in this community are weakly interconnected._
- **Why does `Course` connect `Course` to `PaymentService.php`, `Gradebook.php`, `Teacher`, `Filament\Tables\Table`, `QuizAttempt`, `AuditFixesTest.php`, `Contact`, `StudentAuthController.php`, `Admin`, `PaymentTest`, `ChatService`, `WatchProgressTest`, `TeacherPanelProvider.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `TestCase`, `CourseMaterial`, `App\Http\Controllers\Api\CatalogController`, `GradebookTest`, `QuizTest`, `ListPayments.php`, `Illuminate\Http\JsonResponse`, `ChatTest`, `AssignmentTest`, `Lecture`, `GradebookTest.php`, `TeacherCoursesTest`, `Assignment`, `Announcement`, `.issue`, `VideoUploadTest.php`, `TeacherOverview.php`?**
  _High betweenness centrality (0.089) - this node is a cross-community bridge._
- **Should `Illuminate\Contracts\Auth\Authenticatable` be split into smaller, more focused modules?**
  _Cohesion score 0.11612903225806452 - nodes in this community are weakly interconnected._