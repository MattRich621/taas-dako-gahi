<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reports - Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #fff;
            display: flex;
            min-height: 100vh;
        }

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
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 30px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .page-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .breadcrumb {
            color: #666;
        }

        .back-link {
            color: #ff69b4;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .top-actions {
            display: flex;
            gap: 10px;
        }

        .btn-outline {
            padding: 8px 16px;
            border: 1px solid #ff69b4;
            background: transparent;
            color: #ff69b4;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: #ff69b4;
            color: #fff;
        }

        .reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .report-category {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .report-category:hover {
            transform: translateY(-5px);
        }

        .category-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .category-icon {
            font-size: 24px;
            margin-right: 10px;
        }

        .category-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .report-list {
            list-style: none;
        }

        .report-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .report-item:last-child {
            border-bottom: none;
        }

        .report-item:hover {
            color: #ff69b4;
        }

        .report-item-icon {
            margin-right: 8px;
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
            border-radius: 10px;
            width: 90%;
            max-width: 1200px;
            max-height: 80vh;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .modal-header {
            background: #ff69b4;
            color: #fff;
            padding: 20px;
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
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-body {
            padding: 20px;
            max-height: 60vh;
            overflow-y: auto;
        }

        .table-container {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .data-table th,
        .data-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .data-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        .data-table tr:hover {
            background-color: #f5f5f5;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-accepted {
            background-color: #d4edda;
            color: #155724;
        }

        .status-declined {
            background-color: #f8d7da;
            color: #721c24;
        }

        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }

        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Availability Settings styles (shared) */
        .availability-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; }
        .day-schedule { background:#f8f9fa; border:1px solid #e9ecef; border-radius:8px; padding:16px; }
        .day-schedule h4 { margin:0 0 10px 0; font-size:16px; }
        .time-inputs .form-group { margin-bottom:10px; }
        .time-inputs label { display:block; font-size:12px; color:#666; margin-bottom:6px; }
        .time-inputs input[type="time"] { width:100%; padding:8px; border:1px solid #ddd; border-radius:4px; }
        .form-actions { text-align:center; margin-top:16px; }
        .submit-btn { background:#ff69b4; color:#fff; border:none; padding:10px 18px; border-radius:6px; cursor:pointer; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-container">
            <div class="logo">LOGO</div>
            <div class="admin-label">ADMIN</div>
        </div>
        
        <div class="nav-menu">
            <a href="{{ route('admin.dashboard') }}" class="nav-item">
                <div class="nav-icon">📊</div>
                <div class="nav-text">Dashboard</div>
            </a>
            <a href="{{ route('admin.health-screening') }}" class="nav-item">
                <div class="nav-icon">🏥</div>
                <div class="nav-text">Health Screening</div>
            </a>
            <a href="{{ route('admin.donor-reports') }}" class="nav-item">
                <div class="nav-icon">📋</div>
                <div class="nav-text">Donor Reports</div>
            </a>
            <a href="{{ route('admin.milk-requests') }}" class="nav-item">
                <div class="nav-icon">🥛</div>
                <div class="nav-text">Milk Requests</div>
            </a>
            <a href="{{ route('admin.milk-inventory') }}" class="nav-item">
                <div class="nav-icon">📦</div>
                <div class="nav-text">Milk Inventory</div>
            </a>
            <a href="{{ route('admin.reports') }}" class="nav-item active">
                <div class="nav-icon">📊</div>
                <div class="nav-text">Reports</div>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div>
                <div class="page-title">Reports Dashboard</div>
                <div class="breadcrumb">
                    <a href="{{ route('admin.dashboard') }}" class="back-link">← Back to Dashboard</a>
                </div>
            </div>
            <div class="top-actions">
                <button class="btn-outline" onclick="window.print()">🖨️ Print</button>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="reports-grid">
            <!-- Breastmilk Request Reports -->
            <div class="report-category">
                <div class="category-header">
                    <div class="category-icon">🥛</div>
                    <div class="category-title">Breastmilk Request Reports</div>
                </div>
                <ul class="report-list">
                    <li class="report-item" onclick="loadReport('all-requests', 'All Breastmilk Requests')">
                        <span class="report-item-icon">📋</span>
                        All Breastmilk Requests
                    </li>
                    <li class="report-item" onclick="loadReport('accepted-requests', 'Accepted Breastmilk Requests')">
                        <span class="report-item-icon">✅</span>
                        Accepted Requests
                    </li>
                    <li class="report-item" onclick="loadReport('declined-requests', 'Declined Breastmilk Requests')">
                        <span class="report-item-icon">❌</span>
                        Declined Requests
                    </li>
                </ul>
            </div>

            <!-- Breastmilk Donation Reports -->
            <div class="report-category">
                <div class="category-header">
                    <div class="category-icon">💝</div>
                    <div class="category-title">Breastmilk Donation Reports</div>
                </div>
                <ul class="report-list">
                    <li class="report-item" onclick="loadReport('all-donations', 'All Breastmilk Donations')">
                        <span class="report-item-icon">📊</span>
                        All Donations
                    </li>
                    <li class="report-item" onclick="loadReport('walk-in-donations', 'Walk-in Donations')">
                        <span class="report-item-icon">🚶</span>
                        Walk-in Donations
                    </li>
                    <li class="report-item" onclick="loadReport('pickup-donations', 'Pickup Donations')">
                        <span class="report-item-icon">🏠</span>
                        Pickup Donations
                    </li>
                </ul>
            </div>

            <!-- Inventory Reports -->
            <div class="report-category">
                <div class="category-header">
                    <div class="category-icon">📦</div>
                    <div class="category-title">Inventory Reports</div>
                </div>
                <ul class="report-list">
                    <li class="report-item" onclick="loadReport('unpasteurized', 'Unpasteurized Donations')">
                        <span class="report-item-icon">🥛</span>
                        Unpasteurized Donations
                    </li>
                    <li class="report-item" onclick="loadReport('pasteurized', 'Pasteurized Donations')">
                        <span class="report-item-icon">🔥</span>
                        Pasteurized Donations
                    </li>
                    <li class="report-item" onclick="loadReport('dispensed', 'Dispensed Donations')">
                        <span class="report-item-icon">📤</span>
                        Dispensed Donations
                    </li>
                </ul>
            </div>

            <!-- Monthly Reports -->
            <div class="report-category">
                <div class="category-header">
                    <div class="category-icon">📅</div>
                    <div class="category-title">Monthly Reports</div>
                </div>
                <ul class="report-list">
                    <li class="report-item" onclick="loadReport('monthly', 'Monthly Summary')">
                        <span class="report-item-icon">📈</span>
                        Monthly Summary
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Report Modal -->
    <div id="reportModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Report</h3>
                <button class="close-btn" onclick="closeModal('reportModal')">&times;</button>
            </div>
            <div class="modal-body" id="modalBody">
                <div class="loading">Loading report data...</div>
            </div>
        </div>
    </div>

    

    <script>
        let currentReportType = '';

        

        function loadReport(reportType, title) {
            currentReportType = reportType;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalBody').innerHTML = '<div class="loading">Loading report data...</div>';
            document.getElementById('reportModal').style.display = 'block';

            let endpoint = '';
            let tableHeaders = [];

            switch (reportType) {
                case 'all-requests':
                    endpoint = '/admin/reports/breastmilk-requests/all';
                    tableHeaders = ['Full Name', 'Phone Number', 'Date', 'Time', 'Prescription', 'Status'];
                    break;
                case 'accepted-requests':
                    endpoint = '/admin/reports/breastmilk-requests/accepted';
                    tableHeaders = ['Guardian Name', 'Address', 'Phone Number', 'Infant Name', 'Age', 'Dispensed Volume', 'Date'];
                    break;
                case 'declined-requests':
                    endpoint = '/admin/reports/breastmilk-requests/declined';
                    tableHeaders = ['Guardian Name', 'Address', 'Phone Number', 'Date', 'Feedback'];
                    break;
                case 'all-donations':
                    endpoint = '/admin/reports/breastmilk-donations/all';
                    tableHeaders = ['Full Name', 'Donation Method', 'Number of Bags', 'Total Volume', 'Date', 'Time'];
                    break;
                case 'walk-in-donations':
                    endpoint = '/admin/reports/breastmilk-donations/walk-in';
                    tableHeaders = ['Donor Full Name', 'Number of Bags', 'Total Volume', 'Date', 'Time'];
                    break;
                case 'pickup-donations':
                    endpoint = '/admin/reports/breastmilk-donations/pickup';
                    tableHeaders = ['Donor Full Name', 'Address', 'Number of Bags', 'Total Volume', 'Date', 'Time'];
                    break;
                case 'unpasteurized':
                    endpoint = '/admin/reports/inventory/unpasteurized';
                    tableHeaders = ['Donor Name', 'Number of Bags', 'Total Volume', 'Date', 'Time'];
                    break;
                case 'pasteurized':
                    endpoint = '/admin/reports/inventory/pasteurized';
                    tableHeaders = ['Batch Number', 'Donor Name', 'Number of Bags', 'Total Volume', 'Date Pasteurized', 'Time Pasteurized'];
                    break;
                case 'dispensed':
                    endpoint = '/admin/reports/inventory/dispensed';
                    tableHeaders = ['Guardian Name', 'Volume', 'Recipient Name', 'Donor Name', 'Batch Number', 'Date', 'Time'];
                    break;
                case 'monthly':
                    endpoint = '/admin/reports/monthly';
                    tableHeaders = ['Month', 'Total Donations', 'Total Volume', 'Total Requests', 'Total Volume Requested'];
                    break;
            }

            fetch(endpoint)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayReportData(data.data, tableHeaders, reportType);
                    } else {
                        document.getElementById('modalBody').innerHTML = '<div class="no-data">Error loading report data</div>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('modalBody').innerHTML = '<div class="no-data">Error loading report data</div>';
                });
        }

        function displayReportData(data, headers, reportType) {
            const modalBody = document.getElementById('modalBody');
            
            if (!data || data.length === 0) {
                modalBody.innerHTML = '<div class="no-data">No data available for this report</div>';
                return;
            }

            let tableHTML = '<div class="table-container"><table class="data-table"><thead><tr>';
            
            // Add headers
            headers.forEach(header => {
                tableHTML += `<th>${header}</th>`;
            });
            tableHTML += '</tr></thead><tbody>';

            // Add data rows
            data.forEach(item => {
                tableHTML += '<tr>';
                
                switch (reportType) {
                    case 'all-requests':
                        tableHTML += `
                            <td>${item.Full_Name || 'N/A'}</td>
                            <td>${item.Contact_Number || 'N/A'}</td>
                            <td>${item.Date || 'N/A'}</td>
                            <td>${item.Time || 'N/A'}</td>
                            <td>${item.Prescription || 'N/A'}</td>
                            <td><span class="status-badge status-${item.status || 'pending'}">${(item.status || 'pending').toUpperCase()}</span></td>
                        `;
                        break;
                    case 'accepted-requests':
                        tableHTML += `
                            <td>${item.Guardian_Name || 'N/A'}</td>
                            <td>${item.Address || 'N/A'}</td>
                            <td>${item.Contact_Number || 'N/A'}</td>
                            <td>${item.Infant_Name || 'N/A'}</td>
                            <td>${item.Age || 'N/A'}</td>
                            <td>${item.Dispensed_Volume || 'N/A'}</td>
                            <td>${item.Date || 'N/A'}</td>
                        `;
                        break;
                    case 'declined-requests':
                        tableHTML += `
                            <td>${item.Guardian_Name || 'N/A'}</td>
                            <td>${item.Address || 'N/A'}</td>
                            <td>${item.Contact_Number || 'N/A'}</td>
                            <td>${item.Date || 'N/A'}</td>
                            <td>${item.Feedback || 'N/A'}</td>
                        `;
                        break;
                    case 'all-donations':
                        tableHTML += `
                            <td>${item.Full_Name || 'N/A'}</td>
                            <td>${item.Donation_Method || 'N/A'}</td>
                            <td>${item.Number_Of_Bag || 'N/A'}</td>
                            <td>${item.Volume_Per_Bag || 'N/A'} ml</td>
                            <td>${item.Donation_Date || 'N/A'}</td>
                            <td>${item.Donation_Time || 'N/A'}</td>
                        `;
                        break;
                    case 'walk-in-donations':
                        tableHTML += `
                            <td>${item.Full_Name || 'N/A'}</td>
                            <td><strong style="color: #ff69b4;">${item.number_of_bags || 'N/A'}</strong> bags</td>
                            <td>${item.total_volume || 'N/A'} ml</td>
                            <td>${item.donation_date || 'N/A'}</td>
                            <td>${item.donation_time || 'N/A'}</td>
                        `;
                        break;
                    case 'pickup-donations':
                        tableHTML += `
                            <td>${item.Full_Name || 'N/A'}</td>
                            <td>${item.pickup_address || 'N/A'}</td>
                            <td>${item.number_of_bags || 'N/A'}</td>
                            <td>${item.total_volume || 'N/A'} ml</td>
                            <td>${item.donation_date || 'N/A'}</td>
                            <td>${item.donation_time || 'N/A'}</td>
                        `;
                        break;
                    case 'unpasteurized':
                        tableHTML += `
                            <td>${item.Full_Name || 'N/A'}</td>
                            <td>${item.Number_Of_Bag || 'N/A'}</td>
                            <td>${item.Volume_Per_Bag || 'N/A'} ml</td>
                            <td>${item.Donation_Date || 'N/A'}</td>
                            <td>${item.Donation_Time || 'N/A'}</td>
                        `;
                        break;
                    case 'pasteurized':
                        tableHTML += `
                            <td>${item.Batch_Number || 'N/A'}</td>
                            <td>${item.Full_Name || 'N/A'}</td>
                            <td>${item.Number_Of_Bag || 'N/A'}</td>
                            <td>${item.Volume_Per_Bag || 'N/A'} ml</td>
                            <td>${item.Pasteurized_Date || 'N/A'}</td>
                            <td>${item.Pasteurized_Time || 'N/A'}</td>
                        `;
                        break;
                    case 'dispensed':
                        tableHTML += `
                            <td>${item.Guardian_Name || 'N/A'}</td>
                            <td>${item.Volume || 'N/A'} ml</td>
                            <td>${item.Recipient_Name || 'N/A'}</td>
                            <td>${item.Donor_Name || 'N/A'}</td>
                            <td>${item.Batch_Number || 'N/A'}</td>
                            <td>${item.Date || 'N/A'}</td>
                            <td>${item.Time || 'N/A'}</td>
                        `;
                        break;
                    case 'monthly':
                        tableHTML += `
                            <td>${item.month || 'N/A'}</td>
                            <td>${item.total_donations || '0'}</td>
                            <td>${item.total_volume || '0'} ml</td>
                            <td>${item.total_requests || '0'}</td>
                            <td>${item.total_volume_requested || '0'} ml</td>
                        `;
                        break;
                }
                
                tableHTML += '</tr>';
            });

            tableHTML += '</tbody></table></div>';
            modalBody.innerHTML = tableHTML;
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const reportModal = document.getElementById('reportModal');
            if (event.target === reportModal) closeModal('reportModal');
        }

        // Auto-load report if specified in URL
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const reportParam = urlParams.get('report');
            
            if (reportParam) {
                const reportMapping = {
                    'requested-breastmilk': 'all-requests',
                    'accepted-requests': 'accepted-requests',
                    'declined-requests': 'declined-requests',
                    'all-donations': 'all-donations',
                    'walk-in-donations': 'walk-in-donations',
                    'pickup-donations': 'pickup-donations',
                    'unpasteurized-breastmilk': 'unpasteurized',
                    'pasteurized-breastmilk': 'pasteurized',
                    'dispensed-breastmilk': 'dispensed',
                    'monthly-summary': 'monthly'
                };
                
                const reportType = reportMapping[reportParam];
                if (reportType) {
                    const reportTitles = {
                        'all-requests': 'All Breastmilk Requests',
                        'accepted-requests': 'Accepted Breastmilk Requests',
                        'declined-requests': 'Declined Breastmilk Requests',
                        'all-donations': 'All Breastmilk Donations',
                        'walk-in-donations': 'Walk-in Donations',
                        'pickup-donations': 'Pickup Donations',
                        'unpasteurized': 'Unpasteurized Donations',
                        'pasteurized': 'Pasteurized Donations',
                        'dispensed': 'Dispensed Donations',
                        'monthly': 'Monthly Summary'
                    };
                    
                    loadReport(reportType, reportTitles[reportType]);
                }
            }
        });
    </script>
</body>
</html>
