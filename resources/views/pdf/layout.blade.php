<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #111; padding: 30px 40px; }
        .header { border-bottom: 2px solid #0B1B3D; padding-bottom: 12px; margin-bottom: 20px; }
        .logo-box { width: 45px; height: 45px; display: inline-block; vertical-align: middle;}
        .school-info h1 { font-size: 14px; color: #0B1B3D; }
        .school-info p { font-size: 9px; color: #666; margin-top: 2px; }
        .doc-title { float: right; text-align: right; }
        .doc-title h2 { font-size: 13px; color: #0B1B3D; text-transform: uppercase; letter-spacing: 1px; }
        .doc-title p { font-size: 9px; color: #666; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 10px; text-align: left; }
        thead th { background: #f3f4f6; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; color: #666; border-bottom: 1px solid #e5e7eb; }
        tbody tr { border-bottom: 1px solid #f3f4f6; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .badge { display: inline-block; padding: 2px 8px; font-size: 9px; font-weight: bold; border-radius: 20px; }
        .badge-blue { background: #DBEAFE; color: #1E40AF; }
        .badge-green { background: #D1FAE5; color: #065F46; }
        .badge-yellow { background: #FEF3C7; color: #92400E; }
        .badge-red { background: #FEE2E2; color: #991B1B; }

        .summary-grid { display: table; width: 100%; margin-bottom: 20px; }
        .summary-grid .col { display: table-cell; width: 33.33%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 6px; text-align: center; }
        .summary-grid .col + .col { border-left: 0; }
        .summary-grid .label { font-size: 8px; text-transform: uppercase; letter-spacing: 1px; color: #888; margin-bottom: 4px; }
        .summary-grid .value { font-size: 16px; font-weight: bold; color: #0B1B3D; }

        .footer { margin-top: 30px; border-top: 1px solid #e5e7eb; padding-top: 12px; text-align: center; font-size: 8px; color: #888; }
        .signature { margin-top: 40px; display: table; width: 100%; }
        .signature .left, .signature .right { display: table-cell; width: 50%; }
        .signature .right { text-align: right; }
        .signature-line { border-top: 1px solid #333; width: 200px; padding-top: 4px; font-size: 9px; color: #666; display: inline-block; }
    </style>
</head>
<body>
    <div class="header">
        {{-- <div class="logo-box">FS</div> --}}
        <img src="{{ public_path('images/logo.jpeg') }}" class="logo-box" alt="FSHTS">
        <div class="school-info">
            <h1>Forces Senior High Technical School</h1>
            <p>Burma Camp • Knowledge, Discipline, Service</p>
        </div>
        <div class="doc-title">
            <h2>@yield('doc-type')</h2>
            <p>@yield('doc-id')</p>
        </div>
    </div>

    @yield('content')

    <div class="footer">
        Generated on {{ now()->format('d M Y, g:i A') }} •
        © {{ date('Y') }} Ghana Armed Forces Education Directorate •
        This document is computer-generated and valid without signature.
    </div>
</body>
</html>
