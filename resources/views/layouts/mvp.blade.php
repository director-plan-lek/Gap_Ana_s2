<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - MVP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">GAP AUN-QA</a>
        <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-light" href="{{ route('assessments.index') }}">Assessments</a>
            @if(in_array(auth()->user()->role, ['system_admin', 'college_admin']))
                <a class="btn btn-sm btn-outline-light" href="{{ route('admin.index') }}">Admin</a>
            @endif
            @if(auth()->user()->role === 'graduate_voc_director')
                <a class="btn btn-sm btn-outline-light" href="{{ route('admin.colleges.index') }}">วิทยาลัย</a>
                <a class="btn btn-sm btn-outline-light" href="{{ route('admin.departments.index') }}">สาขาวิชา</a>
                <a class="btn btn-sm btn-outline-light" href="{{ route('admin.programs.index') }}">หลักสูตร</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-warning">Logout</button>
            </form>
        </div>
    </div>
</nav>
<div class="container py-4">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</div>
</body>
</html>
