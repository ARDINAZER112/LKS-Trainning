<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $artist->exists ? 'Edit' : 'Add' }} Artist - Nusantafest 2026 | Admin</title>
    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>
<body>
    @include('partials.sidebar')

    <main class="main-content">
        <div class="page-header">
            <h1>{{ $artist->exists ? 'Edit' : 'Add' }} Artist</h1>
        </div>

        <div class="form-card">
            <form method="POST" action="{{ $artist->exists ? '/artists/' . $artist->id : '/artists' }}">
                @csrf
                @if ($artist->exists)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="name">Artist Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $artist->name) }}" required>
                    @error('name') <div class="field-error">{{ $message }}</div> 
                    @enderror
                </div>

                <div class="form-group">
                    <label for="code">Artist Code</label>
                    <input type="text" id="code" name="code" value="{{ old('code', $artist->code) }}" required>
                    @error('code') <div class="field-error">{{ $message }}</div> 
                    @enderror
                </div>

                <div class="form-group">
                    <label for="genre">Genre</label>
                    <input type="text" id="genre" name="genre" value="{{ old('genre', $artist->genre) }}" required>
                    @error('genre') <div class="field-error">{{ $message }}</div> 
                    @enderror
                </div>

                <div class="form-group">
                    <label for="photo_url">Photo URL</label>
                    <input type="text" id="photo_url" name="photo_url" value="{{ old('photo_url', $artist->photo_url) }}" required>
                    @error('photo_url') <div class="field-error">{{ $message }}</div> 
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Save Artist</button>
                <a href="/artists" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>