<!-- Inventory Modals -->

<!-- Unpasteurized Milk Modal -->
<div id="unpasteurized-breastmilk-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Unpasteurized Breastmilk</h3>
            <button class="close-btn" onclick="closeModal('unpasteurized-breastmilk-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Donor Name</th>
                        <th>Volume</th>
                        <th>Date Donated</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="unpasteurized-breastmilk-tbody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pasteurized Milk Modal -->
<div id="pasteurized-breastmilk-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Pasteurized Breastmilk</h3>
            <button class="close-btn" onclick="closeModal('pasteurized-breastmilk-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Batch Number</th>
                        <th>Total Volume</th>
                        <th>Date Pasteurized</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="pasteurized-breastmilk-tbody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Dispensed Milk Modal -->
<div id="dispensed-breastmilk-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Dispensed Breastmilk</h3>
            <button class="close-btn" onclick="closeModal('dispensed-breastmilk-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <table class="modal-table">
                <thead>
                    <tr>
                        <th>Recipient Name</th>
                        <th>Volume Dispensed</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="dispensed-breastmilk-tbody"></tbody>
            </table>
        </div>
    </div>
</div>
