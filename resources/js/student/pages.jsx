import { useEffect, useState } from 'react';
import { Link, useNavigate, useParams, useSearchParams } from 'react-router-dom';
import { errorText, ensureCsrf, http } from './api';
import { useAuth } from './auth';
import { Status } from './Shell';

function useResource(url) {
    const [state, setState] = useState({ loading: true, data: null, error: '' });

    useEffect(() => {
        let active = true;
        setState({ loading: true, data: null, error: '' });
        http.get(url)
            .then((response) => {
                if (active) {
                    setState({ loading: false, data: response.data.data, error: '' });
                }
            })
            .catch((error) => {
                if (active) {
                    setState({ loading: false, data: null, error: errorText(error) });
                }
            });

        return () => {
            active = false;
        };
    }, [url]);

    return state;
}

export function HomePage() {
    const { data, loading } = useResource('/api/courses');
    const courses = data ?? [];

    return (
        <>
            <section className="hero">
                <p className="eyebrow">Current term</p>
                <h1>A quiet place to study, with a clear record of every course.</h1>
                <p>Browse the catalog, enroll in active courses, and open lectures from your own account.</p>
                <Link className="button" to="/courses">View courses</Link>
            </section>
            <section>
                <h2>Courses</h2>
                {loading ? <p className="muted">Loading courses…</p> : <CourseGrid courses={courses.slice(0, 3)} />}
            </section>
        </>
    );
}

export function AboutPage() {
    return (
        <article className="panel prose">
            <p className="eyebrow">About</p>
            <h1>How the school is organized</h1>
            <p>Administrators manage courses, teachers, and students. Each teacher works inside one course. Students enroll themselves only when a course is active, then they can read that course’s lectures.</p>
            <p>Staff sign in through separate dashboards. Student pages stay on this site, and the server checks every private request again.</p>
        </article>
    );
}

export function CoursesPage() {
    const { data, loading, error } = useResource('/api/courses');

    return (
        <section>
            <h1>Courses</h1>
            {error && <p className="error">{error}</p>}
            {loading ? <p className="muted">Loading courses…</p> : <CourseGrid courses={data ?? []} />}
        </section>
    );
}

export function CoursePage() {
    const { id } = useParams();
    const { data, loading, error } = useResource(`/api/courses/${id}`);
    const { student } = useAuth();
    const [lectures, setLectures] = useState(null);
    const [message, setMessage] = useState('');
    const [enrolled, setEnrolled] = useState(false);

    useEffect(() => {
        if (!student) {
            setLectures(null);
            setEnrolled(false);
            return;
        }

        http.get(`/api/student/courses/${id}/lectures`)
            .then((response) => {
                setLectures(response.data.data);
                setEnrolled(true);
            })
            .catch(() => {
                setLectures(null);
                setEnrolled(false);
            });
    }, [id, student]);

    async function enroll() {
        setMessage('');
        try {
            await ensureCsrf();
            await http.post(`/api/student/courses/${id}/enroll`);
            const response = await http.get(`/api/student/courses/${id}/lectures`);
            setLectures(response.data.data);
            setEnrolled(true);
            setMessage('You are enrolled.');
        } catch (error) {
            setMessage(errorText(error, 'Enrollment failed.'));
        }
    }

    if (loading) {
        return <p className="muted">Loading course…</p>;
    }

    if (error || !data) {
        return <p className="error">{error || 'Course not found.'}</p>;
    }

    return (
        <article className="panel">
            <p className="eyebrow">Course</p>
            <h1>{data.title}</h1>
            <p>{data.summary}</p>
            <p className="meta">
                <Status value={data.status} />
                <span>{data.price} </span>
                <span>{data.lectures_count} lectures</span>
            </p>
            {student && data.status === 'active' && !enrolled && (
                <button className="button" type="button" onClick={enroll}>Enroll</button>
            )}
            {!student && <Link to="/login">Sign in to enroll</Link>}
            {message && <p className="notice">{message}</p>}
            {enrolled && (
                <section>
                    <h2>Lectures</h2>
                    <ul className="list">
                        {(lectures ?? []).map((lecture) => (
                            <li key={lecture.id}>
                                <strong>{lecture.title}</strong>
                                <span>{lecture.summary}</span>
                                {lecture.starts_at && <time>{new Date(lecture.starts_at).toLocaleString()}</time>}
                            </li>
                        ))}
                    </ul>
                </section>
            )}
        </article>
    );
}

export function TeachersPage() {
    const { data, loading, error } = useResource('/api/teachers');

    return (
        <section>
            <h1>Teachers</h1>
            {error && <p className="error">{error}</p>}
            {loading ? <p className="muted">Loading teachers…</p> : (
                <div className="grid">
                    {(data ?? []).map((teacher) => (
                        <Link className="card" key={teacher.id} to={`/teachers/${teacher.id}`}>
                            <h2>{teacher.name}</h2>
                            <p>{teacher.course?.title || 'Course not assigned'}</p>
                        </Link>
                    ))}
                </div>
            )}
        </section>
    );
}

