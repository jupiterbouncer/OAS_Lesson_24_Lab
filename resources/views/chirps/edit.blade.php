<!DOCTYPE html>
<html>
<head>
    <title>Edit Chirp</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .error { color: #dc2626; margin-top: 5px; font-size: 0.9em; }
    </style>
</head>
<body>
    <h1>Edit Chirp</h1>

    <form method="POST" action="{{ route('chirps.update', $chirp) }}">
        @csrf
        @method('patch')

        <textarea
            name="message"
            rows="3"
            style="width: 100%; max-width: 500px; display: block; padding: 8px;"
        >{{ old('message', $chirp->message) }}</textarea>

        @error('message')
            <div class="error">{{ $message }}</div>
        @enderror

        <div style="margin-top: 10px;">
            <button type="submit" style="padding: 8px 16px; cursor: pointer;">Save</button>
            <a href="{{ route('chirps.index') }}" style="margin-left: 10px;">Cancel</a>
        </div>
    </form>
</body>
</html>