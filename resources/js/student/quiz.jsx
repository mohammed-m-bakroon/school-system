import { useEffect, useRef, useState } from 'react';
import { t } from './i18n';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { errorText, ensureCsrf, http } from './api';
import { Alert, EmptyState, Icon, Loader, PageHeader } from './ui';

/** Quiz list shown on the course page for enrolled students. */
export function CourseQuizzes({ courseId }) {
    const [state, setState] = useState({ loading: true, quizzes: [], error: '' });

    useEffect(() => {
        let active = true;
        http.get(`/api/student/courses/${courseId}/quizzes`)
            .then((response) => active && setState({ loading: false, quizzes: response.data.data, error: '' }))
            .catch((error) => active && setState({ loading: false, quizzes: [], error: errorText(error) }));
        return () => {
            active = false;
        };
    }, [courseId]);

    if (state.loading) return <Loader label={t("Loading quizzes…")} />;
    if (state.error) return <Alert type="error">{state.error}</Alert>;
    if (state.quizzes.length === 0) {
        return <EmptyState icon="check" title={t("No quizzes yet")}>{t("Your teacher will publish quizzes here.")}</EmptyState>;
    }

    return (
        <ul className="quiz-list">
            {state.quizzes.map((quiz) => {
                const canStart = quiz.is_open && (quiz.open_attempt_id || quiz.attempts_left > 0) && quiz.questions_count > 0;
                return (
                    <li key={quiz.id} className="quiz-item">
                        <div>
                            <h3>{quiz.title}</h3>
                            <p className="muted small">
                                {t("{count} questions", { count: quiz.questions_count })}
                                {quiz.time_limit_minutes ? t(" · {minutes} min", { minutes: quiz.time_limit_minutes }) : ''}
                                {t(" · pass mark {mark}%", { mark: quiz.pass_mark })}
                                {t(" · {used}/{max} attempts used", { used: quiz.attempts_used, max: quiz.max_attempts })}
                                {quiz.lecture_title ? ` · ${quiz.lecture_title}` : ''}
                            </p>
                            {quiz.best_percent !== null && (
                                <p className={`quiz-score ${quiz.passed ? 'is-pass' : 'is-fail'}`}>
                                    {t("Best score: {percent}%", { percent: quiz.best_percent })} {quiz.passed ? t("— passed") : t("— not passed yet")}
                                </p>
                            )}
                            {!quiz.is_open && <p className="small muted">{t("This quiz is closed.")}</p>}
                        </div>
                        {canStart && (
                            <Link className="btn btn-sm btn-primary" to={`/courses/${courseId}/quizzes/${quiz.id}`}>
                                {quiz.open_attempt_id ? t("Continue quiz") : quiz.attempts_used > 0 ? t("Try again") : t("Start quiz")}
                            </Link>
                        )}
                    </li>
                );
            })}
        </ul>
    );
}

/**
 * Takes a quiz. Answers are kept in this browser (so a refresh or a dropped
 * connection does not lose them) and graded on the server when submitted.
 */
