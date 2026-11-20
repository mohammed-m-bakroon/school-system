import { BrowserRouter, Route, Routes } from 'react-router-dom';
import { AuthProvider } from './auth';
import { RequireAuth } from './RequireAuth';
import { Shell } from './Shell';
import {
    AboutPage,
    ContactPage,
    CoursePage,
    CoursesPage,
    ForgotPasswordPage,
    HomePage,
    LoginPage,
    MyCoursesPage,
    NotFoundPage,
    ProfilePage,
    RegisterPage,
    ResetPasswordPage,
    TeacherPage,
    TeachersPage,
} from './pages';
import { QuizPage } from './quiz';
import { EnrollPage } from './enroll';
import { AnnouncementsPage } from './announcements';
import { MessagesPage } from './chat';
import { GradesPage } from './grades';

export default function App() {
    return (
        <AuthProvider>
            <BrowserRouter>
                <Routes>
                    <Route element={<Shell />}>
                        <Route index element={<HomePage />} />
                        <Route path="about" element={<AboutPage />} />
                        <Route path="courses" element={<CoursesPage />} />
                        <Route path="courses/:id" element={<CoursePage />} />
                        <Route path="courses/:id/enroll" element={<RequireAuth><EnrollPage /></RequireAuth>} />
                        <Route path="courses/:id/quizzes/:quizId" element={<RequireAuth><QuizPage /></RequireAuth>} />
                        <Route path="teachers" element={<TeachersPage />} />
                        <Route path="teachers/:id" element={<TeacherPage />} />
                        <Route path="contact" element={<ContactPage />} />
                        <Route path="login" element={<LoginPage />} />
                        <Route path="register" element={<RegisterPage />} />
                        <Route path="forgot-password" element={<ForgotPasswordPage />} />
                        <Route path="reset-password" element={<ResetPasswordPage />} />
                        <Route path="my-courses" element={<RequireAuth><MyCoursesPage /></RequireAuth>} />
                        <Route path="grades" element={<RequireAuth><GradesPage /></RequireAuth>} />
                        <Route path="announcements" element={<RequireAuth><AnnouncementsPage /></RequireAuth>} />
                        <Route path="messages" element={<RequireAuth><MessagesPage /></RequireAuth>} />
                        <Route path="messages/:teacherId" element={<RequireAuth><MessagesPage /></RequireAuth>} />
                        <Route path="profile" element={<RequireAuth><ProfilePage /></RequireAuth>} />
                        <Route path="*" element={<NotFoundPage />} />
                    </Route>
                </Routes>
            </BrowserRouter>
        </AuthProvider>
    );
}
