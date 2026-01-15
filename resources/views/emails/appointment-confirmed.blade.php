<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Appointment Confirmed</title>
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

        .appointment-box {
            background: #f1f5f9;
            padding: 18px;
            border-radius: 6px;
            border-left: 4px solid #16A34A;
            margin: 20px 0;
            font-size: 15px;
        }

        .appointment-box strong {
            color: #222;
            display: block;
            margin-bottom: 8px;
        }

        .appointment-box p {
            margin: 8px 0;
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
                <h3>Hello {{ $patient_name }},</h3>

                <p>
                    Great news! Your appointment with <strong>Dr. {{ $doctor_name }}</strong> has been confirmed.
                </p>

                <!-- Appointment Details -->
                <div class="appointment-box">
                    <strong>Appointment Details:</strong>
                    <p><strong>Date:</strong> {{ $appointment_date }}</p>
                    <p><strong>Time:</strong> {{ $appointment_time }}</p>
                    <p><strong>Type:</strong> {{ ucfirst($attend_type == 'inperson' ? 'In Person' : 'Virtual') }}</p>
                    @if($visit_reason)
                    <p><strong>Reason:</strong> {{ $visit_reason }}</p>
                    @endif
                </div>

                <p>
                    Please make sure to arrive on time for your appointment. If you need to reschedule or cancel,
                    please contact us as soon as possible.
                </p>

                <p>
                    We look forward to seeing you!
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

