<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $subject }}</title>
  </head>
  <body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 30px 0;">
      <tr>
        <td align="center">
          <table width="600" cellpadding="0" cellspacing="0" style="background: #ffffff; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); overflow: hidden;">
            
            <!-- Header -->
            <tr>
              <td style="background-color: #007bff; color: #ffffff; padding: 20px; text-align: center;">
                <h1 style="margin: 0; font-size: 22px; line-height: 1.3;">{{ $subject }}</h1>
              </td>
            </tr>

            <!-- Body -->
            <tr>
              <td style="padding: 25px; color: #333333; font-size: 16px; line-height: 1.6;">
                <p style="margin-bottom: 15px;">
                  {!! nl2br(e($body)) !!}
                </p>
                <p>We have successfully received your application and our recruitment team will review your profile.  
                  If your qualifications match our requirements, we will contact you for the next steps.</p>
              </td>
            </tr>

            <!-- Footer -->
            <tr>
              <td style="background-color: #f8f9fa; color: #555555; text-align: center; padding: 15px; font-size: 13px;">
                <p style="margin: 0;">This email was sent automatically by the system.</p>
                <p style="margin: 5px 0 0;">&copy; {{ date('Y') }} BEAS Consultancy And Services Private Limited. All rights reserved.</p>
              </td>
            </tr>

          </table>
        </td>
      </tr>
    </table>
  </body>
</html>
