<!DOCTYPE html>
<html>

<head>

    <title>Appointment Booking Portal</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f8fc;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 95%;
            max-width: 1450px;
            margin: 30px auto;
        }

        .page-title {
            font-size: 34px;
            color: #113a77;
            font-weight: bold;
            margin-bottom: 30px;
            letter-spacing: 0.5px;
        }

        .card {
            background: #ffffff;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 35px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        }

        .section-title {
            font-size: 24px;
            margin-bottom: 28px;
            color: #113a77;
            font-weight: 600;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
            align-items: start;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #113a77;
        }

        input,
        select {
            width: 100%;
            height: 45px;
            padding: 10px 14px;
            border: 1px solid #ccd6e0;
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #113a77;
            box-shadow: 0 0 0 3px rgba(17, 58, 119, 0.1);
        }

        .select2-container .select2-selection--single {
            height: 45px !important;
            border-radius: 8px !important;
            border: 1px solid #ccd6e0 !important;
            padding-top: 6px;
        }

        .select2-selection__arrow {
            height: 45px !important;
        }

        .top-actions {
            display: flex;
            gap: 12px;
            margin-top: 14px;
        }

        .btn {
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .btn:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-primary {
            background: #113a77;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-success {
            background: #198754;
        }

        .btn-secondary {
            background: #6c757d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            overflow: hidden;
            border-radius: 10px;
        }

        table th {
            background: #113a77;
            color: white;
            font-size: 14px;
            padding: 14px;
            text-align: left;
            white-space: nowrap;
        }

        table td {
            padding: 14px;
            border-bottom: 1px solid #e5eaf0;
            vertical-align: middle;
        }

        table tr:hover {
            background: #f7fbff;
        }

        .search-box {
            margin-bottom: 25px;
        }

        .search-box input {
            max-width: 400px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
            padding-top: 40px;
        }

        .modal-content {
            background: white;
            width: 420px;
            margin: auto;
            padding: 30px;
            border-radius: 14px;
            position: relative;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-content h3 {
            margin-top: 0;
            margin-bottom: 25px;
            color: #113a77;
        }

        .modal-content input {
            margin-bottom: 18px;
        }

        .close {
            position: absolute;
            right: 18px;
            top: 14px;
            cursor: pointer;
            font-size: 24px;
            color: #777;
        }

        .close:hover {
            color: black;
        }

        #response {
            margin-top: 18px;
            font-weight: 600;
        }

        .pagination {
            margin-top: 25px;
        }

        td form {
            display: inline-block;
            margin-right: 6px;
        }

        td .btn {
            margin-bottom: 6px;
        }

        @media(max-width: 992px) {

            .grid {
                grid-template-columns: 1fr;
            }

            table {
                display: block;
                overflow-x: auto;
            }

            .modal-content {
                width: 92%;
            }
        }
    </style>

</head>

<body>
    @if ($errors->any())

        <div
            style="
        background:#ffe5e5;
        color:red;
        padding:15px;
        margin-bottom:20px;
        border-radius:8px;
    ">

            <ul style="margin:0; padding-left:20px;">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif
    <div class="container">

        <div class="page-title" onclick="window.location.href='{{ url('/') }}'" style="cursor:pointer;">
            Appointment Booking Portal
        </div>

        @if (session('success'))
            <div style="color:green; margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">

            <div class="section-title">
                Book Appointment
            </div>

            <form id="bookingForm">

                <div class="grid">

                    <div>

                        <label>Doctor</label>

                        <select name="doctor_id" class="select2" id="doctorSelect" required>
                            <option value="">
                                Select Doctor
                            </option>

                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}">
                                    {{ $doctor->name }}
                                </option>
                            @endforeach

                        </select>

                        <div class="top-actions">

                            <button type="button" class="btn btn-primary" onclick="openModal('doctorModal')">
                                + Add Doctor
                            </button>

                        </div>

                    </div>

                    <div>

                        <label>Patient</label>

                        <select name="patient_id" class="select2" required>

                            <option value="">
                                Select Patient
                            </option>

                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}">
                                    {{ $patient->name }}
                                </option>
                            @endforeach

                        </select>

                        <div class="top-actions">

                            <button type="button" class="btn btn-primary" onclick="openModal('patientModal')">
                                + Add Patient
                            </button>

                        </div>

                    </div>

                    <div>
                        <label>Date</label>

                        <input type="date" name="appointment_date" id="appointmentDate" required>
                    </div>
                    <div>

                        <label>Available Slots</label>

                        <select name="start_time" id="slotDropdown" required>

                            <option value="">
                                Select Slot
                            </option>

                        </select>

                    </div>

                </div>

                <br>

                <button type="submit" class="btn btn-primary">
                    Book Appointment
                </button>

            </form>

            <br>

            <div id="response"></div>

        </div>

        <div class="card">

            <div class="section-title">
                Appointment List
            </div>

            <form method="GET">

                <div class="search-box">

                    <input type="text" name="search" placeholder="Search doctor or patient"
                        value="{{ request('search') }}">

                </div>

            </form>

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Reference No</th>
                        <th>Doctor</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($appointments as $appointment)
                        <tr>

                            <td>{{ $appointment->id }}</td>

                            <td>
                                <strong style="color:#113a77;">
                                    {{ $appointment->reference_number }}
                                </strong>
                            </td>

                            <td>{{ $appointment->doctor->name ?? '' }}</td>

                            <td>{{ $appointment->patient->name ?? '' }}</td>

                            <td>{{ $appointment->appointment_date }}</td>

                            <td>{{ $appointment->start_time }}</td>

                            <td>{{ $appointment->end_time }}</td>

                            <td>{{ ucfirst($appointment->status) }}</td>

                            <td>

                                @if ($appointment->status == 'booked')
                                    <!-- Reschedule -->

                                    <button type="button" class="btn btn-primary"
                                        onclick="openRescheduleModal(
                '{{ $appointment->id }}',
                '{{ $appointment->appointment_date }}',
                '{{ $appointment->start_time }}'
            )">
                                        Reschedule
                                    </button>

                                    <!-- Cancel -->

                                    <form method="POST"
                                        action="{{ url('/appointments/' . $appointment->id . '/cancel') }}"
                                        style="display:inline-block" onsubmit="return confirmCancel()">

                                        @csrf

                                        <input type="hidden" name="reason" value="Cancelled from UI">

                                        <button class="btn btn-danger">
                                            Cancel
                                        </button>

                                    </form>

                                    <!-- Visited -->

                                    <form method="POST"
                                        action="{{ url('/appointments/' . $appointment->id . '/visited') }}"
                                        style="display:inline-block" onsubmit="return confirmVisited()">

                                        @csrf

                                        <button class="btn btn-success">
                                            Visited
                                        </button>

                                    </form>
                                @elseif($appointment->status == 'visited')
                                    <span style="
            color:green;
            font-weight:bold;
        ">
                                        Consultation Completed
                                    </span>
                                @elseif($appointment->status == 'cancelled')
                                    <span style="
            color:red;
            font-weight:bold;
        ">
                                        Cancelled
                                    </span>
                                @endif

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                No Appointments Found
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

            <br>

            {{ $appointments->withQueryString()->links() }}

        </div>

    </div>

    <!-- Doctor Modal -->

    <div id="doctorModal" class="modal">

        <div class="modal-content">

            <span class="close" onclick="closeModal('doctorModal')">
                &times;
            </span>

            <h3>Add Doctor</h3>

            <form method="POST" action="{{ url('/doctors/store') }}">

                @csrf

                <input type="text" name="name" placeholder="Doctor Name" required>

                <br><br>

                <input type="email" name="email" placeholder="Doctor Email" required>

                <br><br>

                <input type="text" name="specialization" placeholder="Specialization">

                <br><br>

                <button class="btn btn-primary">
                    Save Doctor
                </button>

            </form>

        </div>

    </div>

    <!-- Patient Modal -->

    <div id="patientModal" class="modal">

        <div class="modal-content">

            <span class="close" onclick="closeModal('patientModal')">
                &times;
            </span>

            <h3>Add Patient</h3>

            <form method="POST" action="{{ url('/patients/store') }}">

                @csrf

                <input type="text" name="name" placeholder="Patient Name" required>

                <br><br>

                <input type="email" name="email" placeholder="Patient Email" required>

                <br><br>

                <button class="btn btn-primary">
                    Save Patient
                </button>

            </form>

        </div>

    </div>

    <!-- Reschedule Modal -->

    <div id="rescheduleModal" class="modal">

        <div class="modal-content">

            <span class="close" onclick="closeModal('rescheduleModal')">
                &times;
            </span>

            <h3>Reschedule Appointment</h3>

            <form method="POST" id="rescheduleForm">

                @csrf

                <label>Appointment Date</label>

                <input type="date" name="appointment_date" id="reschedule_date" required>

                <br><br>

                <label>Start Time</label>

                <input type="time" name="start_time" id="reschedule_time" required>

                <br><br>

                <button class="btn btn-primary">
                    Update Appointment
                </button>

            </form>

        </div>

    </div>
    <script>
        $('.select2').select2();

        function confirmCancel() {

            return confirm(
                'Are you sure you want to cancel this appointment?'
            );
        }

        function openRescheduleModal(
            id,
            date,
            time
        ) {

            document.getElementById(
                    'rescheduleForm'
                ).action =
                '/appointments/' + id + '/reschedule';

            document.getElementById(
                'reschedule_date'
            ).value = date;

            document.getElementById(
                'reschedule_time'
            ).value = time;

            openModal('rescheduleModal');
        }

        function openModal(id) {
            document.getElementById(id).style.display = 'block';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        document.getElementById('bookingForm')
            .addEventListener('submit', async function(e) {

                e.preventDefault();

                const formData = new FormData(this);

                const response = await fetch('/api/appointments/book', {

                    method: 'POST',

                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },

                    body: formData
                });

                const result = await response.json();

                document.getElementById('response')
                    .innerHTML =
                    '<p style="color:green;">' +
                    result.message +
                    '</p>';

                setTimeout(() => {
                    location.reload();
                }, 2000);

            });


        async function fetchAvailableSlots() {
            const doctorId =
                document.getElementById('doctorSelect').value;

            const date =
                document.getElementById('appointmentDate').value;

            if (!doctorId || !date) {
                return;
            }

            const response = await fetch(
                `/api/doctors/${doctorId}/slots/${date}`
            );

            const slots = await response.json();

            const dropdown =
                document.getElementById('slotDropdown');

            dropdown.innerHTML =
                '<option value="">Select Slot</option>';

            if (slots.length === 0) {

                dropdown.innerHTML =
                    '<option>No Slots Available</option>';

                return;
            }

            slots.forEach(slot => {

                dropdown.innerHTML += `
            <option value="${slot.start_time}">
                ${slot.start_time}
                to
                ${slot.end_time}
            </option>
        `;
            });
        }

        document.getElementById('doctorSelect')
            .addEventListener('change', fetchAvailableSlots);

        document.getElementById('appointmentDate')
            .addEventListener('change', fetchAvailableSlots);
    </script>

</body>

</html>