export function TeacherPage() {
    const { id } = useParams();
    const { data, loading, error } = useResource(`/api/teachers/${id}`);

    if (loading) {
        return <p className="muted">Loading teacher…</p>;
    }

    if (error || !data) {
        return <p className="error">{error || 'Teacher not found.'}</p>;
    }

    return (
        <article className="panel">
            <p className="eyebrow">Teacher</p>
            <h1>{data.name}</h1>
            <p>{data.bio}</p>
            {data.course && <p>Course: <Link to={`/courses/${data.course.id}`}>{data.course.title}</Link></p>}
        </article>
    );
}

export function ContactPage() {
    const { data } = useResource('/api/courses');
    const [message, setMessage] = useState('');
    const [form, setForm] = useState({ name: '', email: '', course_id: '', message: '' });

    function update(event) {
        setForm((current) => ({ ...current, [event.target.name]: event.target.value }));
    }

    async function submit(event) {
        event.preventDefault();
        setMessage('');
        try {
            await ensureCsrf();
            await http.post('/api/contact', {
                ...form,
                course_id: form.course_id || null,
            });
            setMessage('Message received. An administrator can read it from the admin dashboard.');
            setForm({ name: '', email: '', course_id: '', message: '' });
        } catch (error) {
            setMessage(errorText(error));
        }
    }

    return (
        <section className="panel">
            <h1>Contact</h1>
            <form className="form" onSubmit={submit}>
                <label>Name<input name="name" value={form.name} onChange={update} required /></label>
                <label>Email<input name="email" type="email" value={form.email} onChange={update} required /></label>
                <label>Course
                    <select name="course_id" value={form.course_id} onChange={update}>
                        <option value="">General question</option>
                        {(data ?? []).map((course) => <option key={course.id} value={course.id}>{course.title}</option>)}
                    </select>
                </label>
                <label>Message<textarea name="message" minLength={10} value={form.message} onChange={update} required /></label>
                <button className="button" type="submit">Send</button>
            </form>
            {message && <p className="notice">{message}</p>}
        </section>
    );
}

export function LoginPage() {
    const { login } = useAuth();
    const navigate = useNavigate();
    const [error, setError] = useState('');

    async function submit(event) {
        event.preventDefault();
        const form = new FormData(event.currentTarget);
        setError('');
        try {
            await login(form.get('email'), form.get('password'));
            navigate('/my-courses');
        } catch (requestError) {
            setError(errorText(requestError, 'Sign in failed.'));
        }
    }

    return (
        <section className="panel narrow">
            <h1>Student sign in</h1>
            <form className="form" onSubmit={submit}>
                <label>Email<input name="email" type="email" required /></label>
                <label>Password<input name="password" type="password" required /></label>
                <button className="button" type="submit">Sign in</button>
            </form>
            {error && <p className="error">{error}</p>}
            <p><Link to="/forgot-password">Forgot your password?</Link></p>
            <p>New here? <Link to="/register">Create an account</Link></p>
        </section>
    );
}

export function ForgotPasswordPage() {
    const [message, setMessage] = useState('');
    const [error, setError] = useState('');
    const [sending, setSending] = useState(false);

    async function submit(event) {
        event.preventDefault();
        const form = new FormData(event.currentTarget);
        setMessage('');
        setError('');
        setSending(true);
        try {
            await ensureCsrf();
            const response = await http.post('/api/student/forgot-password', { email: form.get('email') });
            setMessage(response.data.message);
        } catch (requestError) {
            setError(errorText(requestError, 'Could not send the reset link.'));
        } finally {
            setSending(false);
        }
    }

    return (
        <section className="panel narrow">
            <h1>Reset your password</h1>
            <p className="muted">Enter your account email and we will send you a reset link.</p>
            <form className="form" onSubmit={submit}>
                <label>Email<input name="email" type="email" required /></label>
                <button className="button" type="submit" disabled={sending}>Send reset link</button>
            </form>
            {message && <p className="notice">{message}</p>}
            {error && <p className="error">{error}</p>}
            <p><Link to="/login">Back to sign in</Link></p>
        </section>
    );
}

