<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Password Recovery OTP</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6f8;
      color: #333;
      margin: 0;
      padding: 0;
    }

    table {
      max-width: 640px;
      width: 100%;
      margin: 24px auto;
      background-color: #ffffff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
      border-collapse: collapse;
    }

    td {
      padding: 20px;
    }

    .logo {
      text-align: center;
      background: linear-gradient(to bottom, rgba(37, 99, 235, 0.15), rgba(37, 99, 235, 0.05));
      padding: 20px 20px;
    }

    .logo img {
      max-width: 180px;
      height: auto;
    }

    h3 {
      font-size: 20px;
      margin-bottom: 16px;
      color: #222;
    }

    p {
      font-size: 15px;
      line-height: 1.6;
      color: #555;
      margin: 12px 0;
    }

    .otp-box {
      background-color: #f8f9fa;
      border: 2px dashed #2563eb;
      border-radius: 8px;
      padding: 20px;
      text-align: center;
      margin: 24px 0;
    }

    .otp-code {
      font-size: 32px;
      font-weight: bold;
      color: #2563eb;
      letter-spacing: 8px;
      font-family: 'Courier New', monospace;
    }

    .warning {
      background-color: #fef3c7;
      border-left: 4px solid #f59e0b;
      padding: 12px;
      margin: 16px 0;
      border-radius: 4px;
    }

    .warning p {
      margin: 0;
      font-size: 14px;
      color: #92400e;
    }
  </style>
</head>

<body>
  <table>
    <tr>
      <td class="logo">
        <img src="{{ asset('assets/images/layout/logo.svg') }}" alt="Logo" />
      </td>
    </tr>
    <tr>
      <td>
        <h3>Password Recovery OTP</h3>
        <p>Hello {{ $full_name }},</p>
        <p>You have requested to reset your password. Please use the following OTP to verify your identity:</p>

        <div class="otp-box">
          <div class="otp-code">{{ $otp }}</div>
        </div>

        <div class="warning">
          <p><strong>Important:</strong> This OTP will expire in 10 minutes. Do not share this code with anyone.</p>
        </div>

        <p>If you did not request this password reset, please ignore this email or contact support if you have concerns.</p>

        <p>Best regards,<br />Doctor Appointment System</p>
      </td>
    </tr>
  </table>
</body>

</html>

