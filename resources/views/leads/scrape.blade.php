<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scrape Lead</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
<div class="bg-white p-6 rounded-lg shadow-md w-full max-w-md">
    <h1 class="text-xl font-semibold mb-4">Scrape Lead from Website</h1>
@if (session('success'))
    <div class="mb-4 text-green-700 bg-green-100 p-2 rounded">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 text-red-700 bg-red-100 p-2 rounded">
        {{ $errors->first() }}
    </div>
@endif
<form method="POST" action="{{ url('/leads/scrape') }}">
    @csrf
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Website URL</label>
        <input
            type="url"
            name="website"
            required
            placeholder="https://example.com"
            class="w-full border rounded px-3 py-2"
        >
    </div>
    <button
        type="submit"
        class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700"
    >
        Scrape & Save Lead
    </button>
</form>
</div>
</body>
</html>
