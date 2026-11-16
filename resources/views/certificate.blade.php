@php
    /** @var \App\Models\Certificate $certificate */
    $female = $certificate->student?->gender === \App\Enums\Gender::Female;
    $teachers = $certificate->course?->teachers->where('is_active', true)->pluck('name')->join('، ') ?? '';
    $issuedAr = $certificate->issued_at->locale('ar')->translatedFormat('j F Y');
    $issuedEn = $certificate->issued_at->locale('en')->translatedFormat('j F Y');
    // Latin digits, as used in Palestine.
    $issuedAr = strtr($issuedAr, ['٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9']);
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>شهادة إتمام · {{ $certificate->student_name }} · {{ $certificate->course_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Amiri:wght@700&display=swap" rel="stylesheet">
    <style>
        :root { --ink: #111827; --muted: #4b5563; --primary: #1f4e79; --gold: #a87a3d; --paper: #fffdf8; --page: #eef1f5; }
        * { box-sizing: border-box; }
        html, body { margin: 0; }
        body {
            background: var(--page); color: var(--ink);
            font-family: "IBM Plex Sans Arabic", Tahoma, Arial, sans-serif;
            padding: 24px 16px; display: grid; justify-items: center; gap: 16px;
        }
        .toolbar { width: 100%; max-width: 1000px; display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; }
        .toolbar p { margin: 0; color: var(--muted); font-size: 14px; }
        .toolbar button {
            font: inherit; font-weight: 600; cursor: pointer; border: 0; border-radius: 8px;
            padding: 10px 18px; background: var(--primary); color: #fff;
        }
        .sheet {
            width: 100%; max-width: 1000px; aspect-ratio: 297 / 210; background: var(--paper);
            padding: 2.2%; box-shadow: 0 10px 30px rgba(17, 24, 39, .12);
        }
        .frame {
            height: 100%; border: 3px double var(--gold); padding: 4% 6%;
            display: flex; flex-direction: column; align-items: center; justify-content: space-between; text-align: center;
        }
        .school { font-weight: 700; color: var(--primary); letter-spacing: .02em; font-size: clamp(14px, 2vw, 20px); }
        h1 { font-family: Amiri, "IBM Plex Sans Arabic", serif; font-size: clamp(30px, 5.5vw, 58px); margin: .1em 0 0; color: var(--ink); }
        .en-title { margin: 0; color: var(--gold); font-size: clamp(11px, 1.4vw, 15px); letter-spacing: .3em; text-transform: uppercase; direction: ltr; }
        .lead { margin: 0; color: var(--muted); font-size: clamp(13px, 1.8vw, 19px); }
        .name { font-family: Amiri, "IBM Plex Sans Arabic", serif; font-size: clamp(26px, 4.6vw, 48px); margin: 0; padding: 0 1em .1em; border-bottom: 1px solid var(--gold); }
        .course { font-weight: 700; font-size: clamp(17px, 2.8vw, 28px); margin: 0; color: var(--primary); }
        .meta { width: 100%; display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; font-size: clamp(11px, 1.4vw, 14px); color: var(--muted); }
        .meta div { display: grid; gap: 2px; }
        .meta strong { color: var(--ink); font-weight: 600; }
        .code { direction: ltr; font-family: ui-monospace, Consolas, monospace; letter-spacing: .08em; }
        .verify { font-size: clamp(10px, 1.2vw, 12px); color: var(--muted); direction: ltr; word-break: break-all; }

        @page { size: A4 landscape; margin: 0; }
        @media print {
            body { background: #fff; padding: 0; display: block; }
            .toolbar { display: none; }
            .sheet { max-width: none; width: 297mm; height: 210mm; aspect-ratio: auto; box-shadow: none; padding: 8mm; }
            .frame { padding: 14mm 20mm; }
            h1 { font-size: 54px; } .name { font-size: 44px; } .course { font-size: 26px; } .lead { font-size: 18px; }
            .school { font-size: 20px; } .en-title { font-size: 14px; } .meta { font-size: 13px; } .verify { font-size: 11px; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <p>هذه الشهادة صادرة عن {{ config('app.name') }} ويمكن التحقق منها عبر هذا الرابط.</p>
        <button type="button" onclick="window.print()">طباعة / حفظ كملف PDF</button>
    </div>

    <main class="sheet">
        <div class="frame">
            <div>
                <div class="school">{{ config('app.name') }}</div>
                <h1>شهادة إتمام</h1>
                <p class="en-title">Certificate of Completion</p>
            </div>

            <p class="lead">{{ $female ? 'تشهد إدارة المدرسة بأن الطالبة' : 'تشهد إدارة المدرسة بأن الطالب' }}</p>
            <p class="name">{{ $certificate->student_name }}</p>
            <p class="lead">{{ $female ? 'قد أتمّت بنجاح جميع محاضرات دورة' : 'قد أتمّ بنجاح جميع محاضرات دورة' }}</p>
            <p class="course">{{ $certificate->course_title }}</p>

            <div class="meta">
                <div>
                    <span>تاريخ الإصدار</span>
                    <strong>{{ $issuedAr }}</strong>
                    <span style="direction: ltr">{{ $issuedEn }}</span>
                </div>
                @if ($teachers !== '')
                    <div>
                        <span>{{ str_contains($teachers, '،') ? 'المعلمون' : 'المعلم' }}</span>
                        <strong>{{ $teachers }}</strong>
                    </div>
                @endif
                <div>
                    <span>رقم الشهادة</span>
                    <strong class="code">{{ $certificate->code }}</strong>
                    <span class="verify">{{ $certificate->url() }}</span>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
