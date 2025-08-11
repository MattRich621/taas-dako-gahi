<!-- Availability Settings Modal -->
<div id="availability-settings-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Set Daily Availability & Time Slots</h3>
            <button class="close-btn" onclick="closeModal('availability-settings-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="availability-info">
                <p><strong>Selected Date:</strong> <span id="selected-date-display"></span></p>
                <p style="color: #666; font-size: 14px;">Set available time slots for walk-in donations. Each slot is 1 hour long.</p>
            </div>
            <form id="availability-form">
                @csrf
                <input type="hidden" name="selected_date" id="selected_date">

                <div class="availability-toggle" style="margin: 20px 0;">
                    <label style="display: flex; align-items: center; font-weight: bold;">
                        <input type="checkbox" id="day-available-toggle" style="margin-right: 10px;" onchange="toggleDayAvailability()">
                        Make this day available for donations
                    </label>
                </div>

                <div id="time-slots-container" style="display: none;">
                    <h4 style="margin: 20px 0 10px 0; color: #333;">Available Time Slots</h4>
                    <div class="time-slots-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 10px; margin-bottom: 20px;">
                        <!-- Time slots will be generated here -->
                    </div>
                    <div style="margin: 15px 0;">
                        <button type="button" class="btn btn-secondary" onclick="selectAllTimeSlots()">Select All</button>
                        <button type="button" class="btn btn-secondary" onclick="clearAllTimeSlots()">Clear All</button>
                    </div>
                </div>

                <div style="text-align: right; margin-top: 20px;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('availability-settings-modal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Availability</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openAvailabilityModal(date) {
        document.getElementById('selected_date').value = date;
        document.getElementById('selected-date-display').textContent = new Date(date).toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // Load existing availability for this date
        loadExistingAvailability(date);

        // Generate time slots
        generateTimeSlots();

        openModal('availability-settings-modal');
    }

    function loadExistingAvailability(date) {
        fetch(`/admin/availability/day?date=${date}`)
            .then(response => response.json())
            .then(data => {
                const dayToggle = document.getElementById('day-available-toggle');
                const timeSlotsContainer = document.getElementById('time-slots-container');

                if (data.success && data.availability) {
                    dayToggle.checked = data.availability.is_available;
                    timeSlotsContainer.style.display = data.availability.is_available ? 'block' : 'none';

                    if (data.availability.time_slots) {
                        // Mark existing time slots as selected
                        data.availability.time_slots.forEach(slot => {
                            const checkbox = document.querySelector(`input[name="time_slots[]"][value="${slot}"]`);
                            if (checkbox) checkbox.checked = true;
                        });
                    }
                } else {
                    dayToggle.checked = false;
                    timeSlotsContainer.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error loading availability:', error);
                document.getElementById('day-available-toggle').checked = false;
                document.getElementById('time-slots-container').style.display = 'none';
            });
    }

    function generateTimeSlots() {
        const container = document.querySelector('.time-slots-grid');
        container.innerHTML = '';

        // Generate time slots from 8:00 AM to 5:00 PM (1-hour slots)
        const startHour = 8;
        const endHour = 17;

        for (let hour = startHour; hour < endHour; hour++) {
            const timeValue = `${hour.toString().padStart(2, '0')}:00`;
            const timeDisplay = new Date(`2000-01-01T${timeValue}`).toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });

            const slotHTML = `
                <label class="time-slot-label" style="display: flex; align-items: center; padding: 8px; border: 1px solid #ddd; border-radius: 4px; cursor: pointer; background: #f9f9f9;">
                    <input type="checkbox" name="time_slots[]" value="${timeValue}" style="margin-right: 8px;">
                    <span style="font-size: 14px;">${timeDisplay}</span>
                </label>
            `;
            container.innerHTML += slotHTML;
        }
    }

    function toggleDayAvailability() {
        const dayToggle = document.getElementById('day-available-toggle');
        const timeSlotsContainer = document.getElementById('time-slots-container');

        if (dayToggle.checked) {
            timeSlotsContainer.style.display = 'block';
        } else {
            timeSlotsContainer.style.display = 'none';
            // Clear all time slot selections
            clearAllTimeSlots();
        }
    }

    function selectAllTimeSlots() {
        document.querySelectorAll('input[name="time_slots[]"]').forEach(checkbox => {
            checkbox.checked = true;
        });
    }

    function clearAllTimeSlots() {
        document.querySelectorAll('input[name="time_slots[]"]').forEach(checkbox => {
            checkbox.checked = false;
        });
    }

    document.getElementById('availability-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        const selectedDate = formData.get('selected_date');
        const isAvailable = document.getElementById('day-available-toggle').checked;
        const timeSlots = [];

        if (isAvailable) {
            document.querySelectorAll('input[name="time_slots[]"]:checked').forEach(checkbox => {
                timeSlots.push(checkbox.value);
            });
        }

        const data = {
            date: selectedDate,
            is_available: isAvailable,
            time_slots: timeSlots
        };

        fetch('{{ route("admin.availability.day.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => { throw new Error(text || 'Server error') });
            }
            return response.json();
        })
        .then(data => {
            if(data.success) {
                alert('Availability updated successfully!');
                closeModal('availability-settings-modal');
                // Refresh the calendar to show updated availability
                try {
                    if (typeof adminCalendar !== 'undefined' && adminCalendar && typeof adminCalendar.refetchEvents === 'function') {
                        adminCalendar.refetchEvents();
                    } else {
                        // Fallback: reload the page if calendar refresh fails
                        setTimeout(() => window.location.reload(), 1000);
                    }
                } catch (calendarError) {
                    console.warn('Calendar refresh failed, reloading page:', calendarError);
                    setTimeout(() => window.location.reload(), 1000);
                }
            } else {
                alert('Failed to update availability: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating availability. Please try again.');
        });
    });
</script>
