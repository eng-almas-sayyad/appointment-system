<!DOCTYPE html>
<html>
<head>

    <title>Appointments</title>

    <style>

        body {
            font-family: Arial;
            margin: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        .btn {
            padding: 6px 10px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
        }

        .cancel {
            background: red;
        }

        .edit {
            background: blue;
        }

        .search-box {
            margin-bottom: 20px;
        }

    </style>

</head>

<body>

<h2>Appointments</h2>

<form method="GET" action="">

    <div class="search-box">

        <input
            type="text"
            name="search"
            placeholder="Search doctor or patient"
            value="{{ request('search') }}"
        >

        <button type="submit">
            Search
        </button>

        <a href="{{ url('/appointments-view') }}">
            Reset
        </a>

    </div>

</form>
@if(session('success'))

    <div style="color:green; margin-bottom:20px;">
        {{ session('success') }}
    </div>

@endif
<table>

    <thead>

        <tr>
            <th>ID</th>
            <th>Doctor</th>
            <th>Patient</th>
            <th>Date</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

    </thead>

    <tbody>

    @forelse($appointments as $appointment)

        <tr>

            <td>
                {{ $appointment->id }}
            </td>

            <td>
                {{ $appointment->doctor->name ?? 'N/A' }}
            </td>

            <td>
                {{ $appointment->patient->name ?? 'N/A' }}
            </td>

            <td>
                {{ $appointment->appointment_date }}
            </td>

            <td>
                {{ $appointment->start_time }}
            </td>

            <td>
                {{ $appointment->end_time }}
            </td>

            <td>
                {{ ucfirst($appointment->status) }}
            </td>

            <td>

                <a
                    href="{{ url('/appointments/'.$appointment->id.'/edit') }}"
                    class="btn edit"
                >
                    Reschedule
                </a>

                @if($appointment->status != 'cancelled')

                <form
                    action="{{ url('/appointments/'.$appointment->id.'/cancel') }}"
                    method="POST"
                    style="display:inline-block"
                >

                    @csrf

                    <input
                        type="hidden"
                        name="reason"
                        value="Cancelled from UI"
                    >

                    <button
                        type="submit"
                        class="btn cancel"
                    >
                        Cancel
                    </button>

                </form>

                @endif

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="8">
                No appointments found
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

<br>

{{ $appointments->withQueryString()->links() }}

</body>
</html>