<!-- Donation Modals -->

<!-- All Donations Modal -->
<div id="all-donations-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">All Donations</h3>
            <button class="close-btn" onclick="closeModal('all-donations-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Donor Name</th>
                        <th>Donation Method</th>
                        <th>Volume</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="all-donations-tbody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Walk-in Donations Modal -->
<div id="walk-in-donations-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Walk-in Donations</h3>
            <button class="close-btn" onclick="closeModal('walk-in-donations-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Donor Name</th>
                        <th>Volume</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="walk-in-donations-tbody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pickup Donations Modal -->
<div id="pickup-donations-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Pickup Donations</h3>
            <button class="close-btn" onclick="closeModal('pickup-donations-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Donor Name</th>
                        <th>Address</th>
                        <th>Volume</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="pickup-donations-tbody"></tbody>
            </table>
        </div>
    </div>
</div>
