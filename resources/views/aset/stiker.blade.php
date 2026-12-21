<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Stiker QR {{ $asset->kode_inventaris }}</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            margin: 0;
            padding: 24px;
            background: #f3f4f6;
        }

        .sticker {
            width: 80mm;
            min-height: 50mm;
            background: #fff;
            border: 1px dashed #9ca3af;
            border-radius: 4mm;
            padding: 6mm;
            display: flex;
            gap: 5mm;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .1);
        }

        .sticker svg {
            width: 32mm;
            height: 32mm;
            flex: none;
        }

        .sticker .meta {
            font-size: 10pt;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .sticker .kode {
            font-family: ui-monospace, monospace;
            font-weight: 700;
            font-size: 11pt;
        }

        .toolbar {
            margin-bottom: 16px;
        }

        .toolbar button {
            padding: 8px 16px;
            border: 0;
            border-radius: 8px;
            background: #2563eb;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
        }

        @media print {
            body {
                background: #fff;
                padding: 8mm;
            }

            .toolbar {
                display: none;
            }

            .sticker {
                box-shadow: none;
                border: 1px solid #9ca3af;
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <div class="toolbar"><button onclick="window.print()">Cetak Stiker</button></div>

    <div class="sticker">
        <div>{!! $qrSvg !!}</div>
        <div class="meta">
            <div class="kode">{{ $asset->kode_inventaris }}</div>
            <div>{{ $asset->nama }}</div>
            <div>{{ $asset->lokasi ?: '-' }}</div>
            <div style="color:#6b7280;font-size:8.5pt;">UPT PKB Kota Batu</div>
        </div>
    </div>
</body>

</html>
