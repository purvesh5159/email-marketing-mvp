<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leads</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-xl font-semibold mb-4">Leads</h1>

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Email</th>
                <th class="p-2 border">Website</th>
                <th class="p-2 border">Phone</th>
            </tr>
        </thead>
        <tbody>
@foreach ($leads as $lead)
    <tr>
        <td class="p-2 border">{{ $lead->name }}</td>
        <td class="p-2 border">{{ $lead->email }}</td>
        <td class="p-2 border">{{ $lead->website }}</td>
        <td class="p-2 border">{{ $lead->phone }}</td>
    </tr>
@endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $leads->links() }}
    </div>
</div>
</body>
</html>
