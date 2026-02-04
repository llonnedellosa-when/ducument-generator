<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Barangay Population Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 20px;
        }
        hr {
            border: 1px solid #3498db;
            margin-bottom: 20px;
        }
        .report-info {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-left: 4px solid #3498db;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background-color: #3498db;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 8px 10px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 40px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: right;
            font-size: 11px;
            color: #666;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #e74c3c;
            font-style: italic;
        }
    </style>
</head>
<body>
    <h1>Barangay Population Report</h1>
    <hr>
    
    @if(!$generated)
        <div class="no-data">
            No report generated yet.
        </div>
    @elseif(count($residents) === 0)
        <div class="no-data">
            No data matched your request.
        </div>
    @else
        <div class="report-info">
            <strong>Total Residents:</strong> {{ count($residents) }}<br>
            @if(!empty($filters['gender']))
                <strong>Gender Filter:</strong> {{ $filters['gender'] }}<br>
            @endif
            @if(!empty($filters['age_group']))
                <strong>Age Group:</strong> 
                @if($filters['age_group'] === 'children')
                    Children (0–12)
                @elseif($filters['age_group'] === 'adults')
                    Adults (13–59)
                @elseif($filters['age_group'] === 'seniors')
                    Seniors (60+)
                @endif
                <br>
            @endif
            @if(empty($filters['gender']) && empty($filters['age_group']))
                <strong>Filter:</strong> All Residents<br>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Birth Date</th>
                    <th>Age</th>
                    <th>Purok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($residents as $r)
                @php
                    $birthDate = \Carbon\Carbon::parse($r->birth_date);
                    $age = $birthDate->age;
                @endphp
                <tr>
                    <td>{{ $r->first_name }} {{ $r->last_name }}</td>
                    <td>{{ $r->gender }}</td>
                    <td>{{ $birthDate->format('F d, Y') }}</td>
                    <td>{{ $age }} years old</td>
                    <td>{{ $r->purok }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            Generated on {{ now()->format('F d, Y h:i A') }}<br>
            Barangay Information System
        </div>
    @endif
</body>
</html>