<!-- Health Screening Modals -->

<!-- Users Undergo Screening Modal -->
<div id="users-undergo-screening-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Users Undergo Screening</h3>
            <button class="close-btn" onclick="closeModal('users-undergo-screening-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact Number</th>
                        <th>Submitted At</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="users-undergo-screening-tbody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Accepted Screening Modal -->
<div id="accepted-screening-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Accepted Screenings</h3>
            <button class="close-btn" onclick="closeModal('accepted-screening-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact Number</th>
                        <th>Date Accepted</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="accepted-screening-tbody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Declined Screening Modal -->
<div id="declined-screening-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Declined Screenings</h3>
            <button class="close-btn" onclick="closeModal('declined-screening-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact Number</th>
                        <th>Date Declined</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="declined-screening-tbody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Health Screening Details Modal -->
<div id="health-screening-details-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Health Screening Details</h3>
            <button class="close-btn" onclick="closeModal('health-screening-details-modal')">&times;</button>
        </div>
        <div class="modal-body" id="health-screening-details-content">
            <!-- Dynamic content here -->
        </div>
        <div class="modal-footer" id="health-screening-actions">
            <!-- Dynamic actions here -->
        </div>
    </div>
</div>
