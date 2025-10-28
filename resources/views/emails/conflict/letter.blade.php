<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Conflict Letter</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; background-color: #f7f7f7; padding: 20px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; padding: 30px; border-radius: 8px;">
        <tr>
            <td>
                <h2 style="color: #333;">Conflict Letter</h2>

                <p>Dear {{ $recipientName }},</p>

                <p>Please find the attached conflict letter regarding your case. This document contains important information related to potential conflicts of interest.</p>

                <p>If you have any questions or concerns, please feel free to contact us.</p>

                <p>Best regards,<br>
                {{ config('app.name') }}</p>
            </td>
        </tr>
    </table>
</body>
</html>
