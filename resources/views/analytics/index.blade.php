<!DOCTYPE html>
<html>
<head>
    <title>Analytics Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-4xl mx-auto">
<h1 class="text-2xl font-semibold mb-6">Analytics Dashboard</h1>

<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500">Total Leads</p>
        <p class="text-2xl font-bold">{{ $totalLeads }}</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500">Total Campaigns</p>
        <p class="text-2xl font-bold">{{ $totalCampaigns }}</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500">Emails Sent Today</p>
        <p class="text-2xl font-bold">{{ $emailsSentToday }}</p>
    </div>
</div>
<div class="bg-white p-4 rounded shadow">
    <h2 class="text-lg font-semibold mb-2">Campaign Status</h2>

    <ul>
        @foreach($campaignStats as $status => $count)
            <li class="flex justify-between border-b py-1">
                <span class="capitalize">{{ $status }}</span>
                <span>{{ $count }}</span>
            </li>
        @endforeach
    </ul>
</div>

</div>
</body>
</html>
