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
    height: 210mm;
    margin: 0;
    padding: 0;
}

body {
    font-family: DejaVu Sans, sans-serif;
    background: #fff;
}

/* ========================================
   A4 FULL PAGE
======================================== */

.id-card {
    width: 297mm;
    height: 204mm; /* intentionally less than A4 height */
    
    margin: 1.5mm auto;

    border: 1.2mm solid #58aa2c;
    border-radius: 4mm;

    overflow: hidden;
    background: #fff;

    position: relative;
}

/* ========================================
   TOP BAR
======================================== */

.top-bar {
    height: 4mm;
    background: #58aa2c;
}

/* ========================================
   HEADER
======================================== */

.header {
    height: 32mm;
    padding: 5mm 10mm;

    border-bottom: 0.4mm solid #d9d9d9;
}

.logo-box {
    width: 130mm;
    vertical-align: middle;
}

.logo {
    width: 90mm;
    height: auto;
}

.header-right {
    text-align: right;
    vertical-align: middle;
}

.card-title {
    font-size: 19pt;
    font-weight: bold;
    color: #0757a8;
    letter-spacing: 1px;
}

.card-subtitle {
    font-size: 11pt;
    color: #58aa2c;
    margin-top: 2mm;
    font-weight: bold;
}

/* ========================================
   MAIN CONTENT
======================================== */

.main-content {
    height: 95mm;
    padding: 8mm 12mm 5mm 12mm;
}

/* ========================================
   PHOTO
======================================== */

.photo-column {
    width: 68mm;
    vertical-align: top;
    text-align: center;
}

.photo-wrapper {
    width: 57mm;
    height: 67mm;

    border: 0.8mm solid #58aa2c;
    padding: 1.5mm;

    background: #f7f7f7;

    margin: 0 auto;
}

.worker-photo {
    width: 52mm;
    height: 62mm;

    object-fit: cover;
}

/* ========================================
   DETAILS
======================================== */

.details-column {
    width: 150mm;
    padding-left: 9mm;
    vertical-align: top;
}

.worker-name {
    font-size: 24pt;
    font-weight: bold;
    color: #0757a8;

    text-transform: uppercase;

    margin-bottom: 3mm;
}

.designation {
    display: inline-block;

    font-size: 13pt;
    font-weight: bold;

    color: #fff;
    background: #58aa2c;

    padding: 2.5mm 6mm;

    margin-bottom: 5mm;
}

.detail-table {
    width: 100%;
    border-collapse: collapse;
}

.detail-table td {
    font-size: 12pt;
    padding-bottom: 3.5mm;

    vertical-align: top;
}

.detail-label {
    width: 45mm;
    color: #777;
    font-weight: bold;
}

.detail-value {
    color: #222;
    font-weight: bold;
}

/* ========================================
   ORGANIZATION
======================================== */

.id-badge {
    margin-top: 2mm;

    background: #f1f7ed;
    border-left: 1.2mm solid #58aa2c;

    padding: 3mm 5mm;

    font-size: 11pt;
}

.id-badge strong {
    color: #0757a8;
}

/* ========================================
   FOOTER
======================================== */

.footer {
    height: 40mm;

    border-top: 0.4mm solid #d9d9d9;

    padding: 4mm 12mm;

    vertical-align: bottom;
}

.footer-left {
    width: 100%;
    vertical-align: bottom;
}

.footer-right {
    width: 20%;
    vertical-align: bottom;
    text-align: right;
}

/* ========================================
   SIGNATURE
======================================== */

.signature-text {
    height: 24mm;
}

.signature-text img {
    width: 31mm !important;
    height: auto;
    margin-left: 13mm !important;
}

.signature-line {
    width: 58mm;

    border-top: 0.4mm solid #333;

    font-size: 9pt;

    color: #555;

    text-align: center;

    padding-top: 1.5mm;
}

.signature-line p {
    margin: 0;
}

