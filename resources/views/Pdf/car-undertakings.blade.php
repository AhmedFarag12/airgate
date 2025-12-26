<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .car-info {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f8f9fa;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #831116;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="color: #831116">AIRGate</h1>
        <h2>Flight #{{ $flight->flight_number }}</h2>
        <p>Date: {{ $flight->flight_date }}</p>
    </div>

    <div class="car-info">
        <h3>Undertaking Details</h3>
        <p>Truck Number: {{ $car->truck_number }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Employee</th>
                <th>Screening Info</th>
                <th>Seal Numbers</th>
                <th>Staff</th>
            </tr>
        </thead>
        <tbody>
            @foreach($undertakings as $undertaking)
            <tr>
                <td>{{ $undertaking->employee->name ?? 'N/A' }}</td>
                <td>
                    Date: {{ $undertaking->screening_date }}<br>
                    Time: {{ $undertaking->screening_time }}
                </td>
                <td>
                    Seal 1: {{ $undertaking->seal_number_one }}<br>
                    Seal 2: {{ $undertaking->seal_number_two }}
                </td>
                <td>
                    Loader: {{ $undertaking->loader->loader_name ?? 'N/A' }}<br>
                    Operator: {{ $undertaking->operator->operator_name ?? 'N/A' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">
        <p>Generated on {{ now()->format('Y-m-d H:i:s') }} | AIRGATE Undertaking Report</p>
    </div>
</body>
</html>
