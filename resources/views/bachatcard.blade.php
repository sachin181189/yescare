<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 297mm;
            height: 205mm;
            margin: 0;
            padding: 0;
            background: #FDFBF6;
            font-family: DejaVu Sans, sans-serif;
        }

        .certificate {
            position: relative;
            width: 297mm;
            height: 205mm;
            overflow: hidden;
            background: #FDFBF6;
            border: 6px solid #5FA836;
        }

        /* Corner Decorations */
        .corner {
            position: absolute;
            width: 0;
            height: 0;
            z-index: 20;
        }

        .corner-tl {
            top: 0;
            left: 0;
            border-top: 18px solid #F7931E;
            border-right: 18px solid transparent;
        }

        .corner-tr {
            top: 0;
            right: 0;
            border-top: 18px solid #F7931E;
            border-left: 18px solid transparent;
        }

        .corner-bl {
            bottom: 0;
            left: 0;
            border-bottom: 18px solid #F7931E;
            border-right: 18px solid transparent;
        }

        .corner-br {
            bottom: 0;
            right: 0;
            border-bottom: 18px solid #F7931E;
            border-left: 18px solid transparent;
        }

        /* Inner Border */
        .inner {
            position: absolute;
            top: 6mm;
            left: 6mm;
            right: 6mm;
            bottom: 6mm;

            border: 2px solid #1B4C9C;
            border-radius: 12px;

            background: #FDFBF6;
            overflow: hidden;
        }

        /* Logo */
        .header {
            position: absolute;
            top: 5mm;
            left: 0;
            right: 0;
            height: 27mm;
            text-align: center;
        }

        .logo {
            height: 21mm;
            width: auto;
            max-width: 90%;
            object-fit: contain;
        }

        .orange-line {
            width: 75mm;
            height: 1px;
            background: #F7931E;
            margin: 1mm auto 0;
        }

        /* Title */
        .title-section {
            position: absolute;
            top: 33mm;
            left: 0;
            right: 0;
            height: 23mm;
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 1mm 4mm;
            border-radius: 10mm;

            background: #E8F5EC;
            border: 1px solid #A7D7B5;

            color: #166534;
            font-size: 8pt;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .title {
            margin: 2mm 0 0 0;

            color: #1B4C9C;
            font-size: 19pt;
            font-weight: bold;
            letter-spacing: 1px;

            text-transform: uppercase;
        }

        /* Recipient */
        .recipient-section {
            position: absolute;
            top: 57mm;
            left: 0;
            right: 0;
            height: 43mm;
            text-align: center;
        }

        .certifies {
            margin: 0 0 2mm 0;
            font-size: 8.5pt;
            color: #64748b;
        }

        .recipient {
            margin: 0;

            font-family: DejaVu Serif, serif;
            font-size: 24pt;
            font-weight: bold;

            color: #0f172a;
            letter-spacing: 0.5px;
        }

        .recipient-line {
            width: 70mm;
            height: 1px;
            margin: 2mm auto;

            background: #cbd5e1;
        }

        .description {
            width: 175mm;
            margin: 0 auto;

            font-size: 8.5pt;
            line-height: 1.4;

            color: #475569;
        }

        /* Membership Information */
        .cards {
            position: absolute;

            left: 10mm;
            right: 10mm;
            top: 105mm;

            height: 24mm;

            display: table;
            width: calc(100% - 20mm);

            table-layout: fixed;
            border-spacing: 2mm 0;
        }

        .card {
            display: table-cell;
            vertical-align: middle;

            text-align: center;

            height: 24mm;
            padding: 2mm;

            border-radius: 8px;
        }

        .card-plan {
            background: #EAF3DE;
            border: 1px solid #C3E0A3;
            color: #27500A;
        }

        .card-id {
            background: #FAEEDA;
            border: 1px solid #F2D29D;
            color: #633806;
        }

        .card-validity {
            background: #FEF3C7;
            border: 1px solid #FCD34D;
            color: #92400E;
        }

        .card-issued {
            background: #E6F1FB;
            border: 1px solid #B8D6F4;
            color: #0C447C;
        }

        .card-renewal {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
        }

        .card-label {
            display: block;

            font-size: 6.5pt;
            font-weight: bold;
            letter-spacing: 0.5px;

            text-transform: uppercase;

            margin-bottom: 1.5mm;
        }

        .card-value {
            display: block;

            font-size: 8pt;
            font-weight: bold;

            white-space: nowrap;
        }

        .mono {
            font-family: DejaVu Sans Mono, monospace;
        }

        /* Footer */
        .footer {
            position: absolute;

            left: 12mm;
            right: 12mm;
            bottom: 15mm;

            height: 35mm;
        }

        /* Signature */
        .signature {
            position: absolute;

            left: 0;
            bottom: 0;

            width: 43mm;

            text-align: center;
        }

        .signature-img {
            display: block;

            height: 10mm;
            width: auto;
            max-width: 38mm;

            margin: 0 auto -1mm;

            object-fit: contain;
        }

        .signature-line {
            width: 35mm;
            height: 1px;

            margin: 0 auto 1.5mm;

            background: #1e293b;
        }

        .founder {
            display: block;

            font-size: 8pt;
            font-weight: bold;

            color: #0f172a;
        }

        .founder-title {
            display: block;

            font-size: 7pt;

            color: #64748b;
        }

        /* Verification */
        .verification {
            position: absolute;

            left: 50%;
            bottom: 4mm;

            transform: translateX(-50%);

            font-family: DejaVu Sans Mono, monospace;

            font-size: 6.5pt;
            letter-spacing: 0.5px;

            color: #94a3b8;

            white-space: nowrap;
        }

        /* Stamp */
        .stamp {
            position: absolute;

            right: 0;
            bottom: -1mm;

            width: 32mm;
            height: 32mm;

            object-fit: contain;

            transform: rotate(-13deg);
        }
    </style>
</head>

<body>

<div class="certificate">

    <!-- Corners -->
    <div class="corner corner-tl"></div>
    <div class="corner corner-tr"></div>
    <div class="corner corner-bl"></div>
    <div class="corner corner-br"></div>

    <div class="inner">

        <!-- Logo -->
        <div class="header">

            <img
                src="{{ public_path('assets/yes/yes_care_logo.png') }}"
                class="logo"
                alt="Yes Care Foundation"
            >

            <div class="orange-line"></div>

        </div>


        <!-- Title -->
        <div class="title-section">

            <div class="badge">
                BACHAT CARD
            </div>

            <h1 class="title">
                CERTIFICATE OF MEMBERSHIP
            </h1>

        </div>


        <!-- Recipient -->
        <div class="recipient-section">

            <p class="certifies">
                This certifies that
            </p>

            <h2 class="recipient" style="text-transform: uppercase;">
                {{ $member->fname ?? '' }}
            </h2>

            <div class="recipient-line"></div>

            <p class="description">
                is an officially registered and authenticated Bachat Card member
                of Yes Care Foundation.
            </p>

        </div>


        <!-- Membership Cards -->
        <div class="cards">

            <div class="card card-plan">

                <span class="card-label">
                    Membership Plan
                </span>

                <span class="card-value">
                    Bachat Card
                </span>

            </div>


            <div class="card card-id">

                <span class="card-label">
                    Member / Card ID
                </span>

                <span class="card-value mono">
                    {{ $member->phone ?? '' }}
                </span>

            </div>


            <div class="card card-validity">

                <span class="card-label">
                    Validity Period
                </span>

                <span class="card-value">
                    1 Month (31 Days Only)
                </span>

            </div>


            <div class="card card-issued">

                <span class="card-label">
                    Date Issued
                </span>

                <span class="card-value">
                    {{ isset($member->issued_date) ? \Carbon\Carbon::parse($member->issued_date)->format('d F Y') : '' }}
                </span>

            </div>


            <div class="card card-renewal">

                <span class="card-label">
                    Renewal Due
                </span>

                <span class="card-value">
                    {{ isset($member->issued_date) ? \Carbon\Carbon::parse($member->issued_date)->addDays(31)->format('d F Y') : '' }}
                </span>

            </div>

        </div>


        <!-- Footer -->
        <div class="footer">

            <!-- Signature -->
            <div class="signature">

                <img
                    src="{{ public_path('assets/yes/signature.png') }}"
                    class="signature-img"
                    alt="Signature"
                >

                <div class="signature-line"></div>

                <span class="founder">
                    Dr.R.K.
                </span>

                <span class="founder-title">
                    (Founder)
                </span>

            </div>


            <!-- Verification -->
            <div class="verification">
                YES CARE FOUNDATION CERTIFIED
            </div>


            <!-- Stamp -->
            <img
                src="{{ public_path('assets/yes/stamp.png') }}"
                class="stamp"
                alt="Yes Care Foundation Official Stamp"
            >

        </div>

    </div>

</div>

</body>
</html>