<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Quotation {{ $quotation->number }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
        }

        h1 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h1>Quotation</h1>
    <table>
        <tr>
            <th>Number</th>
            <td>{{ $quotation->number }}</td>
        </tr>
        <tr>
            <th>Subject</th>
            <td>{{ $quotation->subject }}</td>
        </tr>
        <tr>
            <th>Date</th>
            <td>{{ $quotation->date }}</td>
        </tr>
        <tr>
            <th>Client</th>
            <td>{{ $quotation->client?->name }}</td>
        </tr>
        <tr>
            <th>Attention</th>
            <td>{{ $quotation->attention_name }}</td>
        </tr>
        <tr>
            <th>Job Description</th>
            <td>{{ $quotation->job_description }}</td>
        </tr>
        <tr>
            <th>Company</th>
            <td>{{ $quotation->company?->name }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ $quotation->status ? 'Aktif' : 'Tidak Aktif' }}</td>
        </tr>
    </table>
</body>

</html>
