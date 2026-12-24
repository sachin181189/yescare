<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Certificate of Centre Tie-Up</title>

<style>
    @page {
        size: A4 landscape;
        margin: 0 !important;
    }

    @font-face {
        font-family: 'NotoSansDevanagari';
        src: url('{{ public_path("fonts/NotoSansDevanagari-Regular.ttf") }}') format('truetype');
        font-weight: normal;
    }

    @font-face {
        font-family: 'NotoSansDevanagari';
        src: url('{{ public_path("fonts/NotoSansDevanagari-Bold.ttf") }}') format('truetype');
        font-weight: bold;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    height: auto;
}
@page {
    size: A4 landscape;
    margin: 0;
}


    body {
        font-family: 'NotoSansDevanagari', DejaVu Sans, sans-serif;
        background: #ffffff;
        page-break-after: avoid;
    }

    /*
     * IMPORTANT FOR DOMPDF:
     * Everything is positioned inside this single fixed-size page.
     * No normal-flow element is allowed to create a second page.
     */
.certificate-page {
    position: relative;
    width: 297mm;
    height: 208mm; /* IMPORTANT: not 210mm */
    margin: 0;
    padding: 0;
    overflow: hidden;
    background: #fff;
    border: 1mm solid #69ad35;

    page-break-after: avoid;
    page-break-inside: avoid;
}

    .inner-border {
        position: absolute;
        left: 7mm;
        top: 7mm;
        width: 283mm;
        height: 196mm;
        border: 0.55mm solid #28568e;
        border-radius: 5mm;
    }

    /* Orange corner decorations */
    .corner {
        position: absolute;
        width: 0;
        height: 0;
        z-index: 10;
    }

    .corner-tl {
        left: 2mm;
        top: 2mm;
        border-right: 0 solid transparent;
        border-bottom: 6mm solid #f58220;
        border-left: 6mm solid transparent;
    }

    .corner-tr {
        right: 2mm;
        top: 2mm;
        border-left: 0 solid transparent;
        border-bottom: 6mm solid #f58220;
        border-right: 6mm solid transparent;
    }

    .corner-bl {
        left: 2mm;
        bottom: 2mm;
        border-right: 0 solid transparent;
        border-top: 6mm solid #f58220;
        border-left: 6mm solid transparent;
    }

    .corner-br {
        right: 2mm;
        bottom: 2mm;
        border-left: 0 solid transparent;
        border-top: 6mm solid #f58220;
        border-right: 6mm solid transparent;
    }

    .logo {
        position: absolute;
        top: 13mm;
        left: 110.5mm;
        width: 76mm;
        height: auto;
    }

    .orange-line {
        position: absolute;
        top: 48mm;
        left: 110mm;
        width: 77mm;
        height: 0.7mm;
        background: #f58220;
    }

    .title {
        position: absolute;
        top: 54mm;
        left: 0;
        width: 100%;
        text-align: center;
        color: #28568e;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 25px;
        font-weight: bold;
        line-height: 1.2;
    }

    .title-hi {
        margin-top: 1.5mm;
        color: #5ca532;
        font-family: 'NotoSansDevanagari', DejaVu Sans, sans-serif;
        font-size: 16px;
        font-weight: bold;
    }

    .intro {
        position: absolute;
        top: 82mm;
        left: 0;
        width: 100%;
        text-align: center;
        color: #666;
        font-size: 16px;
        line-height: 1.5;
    }

    .member-name {
        margin-top: 2mm;
        color: #111;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 24px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .description {
        margin-top: 2mm;
        color: #555;
        font-size: 16px;
    }

    .description-hi {
        margin-top: 1mm;
        color: #555;
        font-size: 13px;
    }

    /* Detail boxes - fixed positions instead of table/flex */
    .detail-box {
        position: absolute;
        top: 130mm;
        width: 62mm;
        height: 16mm;
        border-radius: 5mm;
        text-align: center;
        padding-top: 3mm;
    }

    .plan {
        left: 51mm;
        background: #eef7e6;
        border: 0.35mm solid #d0e3bb;
    }

    .id {
        left: 117.5mm;
        background: #fff0dc;
        border: 0.35mm solid #f0d5aa;
    }

    .date {
        left: 184mm;
        background: #e8f2fb;
        border: 0.35mm solid #c7ddec;
    }

    .detail-label {
        font-size: 8px;
        font-weight: bold;
        letter-spacing: 0.5px;
        color: #617052;
    }

    .id .detail-label {
        color: #806b4e;
    }

    .date .detail-label {
        color: #607891;
    }

    .detail-value {
        margin-top: 1mm;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 14px;
        font-weight: bold;
        color: #416d27;
    }

    .id .detail-value {
        color: #6e5635;
    }

    .date .detail-value {
        color: #2d557b;
    }

