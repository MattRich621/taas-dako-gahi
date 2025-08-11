<!-- Walk-in Donation Validation Modal -->
<div id="validate-walk-in-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Validate Walk-in Donation</h3>
            <button class="close-btn" onclick="closeModal('validate-walk-in-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="validate-walk-in-form">
                @csrf
                <input type="hidden" name="donation_id" id="walk-in-donation-id">
                <div class="form-group">
                    <label>Donor Full Name</label>
                    <input type="text" id="walk-in-donor-name" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label>Number of Bags</label>
                    <input type="number" name="number_of_bags" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Total Volume Donated (ml)</label>
                    <input type="number" name="total_volume_donated" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Time</label>
                    <input type="time" name="time" class="form-control" required>
                </div>
                <div style="text-align: right; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">Validate Donation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openWalkInValidationModal(donationId, donorName) {
        document.getElementById('walk-in-donation-id').value = donationId;
        document.getElementById('walk-in-donor-name').value = donorName;
        openModal('validate-walk-in-modal');
    }

    document.getElementById('validate-walk-in-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const donationId = formData.get('donation_id');

        fetch(`/admin/donations/${donationId}/validate-walk-in`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Walk-in donation validated successfully!');
                closeModal('validate-walk-in-modal');
                loadReportData('pending-donations');
                loadReportData('walk-in-donations');
            } else {
                alert('Failed to validate donation.');
            }
        });
    });
</script>
