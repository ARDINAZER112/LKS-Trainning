{{-- ===== resources/views/layouts/app.blade.php ===== --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard')</title>
    {{-- pakai CSS template soal: <link rel="stylesheet" href="{{ asset('css/style.css') }}"> --}}
</head>
<body>
    <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('vacancies') }}">Vacancies</a>
        <a href="{{ route('regionals') }}">Regionals</a>
        <a href="{{ route('validations') }}">Validations</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <main>@yield('content')</main>
</body>
</html>


{{-- ===== resources/views/auth/login.blade.php ===== --}}
@extends('layouts.app')
@section('content')
<form action="{{ route('login.post') }}" method="POST">
    @csrf
    <input type="text" name="id_card_number" value="{{ old('id_card_number') }}" required>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
</form>
@endsection


{{-- ===== resources/views/vacancies/index.blade.php (tabel) ===== --}}
@extends('layouts.app')
@section('content')
<table>
    <thead>
        <tr><th>Category</th><th>Kopdes</th><th>Region</th><th>Quota</th><th>Status</th></tr>
    </thead>
    <tbody>
    @forelse ($vacancies as $v)
        @php
            $total = $v->positions->sum('capacity');
            $left  = $v->positions->sum('remaining_quota');
        @endphp
        <tr>
            <td>{{ $v->category->job_category }}</td>
            <td>{{ $v->kopdes_name }}</td>
            <td>{{ $v->regional->province }}, {{ $v->regional->district }}, {{ $v->regional->village }}</td>
            <td>{{ number_format($left) }} / {{ number_format($total) }}</td>
            <td>{{ $left > 0 ? 'Open' : 'Full' }}</td>
        </tr>
    @empty
        <tr><td colspan="5">No data</td></tr>
    @endforelse
    </tbody>
</table>
@endsection


{{-- ===== form approve/decline (PUT) ===== --}}
<form action="{{ route('validations.update', $validation) }}" method="POST">
    @csrf
    @method('PUT')
    <select name="status">
        <option value="ACCEPTED" @selected($validation->status === 'ACCEPTED')>ACCEPTED</option>
        <option value="DECLINED" @selected($validation->status === 'DECLINED')>DECLINED</option>
    </select>
    <textarea name="validator_notes">{{ old('validator_notes', $validation->validator_notes) }}</textarea>
    <button type="submit">Save</button>
</form>


{{-- ===== potongan lain ===== --}}
{{-- pagination:   {{ $items->links() }}  (controller: ->paginate(10)) --}}
{{-- format tanggal: {{ $x->created_at->format('F j, Y \a\t g:i A') }}  -> July 21, 2026 at 12:00 PM --}}
{{-- angka ribuan:  {{ number_format($n) }}  -> 12,500 ; {{ number_format($n, 0, ',', '.') }} -> 12.500 --}}
{{-- JANGAN ubah/hapus atribut data-testid dari template soal --}}
