<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Welcome to Doctor Appointment</title>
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
            margin: 0 0 16px;
            color: #555;
        }

        .btn-primary {
            display: inline-block;
            margin-top: 20px;
            background-color: #2563eb;
            color: #fff !important;
            padding: 12px 28px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
        }

        .btn-primary:hover {
            background-color: #1e4fc2;
        }

        .footer {
            text-align: center;
            font-size: 14px;
            color: #888;
            padding: 30px 20px;
            background: linear-gradient(to top, rgba(37, 99, 235, 0.15), rgba(37, 99, 235, 0.05));
        }

        .footer a {
            color: #2563eb;
            text-decoration: none;
        }

        .credentials-box {
            background: #f1f5f9;
            padding: 14px 18px;
            border-radius: 6px;
            border-left: 4px solid #2563eb;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .credentials-box strong {
            color: #222;
        }
    </style>
</head>

<body>
    <table>
        <!-- Logo -->
        <tr>
            <td class="logo">
                <a href="{{ url('/') }}" target="_blank">
                    <img src="{{ asset('assets/images/layout/logo.png') }}" alt="Doctor Appointment Logo" />
                </a>
            </td>
        </tr>

        <!-- Content -->
        <tr>
            <td>
                <h3>Hello {{ $full_name }},</h3>

                <p>
                    Your <strong>Doctor Appointment</strong> account has been successfully created.
                    Use the login details below to access your dashboard.
                </p>

                <!-- Credentials -->
                <div class="credentials-box">
                    <p><strong>Email:</strong> {{ $email }}</p>
                    <p><strong>Temporary Password:</strong> {{ $password }}</p>
                </div>

                <p>
                    For your security, we strongly recommend changing your password immediately after logging in.
                    You can also complete your profile details from your dashboard.
                </p>

                <div style="text-align:center;">
                    <a href="{{ url('/login') }}" class="btn-primary" target="_blank">
                        Login to Your Account
                    </a>
                </div>

                <p>
                    If you did not expect this account or believe it was created by mistake,
                    please contact our support team immediately at
                    <a href="mailto:support@doctorappointment.com">support@doctorappointment.com</a>.
                </p>

                <p>
                    Welcome aboard!
                    <br />We look forward to assisting you.
                </p>

                <p>
                    Best regards,<br />
                    <strong>Doctor Appointment Team</strong><br />
                    <a href="{{ url('/') }}" style="color:#2563eb; text-decoration:none;">Visit Website</a>
                </p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td class="footer">
                <p>
                    For help, email
                    <a href="mailto:support@doctorappointment.com">support@doctorappointment.com</a>
                    or call
                    <a href="tel:+19292448398">+1 (929) 244-8398</a>
                </p>
                <p style="margin-top: 20px;">© 2025 Doctor Appointment. All rights reserved.</p>
            </td>
        </tr>
    </table>
</body>

</html>
