<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>URL Shortener</title>
</head>
<body>
    <h1>Simple URL Shortener</h1>

    <form method="POST" action="/shorten">
        @csrf
        <input type="url" name="original_url" placeholder="Enter your long URL" required>
        <button type="submit">Shorten</button>
    </form>

    @if (isset($shortUrl))
        <p>Your shortened URL: <a href="{{ $shortUrl }}" target="_blank">{{ $shortUrl }}</a></p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
</body>
</html>
