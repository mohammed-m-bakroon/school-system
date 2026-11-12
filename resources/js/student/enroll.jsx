import { useEffect, useMemo, useState } from 'react';
import { Link, Navigate, useParams } from 'react-router-dom';
import { errorText, ensureCsrf, http } from './api';
import { useAuth } from './auth';
import { t } from './i18n';
import { Alert, CourseCover, EmptyState, Icon, Loader, PageHeader, formatPrice } from './ui';

const STEPS = ['Payment method', 'Payment details', 'Receipt'];

/** The student's latest payment for a course, or null. */
function latestFor(payments, courseId) {
    return payments.find((payment) => payment.course_id === Number(courseId)) ?? null;
}

/**
 * Enroll card on a paid course page: shows the payment status, or the button
 * that opens the enrollment steps.
 */
export function PaidEnrollAction({ courseId }) {
    const [latest, setLatest] = useState(undefined);

    useEffect(() => {
        let active = true;
        http.get('/api/student/payments')
            .then((response) => active && setLatest(latestFor(response.data.data, courseId)))
            .catch(() => active && setLatest(null));
        return () => {
            active = false;
        };
    }, [courseId]);

    if (latest === undefined) return <Loader />;

    if (latest?.status === 'pending') {
        return (
            <div className="payment-status">
                <p className="enrolled-pill pending"><Icon name="clock" size={18} /> {t("Payment waiting for review")}</p>
                <p className="small muted">{t("You will get an email and access to the lectures as soon as your payment is approved.")}</p>
            </div>
        );
    }

    return (
        <>
            {latest?.status === 'rejected' && (
                <Alert type="error">
                    {t("Your last payment was not approved: {reason}.", { reason: latest.rejection_reason || t("no reason given") })}
                </Alert>
            )}
            <Link className="btn btn-primary btn-block btn-lg" to={`/courses/${courseId}/enroll`}>
                {latest?.status === 'rejected' ? t("Send a new payment") : t("Enroll now")}
            </Link>
        </>
    );
}

