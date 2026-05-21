<!DOCTYPE html>
<html>
<head>
    <title>Appointment Booking</title>
</head>
<body>

<h2>Book Appointment</h2>

<form id="bookingForm">

    <input type="number"
           name="doctor_id"
           placeholder="Doctor ID">

    <input type="number"
           name="patient_id"
           placeholder="Patient ID">

    <input type="date"
           name="appointment_date">

    <input type="time"
           name="start_time">

    <button type="submit">
        Book
    </button>

</form>

<div id="response"></div>

<script>

document.getElementById('bookingForm')
.addEventListener('submit', async function(e){

    e.preventDefault();

    const formData = new FormData(this);

    const response = await fetch('/api/appointments/book', {
        method: 'POST',
        body: formData
    });

    const result = await response.json();

    document.getElementById('response')
        .innerHTML = JSON.stringify(result);
});

</script>

</body>
</html>