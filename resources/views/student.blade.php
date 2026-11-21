<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ config('app.name') }}: تصفّح الدورات، وتعرّف على المعلمين، وتابع محاضراتك من بوابة الطالب.">
    <meta name="theme-color" content="#0f2a4a">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/student.css', 'resources/js/student/main.jsx'])
</head>
<body>
    <div id="root"></div>
</body>
</html>
