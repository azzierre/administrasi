<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Quotation - {{ $quotation->number }}</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
            padding: 20px;
        }

        /* HEADER */
        .header {
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .header-table {
            width: 100%;
        }

        .header-table td {
            vertical-align: top;
        }

        .company-name {
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .company-info {
            font-size: 13px;
            line-height: 1.4;
        }

        h1 {
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        .signature-section {
            margin-top: 60px;
            width: 100%;
        }

        .signature-block {
            width: 25%;
            text-align: left;
            float: right;
        }

        .signature-name {
            margin-top: 80px;
            font-weight: bold;
            text-decoration: underline;
        }

        .clearfix {
            clear: both;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <table class="header-table">
            <tr>
                <td width="15%">
                    <img src="{{ public_path('icons/application-logo.png') }}" alt="Logo" style="width: 90px;">
                </td>

                <td>
                    <div class="company-name" style="text-align: center;">PT Nigmagrid Indonesia</div>
                    <div class="company-info" style="text-align: center;">
                        Perumahan Mulia Kebagusan Residence, No 58I,
                        Jakarta Selatan, DKI Jakarta<br>
                        Telp: (021) 8090 898
                        Email: nigmagrid.co.id<br>
                        Website: nigma.dev.id
                    </div>
                </td>
            </tr>
        </table>
    </div>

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
            <td>{{ now()->locale('id')->translatedFormat('d F Y') }}</td>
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

    <!-- SIGNATURE AREA -->
    <div class="signature-section">
        <div class="signature-block">
            <p>Jakarta, {{ now()->locale('id')->translatedFormat('d F Y') }}</p>
            <p><strong>PT Nigmagrid Indonesia</strong></p>

            <p class="signature-name">Banyu Koras Raffa</p>
            <p>Direktur</p>
        </div>
        <div class="clearfix"></div>
    </div>

</body>

</html>
