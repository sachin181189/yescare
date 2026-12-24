
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Donation Certificate</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Georgia, "Times New Roman", serif;
            color: #163b70;
            background: #ffffff;
        }

        .certificate {
            width: 297mm;
            height: 210mm;
            padding: 9mm;
            background: #fff;
        }

        .border {
            width: 100%;
            height: 192mm;
            border: 2px solid #c99a35;
            padding: 12mm 16mm;
            outline: 1px solid #e3c77d;
            outline-offset: -5px;
            position: relative;
        }

        .header {
            width: 100%;
            border-collapse: collapse;
        }

        .organization {
            font-family: Arial, sans-serif;
            font-size: 25px;
            font-weight: bold;
            color: #123b76;
        }

        .tagline {
            font-family: Arial, sans-serif;
            font-size: 10px;
            letter-spacing: 2px;
            margin-top: 7px;
        }

        .quote {
            font-size: 15px;
            font-style: italic;
            text-align: right;
            line-height: 1.5;
        }

        .certificate-no {
            font-family: Arial, sans-serif;
            font-size: 10px;
            text-align: right;
            margin-top: 12px;
        }

        .content {
            text-align: center;
            padding-top: 10mm;
        }

        .heading {
            font-size: 39px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #123b76;
        }

        .divider {
            width: 120px;
            border-top: 2px solid #c99a35;
            margin: 9px auto 15px;
        }

        .subheading {
            font-size: 35px;
            font-weight: bold;
            letter-spacing: 4px;
            color: #b48627;
        }

        .gold-line {
            width: 45mm;
            border-top: 2px solid #c99a35;
            margin: 12px auto;
        }

        .intro {
            font-size: 19px;
            margin-top: 12px;
        }

        .donor-name {
            font-size: 32px;
            font-style: italic;
            font-weight: bold;
            margin: 12px 0;
            color: #163b70;
        }

        .amount {
            font-size: 28px;
            font-weight: bold;
            color: #b48627;
            margin: 12px 0;
        }

        .description {
            font-size: 18px;
            line-height: 1.7;
            width: 220mm;
            margin: 10px auto;
        }

        .thanks {
            font-size: 23px;
            font-style: italic;
            margin-top: 14px;
        }

        .footer {
            position: absolute;
            bottom: 13mm;
            left: 16mm;
            right: 16mm;
            width: 235mm;
            border-collapse: collapse;
        }

        .footer td {
            font-size: 13px;
            vertical-align: bottom;
        }

        .signature {
            text-align: center;
            width: 65mm;
        }

        .signature-line {
            border-top: 1px solid #163b70;
            padding-top: 7px;
            font-family: Arial, sans-serif;
            font-weight: bold;
        }

        .bottom-note {
            position: absolute;
            bottom: 3mm;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #777;
        }

        .watermark {
            position: absolute;
            right: 20mm;
            top: 70mm;
            font-size: 95px;
            color: #f5f1e8;
        }
    </style>
</head>

<body>

<div class="certificate">

    <div class="border">

        <div class="watermark">♡</div>

        <table class="header">
            <tr>
                <td width="60%">
                    <div class="organization">
                        Yes Care Foundation
                    </div>

                    <div class="tagline">
                        HEALTH | SUPPORT | BETTER TOMORROW
                    </div>
                </td>

                <td width="40%" class="quote">
                    "Small acts of kindness<br>
                    make a big difference."
                </td>
            </tr>
        </table>

        <div class="certificate-no">
            <strong>Certificate No:</strong>
            {{ data_get($data, 'certificate_no', 'N/A') }}
        </div>

        <div class="content">

            <div class="heading">
                CERTIFICATE
            </div>

            <div class="divider"></div>

            <div class="subheading">
                OF DONATION
            </div>

            <div class="gold-line"></div>

            <div class="intro">
                This is to certify that
            </div>

            <div class="donor-name">
                {{ data_get($data, 'donor_name', 'N/A') }}
            </div>

            <div class="intro">
                has generously donated
            </div>

            <div class="amount">
                ₹{{ data_get($data, 'amount', 'N/A') }}
            </div>

            <div class="description">
                to Yes Care Foundation. Your generous contribution
                supports our mission to build a healthier and brighter
                future for the community.
            </div>

            <div class="thanks">
                Thank you for your valuable support!
            </div>

        </div>

        <table class="footer">
            <tr>
                <td width="65%">
                    <strong>Date:</strong>
                    {{ data_get($data, 'donation_date', 'N/A') }}

                    <br><br>

                    <strong>Transaction ID:</strong>
                    {{ data_get($data, 'transaction_id', 'N/A') }}
                </td>

                <td width="35%" class="signature">
                    <div class="signature-line">
                        Authorized Signatory
                    </div>

                    <div style="margin-top: 5px;">
                        Yes Care Foundation
                    </div>
                </td>
            </tr>
        </table>

        <div class="bottom-note">
            Thank you for helping us make a difference.
        </div>

    </div>

</div>

</body>
</html>