export function QuizPage() {
    const { id: courseId, quizId } = useParams();
    const navigate = useNavigate();
    const [attempt, setAttempt] = useState(null);
    const [answers, setAnswers] = useState({});
    const [result, setResult] = useState(null);
    const [error, setError] = useState('');
    const [sending, setSending] = useState(false);
    const [secondsLeft, setSecondsLeft] = useState(null);
    const submitted = useRef(false);
    const storageKey = attempt ? `quiz-attempt-${attempt.attempt_id}` : null;

    useEffect(() => {
        let active = true;
        (async () => {
            try {
                await ensureCsrf();
                const response = await http.post(`/api/student/quizzes/${quizId}/attempts`);
                if (!active) return;
                const data = response.data.data;
                setAttempt(data);
                try {
                    setAnswers(JSON.parse(localStorage.getItem(`quiz-attempt-${data.attempt_id}`) || '{}'));
                } catch {
                    setAnswers({});
                }
                if (data.deadline) {
                    // Use the server clock, so a wrong phone clock does not cut time.
                    const offset = Date.now() - new Date(data.server_time).getTime();
                    const tick = () => setSecondsLeft(Math.max(0, Math.floor((new Date(data.deadline).getTime() + offset - Date.now()) / 1000)));
                    tick();
                }
            } catch (requestError) {
                if (active) setError(errorText(requestError, t("Could not start the quiz.")));
            }
        })();
        return () => {
            active = false;
        };
    }, [quizId]);

    useEffect(() => {
        if (secondsLeft === null || result) return undefined;
        if (secondsLeft === 0) {
            submit();
            return undefined;
        }
        const timer = setTimeout(() => setSecondsLeft((value) => (value === null ? null : Math.max(0, value - 1))), 1000);
        return () => clearTimeout(timer);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [secondsLeft, result]);

    function choose(questionId, index) {
        setAnswers((current) => {
            const next = { ...current, [questionId]: index };
            try {
                if (storageKey) localStorage.setItem(storageKey, JSON.stringify(next));
            } catch {
                // Storage may be unavailable (private mode); answers stay in memory.
            }
            return next;
        });
    }

    async function submit(event) {
        event?.preventDefault();
        if (submitted.current || !attempt) return;
        submitted.current = true;
        setSending(true);
        setError('');
        try {
            await ensureCsrf();
            const response = await http.post(`/api/student/quiz-attempts/${attempt.attempt_id}/submit`, { answers });
            setResult(response.data.data);
            try {
                localStorage.removeItem(storageKey);
            } catch {
                // ignore
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } catch (requestError) {
            submitted.current = false;
            setError(errorText(requestError, t("Could not submit. Check your connection and try again — your answers are saved.")));
        } finally {
            setSending(false);
        }
    }

    const back = <Link to={`/courses/${courseId}`}>{t("Back to the course")}</Link>;

    if (error && !attempt) {
        return (
            <div className="container section">
                <EmptyState title={t("Quiz unavailable")}>{error} {back}</EmptyState>
            </div>
        );
    }

    if (!attempt) return <div className="container section"><Loader label={t("Starting quiz…")} /></div>;

    if (result) {
        return (
            <>
                <PageHeader eyebrow={t("Quiz result")} title={result.quiz_title} />
                <section className="section">
                    <div className="container quiz-container">
                        <div className={`quiz-result ${result.passed ? 'is-pass' : 'is-fail'}`}>
                            <strong>{result.percent}%</strong>
                            <p>{t("{score} of {max} points · pass mark {mark}%", { score: result.score, max: result.max_score, mark: result.pass_mark })}</p>
                            <p className="quiz-verdict">{result.passed ? t("Well done, you passed!") : t("You did not pass this time.")}</p>
                        </div>

                        {result.review ? (
                            <ol className="quiz-questions">
                                {result.review.map((question) => (
                                    <li key={question.id} className="quiz-question">
                                        <p className="quiz-question-text">{question.text}</p>
                                        <ul className="quiz-options review">
                                            {question.options.map((option, index) => (
                                                <li
                                                    key={index}
                                                    className={[
                                                        index === question.correct ? 'is-correct' : '',
                                                        index === question.chosen && index !== question.correct ? 'is-wrong' : '',
                                                    ].join(' ')}
                                                >
                                                    {option}
                                                    {index === question.correct && <span> {t("✓ correct answer")}</span>}
                                                    {index === question.chosen && index !== question.correct && <span> {t("✗ your answer")}</span>}
                                                </li>
                                            ))}
                                        </ul>
                                    </li>
                                ))}
                            </ol>
                        ) : (
                            <p className="muted">{t("The correct answers are shown once you have used all your attempts.")}</p>
                        )}

                        <button type="button" className="btn btn-primary" onClick={() => navigate(`/courses/${courseId}`)}>{t("Back to the course")}</button>
                    </div>
                </section>
            </>
        );
    }

    const answeredCount = attempt.questions.filter((question) => answers[question.id] !== undefined).length;
    const minutes = secondsLeft !== null ? Math.floor(secondsLeft / 60) : null;

    return (
        <>
            <PageHeader eyebrow={t("Quiz")} title={attempt.quiz.title} />
            <section className="section">
                <form className="container quiz-container" onSubmit={submit}>
                    <div className="quiz-bar">
                        <span>{t("{answered} / {total} answered", { answered: answeredCount, total: attempt.questions.length })}</span>
                        {secondsLeft !== null && (
                            <strong className={secondsLeft < 60 ? 'quiz-timer is-low' : 'quiz-timer'} dir="ltr">
                                <Icon name="clock" size={16} /> {minutes}:{String(secondsLeft % 60).padStart(2, '0')}
                            </strong>
                        )}
                    </div>

                    {attempt.quiz.description && <p className="lead">{attempt.quiz.description}</p>}

                    <ol className="quiz-questions">
                        {attempt.questions.map((question) => (
                            <li key={question.id} className="quiz-question">
                                <p className="quiz-question-text">
                                    {question.text} <span className="muted small">{t(question.points === 1 ? "({points} point)" : "({points} points)", { points: question.points })}</span>
                                </p>
                                <ul className="quiz-options">
                                    {question.options.map((option, index) => (
                                        <li key={index}>
                                            <label className={answers[question.id] === index ? 'is-chosen' : ''}>
                                                <input
                                                    type="radio"
                                                    name={`q-${question.id}`}
                                                    checked={answers[question.id] === index}
                                                    onChange={() => choose(question.id, index)}
                                                />
                                                {option}
                                            </label>
                                        </li>
                                    ))}
                                </ul>
                            </li>
                        ))}
                    </ol>

                    <Alert type="error">{error}</Alert>
                    <button className="btn btn-primary btn-lg" type="submit" disabled={sending}>
                        {sending ? t("Submitting…") : t("Submit answers")}
                    </button>
                    {answeredCount < attempt.questions.length && (
                        <p className="small muted">{t("Unanswered questions count as wrong.")}</p>
                    )}
                </form>
            </section>
        </>
    );
}