.signature {
    position: absolute;
    left: 19mm;
    top: 174mm;
    width: 38mm;
    height: 22mm;
}

    .signature img {
        display: block;
        width: 24mm;
        height: 10mm;
        margin: 0 auto -1mm auto;
        object-fit: contain;
    }

    .signature-line {
        width: 100%;
        border-top: 0.3mm solid #222;
    }

    .signature-name {
        margin-top: 1mm;
        font-size: 12px;
        font-weight: bold;
    }

    .signature-role {
        font-size: 11px;
    }

.seal {
    position: absolute;
    right: 21mm;
    top: 171mm;
    width: 25mm;
    height: 25mm;
}
</style>
</head>

<body>

<div class="certificate-page">

    <div class="inner-border"></div>

    <div class="corner corner-tl"></div>
    <div class="corner corner-tr"></div>
    <div class="corner corner-bl"></div>
    <div class="corner corner-br"></div>

    <img class="logo"
         src="{{ public_path('assets/yes/yes_care_logo.png') }}"
         alt="Yes Care Foundation">

    <div class="orange-line"></div>

    <div class="title">
        CERTIFICATE OF CENTRE TIE-UP
        <!-- <div class="title-hi">सदस्यता प्रमाण पत्र</div> -->
    </div>

    <div class="intro">
        This certifies that 
        <!-- / यह प्रमाणित करता है कि -->

        <div class="member-name" style="text-transform: uppercase;">
            {{ $centre->centre_name ?? '' }}
        </div>

        <div class="description">
            is an officially registered and authenticated with Yes Care Foundation.
        </div>

<!--         <div class="description-hi">
            येस केयर फाउंडेशन के एक आधिकारिक पंजीकृत और प्रमाणित सदस्य हैं।
        </div> -->
    </div>

    <div class="detail-box plan">
        <div class="detail-label">CENTRE NAME</div>
        <div class="detail-value">
            {{ $centre->centre_name ?? 'NA' }}
        </div>
    </div>

    <div class="detail-box id">
        <div class="detail-label">CENTRE CODE</div>
        <div class="detail-value">
            {{ $centre->centre_code ?? 'NA' }}
        </div>
    </div>

    <div class="detail-box date">
        <div class="detail-label">DATE ISSUED</div>
        <div class="detail-value">
            {{ isset($centre->created_at) ? \Carbon\Carbon::parse($centre->created_at)->format('d F Y') : '' }}
        </div>
    </div>

    <table style="width:100%">
      <tr>
        <th>
            <div class="signature">
                <img src="{{ public_path('assets/yes/signature.png') }}" alt="Signature">
                <div class="signature-line"></div>
                <div class="signature-name">Dr.R.K.</div>
                <div class="signature-role">(Founder)</div>
            </div>
        </th>
        <th><img class="seal"
         src="{{ public_path('assets/yes/stamp.png') }}"
         alt="Yes Care Foundation Seal"></th>
      </tr>
    </table>

<!--     <img class="seal"
         src="{{ public_path('assets/yes/stamp.png') }}"
         alt="Yes Care Foundation Seal"> -->

</div>

</body>
</html>