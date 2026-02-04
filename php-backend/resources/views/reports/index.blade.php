<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barangay Document Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<h1 class="text-3xl font-bold mb-6">Barangay Document Generator</h1>

<form method="POST" action="/generate" class="bg-white p-6 rounded shadow mb-6">
    @csrf

    <div class="grid grid-cols-3 gap-4">
        <select name="gender" class="border p-2 rounded">
            <option value="">All Genders</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <select name="age_group" class="border p-2 rounded">
            <option value="">All Ages</option>
            <option value="children">Children (0–12)</option>
            <option value="adults">Adults (13–59)</option>
            <option value="seniors">Seniors (60+)</option>
        </select>

        <button class="bg-blue-600 text-white rounded px-4 py-2">
            Generate Report
        </button>
    </div>
</form>

<div class="bg-white p-6 rounded shadow mb-6">
    <h2 class="text-xl font-semibold mb-4">Report Preview</h2>

    @if(!$generated)
        <p class="text-gray-500 italic">
            No report generated yet. Please select filters and click "Generate Report".
        </p>
    @elseif(count($residents) === 0)
        <p class="text-red-500 italic">
            No data matched your request.
        </p>
    @else
        <table class="w-full border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Gender</th>
                    <th class="border p-2">Birth Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($residents as $r)
                <tr>
                    <td class="border p-2">{{ $r->first_name }} {{ $r->last_name }}</td>
                    <td class="border p-2">{{ $r->gender }}</td>
                    <td class="border p-2">{{ $r->birth_date }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="/download" class="inline-block mt-4 bg-green-600 text-white px-6 py-2 rounded">
            Download PDF
        </a>
    @endif
</div>

</body>
</html>
