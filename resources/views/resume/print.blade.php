<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CV ATS — {{ $draft['full_name'] }}</title>
    @vite(['resources/js/app.js'])
    <style>
        body {
            background: #e9ecef;
        }
        .cv-sheet {
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.45;
            max-width: 210mm;
            margin: 0 auto;
        }
        @media print {
            @page {
                size: A4;
                margin: 14mm;
            }
            body {
                background: #ffffff !important;
            }
            .d-print-none {
                display: none !important;
            }
            .print-wrapper {
                padding: 0 !important;
            }
            .cv-sheet {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                border-radius: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body>
    <div class="bg-white border-bottom py-2 d-print-none">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('resume.index') }}" class="btn btn-sm btn-outline-secondary">&larr; Kembali ke Editor</a>
            <button type="button" class="btn btn-sm btn-dark" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        </div>
    </div>

    <div class="container py-4 print-wrapper">
        @include('resume._preview', ['draft' => $draft])
    </div>
</body>
</html>