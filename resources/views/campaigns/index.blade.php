<!DOCTYPE html>
<html>
<head>
    <title>Campaigns</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
<h2 class="text-xl font-semibold mb-4">Create Campaign</h2>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-2 mb-4 rounded">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="/campaigns" class="mb-6">
    @csrf
    <input name="name" placeholder="Campaign name" class="border p-2 w-full mb-2" required>
    <input name="subject" placeholder="Email subject" class="border p-2 w-full mb-2" required>
    <textarea name="body" placeholder="Email body" class="border p-2 w-full mb-2" required></textarea>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Create Campaign
    </button>
</form>
<h2 class="text-xl font-semibold mb-2">Campaigns</h2>

<table class="w-full border">
    <tr class="bg-gray-200">
        <th class="border p-2">Name</th>
        <th class="border p-2">Status</th>
        <th class="border p-2">Action</th>
    </tr>

@foreach($campaigns as $campaign)
<tr>
    <td class="border p-2">{{ $campaign->name }}</td>
    <td class="border p-2">{{ $campaign->status }}</td>
    <td class="border p-2">
        @if($campaign->status === 'draft')
        <form method="POST" action="/campaigns/{{ $campaign->id }}/send">
            @csrf
            <button class="bg-green-600 text-white px-3 py-1 rounded">
                Send
            </button>
        </form>
        @endif
    </td>
</tr>
@endforeach
</table>

</div>
</body>
</html>
