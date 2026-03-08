<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Certificate of Indigency Request Confirmation</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, sans-serif; background-color:#f4f6f9;">
    
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9; padding:20px 0;">
        <tr>
            <td align="center">
                
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; padding:30px;">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" style="padding-bottom:20px;">
                            <h2 style="margin:0; color:#2c3e50;">Certificate of Indigency Request Submitted</h2>
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="color:#333; font-size:15px; line-height:1.6;">
                            <p>Hello <strong>{{ $fullName }}</strong>,</p>
                            <p>
                                Your Certificate of Indigency request has been successfully submitted.
                                Below are the details of your request:
                            </p>
                        </td>
                    </tr>

                    <!-- Details Box -->
                    <tr>
                        <td style="background:#f8f9fa; padding:15px; border-radius:6px; font-size:14px; color:#333;">
                            <p style="margin:5px 0;"><strong>Reference Number:</strong> {{ $referenceNumber }}</p>
                            <p style="margin:5px 0;"><strong>Status:</strong> {{ $status }}</p>
                        </td>
                    </tr>

                    <!-- Button -->
                    <tr>
                        <td align="center" style="padding:25px 0;">
                            <a href="http://localhost:3000/sub-system-2/track-bid" 
                               style="background-color:#3498db; color:#ffffff; padding:12px 25px; 
                                      text-decoration:none; border-radius:5px; font-size:14px; 
                                      display:inline-block;">
                                Track Your Request
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="font-size:13px; color:#777; text-align:center; padding-top:20px;">
                            <p style="margin:0;">
                                If you have any questions, please contact your barangay office.
                            </p>
                            <p style="margin:5px 0 0 0;">Thank you for using our service.</p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>