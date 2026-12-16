<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Donation receipt {{ $receipt->receipt_number }}</title>

    <style>
        @page { margin: 46pt; }

        body {
            margin: 0;
            color: #053754;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10pt;
            line-height: 1.55;
        }

        .header {
            padding: 22pt 25pt;
            background: #053754;
            color: #fff;
            border-bottom: 4pt solid #32c2d8;
        }

        .brand {
            margin: 0;
            color: #32c2d8;
            font-size: 9pt;
            font-weight: bold;
            letter-spacing: 1.5pt;
            text-transform: uppercase;
        }

        h1 { margin: 4pt 0 0; font-size: 25pt; line-height: 1.2; }

        .details {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin: 22pt 0 16pt;
        }

        .details td {
            width: 50%;
            padding: 0 12pt 12pt 0;
            border-bottom: 1pt solid #d5e0eb;
            vertical-align: top;
            word-wrap: break-word;
        }

        .label {
            display: block;
            color: #38596c;
            font-size: 8pt;
            font-weight: bold;
            letter-spacing: .5pt;
            text-transform: uppercase;
        }

        .value { display: block; margin-top: 3pt; font-size: 12pt; font-weight: bold; }

        .amount {
            padding: 14pt 16pt;
            background: #e3ebfe;
            border-left: 3pt solid #32c2d8;
        }

        .amount .value { font-size: 16pt; }

        .party {
            margin-top: 18pt;
            padding-top: 12pt;
            border-top: 1pt solid #d5e0eb;
            word-wrap: break-word;
        }

        .party h2 { margin: 0 0 4pt; font-size: 10pt; }
        .party p { margin: 0; }
        .address { white-space: pre-line; }
        .party .rsin { margin-top: 5pt; color: #38596c; font-size: 9pt; }
    </style>
</head>
<body>
<header class="header">
    <p class="brand">Clean Water</p>
    <h1>{{ str_starts_with($receipt->receipt_number, 'CW-DEMO-') ? 'Demo donation receipt' : 'Donation receipt' }}</h1>
</header>

<table class="details" role="presentation">
    <tr>
        <td>
            <span class="label">Receipt number</span>
            <span class="value">{{ $receipt->receipt_number }}</span>
        </td>
        <td>
            <span class="label">Issued on</span>
            <span class="value">
                    {{ \Illuminate\Support\Carbon::parse($receipt->issued_at)->format('d/m/Y') }}
                </span>
        </td>
    </tr>
</table>

<div class="amount">
    <span class="label">Donation amount</span>
    <span class="value">{{ $receipt->amount_cents === null ? 'Unavailable' : '€'.number_format($receipt->amount_cents / 100, 2, ',', '.') }}</span>
    @if (filled($receipt->project_name))
        <div style="word-wrap: break-word">{{ $receipt->project_name }}</div>
    @endif
</div>

<section class="party">
    <h2 class="label">Donor</h2>
    <p><strong>{{ $receipt->donor_full_name }}</strong></p>
    <p class="address">{{ $receipt->donor_address }}</p>
</section>

<section class="party">
    <h2 class="label">Recipient</h2>
    <p><strong>{{ $receipt->recipient_legal_name }}</strong></p>
    <p class="address">{{ $receipt->recipient_address }}</p>

    @if (filled($receipt->recipient_rsin))
        <p class="rsin">RSIN {{ $receipt->recipient_rsin }}</p>
    @endif
</section>
</body>
</html>
