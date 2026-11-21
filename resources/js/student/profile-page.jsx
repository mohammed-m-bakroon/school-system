import { useEffect, useMemo, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { t } from './i18n';
import { errorText, ensureCsrf, http } from './api';
import { useAuth } from './auth';
import { PhotoCropper } from './photo-crop';
import { Field } from './page-bits';
import {
    Alert,
    Avatar,
    PageHeader,
} from './ui';

export function ProfilePage() {
    const { student, setStudent } = useAuth();
    const formRef = useRef(null);
    const fileRef = useRef(null);
    const [message, setMessage] = useState({ type: 'info', text: '' });
    const [saving, setSaving] = useState(false);
    const [rawPhoto, setRawPhoto] = useState(null); // chosen file, being cropped
    const [photo, setPhoto] = useState(null); // cropped file, sent on save
    const photoPreview = useMemo(() => (photo ? URL.createObjectURL(photo) : null), [photo]);

    useEffect(() => () => photoPreview && URL.revokeObjectURL(photoPreview), [photoPreview]);

    function choosePhoto(event) {
        const file = event.target.files?.[0];
        event.target.value = '';
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            setMessage({ type: 'error', text: t("Please choose a JPG, PNG or WebP image.") });
            return;
        }
        if (file.size > 15 * 1024 * 1024) {
            setMessage({ type: 'error', text: t("This image is too large. Please choose one under 15 MB.") });
            return;
        }
        setMessage({ type: 'info', text: '' });
        setRawPhoto(file);
    }

    async function submit(event) {
        event.preventDefault();
        const formElement = formRef.current;
        const form = new FormData(formElement);
        if (!form.get('password')) {
            form.delete('password');
            form.delete('password_confirmation');
        }
        if (!form.get('current_password')) {
            form.delete('current_password');
        }
        form.delete('photo');
        if (photo) {
            form.append('photo', photo);
        }
        setMessage({ type: 'info', text: '' });
        setSaving(true);
        try {
            await ensureCsrf();
            const response = await http.post('/api/student/me', form);
            const emailChanged = response.data.data.email !== student.email;
            setStudent(response.data.data);
            setMessage({
                type: 'success',
                text: emailChanged
                    ? t("Your profile has been saved. We sent a verification link to your new email address.")
                    : t("Your profile has been saved."),
            });
            formElement.current_password.value = '';
            formElement.password.value = '';
            formElement.password_confirmation.value = '';
            setPhoto(null);
        } catch (error) {
            setMessage({ type: 'error', text: errorText(error) });
        } finally {
            setSaving(false);
        }
    }

    if (!student) {
        return null;
    }

    return (
        <>
            <PageHeader eyebrow={t("Student portal")} title={t("My profile")} crumbs={[['/my-courses', t("My courses")], [null, t("Profile")]]} />
            <section className="section">
                <div className="container profile-grid">
                    <aside className="panel profile-card">
                        <Avatar name={student.name} src={photoPreview || student.photo_url} size="xxl" />
                        {photoPreview && <p className="small muted">{t("New photo — save changes to keep it.")}</p>}
                        <h2>{student.name}</h2>
                        <p className="muted">{student.email}</p>
                        <Link className="btn btn-ghost-dark btn-block" to="/my-courses">{t("My courses")}</Link>
                    </aside>

                    <form ref={formRef} className="panel form" onSubmit={submit}>
                        <h2>{t("Personal information")}</h2>
                        <div className="form-row">
                            <Field label={t("Full name")}><input name="name" defaultValue={student.name} autoComplete="name" required /></Field>
                            <Field label={t("Email address")}><input name="email" type="email" defaultValue={student.email} autoComplete="email" required /></Field>
                        </div>
                        <div className="form-row">
                            <Field label={t("Phone")}><input name="phone" defaultValue={student.phone || ''} autoComplete="tel" /></Field>
                            <Field label={t("Age")}><input name="age" type="number" min="5" max="100" defaultValue={student.age || ''} /></Field>
                        </div>
                        <div className="form-row">
                            <Field label={t("Address")}><input name="address" defaultValue={student.address || ''} autoComplete="street-address" /></Field>
                            <Field label={t("Gender")}>
                                <select name="gender" defaultValue={student.gender || ''}>
                                    <option value="">{t("Prefer not to say")}</option>
                                    <option value="male">{t("Male")}</option>
                                    <option value="female">{t("Female")}</option>
                                </select>
                            </Field>
                        </div>
                        <div className="field">
                            <span className="field-label">{t("Profile photo")}</span>
                            {rawPhoto ? (
                                <PhotoCropper
                                    file={rawPhoto}
                                    onCancel={() => setRawPhoto(null)}
                                    onDone={(cropped) => {
                                        setPhoto(cropped);
                                        setRawPhoto(null);
                                    }}
                                />
                            ) : (
                                <div className="photo-picker">
                                    <Avatar name={student.name} src={photoPreview || student.photo_url} size="xl" />
                                    <div className="photo-picker-actions">
                                        <button type="button" className="btn btn-ghost btn-sm" onClick={() => fileRef.current?.click()}>
                                            {photoPreview || student.photo_url ? t("Change photo") : t("Upload photo")}
                                        </button>
                                        {photo && (
                                            <>
                                                <button type="button" className="btn btn-ghost btn-sm" onClick={() => setRawPhoto(photo)}>{t("Adjust")}</button>
                                                <button type="button" className="btn btn-ghost btn-sm" onClick={() => setPhoto(null)}>{t("Cancel")}</button>
                                            </>
                                        )}
                                        <span className="field-hint">{t("JPG, PNG or WebP. You can move and zoom the photo before saving.")}</span>
                                    </div>
                                </div>
                            )}
                            <input ref={fileRef} type="file" accept="image/png,image/jpeg,image/webp" onChange={choosePhoto} hidden />
                        </div>

                        <h2 className="form-section-title">{t("Change password")}</h2>
                        <p className="muted small">{t("Leave the new password empty to keep your current one.")}</p>
                        <Field label={t("Current password")} hint={t("Required to change your email address or password.")}>
                            <input name="current_password" type="password" autoComplete="current-password" />
                        </Field>
                        <div className="form-row">
                            <Field label={t("New password")}><input name="password" type="password" autoComplete="new-password" /></Field>
                            <Field label={t("Confirm new password")}><input name="password_confirmation" type="password" autoComplete="new-password" /></Field>
                        </div>

                        <div className="form-actions">
                            <button className="btn btn-primary btn-lg" type="submit" disabled={saving}>{saving ? t("Saving…") : t("Save changes")}</button>
                        </div>
                        <Alert type={message.type}>{message.text}</Alert>
                    </form>
                </div>
            </section>
        </>
    );
}
