import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { t } from './i18n';
import { errorText, http } from './api';
import { Alert, EmptyState, Loader, PageHeader, formatDateTime } from './ui';

const STATUS = {
    graded: () => t("Graded"),
    sent: () => t("Sent, waiting for a grade"),
    missed: () => t("Missed"),
    to_do: () => t("To do"),
};

/** The student's results in every course: lectures, quizzes, assignments. */
export function GradesPage() {
    const [state, setState] = useState({ loading: true, courses: [], error: '' });

    useEffect(() => {
        let active = true;
        http.get('/api/student/grades')
            .then((response) => active && setState({ loading: false, courses: response.data.data, error: '' }))
            .catch((error) => active && setState({ loading: false, courses: [], error: errorText(error) }));
        return () => {
            active = false;
        };
    }, []);

    return (
        <>
            <PageHeader eyebrow={t("Student portal")} title={t("My grades")} crumbs={[['/my-courses', t("My courses")], [null, t("My grades")]]} />
            <section className="section">
                <div className="container grades">
                    <Alert type="error">{state.error}</Alert>
                    {state.loading && <Loader label={t("Loading your grades…")} />}
                    {!state.loading && !state.error && state.courses.length === 0 && (
                        <EmptyState title={t("You are not enrolled in a course yet")}>
                            <Link className="btn btn-primary" to="/courses">{t("Browse courses")}</Link>
                        </EmptyState>
                    )}
                    {state.courses.map((entry) => <CourseGrades key={entry.course.id} entry={entry} />)}
                </div>
            </section>
        </>
    );
}

function CourseGrades({ entry }) {
    const { course, summary, quizzes, assignments } = entry;

    return (
        <article className="panel grades-course">
            <div className="section-head section-head-tight">
                <h2><Link to={`/courses/${course.id}`}>{course.title}</Link></h2>
                {summary.certificate_at && <span className="assignment-badge is-graded">{t("Certificate received")}</span>}
            </div>

            <dl className="grades-stats">
                <div>
                    <dt>{t("Lectures")}</dt>
                    <dd>{summary.lectures_completed} / {summary.lectures_total}</dd>
                    {summary.lectures_total > 0 && <div className="progress-track"><div className="progress-fill" style={{ width: `${summary.progress_percent}%` }} /></div>}
                </div>
                <div>
                    <dt>{t("Quiz average")}</dt>
                    <dd>{summary.quiz_average === null ? '—' : `${summary.quiz_average}%`}</dd>
                    <span className="muted small">{t("{taken} of {total} taken", { taken: summary.quizzes_taken, total: summary.quizzes_total })}</span>
                </div>
                <div>
                    <dt>{t("Assignment average")}</dt>
                    <dd>{summary.assignment_average === null ? '—' : `${summary.assignment_average}%`}</dd>
                    <span className="muted small">{t("{graded} of {total} graded", { graded: summary.assignments_graded, total: summary.assignments_total })}</span>
                </div>
            </dl>

            {quizzes.length > 0 && (
                <div className="grades-block">
                    <h3>{t("Quizzes")}</h3>
                    <table className="grades-table">
                        <tbody>
                            {quizzes.map((quiz) => (
                                <tr key={quiz.id}>
                                    <th scope="row">{quiz.title}</th>
                                    <td className={quiz.best_percent === null ? 'muted' : quiz.passed ? 'is-pass' : 'is-fail'}>
                                        {quiz.best_percent === null
                                            ? t("Not taken")
                                            : `${quiz.best_percent}% ${quiz.passed ? t("— passed") : t("— not passed yet")}`}
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}

            {assignments.length > 0 && (
                <div className="grades-block">
                    <h3>{t("Assignments")}</h3>
                    <table className="grades-table">
                        <tbody>
                            {assignments.map((item) => (
                                <tr key={item.id}>
                                    <th scope="row">
                                        {item.title}
                                        {item.due_at && <span className="muted small"> · {t("Due {date}", { date: formatDateTime(item.due_at)?.full })}</span>}
                                        {item.feedback && <p className="muted small grades-feedback">{item.feedback}</p>}
                                    </th>
                                    <td className={item.status === 'graded' ? 'is-pass' : item.status === 'missed' ? 'is-fail' : 'muted'}>
                                        {item.status === 'graded' ? `${item.score} / ${item.max_score}` : STATUS[item.status]()}
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}

            {quizzes.length === 0 && assignments.length === 0 && (
                <p className="muted">{t("No quizzes or assignments in this course yet.")}</p>
            )}
        </article>
    );
}
