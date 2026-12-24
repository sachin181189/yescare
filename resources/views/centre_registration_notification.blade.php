
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centre Details</title>
</head>

<body style="margin:0; padding:0; background:#f3f5f9; font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background:#f3f5f9; padding:25px 10px;">

<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" border="0"
       style="max-width:600px; width:100%; background:#ffffff; border-radius:8px; overflow:hidden;">

    <!-- Header -->
    <tr>
        <td align="center"
            style="background:#087c69; padding:25px 15px; color:#ffffff;">

            <h2 style="margin:0; font-size:23px;">
                YES CARE FOUNDATION
            </h2>

            <p style="margin:8px 0 0; font-size:13px;">
                Dedicated Institute for Diabetic Patients
            </p>

        </td>
    </tr>

    <!-- Greeting -->
    <tr>
        <td style="padding:25px 25px 10px;">

            <h2 style="color:#222; margin:0 0 12px; font-size:21px;">
                Centre Registration Confirmation
            </h2>
        </td>
    </tr>

    <!-- Booking Status -->
    <tr>
        <td style="padding:10px 25px 20px;">

            <table width="100%" cellpadding="0" cellspacing="0"
                   style="background:#e9f8f2; border:1px solid #b9e6d2; border-radius:5px;">

                <tr>
                    <td style="padding:15px; text-align:center;">

                        <p style="margin:0; color:#168052; font-size:13px;">
                            CENTRE NAME
                        </p>

                        <h3 style="margin:7px 0 0; color:#168052;">
                            {{ data_get($data, 'centre_name', 'Success') }}
                        </h3>

                    </td>
                </tr>

            </table>

        </td>
    </tr>

    <!-- Booking Details -->
    <tr>
        <td style="padding:0 25px 20px;">

            <h3 style="font-size:16px; color:#087c69; border-bottom:2px solid #087c69; padding-bottom:10px;">
                Centre Details
            </h3>

            <table width="100%" cellpadding="10" cellspacing="0"
                   style="font-size:14px; color:#444;">

                <tr>
                    <td style="border-bottom:1px solid #eee;">Centre code</td>
                    <td align="right" style="border-bottom:1px solid #eee;">
                        {{ data_get($data, 'centre_code', 'N/A') }}
                    </td>
                </tr>

                <tr>
                    <td style="border-bottom:1px solid #eee;">Email</td>
                    <td align="right" style="border-bottom:1px solid #eee;">
                        {{ data_get($data, 'email', 'N/A') }}
                    </td>
                </tr>

                <tr>
                    <td style="border-bottom:1px solid #eee;">Centre Owner Name</td>
                    <td align="right" style="border-bottom:1px solid #eee;">
                        {{ data_get($data, 'centre_owner_name', 'N/A') }}
                    </td>
                </tr>

                <tr>
                    <td style="border-bottom:1px solid #eee;">Phone</td>
                    <td align="right" style="border-bottom:1px solid #eee;">
                        {{ data_get($data, 'phone', 'N/A') }}
                    </td>
                </tr>

                <tr>
                    <td style="border-bottom:1px solid #eee;">Type</td>
                    <td align="right" style="border-bottom:1px solid #eee;">
                        {{ data_get($data, 'type', 'N/A') }}
                    </td>
                </tr>

                <tr>
                    <td>Centre Type</td>
                    <td align="right">
                        <strong>{{ data_get($data, 'service_type', 'N/A') }}</strong>
                    </td>
                </tr>

                <tr>
                    <td>Address</td>
                    <td align="right">
                        <strong>{{ data_get($data, 'address', 'N/A') }}</strong>
                    </td>
                </tr>

            </table>

        </td>
    </tr>

    <!-- Footer -->
    <tr>
        <td align="center"
            style="background:#f7f9fa; padding:22px 20px;">

            <p style="font-size:14px; color:#444; margin:0 0 10px;">
                Thank you for trusting Yes Care Foundation.
            </p>

            <p style="font-size:13px; color:#087c69; margin:0 0 10px;">
                Your Health, Our Priority
            </p>

            <p style="font-size:12px; color:#777; margin:0;">
                Yes Care Foundation<br>
                <a href="https://yescarefoundation.org"
                   style="color:#087c69; text-decoration:none;">
                    www.yescarefoundation.org
                </a>
            </p>

            <p style="font-size:11px; color:#999; margin:15px 0 0;">
                This is an automated email. Please do not reply.
            </p>

        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>
