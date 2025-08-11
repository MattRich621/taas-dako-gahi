<!-- Milk Request Modals -->

<!-- All Requests Modal -->
<div id="requested-breastmilk-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Breastmilk Request</h3>
            <button class="close-btn" onclick="closeModal('requested-breastmilk-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Phone Number</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Prescription Attached</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="requested-breastmilk-tbody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Accepted Requests Modal -->
<div id="accepted-requests-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Accepted Requests</h3>
            <button class="close-btn" onclick="closeModal('accepted-requests-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Guardian's Name</th>
                        <th>Address</th>
                        <th>Phone Number</th>
                        <th>Infant Name</th>
                        <th>Age</th>
                        <th>Dispensed Volume</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="accepted-requests-tbody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Declined Requests Modal -->
<div id="declined-requests-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Declined Requests</h3>
            <button class="close-btn" onclick="closeModal('declined-requests-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Guardian's Name</th>
                        <th>Address</th>
                        <th>Phone Number</th>
                        <th>Date</th>
                        <th>Feedback</th>
                    </tr>
                </thead>
                <tbody id="declined-requests-tbody"></tbody>
            </table>
        </div>
    </div>
</div>
