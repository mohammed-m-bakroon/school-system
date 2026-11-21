import { Suspense, lazy } from 'react';
import { BrowserRouter, Route, Routes } from 'react-router-dom';
import { AuthProvider } from './auth';
import { RequireAuth } from './RequireAuth';
import { Shell } from './Shell';
import { Loader } from './ui';
import {
    AboutPage,
    ContactPage,
    CoursesPage,
    ForgotPasswordPage,
    HomePage,
    LoginPage,
    MyCoursesPage,
    NotFoundPage,
    RegisterPage,
    ResetPasswordPage,
    TeacherPage,
    TeachersPage,
} from './pages';

/*
 * The light pages above come with the first download. The heavier ones
 * below (video player, quiz, chat, payments, photo cropper) are fetched
 * only when a student opens them, so the site shows faster on a slow
 * connection.
 */
const named = (load, name) => lazy(() => load().then((module) => ({ default: module[name] })));

const CoursePage = named(() => import('./course-page'), 'CoursePage');
const ProfilePage = named(() => import('./profile-page'), 'ProfilePage');
const QuizPage = named(() => import('./quiz'), 'QuizPage');
const EnrollPage = named(() => import('./enroll'), 'EnrollPage');
const AnnouncementsPage = named(() => import('./announcements'), 'AnnouncementsPage');
const MessagesPage = named(() => import('./chat'), 'MessagesPage');
const GradesPage = named(() => import('./grades'), 'GradesPage');

const page = (element) => <Suspense fallback={<Loader />}>{element}</Suspense>;
const privatePage = (element) => page(<RequireAuth>{element}</RequireAuth>);

export default function App() {
    return (
        <AuthProvider>
            <BrowserRouter>
                <Routes>
                    <Route element={<Shell />}>
                        <Route index element={<HomePage />} />
                        <Route path="about" element={<AboutPage />} />
                        <Route path="courses" element={<CoursesPage />} />
                        <Route path="courses/:id" element={page(<CoursePage />)} />
                        <Route path="courses/:id/enroll" element={privatePage(<EnrollPage />)} />
                        <Route path="courses/:id/quizzes/:quizId" element={privatePage(<QuizPage />)} />
                        <Route path="teachers" element={<TeachersPage />} />
                        <Route path="teachers/:id" element={<TeacherPage />} />
                        <Route path="contact" element={<ContactPage />} />
                        <Route path="login" element={<LoginPage />} />
                        <Route path="register" element={<RegisterPage />} />
                        <Route path="forgot-password" element={<ForgotPasswordPage />} />
                        <Route path="reset-password" element={<ResetPasswordPage />} />
                        <Route path="my-courses" element={<RequireAuth><MyCoursesPage /></RequireAuth>} />
                        <Route path="grades" element={privatePage(<GradesPage />)} />
                        <Route path="announcements" element={privatePage(<AnnouncementsPage />)} />
                        <Route path="messages" element={privatePage(<MessagesPage />)} />
                        <Route path="messages/:teacherId" element={privatePage(<MessagesPage />)} />
                        <Route path="profile" element={privatePage(<ProfilePage />)} />
                        <Route path="*" element={<NotFoundPage />} />
                    </Route>
                </Routes>
            </BrowserRouter>
        </AuthProvider>
    );
}
