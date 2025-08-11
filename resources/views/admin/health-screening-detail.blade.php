<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Health Screening Details - Admin Dashboard</title>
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
            background-color: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .top-actions { display:flex; gap:10px; align-items:center; }
        .btn-outline { background:#fff; border:1px solid #ddd; color:#333; padding:10px 16px; border-radius:6px; }
        .btn-outline:hover { background:#f6f7f9; }

        .breadcrumb {
            color: #666;
            font-size: 14px;
        }

        .content-box {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #ffb6ce;
            padding-bottom: 10px;
        }

        .user-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-item {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
        }

        .info-label {
            font-weight: bold;
            color: #666;
            margin-bottom: 5px;
        }

        .info-value {
            color: #333;
            font-size: 16px;
        }

        .question-section {
            margin-bottom: 30px;
        }

        .question-item {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .question-text {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .answer {
            color: #666;
        }

        .answer.yes {
            color: #dc3545;
            font-weight: bold;
        }

        .answer.no {
            color: #28a745;
            font-weight: bold;
        }

        .additional-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 10px;
            border-radius: 4px;
            margin-top: 5px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn-success {
            background-color: #28a745;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-danger {
            background-color: #dc3545;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: #fff;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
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

        .admin-notes {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
        }

        .notes-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .back-link {
            color: #ff69b4;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 20px;
            display: inline-block;
        }

        .back-link:hover {
            text-decoration: underline;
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
            <a href="{{ route('admin.health-screening') }}" class="nav-item active">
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
            <a href="{{ route('admin.reports') }}" class="nav-item">
                <div class="nav-icon">📊</div>
                <div class="nav-text">Reports</div>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar" id="topBar">
            <div>
                <div class="page-title">Health Screening Details</div>
                <div class="breadcrumb">
                    <a href="{{ route('admin.health-screening') }}" class="back-link">← Back to Health Screening</a>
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

        <div class="content-box">
            <h2 class="section-title">User Information</h2>
            <div class="user-info">
                <div class="info-item">
                    <div class="info-label">Full Name</div>
                    <div class="info-value">{{ $screening->Full_Name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Contact Number</div>
                    <div class="info-value">{{ $screening->Contact_Number }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Civil Status</div>
                    <div class="info-value">{{ $screening->civil_status }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Occupation</div>
                    <div class="info-value">{{ $screening->occupation }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Type of Donor</div>
                    <div class="info-value">{{ ucfirst(str_replace('_', ' ', $screening->type_of_donor)) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status-badge status-{{ $screening->status }}">{{ ucfirst($screening->status) }}</span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Submitted Date</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($screening->created_at)->format('M d, Y h:i A') }}</div>
                </div>
            </div>

            @if($screening->admin_notes)
                <div class="admin-notes">
                    <div class="notes-label">Admin Notes:</div>
                    <div>{{ $screening->admin_notes }}</div>
                </div>
            @endif
        </div>

        <!-- Infant Information Section -->
        @if($infants && count($infants) > 0)
            <div class="content-box">
                <h2 class="section-title">Infant Information</h2>
                <div class="infant-info">
                    @foreach($infants as $infant)
                        <div class="infant-item" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 6px;">
                            <h3 style="margin-bottom: 10px; color: #333;">Infant #{{ $loop->iteration }}</h3>
                            <div class="info-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="info-item">
                                    <div class="info-label">Infant Name</div>
                                    <div class="info-value">{{ $infant->infant_name }}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Date of Birth</div>
                                    <div class="info-value">{{ \Carbon\Carbon::parse($infant->date_of_birth)->format('M d, Y') }}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Age</div>
                                    <div class="info-value">{{ $infant->age }} months</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Sex</div>
                                    <div class="info-value">{{ ucfirst($infant->sex) }}</div>
                                </div>
                                <div class="info-item" style="grid-column: 1 / -1;">
                                    <div class="info-label">Health Status</div>
                                    <div class="info-value">{{ $infant->health_status }}</div>
                                </div>
                                @if($infant->additional_notes)
                                    <div class="info-item" style="grid-column: 1 / -1;">
                                        <div class="info-label">Additional Notes</div>
                                        <div class="info-value">{{ $infant->additional_notes }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Medical History Section -->
        <div class="content-box">
            <h2 class="section-title">Medical History Questions</h2>
            <div class="question-section">
                @foreach($medicalHistory as $answer)
                    <div class="question-item">
                        <div class="question-text">Question {{ $answer->question_number }}:</div>
                        <div class="answer {{ $answer->answer }}">
                            {{ ucfirst($answer->answer) }}
                        </div>
                        @if($answer->additional_info)
                            <div class="additional-info">
                                <strong>Additional Information:</strong> {{ $answer->additional_info }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Sexual History Section -->
        <div class="content-box">
            <h2 class="section-title">Sexual History Questions</h2>
            <div class="question-section">
                @foreach($sexualHistory as $answer)
                    <div class="question-item">
                        <div class="question-text">Question {{ $answer->question_number }}:</div>
                        <div class="answer {{ $answer->answer }}">
                            {{ ucfirst($answer->answer) }}
                        </div>
                        @if($answer->additional_info)
                            <div class="additional-info">
                                <strong>Additional Information:</strong> {{ $answer->additional_info }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Donor's Infant Section -->
        <div class="content-box">
            <h2 class="section-title">Donor's Infant Questions</h2>
            <div class="question-section">
                @foreach($donorInfant as $answer)
                    <div class="question-item">
                        <div class="question-text">Question {{ $answer->question_number }}:</div>
                        <div class="answer {{ $answer->answer }}">
                            {{ ucfirst($answer->answer) }}
                        </div>
                        @if($answer->additional_info)
                            <div class="additional-info">
                                <strong>Additional Information:</strong> {{ $answer->additional_info }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Action Buttons -->
        @if($screening->status === 'pending')
            <div class="content-box">
                <h2 class="section-title">Admin Actions</h2>
                <form method="POST" action="{{ route('admin.health-screening.update-status', $screening->Health_Screening_ID) }}" id="statusForm">
                    @csrf
                    <div style="margin-bottom: 20px;">
                        <label for="admin_notes" style="display: block; margin-bottom: 5px; font-weight: bold;">Admin Notes (Optional):</label>
                        <textarea name="admin_notes" id="admin_notes" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; resize: vertical;">{{ $screening->admin_notes }}</textarea>
                    </div>
                    <div class="action-buttons">
                        <button type="submit" name="status" value="accepted" class="btn btn-success" onclick="return confirm('Are you sure you want to accept this health screening?')">
                            ✅ Accept Health Screening
                        </button>
                        <button type="submit" name="status" value="declined" class="btn btn-danger" onclick="return confirm('Are you sure you want to decline this health screening?')">
                            ❌ Decline Health Screening
                        </button>
                        <a href="{{ route('admin.health-screening') }}" class="btn btn-secondary">← Back to Health Screening</a>
                    </div>
                </form>
            </div>
        @else
            <div class="content-box">
                <div class="action-buttons">
                    <a href="{{ route('admin.health-screening') }}" class="btn btn-secondary">← Back to Health Screening</a>
                    <button type="button" class="btn btn-secondary" onclick="window.print()">🖨️ Print Form</button>
                </div>
            </div>
        @endif
        <script>
            // Hide chrome when printing for a clean printout
            window.addEventListener('beforeprint', function(){
                var top = document.getElementById('topBar');
                if (top) top.style.display = 'none';
                document.querySelectorAll('.content-box').forEach(function(el){ el.style.boxShadow = 'none'; });
            });
            window.addEventListener('afterprint', function(){
                var top = document.getElementById('topBar');
                if (top) top.style.display = '';
                document.querySelectorAll('.content-box').forEach(function(el){ el.style.boxShadow = ''; });
            });
        </script>
    </div>
</body>
</html>
