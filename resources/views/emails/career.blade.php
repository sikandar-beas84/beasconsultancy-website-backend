<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>New Job Application Received</title>
  </head>
  <body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 30px 0;">
      <tr>
        <td align="center">
          <table width="600" cellpadding="0" cellspacing="0" style="background: #ffffff; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); overflow: hidden;">
            
            <!-- Header -->
            <tr>
              <td style="background-color: #007bff; color: #ffffff; padding: 20px; text-align: center;">
                <h1 style="margin: 0; font-size: 22px; line-height: 1.3;">New Job Application Received</h1>
              </td>
            </tr>

            <!-- Body -->
            <tr>
              <td style="padding: 25px; color: #333333; font-size: 16px; line-height: 1.6;">

                <p style="margin-bottom: 15px;">
                  A new job application has been submitted from the website.
                </p>

                <h3 style="color: #007bff; margin-top: 10px;">👤 Candidate Information</h3>

                <table cellpadding="6" cellspacing="0" width="100%" style="font-size: 15px;">
                  <tr>
                    <td width="40%"><strong>Name:</strong></td>
                    <td>{{ $name }}</td>
                  </tr>
                  <tr>
                    <td><strong>Email:</strong></td>
                    <td>{{ $email }}</td>
                  </tr>
                  <tr>
                    <td><strong>Phone:</strong></td>
                    <td>{{ $phone }}</td>
                  </tr>
                  <tr>
                    <td><strong>Position Applied:</strong></td>
                    <td>{{ $position }}</td>
                  </tr>
                  <!-- @if(!empty($experience))
                  <tr>
                    <td><strong>Experience:</strong></td>
                    <td>{{ $experience }} years</td>
                  </tr>
                  @endif -->
                </table>

                @if(!empty($message_body))
                <h3 style="color: #007bff; margin-top: 25px;">📝 Candidate Message</h3>
                <p style="background: #f8f9fa; padding: 10px 15px; border-radius: 5px;">
                  {!! nl2br(e($message_body)) !!}
                </p>
                @endif


                @if (!empty($attachments))
                  <hr style="border: none; border-top: 1px solid #ddd; margin: 25px 0;" />
                  <h3 style="margin-bottom: 10px; color: #007bff;">📎 Attached File(s)</h3>
                  <ul style="padding-left: 20px; margin: 0;">
                    @foreach ($attachments as $file)
                      <li style="margin-bottom: 5px; color:#007bff;">
                        {{ $file }}
                      </li>
                    @endforeach
                  </ul>
                @endif

              </td>
            </tr>

            <!-- Footer -->
            <tr>
              <td style="background-color: #f8f9fa; color: #555555; text-align: center; padding: 15px; font-size: 13px;">
                <p style="margin: 0;">This is an automated notification email.</p>
                <p style="margin: 5px 0 0;">&copy; {{ date('Y') }} BEAS Consultancy And Services Private Limited. All rights reserved.</p>
              </td>
            </tr>

          </table>
        </td>
      </tr>
    </table>
  </body>
</html>
