<!DOCTYPE html>
<html>
<head>
    <title>Chirper - All Chirps</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        ul { line-height: 1.8; }
    </style>
</head>
<body>
    <h1>Chirper Feed</h1>

    <form method="POST" action="{{ route('chirps.store') }}">
        @csrf
        <textarea
            name="message"
            placeholder="What's on your mind?"
            rows="3"
        >{{ old('message') }}</textarea>

        @error('message')
            <div style="color: red;">{{ $message }}</div>
        @enderror

        <br />
        <button type="submit">Chirp</button>
    </form>

    <hr />

    <div>
        @foreach ($chirps as $chirp)
            <div class="chirp-card">
                <strong>{{ $chirp->user->name ?? 'Anonymous' }}</strong>
                <small style="color: #666;"> &middot; {{ $chirp->created_at->diffForHumans() }}</small>

                @can('update', $chirp)
                    <!-- edit link -->
                    <a href="{{ route('chirps.edit', $chirp) }}" style="margin-lefT: 10px; font-size: 0.85em;">Edit</a> 
                @endcan

                @can('delete', $chirp)  
                    <form method="POST" action="{{ route('chirps.destroy', $chirp) }}" style="display: inline;">
                        @csrf
                        @method('delete')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this chirp?')" style="background: none; border: none; color: #dc2626; cursor: pointer; font-size: 0.85em; margin-left: 10px;">Delete</button>
                    </form>
                @endcan

                <p>{{ $chirp->message }}</p>
            </div>
        @endforeach
    </div>
</body>
</html>