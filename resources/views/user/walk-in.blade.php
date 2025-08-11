<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Walk-in Donation - Breastmilk Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <style>
        /* Add your styles here */
    </style>
</head>
<body>
    <div class="container">
        <h1>Walk-in Donation</h1>
        <div id="calendar-container"></div>
        <div id="time-slots-container" style="margin-top: 20px;"></div>
        <form id="walkInForm" action="{{ route('donation.walk-in') }}" method="POST">
            @csrf
            <input type="hidden" name="donation_date" id="walkInDate">
            <select name="donation_time" id="walkInTime" required>
                <option value="">Select a date to see available times</option>
            </select>
            <button type="submit">Book Appointment</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar-container');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: function(fetchInfo, successCallback, failureCallback) {
                    fetch(`/donation/availability?month=${fetchInfo.start.getMonth() + 1}&year=${fetchInfo.start.getFullYear()}`)
                        .then(response => response.json())
                        .then(data => {
                            let events = [];
                            if (data.success) {
                                data.availability.forEach(day => {
                                    if (day.is_available) {
                                        events.push({
                                            title: 'Available',
                                            start: day.date,
                                            allDay: true,
                                            backgroundColor: '#ffc0cb',
                                            borderColor: '#ffc0cb'
                                        });
                                    }
                                });
                            }
                            successCallback(events);
                        })
                        .catch(error => failureCallback(error));
                },
                dateClick: function(info) {
                    document.getElementById('walkInDate').value = info.dateStr;
                    loadAvailableSlots('walkIn');
                }
            });
            calendar.render();
        });

        function loadAvailableSlots(formType) {
            const dateInput = document.getElementById(formType + 'Date');
            const timeSelect = document.getElementById(formType + 'Time');
            const selectedDate = dateInput.value;

            if (!selectedDate) {
                timeSelect.innerHTML = '<option value="">Select Date First</option>';
                return;
            }

            // Show loading
            timeSelect.innerHTML = '<option value="">Loading available slots...</option>';

            fetch(`/donation/available-slots?date=${selectedDate}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.slots.length > 0) {
                        timeSelect.innerHTML = '<option value="">Select Time</option>';
                        data.slots.forEach(slot => {
                            const timeDisplay = new Date(`2000-01-01T${slot}`).toLocaleTimeString('en-US', {
                                hour: 'numeric',
                                minute: '2-digit',
                                hour12: true
                            });
                            timeSelect.innerHTML += `<option value="${slot}">${timeDisplay}</option>`;
                        });
                    } else {
                        timeSelect.innerHTML = '<option value="">No available slots for this date</option>';
                    }
                })
                .catch(error => {
                    console.error('Error loading available slots:', error);
                    timeSelect.innerHTML = '<option value="">Error loading slots</option>';
                });
        }
    </script>
</body>
</html>
