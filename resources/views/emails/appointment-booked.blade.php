<!DOCTYPE html>
<html>

<head>
    <title>
        Appointment Confirmation
    </title>
</head>

<body style="
    font-family: Arial;
    background: #f4f8fc;
    padding: 30px;
">

    <div style="
    background: white;
    padding: 25px;
    border-radius: 10px;
">

        <h2 style="color:#113a77;">
            Appointment Confirmed
        </h2>

        <p>
            Dear
            <strong>
                {{ $appointment->patient->name }}
            </strong>,
        </p>

        <p>
            Your appointment has been booked successfully.
        </p>

        <table cellpadding="10">

            <tr>
                <td>
                    <strong>
                        Reference Number:
                    </strong>
                </td>

                <td>
                    {{ $appointment->reference_number }}
                </td>
            </tr>

            <tr>
                <td>
                    <strong>
                        Doctor:
                    </strong>
                </td>

                <td>
                    {{ $appointment->doctor->name }}
                </td>
            </tr>

            <tr>
                <td>
                    <strong>
                        Date:
                    </strong>
                </td>

                <td>
                    {{ $appointment->appointment_date }}
                </td>
            </tr>

            <tr>
                <td>
                    <strong>
                        Time:
                    </strong>
                </td>

                <td>
                    {{ $appointment->start_time }}
                    -
                    {{ $appointment->end_time }}
                </td>
            </tr>

        </table>

        <br>

        <p>
            Thank you for using
            Doctor Appointment System.
        </p>

    </div>

</body>

</html>