/* ========================================
   SEAL
======================================== */

.seal {
    width: 30mm;
    height: 30mm;

    object-fit: contain;
}

/* ========================================
   BOTTOM BAR
======================================== */

.bottom-bar {
    position: absolute;

    bottom: 0;
    left: 0;

    width: 100%;
    height: 4mm;

    background: #58aa2c;
}


    </style>
</head>


<body>

<div class="id-card">

    <!-- TOP GREEN BAR -->
    <div class="top-bar"></div>


    <!-- ================= HEADER ================= -->

    <table class="header" width="100%" cellpadding="0" cellspacing="0">

        <tr>

            <td class="logo-box">

                <img
                    src="{{ public_path('assets/yes/yes_care_logo.png') }}"
                    class="logo"
                    alt="YES Care Foundation"
                >

            </td>


            <td class="header-right">

                <div class="card-title">
                    @if($member->user_type == 2)
                    HEALTH WORKER
                    @elseif($member->user_type == 4)
                    FIELD WORKER
                    @else
                    MEMBER
                    @endif
                </div>

                <div class="card-subtitle">
                    IDENTITY CARD
                </div>

            </td>

        </tr>

    </table>


    <!-- ================= MAIN CONTENT ================= -->

    <div class="main-content">

        <table width="100%" cellpadding="0" cellspacing="0">

            <tr>

                <!-- PHOTO -->

                <td class="photo-column">

                    <div class="photo-wrapper">

                        <img
                            src="{{ !empty($member->image)
                            ? public_path('yes/profile_image/' . $member->image)
                            : public_path('assets/yes/default.png') }}"
                            class="worker-photo"
                            alt="Field Worker"
                        >

                    </div>

                </td>


                <!-- DETAILS -->

                <td class="details-column">

                    <div class="worker-name">
                       {{ $member->fname}}
                    </div>


                    <div class="designation">
                    @if($member->user_type == 2)
                    Health Worker
                    @elseif($member->user_type == 4)
                    Field Worker
                    @else
                    Member
                    @endif
                        
                    </div>


                    <table class="detail-table">

                        <tr>

                            <td class="detail-label">
                                Employee ID
                            </td>
                            <td class="detail-value">
                                @if($member->user_type == 2)
                                : HW-@php echo $member->city."-".$member->phone @endphp
                                @elseif($member->user_type == 4)
                                : FW-@php echo $member->city."-".$member->phone @endphp
                                @else
                                : YES-MEM-@php echo $member->id @endphp
                                @endif
                            </td>

                        </tr>


                        <tr>

                            <td class="detail-label">
                                Mobile
                            </td>

                            <td class="detail-value">
                                : {{ $member->phone}}
                            </td>

                        </tr>

                    </table>


                    <div class="id-badge">

                        <strong>
                            Organization
                        </strong>

                        : YES Care Foundation

                    </div>

                </td>

            </tr>

        </table>

    </div>


    <!-- ================= FOOTER ================= -->

    <table class="footer" width="100%" cellpadding="0" cellspacing="0">

        <tr>

            <!-- DIRECTOR -->

            <td class="footer-left">

                <div class="signature-text">
                    <img src="{{ public_path('assets/yes/signature.png') }}" alt="Signature" style="width: 50px;margin-left: 14px;">
                </div>

                <div class="signature-line">
                    <p style="margin: 0;">Dr.R.K.</p>
                    <p style="margin:0;">(Founder)</p>
                </div>

            </td>


            <!-- SEAL -->

            <td class="footer-right">

                <table width="100%" cellpadding="0" cellspacing="0">

                    <tr>

                        <td>

                            <img
                                src="{{ public_path('assets/yes/stamp.png') }}"
                                class="seal"
                                alt="Official Seal"
                            >

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>


    <!-- BOTTOM BLUE BAR -->

    <div class="bottom-bar"></div>

</div>

</body>

</html>