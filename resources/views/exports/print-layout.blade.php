<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laporan — SkillBridge SMK')</title>
    @vite(['resources/js/app.js'])
    <style>
        body {
            background: #e9ecef;
        }
        .report-sheet {
            background: #ffffff;
            max-width: 210mm;
            margin: 0 auto;
        }
        @media print {
            @page {
                size: A4 landscape;
                margin: 12mm;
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
            .report-sheet {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body>
    <div class="bg-white border-bottom py-2 d-print-none">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="{{ $backUrl ?? url()->previous() }}" class="btn btn-sm btn-outline-secondary">&larr; Kembali</a>
            <button type="button" class="btn btn-sm btn-dark" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        </div>
    </div>

    <div class="container py-4 print-wrapper">
        <div class="report-sheet border rounded shadow-sm p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start border-bottom pb-3 mb-4 gap-2">
                <div>
                    <p class="small text-uppercase text-primary fw-bold mb-1">SkillBridge SMK</p>
                    <h1 class="h4 fw-bold mb-1">@yield('heading')</h1>
                    <p class="small text-secondary mb-0">@yield('subheading')</p>
                </div>
                <div class="text-md-end small text-secondary">
                    <div>Dicetak pada: {{ now()->format('d M Y, H:i') }}</div>
                    <div>Oleh: {{ auth()->user()->name }}</div>
                </div>
            </div>

            @yield('content')
        </div>
    </div>
</body>
</html>