/** Three steps: choose a payment method, see its details, send the receipt. */
export function EnrollPage() {
    const { id } = useParams();
    const { student } = useAuth();
    const [load, setLoad] = useState({ loading: true, error: '' });
    const [course, setCourse] = useState(null);
    const [methods, setMethods] = useState([]);
    const [latest, setLatest] = useState(null);
    const [enrolled, setEnrolled] = useState(false);

    const [step, setStep] = useState(0);
    const [methodId, setMethodId] = useState(null);
    const [reference, setReference] = useState('');
    const [receipt, setReceipt] = useState(null);
    const [note, setNote] = useState('');
    const [stepError, setStepError] = useState('');
    const [sending, setSending] = useState(false);
    const [sent, setSent] = useState(null);

    useEffect(() => {
        let active = true;
        Promise.all([
            http.get(`/api/courses/${id}`),
            http.get('/api/payment-methods'),
            http.get('/api/student/payments'),
            http.get(`/api/student/courses/${id}/lectures`).then(() => true).catch(() => false),
        ])
            .then(([courseResponse, methodsResponse, paymentsResponse, isEnrolled]) => {
                if (!active) return;
                setCourse(courseResponse.data.data);
                setMethods(methodsResponse.data.data);
                setLatest(latestFor(paymentsResponse.data.data, id));
                setEnrolled(isEnrolled);
                setLoad({ loading: false, error: '' });
            })
            .catch((error) => active && setLoad({ loading: false, error: errorText(error) }));
        return () => {
            active = false;
        };
    }, [id]);

    const method = methods.find((item) => item.id === methodId) ?? null;
    const preview = useMemo(() => (receipt && receipt.type.startsWith('image/') ? URL.createObjectURL(receipt) : null), [receipt]);

    useEffect(() => () => preview && URL.revokeObjectURL(preview), [preview]);

    function next() {
        setStepError('');
        if (step === 0 && !method) {
            setStepError(t("Please choose a payment method."));
            return;
        }
        if (step === 1 && method.requires_reference && !reference.trim()) {
            setStepError(t("Please enter the transfer reference number."));
            return;
        }
        setStep((current) => current + 1);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function back() {
        setStepError('');
        setStep((current) => Math.max(0, current - 1));
    }

    function chooseFile(event) {
        const file = event.target.files?.[0] ?? null;
        setStepError('');
        if (file && file.size > 5 * 1024 * 1024) {
            setStepError(t("The file is larger than 5 MB."));
            event.target.value = '';
            return;
        }
        setReceipt(file);
    }

    async function submit(event) {
        event.preventDefault();
        setStepError('');
        if (method.requires_receipt && !receipt) {
            setStepError(t("Please attach a photo or PDF of the payment receipt."));
            return;
        }

        const form = new FormData();
        form.append('payment_method_id', method.id);
        if (reference.trim()) form.append('reference', reference.trim());
        if (note.trim()) form.append('note', note.trim());
        if (receipt) form.append('receipt', receipt);

        setSending(true);
        try {
            await ensureCsrf();
            const response = await http.post(`/api/student/courses/${id}/payments`, form);
            setSent(response.data.data);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } catch (error) {
            setStepError(errorText(error, t("Could not send the payment.")));
        } finally {
            setSending(false);
        }
    }

    if (load.loading) return <div className="container section"><Loader label={t("Loading…")} /></div>;

    if (load.error || !course) {
        return (
            <div className="container section">
                <EmptyState title={t("Course not found")}>{load.error} <Link to="/courses">{t("Back to courses")}</Link></EmptyState>
            </div>
        );
    }

    // Free courses use the Enroll button on the course page.
    if (Number(course.price) === 0) return <Navigate to={`/courses/${id}`} replace />;

    const header = (
        <PageHeader
            eyebrow={t("Enrollment")}
            title={course.title}
            crumbs={[['/courses', t("Courses")], [`/courses/${id}`, course.title], [null, t("Enrollment")]]}
        />
    );

    let body;

    if (enrolled) {
        body = (
            <div className="enroll-done">
                <span className="enroll-done-icon"><Icon name="check" size={32} /></span>
                <h2>{t("You are enrolled")}</h2>
                <Link className="btn btn-primary btn-lg" to={`/courses/${id}`}>{t("Back to the course")}</Link>
            </div>
        );
    } else if (sent || latest?.status === 'pending') {
        const payment = sent ?? latest;
        body = (
            <div className="enroll-done">
                <span className="enroll-done-icon"><Icon name="clock" size={32} /></span>
                <h2>{sent ? t("Payment sent") : t("Payment waiting for review")}</h2>
                <p>
                    {t("We received your {method} payment proof{ref}. You will get an email and access to the lectures as soon as it is approved.", {
                        method: payment.method_label,
                        ref: payment.reference ? t(" (ref. {ref})", { ref: payment.reference }) : '',
                    })}
                </p>
                <Link className="btn btn-primary btn-lg" to={`/courses/${id}`}>{t("Back to the course")}</Link>
            </div>
        );
    } else if (course.status !== 'active') {
        body = <Alert type="error">{t("This course is closed for enrollment.")}</Alert>;
    } else if (methods.length === 0) {
        body = <Alert type="error">{t("No payment methods are available right now. Please contact the school.")}</Alert>;
    } else {
        body = (
            <form className="stepper-card" onSubmit={submit} noValidate>
                <ol className="stepper" aria-label={t("Enrollment steps")}>
                    {STEPS.map((label, index) => (
                        <li
                            key={label}
                            className={index === step ? 'is-current' : index < step ? 'is-done' : ''}
                            aria-current={index === step ? 'step' : undefined}
                        >
                            <span className="stepper-dot">{index < step ? <Icon name="check" size={16} /> : index + 1}</span>
                            <span className="stepper-label">{t(label)}</span>
                        </li>
                    ))}
                </ol>

                {student && !student.email_verified && (
                    <Alert type="info">{t("Please verify your email address before paying for a course.")}</Alert>
                )}

                {latest?.status === 'rejected' && step === 0 && (
                    <Alert type="error">
                        {t("Your last payment was not approved: {reason}.", { reason: latest.rejection_reason || t("no reason given") })}
                    </Alert>
                )}

                {step === 0 && (
                    <fieldset className="step">
                        <legend>{t("How would you like to pay?")}</legend>
                        <div className="method-grid">
                            {methods.map((item) => (
                                <label key={item.id} className={`method-card${methodId === item.id ? ' is-selected' : ''}`}>
                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value={item.id}
                                        checked={methodId === item.id}
                                        onChange={() => setMethodId(item.id)}
                                    />
                                    {item.logo_url
                                        ? <img className="method-logo" src={item.logo_url} alt="" />
                                        : <span className="method-logo method-logo-empty"><Icon name="shield" size={22} /></span>}
                                    <span className="method-name">{t(item.name)}</span>
                                    {methodId === item.id && <Icon name="check" size={20} className="method-check" />}
                                </label>
                            ))}
                        </div>
                    </fieldset>
                )}

                {step === 1 && method && (
                    <div className="step">
                        <h2 className="step-title">{t(method.name)}</h2>
                        <div className="pay-amount">
                            <span>{t("Amount to pay")}</span>
                            <strong>{formatPrice(course.price)}</strong>
                        </div>
                        {method.instructions && <p className="payment-instructions">{t(method.instructions)}</p>}
                        {method.logo_url && <img className="method-qr" src={method.logo_url} alt="" />}
                        <p className="muted small">{t("Pay the amount above, then continue to send us the proof.")}</p>
                        {method.requires_reference && (
                            <label className="field">
                                <span className="field-label">{t("Transfer reference number")}</span>
                                <input value={reference} onChange={(event) => setReference(event.target.value)} maxLength={120} dir="ltr" autoComplete="off" />
                                <span className="field-hint">{t("The number shown on your transfer confirmation.")}</span>
                            </label>
                        )}
                    </div>
                )}

                {step === 2 && method && (
                    <div className="step">
                        <h2 className="step-title">{t("Upload your receipt")}</h2>
                        <label className={`upload-box${receipt ? ' has-file' : ''}`}>
                            <input type="file" accept="image/jpeg,image/png,image/webp,application/pdf" onChange={chooseFile} />
                            {preview
                                ? <img src={preview} alt={t("Receipt preview")} />
                                : (
                                    <span className="upload-hint">
                                        <Icon name="book" size={28} />
                                        <strong>{receipt ? receipt.name : t("Choose a photo or PDF of the receipt")}</strong>
                                        <span className="small muted">{t("JPG, PNG, WEBP or PDF, up to 5 MB.")}</span>
                                    </span>
                                )}
                        </label>
                        {!method.requires_receipt && <p className="small muted">{t("A receipt photo is optional for this method.")}</p>}

                        <label className="field">
                            <span className="field-label">{t("Note (optional)")}</span>
                            <textarea rows={3} maxLength={1000} value={note} onChange={(event) => setNote(event.target.value)} />
                        </label>

                        <dl className="pay-summary">
                            <div><dt>{t("Payment method")}</dt><dd>{t(method.name)}</dd></div>
                            {reference.trim() && <div><dt>{t("Transfer reference number")}</dt><dd dir="ltr">{reference.trim()}</dd></div>}
                            <div><dt>{t("Amount to pay")}</dt><dd>{formatPrice(course.price)}</dd></div>
                        </dl>
                    </div>
                )}

                <Alert type="error">{stepError}</Alert>

                <div className="stepper-actions">
                    {step > 0 && (
                        <button type="button" className="btn btn-ghost-dark btn-lg" onClick={back} disabled={sending}>{t("Back")}</button>
                    )}
                    {step < STEPS.length - 1 ? (
                        <button type="button" className="btn btn-primary btn-lg" onClick={next}>{t("Next")}</button>
                    ) : (
                        <button type="submit" className="btn btn-primary btn-lg" disabled={sending}>
                            {sending ? t("Sending…") : t("Send payment proof")}
                        </button>
                    )}
                </div>
            </form>
        );
    }

    return (
        <>
            {header}
            <section className="section">
                <div className="container enroll-layout">
                    <div>{body}</div>
                    <aside className="enroll-card enroll-summary">
                        <CourseCover course={course} />
                        <h3>{course.title}</h3>
                        <div className="enroll-price">
                            <span>{t("Course fee")}</span>
                            <strong>{formatPrice(course.price)}</strong>
                        </div>
                        <Link className="link-arrow" to={`/courses/${id}`}>{t("Back to the course")} <Icon name="arrow" size={16} /></Link>
                    </aside>
                </div>
            </section>
        </>
    );
}
