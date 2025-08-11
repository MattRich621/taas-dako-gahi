<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - Breastmilk Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background-color: #ffb6ce;
            padding: 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            overflow-y: auto;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px auto;
            object-fit: contain;
        }

        .admin-label {
            color: #333;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .nav-menu {
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            margin-bottom: 10px;
            background-color: #fff;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: #333;
        }

        .nav-item:hover {
            background-color: #ffd1df;
            transform: translateX(5px);
        }

        .nav-item.active {
            background-color: #ff69b4;
            color: #fff;
        }

        .nav-icon {
            width: 24px;
            height: 24px;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-text {
            font-size: 16px;
            font-weight: 500;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 280px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }

        .top-bar {
            background-color: #fff;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .page-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logout-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
            background-color: #ff69b4;
            color: #fff;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Dashboard Content */
        .dashboard-content {
            padding: 30px;
        }

        .welcome-section {
            background: linear-gradient(135deg, #ffb6ce, #ff69b4);
            padding: 40px;
            border-radius: 15px;
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
        }

        .welcome-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .welcome-subtitle {
            font-size: 18px;
            opacity: 0.9;
        }

        #calendar {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Calendar styling for available days */
        .fc-daygrid-day.fc-day-available {
            background-color: #ffc0cb !important;
            border-color: #ff69b4 !important;
        }

        .fc-daygrid-day:hover {
            background-color: #ffe4e1 !important;
            cursor: pointer;
        }

        /* Category Options Styles */
        .category-view {
            padding: 30px;
        }

        .category-options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .option-card {
            background: #fff;
            border-radius: 12px; /* Smooth edges */
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
        }

        .option-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            color: #ff69b4;
        }

        .option-card .icon {
            font-size: 36px;
            margin-bottom: 15px;
            color: #ff69b4;
        }

        .option-card .title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 1000px;
            max-height: 80vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .modal-header {
            background: linear-gradient(135deg, #ffb6ce, #ff69b4);
            color: #fff;
            padding: 20px 30px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 20px;
            font-weight: bold;
        }

        .close-btn {
            background: none;
            border: none;
            color: #fff;
            font-size: 28px;
            cursor: pointer;
        }

        .modal-body {
            padding: 30px;
            overflow-y: auto;
        }

        .modal-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .modal-table th,
        .modal-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .modal-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        
        .status, .answer {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .status.pending { background-color: #fff3cd; color: #856404; }
        .status.accepted { background-color: #d4edda; color: #155724; }
        .status.declined { background-color: #f8d7da; color: #721c24; }
        .answer.yes { background-color: #d4edda; color: #155724; }
        .answer.no { background-color: #f8d7da; color: #721c24; }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin: 2px;
        }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-success { background-color: #28a745; color: white; }
        .btn-danger { background-color: #dc3545; color: white; }
        .btn-secondary { background-color: #6c757d; color: white; }
        .btn-sm { padding: 4px 8px; font-size: 12px; }
        .modal-footer { padding: 15px; border-top: 1px solid #eee; text-align: right; }

        /* Health Screening Details Styles */
        .screening-details {
            max-height: 70vh;
            overflow-y: auto;
            padding: 10px;
        }

        .screening-details h3 {
            color: #ff69b4;
            margin: 20px 0 15px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #ff69b4;
            font-size: 18px;
        }

        .screening-details h4 {
            color: #666;
            margin: 15px 0 10px 0;
            font-size: 16px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 10px;
            margin-bottom: 15px;
        }

        .info-grid p {
            margin: 5px 0;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 4px;
            border-left: 3px solid #ff69b4;
        }

        .infant-info {
            background: #f0f8ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #e0e0e0;
        }

        .questions-section {
            background: #fafafa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .question-answer {
            background: white;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 6px;
            border-left: 4px solid #ddd;
        }

        .question-answer:last-child {
            margin-bottom: 0;
        }

        .question {
            color: #333;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .answer {
            margin-bottom: 5px;
        }

        .answer-yes {
            color: #28a745;
            font-weight: bold;
            background: #d4edda;
            padding: 2px 6px;
            border-radius: 3px;
        }

        .answer-no {
            color: #dc3545;
            font-weight: bold;
            background: #f8d7da;
            padding: 2px 6px;
            border-radius: 3px;
        }

        .additional-info {
            color: #666;
            font-style: italic;
            background: #fff3cd;
            padding: 8px;
            border-radius: 4px;
            margin-top: 5px;
            border-left: 3px solid #ffc107;
        }

        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
        }

        .status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status.accepted {
            background: #d4edda;
            color: #155724;
        }

        .status.declined {
            background: #f8d7da;
            color: #721c24;
        }

        /* Walk-in Donations Table Enhancements */
        #walk-in-donations-modal .modal-table th:nth-child(2) {
            background: linear-gradient(135deg, #ff69b4, #d63384);
            color: white;
            text-align: center;
        }

        #walk-in-donations-modal .modal-table td:nth-child(2) {
            text-align: center;
            background: #fff0f5;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo-container">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="logo">
            <div class="admin-label">ADMIN</div>
        </div>

        <nav class="nav-menu">
            <a href="#" class="nav-item active" onclick="showDashboard()">
                <span class="nav-icon">🏠</span>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="#" class="nav-item" onclick="showCategory('health-screening')">
                <span class="nav-icon">❤️</span>
                <span class="nav-text">Health Screening</span>
            </a>
            <a href="#" class="nav-item" onclick="showCategory('breastmilk-request')">
                <span class="nav-icon">🍼</span>
                <span class="nav-text">Breastmilk Request</span>
            </a>
            <a href="#" class="nav-item" onclick="showCategory('breastmilk-donation')">
                <span class="nav-icon">📄</span>
                <span class="nav-text">Breastmilk Donation</span>
            </a>
            <a href="#" class="nav-item" onclick="showCategory('inventory')">
                <span class="nav-icon">🏢</span>
                <span class="nav-text">Inventory</span>
            </a>
            <a href="#" class="nav-item" onclick="showCategory('monthly-reports')">
                <span class="nav-icon">📊</span>
                <span class="nav-text">Monthly Reports</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h1 id="pageTitle" class="page-title"><span>🏠</span> Dashboard</h1>
            <div class="top-bar-right">
                <button class="logout-btn" onclick="logout()">Logout</button>
            </div>
        </div>

        <!-- Dashboard View -->
        <div id="dashboard-view" class="dashboard-content">
            <div class="welcome-section">
                <div class="welcome-title">Welcome to Admin Dashboard</div>
                <div class="welcome-subtitle">Breastmilk Donation Management System</div>
            </div>
            <div id='calendar'></div>
        </div>

        <!-- Category View -->
        <div id="category-view" class="category-view" style="display: none;">
            <!-- Health Screening Options -->
            <div id="health-screening-options" class="category-options-grid" style="display: none;">
                <div class="option-card" onclick="showReport('users-undergo-screening')">
                    <div class="icon">👥</div>
                    <div class="title">Users Undergo Screening</div>
                </div>
                <div class="option-card" onclick="showReport('accepted-screening')">
                    <div class="icon">✅</div>
                    <div class="title">Accepted Screenings</div>
                </div>
                <div class="option-card" onclick="showReport('declined-screening')">
                    <div class="icon">❌</div>
                    <div class="title">Declined Screenings</div>
                </div>
            </div>

            <!-- Breastmilk Request Options -->
            <div id="breastmilk-request-options" class="category-options-grid" style="display: none;">
                <div class="option-card" onclick="showReport('requested-breastmilk')">
                    <div class="icon">📋</div>
                    <div class="title">Breastmilk Request</div>
                </div>
                <div class="option-card" onclick="showReport('accepted-requests')">
                    <div class="icon">✅</div>
                    <div class="title">Accepted Requests</div>
                </div>
                <div class="option-card" onclick="showReport('declined-requests')">
                    <div class="icon">❌</div>
                    <div class="title">Declined Requests</div>
                </div>
            </div>

            <!-- Breastmilk Donation Options -->
            <div id="breastmilk-donation-options" class="category-options-grid" style="display: none;">
                <div class="option-card" onclick="showReport('pending-walk-in-requests')">
                    <div class="icon">⏳</div>
                    <div class="title">Pending Walk-in Requests</div>
                </div>
                <div class="option-card" onclick="showReport('walk-in-donations')">
                    <div class="icon">🚶</div>
                    <div class="title">Walk-in Donations</div>
                </div>
                <div class="option-card" onclick="showReport('pickup-donations')">
                    <div class="icon">🚗</div>
                    <div class="title">Pickup Donations</div>
                </div>
            </div>

            <!-- Inventory Options -->
            <div id="inventory-options" class="category-options-grid" style="display: none;">
                <div class="option-card" onclick="showReport('unpasteurized-breastmilk')">
                    <div class="icon">🥛</div>
                    <div class="title">Unpasteurized Breastmilk</div>
                </div>
                <div class="option-card" onclick="showReport('pasteurized-breastmilk')">
                    <div class="icon">🏭</div>
                    <div class="title">Pasteurized Breastmilk</div>
                </div>
                <div class="option-card" onclick="showReport('dispensed-breastmilk')">
                    <div class="icon">📤</div>
                    <div class="title">Dispensed Breastmilk</div>
                </div>
            </div>
            
            <!-- Monthly Reports Options -->
            <div id="monthly-reports-options" class="category-options-grid" style="display: none;">
                <div class="option-card" onclick="showReport('monthly-summary')">
                    <div class="icon">📈</div>
                    <div class="title">Monthly Summary</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    @include('admin.health-screening')
    @include('admin.donations')
    @include('admin.milk-requests')
    @include('admin.milk-inventory')
    @include('admin.donor-reports')
    @include('admin.availability')
    @include('admin.validate-walk-in')
    @include('admin.pending-walk-in-requests')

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
                            <th>Donor Full Name</th>
                            <th style="color: #ff69b4; font-weight: bold;">📦 Number of bag</th>
                            <th>Total volume Donated</th>
                            <th>Date</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody id="walk-in-donations-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script>
        const pageTitles = {
            'dashboard': '<span>🏠</span> Dashboard',
            'health-screening': '<span>❤️</span> Health Screening',
            'breastmilk-request': '<span>🍼</span> Breastmilk Request',
            'breastmilk-donation': '<span>📄</span> Breastmilk Donation',
            'inventory': '<span>🏢</span> Inventory',
            'monthly-reports': '<span>📊</span> Monthly Reports'
        };

        function showDashboard() {
            document.getElementById('dashboard-view').style.display = 'block';
            document.getElementById('category-view').style.display = 'none';
            document.getElementById('pageTitle').innerHTML = pageTitles['dashboard'];
            
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            document.querySelector('.nav-item').classList.add('active');
        }

        function showCategory(categoryId) {
            // Hide dashboard and show category container
            document.getElementById('dashboard-view').style.display = 'none';
            document.getElementById('category-view').style.display = 'block';

            // Hide all category option grids
            document.querySelectorAll('.category-options-grid').forEach(grid => {
                grid.style.display = 'none';
            });

            // Show the selected one
            document.getElementById(categoryId + '-options').style.display = 'grid';
            
            // Update page title
            document.getElementById('pageTitle').innerHTML = pageTitles[categoryId];

            // Update active nav item
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            document.querySelector(`[onclick="showCategory('${categoryId}')"]`).classList.add('active');
        }

        function showReport(reportType) {
            const modalId = reportType + '-modal';
            const modal = document.getElementById(modalId);
            if (modal) {
                loadReportData(reportType);
                openModal(modalId);
            } else {
                console.error('Modal not found for report type:', reportType);
            }
        }
        
        function loadReportData(reportType) {
            let endpoint = '';
            let status = '';

            switch (reportType) {
                // Health Screening
                case 'users-undergo-screening': status = 'pending'; break;
                case 'accepted-screening': status = 'accepted'; break;
                case 'declined-screening': status = 'declined'; break;

                // Walk-in Requests
                case 'pending-walk-in-requests':
                    endpoint = '/admin/walk-in-requests/pending';
                    break;

                // Walk-in Donations
                case 'walk-in-donations':
                    endpoint = '/admin/reports/breastmilk-donations/walk-in';
                    break;

                // Other reports...
            }

            if (status) {
                endpoint = `/admin/health-screening-data/${status}`;
            } else if (endpoint) {
                // Use the specific endpoint
            } else {
                // Handle other report endpoints if necessary
                console.log("Endpoint for " + reportType + " not defined yet.");
                return;
            }

            fetch(endpoint)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (reportType === 'pending-walk-in-requests') {
                            populateWalkInRequestsModal(data.data);
                        } else if (reportType === 'walk-in-donations') {
                            populateWalkInDonationsModal(data.data);
                        } else {
                            populateHealthScreeningModal(reportType, status, data.data);
                        }
                    }
                })
                .catch(console.error);
        }

        function populateHealthScreeningModal(reportType, status, screenings) {
            const tbodyId = reportType + '-tbody';
            const tbody = document.getElementById(tbodyId);
            if (!tbody) return;

            tbody.innerHTML = '';
            if (screenings.length === 0) {
                let message = 'No current health screening submission.';
                if (status === 'declined') {
                    message = 'No current rejected health screening.';
                } else if (status === 'accepted') {
                    message = 'No current approved health screening.';
                }
                tbody.innerHTML = `<tr><td colspan="100%">${message}</td></tr>`;
                return;
            }

            screenings.forEach(screening => {
                const row = document.createElement('tr');
                if (status === 'pending') {
                    row.innerHTML = `
                        <td>${screening.Full_Name}</td>
                        <td>${screening.Contact_Number}</td>
                        <td>${new Date(screening.created_at).toLocaleString()}</td>
                        <td><span class="status pending">Pending</span></td>
                        <td><button class="btn btn-primary btn-sm" onclick="viewScreeningDetails(${screening.Health_Screening_ID})">View</button></td>
                    `;
                } else {
                    row.innerHTML = `
                        <td>${screening.Full_Name}</td>
                        <td>${screening.Contact_Number}</td>
                        <td>${new Date(screening.updated_at).toLocaleDateString()}</td>
                        <td><span class="status ${screening.status}">${screening.status}</span></td>
                        <td><button class="btn btn-primary btn-sm" onclick="viewScreeningDetails(${screening.Health_Screening_ID}, '${status}')">View</button></td>
                    `;
                }
                tbody.appendChild(row);
            });
        }
        
        let currentScreeningId = null;
        function viewScreeningDetails(screeningId, statusFromList = null) {
            currentScreeningId = screeningId;
            fetch(`/health-screening/${screeningId}/details`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const content = document.getElementById('health-screening-details-content');
                        content.innerHTML = generateScreeningDetailsHTML(data);
                        
                        const footer = document.getElementById('health-screening-actions');
                        const status = data.screening?.status || statusFromList;

                        if (status === 'pending') {
                            footer.innerHTML = `
                                <button class="btn btn-success" onclick="acceptScreening()">Accept</button>
                                <button class="btn btn-danger" onclick="declineScreening()">Decline</button>
                                <button class="btn btn-secondary" onclick="closeModal('health-screening-details-modal')">Close</button>
                            `;
                        } else {
                            footer.innerHTML = `<button class="btn btn-secondary" onclick="closeModal('health-screening-details-modal')">Close</button>`;
                        }
                        openModal('health-screening-details-modal');
                    }
                });
        }

        function generateScreeningDetailsHTML(data) {
            const s = data.screening;
            let html = `
                <div class="screening-details">
                    <h3>Personal Information</h3>
                    <div class="info-grid">
                        <p><strong>Name:</strong> ${s.Full_Name}</p>
                        <p><strong>Contact:</strong> ${s.Contact_Number}</p>
                        <p><strong>Civil Status:</strong> ${s.civil_status}</p>
                        <p><strong>Occupation:</strong> ${s.occupation}</p>
                        <p><strong>Type of Donor:</strong> ${s.type_of_donor.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</p>
                        <p><strong>Submitted:</strong> ${new Date(s.created_at).toLocaleString()}</p>
                        <p><strong>Status:</strong> <span class="status ${s.status}">${s.status}</span></p>
                        ${s.admin_notes ? `<p><strong>Admin Notes:</strong> ${s.admin_notes}</p>` : ''}
                    </div>
            `;

            // Add infant information if available
            if (data.infants && data.infants.length > 0) {
                html += `<h3>Infant Information</h3>`;
                data.infants.forEach((infant, index) => {
                    html += `
                        <div class="infant-info">
                            <h4>Infant ${index + 1}</h4>
                            <div class="info-grid">
                                <p><strong>Name:</strong> ${infant.Full_Name}</p>
                                <p><strong>Sex:</strong> ${infant.Sex}</p>
                                <p><strong>Date of Birth:</strong> ${new Date(infant.Date_Of_Birth).toLocaleDateString()}</p>
                                <p><strong>Age:</strong> ${infant.Age} months</p>
                                <p><strong>Birth Weight:</strong> ${infant.Birthweight} kg</p>
                            </div>
                        </div>
                    `;
                });
            }

            // Medical History Questions - Exact from form
            if (data.medical_history && data.medical_history.length > 0) {
                html += `<h3>Medical History</h3><div class="questions-section">`;
                const medicalQuestions = [
                    "Have you donated breastmilk before?",
                    "Have you for any reason been deferred as a breastmilk donor?",
                    "Did you have a normal pregnancy and delivery for your most recent pregnancy?",
                    "Do you have any acute or chronic infection such as but not limited to: tuberculosis, hepatitis, systemic disorders?",
                    "Have you been diagnosed with a chronic non-infectious illness such as but not limited to: diabetes, hypertension, heart disease?",
                    "Have you received any blood transfusion or any blood products within the last twelve (12) months?",
                    "Have you received any organ or tissue transplant within the last twelve (12) months?",
                    "Have you had any intake of any alcohol or hard liquor within the last twenty four (24) hours?",
                    "Do you use megadose vitamins or pharmacologically active herbal preparations?",
                    "Do you regularly use over-the-counter medications or systemic preparations such as replacement hormones, birth control hormones, anti-hypoglycemics, blood thinners?",
                    "Are you a total vegetarian/vegan?",
                    "Do you use illicit drugs?",
                    "Do you smoke?",
                    "Are you around people who smoke (passive smoking)?",
                    "Have you had breast augmentation surgery, using silicone breast implants?"
                ];

                data.medical_history.forEach((answer, index) => {
                    if (index < medicalQuestions.length) {
                        html += `
                            <div class="question-answer">
                                <p class="question"><strong>Q${index + 1}:</strong> ${medicalQuestions[index]}</p>
                                <p class="answer"><strong>Answer:</strong> <span class="answer-${answer.answer}">${answer.answer.toUpperCase()}</span></p>
                                ${answer.additional_info ? `<p class="additional-info"><strong>Additional Info:</strong> ${answer.additional_info}</p>` : ''}
                            </div>
                        `;
                    }
                });
                html += `</div>`;
            }

            // Sexual History Questions - Exact from form
            if (data.sexual_history && data.sexual_history.length > 0) {
                html += `<h3>Sexual History</h3><div class="questions-section">`;
                const sexualQuestions = [
                    "Have you ever had syphilis, HIV, herpes or any sexually transmitted disease (STD)?",
                    "Do you have multiple sexual partners?",
                    "Have you had a sexual partner who is: Bisexual, Promiscuous, Has had an STD/AIDS/HIV, Received blood for bleeding problems, or Is an intravenous drug user?",
                    "Have you had a tattoo applied or had an accidental needlestick injury or contact with someone else's blood?"
                ];

                data.sexual_history.forEach((answer, index) => {
                    const questionIndex = answer.question_number - 1;
                    if (questionIndex < sexualQuestions.length && sexualQuestions[questionIndex]) {
                        html += `
                            <div class="question-answer">
                                <p class="question"><strong>Q${answer.question_number}:</strong> ${sexualQuestions[questionIndex]}</p>
                                <p class="answer"><strong>Answer:</strong> <span class="answer-${answer.answer}">${answer.answer.toUpperCase()}</span></p>
                                ${answer.additional_info ? `<p class="additional-info"><strong>Additional Info:</strong> ${answer.additional_info}</p>` : ''}
                            </div>
                        `;
                    }
                });
                html += `</div>`;
            }

            // Donor's Infant Questions - Exact from form
            if (data.donor_infant && data.donor_infant.length > 0) {
                html += `<h3>Donor's Infant</h3><div class="questions-section">`;
                const infantQuestions = [
                    "Is your child healthy?",
                    "Was your child delivered full term?",
                    "Are you exclusively breastfeeding your child?",
                    "Is/was your youngest child jaundiced?",
                    "Has your child ever received milk from another mother?"
                ];

                data.donor_infant.forEach((answer, index) => {
                    if (index < infantQuestions.length) {
                        html += `
                            <div class="question-answer">
                                <p class="question"><strong>Q${index + 1}:</strong> ${infantQuestions[index]}</p>
                                <p class="answer"><strong>Answer:</strong> <span class="answer-${answer.answer}">${answer.answer.toUpperCase()}</span></p>
                                ${answer.additional_info ? `<p class="additional-info"><strong>Additional Info:</strong> ${answer.additional_info}</p>` : ''}
                            </div>
                        `;
                    }
                });
                html += `</div>`;
            }

            html += `</div>`;
            return html;
        }

        function populateWalkInRequestsModal(requests) {
            const tbody = document.getElementById('pending-walk-in-requests-tbody');
            if (!tbody) return;

            tbody.innerHTML = '';
            if (requests.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4">No pending walk-in requests.</td></tr>';
                return;
            }

            requests.forEach(request => {
                const row = document.createElement('tr');
                const date = new Date(request.donation_date).toLocaleDateString();
                const time = new Date(`2000-01-01T${request.donation_time}`).toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                });

                row.innerHTML = `
                    <td>${request.donor_name}</td>
                    <td>${date}</td>
                    <td>${time}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick="openWalkInConfirmationModal(${request.id}, '${request.donor_name}', '${date}', '${time}')">
                            Confirm Donation
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        function populateWalkInDonationsModal(donations) {
            const tbody = document.getElementById('walk-in-donations-tbody');
            if (!tbody) return;

            tbody.innerHTML = '';
            if (donations.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">No walk-in donations recorded yet.</td></tr>';
                return;
            }

            donations.forEach(donation => {
                const row = document.createElement('tr');
                const date = new Date(donation.donation_date).toLocaleDateString();
                const time = new Date(`2000-01-01T${donation.donation_time}`).toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                });

                row.innerHTML = `
                    <td>${donation.Full_Name || 'N/A'}</td>
                    <td><strong style="color: #ff69b4; font-size: 16px;">${donation.number_of_bags || 'N/A'}</strong> bags</td>
                    <td>${donation.total_volume || 'N/A'} ml</td>
                    <td>${date}</td>
                    <td>${time}</td>
                `;
                tbody.appendChild(row);
            });
        }

        function acceptScreening() {
            const adminNotes = prompt('Enter admin notes (optional):');
            updateScreeningStatus('accepted', adminNotes);
        }

        function declineScreening() {
            const adminNotes = prompt('Enter reason for declining (required):');
            if (adminNotes) {
                updateScreeningStatus('declined', adminNotes);
            }
        }

        function updateScreeningStatus(status, adminNotes) {
            fetch(`/health-screening/${currentScreeningId}/update-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ status, admin_notes: adminNotes })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Health screening ${status} successfully!`);
                    closeModal('health-screening-details-modal');
                    // Refresh relevant views
                    if(status === 'accepted') loadReportData('accepted-screening');
                    if(status === 'declined') loadReportData('declined-screening');
                    loadReportData('users-undergo-screening');
                } else {
                    alert('Error updating status: ' + data.message);
                }
            });
        }

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if(modal) modal.style.display = 'block';
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if(modal) modal.style.display = 'none';
        }

        // Global calendar variable
        var adminCalendar = null;

        document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    adminCalendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        dateClick: function(info) {
            openAvailabilityModal(info.dateStr);
        },
        events: function(fetchInfo, successCallback, failureCallback) {
            fetch('{{ route("admin.availability.get") }}')
                .then(response => response.json())
                .then(data => {
                    var events = data.map(function(item) {
                        return {
                            start: item.date,
                            display: 'background',
                            backgroundColor: '#ffc0cb',
                            borderColor: '#ff69b4'
                        };
                    });
                    successCallback(events);
                })
                .catch(error => failureCallback(error));
        },
        eventDidMount: function(info) {
            if (info.event.display === 'background') {
                var dayEl = info.el.closest('.fc-daygrid-day');
                if (dayEl) {
                    dayEl.style.backgroundColor = '#ffc0cb';
                    dayEl.style.borderColor = '#ff69b4';
                }
            }
        },
        datesSet: function(dateInfo) {
            // Highlight the current week
            var today = new Date();
            var startOfWeek = new Date(today.setDate(today.getDate() - today.getDay()));
            var endOfWeek = new Date(today.setDate(today.getDate() - today.getDay() + 6));

            document.querySelectorAll('.fc-daygrid-day').forEach(function(dayEl) {
                var date = new Date(dayEl.dataset.date);
                if (date >= startOfWeek && date <= endOfWeek) {
                    dayEl.style.backgroundColor = '#e0e0e0'; // Highlight color
                }
            });
        }
    });
    adminCalendar.render();
});

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("admin.logout") }}';
                form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Close modal if clicking outside of it
        window.onclick = function(event) {
            document.querySelectorAll('.modal').forEach(modal => {
                if (event.target == modal) {
                    closeModal(modal.id);
                }
            });
        }
    </script>
</body>
</html>