export function ResetPasswordPage() {
    const [params] = useSearchParams();
    const [message, setMessage] = useState('');
    const [error, setError] = useState('');
    const token = params.get('token') || '';
    const email = params.get('email') || '';

    async function submit(event) {
        event.preventDefault();
        const form = new FormData(event.currentTarget);
        setMessage('');
        setError('');
        try {
            await ensureCsrf();
            const response = await http.post('/api/student/reset-password', {
                token,
                email: form.get('email'),
                password: form.get('password'),
                password_confirmation: form.get('password_confirmation'),
            });
            setMessage(response.data.message);
        } catch (requestError) {
            setError(errorText(requestError, 'Could not reset the password.'));
        }
    }

    if (!token) {
        return (
            <section className="panel narrow">
                <h1>Reset your password</h1>
                <p className="error">This reset link is incomplete. Please request a new one.</p>
                <p><Link to="/forgot-password">Request a new link</Link></p>
            </section>
        );
    }

    return (
        <section className="panel narrow">
            <h1>Choose a new password</h1>
            {message ? (
                <>
                    <p className="notice">{message}</p>
                    <p><Link to="/login">Sign in</Link></p>
                </>
            ) : (
                <form className="form" onSubmit={submit}>
                    <label>Email<input name="email" type="email" defaultValue={email} required /></label>
                    <label>New password<input name="password" type="password" autoComplete="new-password" required /></label>
                    <label>Confirm new password<input name="password_confirmation" type="password" autoComplete="new-password" required /></label>
                    <button className="button" type="submit">Reset password</button>
                </form>
            )}
            {error && <p className="error">{error}</p>}
        </section>
    );
}

export function RegisterPage() {
    const { register } = useAuth();
    const navigate = useNavigate();
    const [error, setError] = useState('');

    async function submit(event) {
        event.preventDefault();
        const form = new FormData(event.currentTarget);
        setError('');
        try {
            await register({
                name: form.get('name'),
                email: form.get('email'),
                password: form.get('password'),
                password_confirmation: form.get('password_confirmation'),
            });
            navigate('/my-courses');
        } catch (requestError) {
            setError(errorText(requestError, 'Registration failed.'));
        }
    }

    return (
        <section className="panel narrow">
            <h1>Create a student account</h1>
            <form className="form" onSubmit={submit}>
                <label>Name<input name="name" required /></label>
                <label>Email<input name="email" type="email" required /></label>
                <label>Password<input name="password" type="password" required /></label>
                <label>Confirm password<input name="password_confirmation" type="password" required /></label>
                <button className="button" type="submit">Register</button>
            </form>
            {error && <p className="error">{error}</p>}
        </section>
    );
}

export function MyCoursesPage() {
    const { data, loading, error } = useResource('/api/student/courses');

    return (
        <section>
            <h1>My courses</h1>
            {error && <p className="error">{error}</p>}
            {loading ? <p className="muted">Loading your courses…</p> : <CourseGrid courses={data ?? []} />}
            {!loading && (data ?? []).length === 0 && <p className="muted">You are not enrolled in a course yet.</p>}
        </section>
    );
}

export function ProfilePage() {
    const { student, setStudent } = useAuth();
    const [message, setMessage] = useState('');

    async function submit(event) {
        event.preventDefault();
        const form = new FormData(event.currentTarget);
        if (!form.get('password')) {
            form.delete('password');
            form.delete('password_confirmation');
        }
        setMessage('');
        try {
            await ensureCsrf();
            const response = await http.post('/api/student/me', form);
            setStudent(response.data.data);
            setMessage('Profile saved.');
            event.currentTarget.password.value = '';
            event.currentTarget.password_confirmation.value = '';
        } catch (error) {
            setMessage(errorText(error));
        }
    }

    if (!student) {
        return null;
    }

    return (
        <section className="panel narrow">
            <h1>Profile</h1>
            <form className="form" onSubmit={submit}>
                <label>Name<input name="name" defaultValue={student.name} required /></label>
                <label>Email<input name="email" type="email" defaultValue={student.email} required /></label>
                <label>Phone<input name="phone" defaultValue={student.phone || ''} /></label>
                <label>Address<input name="address" defaultValue={student.address || ''} /></label>
                <label>Age<input name="age" type="number" min="5" max="100" defaultValue={student.age || ''} /></label>
                <label>Photo<input name="photo" type="file" accept="image/png,image/jpeg,image/webp" /></label>
                <label>New password<input name="password" type="password" /></label>
                <label>Confirm password<input name="password_confirmation" type="password" /></label>
                <button className="button" type="submit">Save</button>
            </form>
            {message && <p className="notice">{message}</p>}
        </section>
    );
}

function CourseGrid({ courses }) {
    if (courses.length === 0) {
        return <p className="muted">No courses yet.</p>;
    }

    return (
        <div className="grid">
            {courses.map((course) => (
                <Link className="card" key={course.id} to={`/courses/${course.id}`}>
                    <Status value={course.status} />
                    <h2>{course.title}</h2>
                    <p>{course.summary}</p>
                    <span className="meta">{course.lectures_count ?? 0} lectures</span>
                </Link>
            ))}
        </div>
    );
}
