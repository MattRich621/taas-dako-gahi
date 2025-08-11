<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Breastmilk Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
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

        .user-label {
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
            display: flex;
            flex-direction: column;
        }

        /* Top Bar Styles */
        .top-bar {
            background-color: #fff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ffb6ce;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .menu-toggle {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #333;
        }

        .page-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #333;
            position: relative;
        }

        .logout-btn {
            background-color: #ff69b4;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #e55a9e;
        }

        /* Dashboard Content */
        .dashboard-content {
            flex: 1;
            padding: 30px;
            background-color: #f8f9fa;
        }

        .content-box {
            background-color: #ffd1df;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .content-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 25px;
            text-align: center;
        }

        .step-guide {
            max-width: 800px;
            margin: 0 auto;
        }

        .step-item {
            margin-bottom: 25px;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .step-number {
            display: inline-block;
            width: 30px;
            height: 30px;
            background-color: #ff69b4;
            color: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            font-weight: bold;
            margin-right: 15px;
        }

        .step-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .step-description {
            color: #666;
            line-height: 1.6;
        }

        /* Donation Options Styles */
        .donation-options {
            display: flex;
            justify-content: space-around;
            gap: 20px;
            margin-top: 30px;
        }

        .donation-option {
            flex: 1;
            background-color: #fff;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .donation-option:hover {
            transform: translateY(-5px);
        }

        .option-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .donation-option h3 {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .donation-option p {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }

        /* Form Styles */
        .form-section {
            margin-bottom: 25px;
        }

        .form-section h3 {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }

        .form-group {
            flex: 1;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
        }

        .form-group input[type="text"],
        .form-group input[type="date"],
        .form-group input[type="number"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-group input[type="radio"],
        .form-group input[type="checkbox"] {
            margin-right: 5px;
        }

        .radio-group {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }

        .radio-group label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .checkbox-group label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .question-group {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #ff69b4;
        }

        .question-group p {
            margin-bottom: 10px;
            color: #333;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .submit-btn, .cancel-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .submit-btn {
            background-color: #ff69b4;
            color: #fff;
        }

        .submit-btn:hover {
            background-color: #e55a9e;
        }

        .cancel-btn {
            background-color: #eee;
            color: #333;
        }

        .cancel-btn:hover {
            background-color: #ddd;
        }

        /* Donation History Styles */
        .donation-history {
            margin-top: 20px;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .history-table th,
        .history-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .history-table th {
            background-color: #ffb6ce;
            color: #333;
            font-weight: bold;
        }

        .history-table tr:hover {
            background-color: #f8f9fa;
        }

        /* Enhanced styling for number of bags column */
        .history-table th:nth-child(2) {
            background-color: #ff69b4;
            color: white;
            text-align: center;
        }

        .history-table td:nth-child(2) {
            text-align: center;
            background-color: #fff0f5;
            font-weight: bold;
        }

        /* Success Message Animation Styles */
        #success-message {
            animation: slideInDown 0.5s ease-out;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Success message close button hover effect */
        #success-message button:hover {
            background-color: rgba(21, 87, 36, 0.1);
            border-radius: 50%;
        }

        /* Breastmilk Request Form Styles */
        .request-form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .form-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 20px 0;
            font-size: 18px;
            font-weight: 600;
            color: #333;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-title .icon {
            font-size: 20px;
            color: #ff69b4;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-label .icon {
            font-size: 16px;
            color: #ff69b4;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #ff69b4;
            box-shadow: 0 0 0 3px rgba(255, 105, 180, 0.1);
            transform: translateY(-1px);
        }

        .form-control:valid {
            border-color: #28a745;
        }

        .form-help {
            display: block;
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            font-style: italic;
        }

        /* File Upload Styles */
        .file-upload-container {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .file-input {
            display: none;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: linear-gradient(135deg, #ff69b4, #d63384);
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .file-upload-label:hover {
            background: linear-gradient(135deg, #e91e63, #c2185b);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.4);
        }

        .file-name {
            color: #666;
            font-style: italic;
            flex: 1;
        }

        .prescription-preview {
            margin-top: 15px;
            text-align: center;
        }

        /* Warning Section */
        .warning-section {
            margin: 30px 0;
        }

        .warning-box {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            border: 2px solid #ffc107;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.2);
        }

        .warning-icon {
            font-size: 24px;
            color: #856404;
            flex-shrink: 0;
        }

        .warning-content h4 {
            margin: 0 0 10px 0;
            color: #856404;
            font-weight: 600;
        }

        .warning-content p {
            margin: 0;
            color: #856404;
            line-height: 1.5;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #218838, #1e7e34);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .request-form-container {
                padding: 10px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .file-upload-container {
                flex-direction: column;
                align-items: stretch;
            }

            .warning-box {
                flex-direction: column;
                text-align: center;
            }
        }

        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .status.pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status.accepted {
            background-color: #d4edda;
            color: #155724;
        }

        .status.declined {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                z-index: 1000;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .content-box {
                padding: 20px;
            }

            .step-item {
                padding: 15px;
            }

            .donation-options {
                flex-direction: column;
                gap: 15px;
            }

            .donation-option {
                padding: 20px;
            }

            .form-row {
                flex-direction: column;
                gap: 10px;
            }
        }

        /* Icons using CSS */
        .icon-dashboard::before { content: "📊"; }
        .icon-health::before { content: "❤️"; }
        .icon-donate::before { content: "💧"; }
        .icon-history::before { content: "📋"; }
        .icon-request::before { content: "🍼"; }
        .icon-menu::before { content: "☰"; }
        .icon-notification::before { content: "🔔"; }

        /* Improved Health Screening UI */
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            border: 1px solid #f0f1f3;
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #ffb6ce, #ff69b4);
            color: #fff;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
        }
        .card-body { padding: 22px 24px; }
        .subtext { color: #667085; font-size: 14px; margin-top: 6px; }
        .section {
            border: 1px solid #eee;
            border-radius: 10px;
            margin-bottom: 18px;
            overflow: hidden;
        }
        .section-title {
            background: #fafbfc;
            padding: 14px 18px;
            font-weight: 700;
            color: #38404b;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-content { padding: 16px 18px; }
        .section-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .field label { display:block; font-size: 12px; font-weight: 700; color:#6b7280; margin-bottom:6px; text-transform: uppercase; }
        .field input[type="text"],
        .field input[type="number"],
        .field input[type="date"],
        .field select,
        .field textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: #fff;
        }
        .helper { font-size: 12px; color:#9aa1ab; margin-top:6px; }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .pill.pending { background:#fff3cd; color:#856404; }
        .pill.accepted { background:#d4edda; color:#155724; }
        .pill.declined { background:#f8d7da; color:#721c24; }
        .actions { display:flex; gap:10px; justify-content: flex-end; margin-top: 10px; }
        .btn-primary-solid { background:#ff69b4; color:#fff; border:none; padding: 10px 16px; border-radius:8px; cursor:pointer; }
        .btn-secondary-outline { background:#fff; color:#38404b; border:1px solid #e5e7eb; padding: 10px 16px; border-radius:8px; cursor:pointer; }
        details.section summary { list-style: none; cursor: pointer; }
        details.section summary::-webkit-details-marker { display: none; }
        .chevron { margin-left: auto; transition: transform .2s ease; }
        details[open] .chevron { transform: rotate(180deg); }

        /* Notification badge */
        .notification-container { position: relative; display: inline-block; }
        .notification-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background-color: #ff4444;
            color: #fff;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 11px;
            font-weight: 700;
            min-width: 18px;
            line-height: 1.2;
            text-align: center;
            display: none;
        }

        /* Notification modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal-content { background: #fff; margin: 8% auto; border-radius: 10px; width: 90%; max-width: 700px; overflow: hidden; }
        .modal-header { display:flex; justify-content: space-between; align-items:center; padding: 16px 20px; background: #ff69b4; color: #fff; }
        .modal-body { padding: 20px; max-height: 60vh; overflow-y: auto; }
        .close-btn { background:none; border:none; color:#fff; font-size:24px; cursor:pointer; }
        .notification-item { padding: 12px 0; border-bottom: 1px solid #eee; }
        .notification-item:last-child { border-bottom: none; }
        .notification-title { font-weight: 700; color:#333; margin-bottom: 6px; }
        .notification-message { color:#555; margin-bottom: 6px; }
        .notification-time { color:#999; font-size: 12px; }
        .modal-actions { padding: 12px 20px; border-top: 1px solid #eee; text-align: right; }
        .btn-link { background: none; border: none; color: #007bff; cursor: pointer; font-size: 14px; }

        /* Modal Styles */
        .modal-calendar {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.6);
        }

        .modal-calendar-content {
            background-color: #fefefe;
            margin: 2% auto;
            padding: 25px;
            border-radius: 12px;
            width: 95%;
            max-width: 1000px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            position: relative;
        }

        .close-calendar-modal {
            color: #aaa;
            position: absolute;
            top: 15px;
            right: 25px;
            font-size: 35px;
            font-weight: bold;
            cursor: pointer;
        }


        .fc-day-disabled {
            background-color: #f5f5f5;
            cursor: not-allowed;
        }
        .available-day {
            background-color: #d4edda !important;
        }
        .day-selected {
            background-color: #ffc107 !important;
        }
        .time-slot-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        .time-slot-btn {
            padding: 12px 16px;
            border: 2px solid #ff69b4;
            border-radius: 10px;
            background-color: #fff;
            color: #ff69b4;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 14px;
            min-width: 120px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .time-slot-btn.selected,
        .time-slot-btn:hover {
            background-color: #ff69b4;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(255, 105, 180, 0.4);
        }

        .time-slot-btn:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(255, 105, 180, 0.3);
        }

        /* Pink rectangle styling for available days */
        #walkInModal .fc-daygrid-day.fc-day-available,
        .modal-calendar .fc-daygrid-day.fc-day-available {
            background-color: #ffc0cb !important;
            border: 2px solid #ff69b4 !important;
            border-radius: 4px !important;
        }

        /* Day number styling for available days */
        #walkInModal .fc-daygrid-day.fc-day-available .fc-daygrid-day-number,
        .modal-calendar .fc-daygrid-day.fc-day-available .fc-daygrid-day-number {
            color: #ff1493 !important;
            font-weight: bold !important;
        }

        /* Selected day styling */
        .fc-daygrid-day.day-selected {
            background-color: #ff69b4 !important;
            color: white !important;
            border: 3px solid #ff1493 !important;
        }

        /* Hover effect for available days */
        #walkInModal .fc-daygrid-day.fc-day-available:hover {
            background-color: #ffb6c1 !important;
            cursor: pointer !important;
        }

        /* Time slot container styling */
        .time-slot-buttons-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e9ecef;
            margin-top: 20px;
        }

        .selected-date-info {
            background: linear-gradient(135deg, #ffb6ce, #ff69b4);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .selected-date-info h4 {
            color: white !important;
            margin: 0 0 5px 0;
            font-size: 18px;
        }

        .selected-date-info p {
            color: rgba(255,255,255,0.9) !important;
            margin: 0;
            font-size: 14px;
        }

        .time-slots-grid {
            min-height: 60px;
        }

        /* Calendar modal specific styling */
        #walkInCalendar, #homeCollectionCalendar {
            max-width: 100%;
            margin: 0 auto;
        }

        #walkInCalendar .fc-view-harness,
        #homeCollectionCalendar .fc-view-harness {
            height: auto !important;
            min-height: 400px;
        }

        /* Walk-in calendar styling - same as admin */
        #walkInCalendar .fc-header-toolbar {
            margin-bottom: 1.5em !important;
        }
        #walkInCalendar .fc-daygrid-day.fc-day-today {
            background-color: #fff0f5 !important;
        }
        #walkInCalendar .fc-event {
            cursor: default;
        }
        #walkInCalendar .fc-daygrid-day-frame {
            cursor: pointer;
        }

        /* Ensure calendar table fits in modal */
        .modal-calendar .fc-daygrid-body {
            width: 100% !important;
        }

        .modal-calendar .fc-col-header-cell,
        .modal-calendar .fc-daygrid-day {
            min-height: 40px;
        }
        #walkInTimeModal {
            display: none;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo-container">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="logo">
            <div class="user-label">{{ session('user_name', 'USER') }}</div>
        </div>
        
        <nav class="nav-menu">
            <a href="#" class="nav-item active" onclick="showDashboard()">
                <div class="nav-icon icon-dashboard"></div>
                <div class="nav-text">DASHBOARD</div>
            </a>
            
            <a href="#" class="nav-item" onclick="showHealthScreening()">
                <div class="nav-icon icon-health"></div>
                <div class="nav-text">Health Screening</div>
            </a>
            
            <a href="#" class="nav-item" onclick="showDonate()">
                <div class="nav-icon icon-donate"></div>
                <div class="nav-text">Donate</div>
            </a>
            
            <a href="#" class="nav-item" onclick="showDonationHistory()">
                <div class="nav-icon icon-history"></div>
                <div class="nav-text">My Donation History</div>
            </a>
            
            <a href="#" class="nav-item" onclick="showBreastMilkRequest()">
                <div class="nav-icon icon-request"></div>
                <div class="nav-text">BreastMilk Request</div>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h1 id="pageTitle">Dashboard</h1>
            <div class="top-bar-right">
                <div class="notification-container">
                    <button class="notification-btn" onclick="showUserNotifications()">🔔</button>
                    <span id="user-notification-badge" class="notification-badge">0</span>
                </div>
                <button class="logout-btn" onclick="logout()">Logout</button>
            </div>
        </div>
        
        @if(session('success'))
            <div id="success-message" style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin: 20px; border: 1px solid #c3e6cb; transition: opacity 0.5s ease-out, transform 0.5s ease-out; position: relative;">
                <button onclick="hideSuccessMessage()" style="position: absolute; top: 10px; right: 15px; background: none; border: none; font-size: 18px; color: #155724; cursor: pointer; font-weight: bold;">&times;</button>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin: 20px; border: 1px solid #f5c6cb;">
                {{ session('error') }}
            </div>
        @endif



        <!-- Walk-in Donation Modal -->
        <div id="walkInModal" class="modal-calendar">
            <div class="modal-calendar-content">
                <span class="close-calendar-modal" onclick="closeModal('walkInModal')">&times;</span>
                <h2>Walk-in Donation Appointment</h2>
                <div style="background: #e7f3ff; border: 1px solid #b3d9ff; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                    <h4 style="color: #0066cc; margin: 0 0 8px 0; font-size: 16px;">📅 How to Book Your Appointment:</h4>
                    <ol style="color: #333; margin: 0; padding-left: 20px; font-size: 14px;">
                        <li>Look for dates highlighted in <strong style="color: #ff69b4;">pink</strong> - these are available for donations</li>
                        <li>Click on your preferred available date</li>
                        <li>Select a 1-hour time slot that works for you</li>
                        <li>Click "Book Appointment" to confirm</li>
                    </ol>
                </div>
                <div id="walkInCalendar"></div>

                <div class="time-slot-buttons-container" style="margin-top: 20px;">
                    <div class="selected-date-info" style="display: none; text-align: center; margin-bottom: 15px;">
                        <h4 style="color: #ff69b4; margin: 0;">Selected Date: <span id="selectedDateDisplay"></span></h4>
                        <p style="color: #666; margin: 5px 0;">Choose your preferred 1-hour time slot:</p>
                    </div>
                    <div class="time-slots-grid"></div>
                </div>
                <form id="walkInFormModal" action="{{ route('donation.walk-in') }}" method="POST" style="margin-top: 20px;">
                    @csrf
                    <input type="hidden" name="donation_date" id="walkInDateModal">
                    <input type="hidden" name="donation_time" id="walkInTimeModal" required>
                    <button type="submit" class="submit-btn">Book Appointment</button>
                </form>
            </div>
        </div>

        <!-- Home Collection Modal -->
        <div id="homeCollectionModal" class="modal-calendar">
            <div class="modal-calendar-content">
                <span class="close-calendar-modal" onclick="closeModal('homeCollectionModal')">&times;</span>
                <h2>Home Collection Request</h2>
                <form id="homeCollectionFormModal" action="{{ route('donation.home-collection') }}" method="POST" style="margin-top: 20px;">
                    @csrf
                    <div class="form-group">
                        <label for="number_of_bags">Number of Bags</label>
                        <input type="number" name="number_of_bags" id="number_of_bags" required>
                    </div>
                    <div class="form-group">
                        <label for="total_volume">Total Volume (ml)</label>
                        <input type="number" name="total_volume" id="total_volume" required>
                    </div>
                    <div class="form-group">
                        <label for="homeCollectionDateModal">Date</label>
                        <input type="date" name="donation_date" id="homeCollectionDateModal" onchange="loadAvailableSlots('homeCollection')" required>
                    </div>
                    <div class="form-group">
                        <label for="homeCollectionTimeModal">Time</label>
                        <select name="donation_time" id="homeCollectionTimeModal" required>
                            <option value="">Select a date to see available times</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="pickup_address">Pickup Address</label>
                        <textarea name="pickup_address" id="pickup_address" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Submit Request</button>
                </form>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content" id="dashboardContent">
            <div class="content-box">
                <h1 class="content-title">Welcome, {{ session('user_name', 'User') }}!</h1>
                <h2 class="content-title">Step-by-step guide on how to donate breastmilk:</h2>
                
                <div class="step-guide">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <div class="step-title">Undergo Health Screening</div>
                        <div class="step-description">
                            The milk bank or hospital will inquire about your medical history, lifestyle, medications, and travel history. They may also require blood tests to ensure you are healthy and free from diseases like HIV or hepatitis.
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">2</div>
                        <div class="step-title">Get Approved as a Donor</div>
                        <div class="step-description">
                            Once your health screening is successful, you will be approved as a donor and can begin the donation process.
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">3</div>
                        <div class="step-title">Follow Safe Milk Expression and Storage</div>
                        <div class="step-description">
                            Use clean hands and sterilized equipment when expressing milk. Store the expressed milk in clean, labeled containers with the date and time.
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">4</div>
                        <div class="step-title">Freeze and Store the Milk Properly</div>
                        <div class="step-description">
                            Freeze the milk immediately after pumping and store it in a deep freezer until collection, as required by some milk banks.
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">5</div>
                        <div class="step-title">Coordinate Milk Pickup or Drop-off</div>
                        <div class="step-description">
                            Some milk banks offer pickup services, while others may require you to drop off the milk at a hospital or milk bank location.
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">6</div>
                        <div class="step-title">Repeat as Needed</div>
                        <div class="step-description">
                            Continue donating as long as you are approved and producing excess milk. Regular donations help maintain a steady supply for babies in need.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script>
        let walkInCalendar;
        let availableDates = {};

        // Simple modal helpers
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
            document.body.style.overflow = 'hidden';
            if (modalId === 'walkInModal') {
                // Delay rendering to ensure the modal is fully visible
                setTimeout(() => {
                    if (walkInCalendar) {
                        walkInCalendar.render();
                    }
                }, 10);
            }
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // User notifications (server-side + client-side for real-time updates)
        const NOTIF_STORAGE_KEY = 'user_notifications';
        const LAST_STATUS_KEY = 'hs_last_status';

        function getStoredNotifications() {
            try { return JSON.parse(localStorage.getItem(NOTIF_STORAGE_KEY) || '[]'); } catch (_) { return []; }
        }

        function setStoredNotifications(list) {
            localStorage.setItem(NOTIF_STORAGE_KEY, JSON.stringify(list));
        }

        function unreadCount() {
            return getStoredNotifications().filter(n => !n.is_read).length;
        }

        function updateNotificationBadge() {
            const badge = document.getElementById('user-notification-badge');
            const count = unreadCount();
            if (!badge) return;
            if (count > 0) {
                badge.textContent = String(count);
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        }

        function addScreeningNotificationIfUpdated(status, adminNotes, createdAt) {
            // Only notify when status moves out of pending
            if (!status || status === 'pending') return;
            const last = localStorage.getItem(LAST_STATUS_KEY);
            if (last === status) return; // already notified for this status
            localStorage.setItem(LAST_STATUS_KEY, status);
            const list = getStoredNotifications();
            const title = 'Health Screening Result';
            const message = `Your health screening has been ${status}. ${adminNotes ? 'Notes: ' + adminNotes : ''}`;
            list.unshift({ id: Date.now(), title, message, created_at: createdAt || new Date().toISOString(), is_read: false });
            setStoredNotifications(list);
            updateNotificationBadge();
        }

        function loadUserNotificationsUI() {
            const container = document.getElementById('user-notifications-list');
            if (!container) return;
            
            // Fetch server-side notifications
            fetch('/user/notifications')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Combine server notifications with local notifications
                        const serverNotifications = data.data.map(n => ({
                            id: n.id,
                            title: n.title,
                            message: n.message,
                            created_at: n.created_at,
                            is_read: n.is_read
                        }));
                        const localNotifications = getStoredNotifications();
                        
                        // Merge and deduplicate (server notifications take priority)
                        const allNotifications = [...serverNotifications, ...localNotifications];
                        const uniqueNotifications = allNotifications.filter((notification, index, self) => 
                            index === self.findIndex(n => n.id === notification.id)
                        );
                        
                        container.innerHTML = '';
                        if (uniqueNotifications.length === 0) {
                            container.innerHTML = '<div class="notification-item"><div class="notification-message">No notifications.</div></div>';
                            return;
                        }
                        
                        uniqueNotifications.forEach(n => {
                            const div = document.createElement('div');
                            div.className = 'notification-item';
                            div.innerHTML = `
                                <div class="notification-title">${n.title}</div>
                                <div class="notification-message">${n.message}</div>
                                <div class="notification-time">${new Date(n.created_at).toLocaleString()}</div>
                            `;
                            container.appendChild(div);
                        });
                    }
                })
                .catch(error => {
                    console.error('Error loading notifications:', error);
                    // Fallback to local notifications
                    const list = getStoredNotifications();
                    container.innerHTML = '';
                    if (list.length === 0) {
                        container.innerHTML = '<div class="notification-item"><div class="notification-message">No notifications.</div></div>';
                        return;
                    }
                    list.forEach(n => {
                        const div = document.createElement('div');
                        div.className = 'notification-item';
                        div.innerHTML = `
                            <div class="notification-title">${n.title}</div>
                            <div class="notification-message">${n.message}</div>
                            <div class="notification-time">${new Date(n.created_at).toLocaleString()}</div>
                        `;
                        container.appendChild(div);
                    });
                });
        }

        function showUserNotifications() {
            loadUserNotificationsUI();
            openModal('user-notification-modal');
        }

        function markAllUserNotificationsRead() {
            // Mark server notifications as read
            fetch('/user/notifications', { method: 'GET' })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Mark each unread notification as read
                        data.data.filter(n => !n.is_read).forEach(notification => {
                            fetch(`/user/notifications/${notification.id}/mark-read`, { method: 'POST' })
                                .catch(error => console.error('Error marking notification as read:', error));
                        });
                    }
                })
                .catch(error => console.error('Error fetching notifications:', error));
            
            // Mark local notifications as read
            const list = getStoredNotifications().map(n => ({ ...n, is_read: true }));
            setStoredNotifications(list);
            updateNotificationBadge();
            loadUserNotificationsUI();
        }

        // Load available time slots for donation
        function loadAvailableSlots(dateStr, formType) {
            const timeSlotsContainer = document.querySelector('#' + formType + 'Modal .time-slot-buttons-container');
            const timeSlotsGrid = document.querySelector('#' + formType + 'Modal .time-slots-grid');
            const selectedDateInfo = document.querySelector('#' + formType + 'Modal .selected-date-info');
            const selectedDateDisplay = document.getElementById('selectedDateDisplay');
            const dateInput = document.getElementById(formType + 'DateModal');

            dateInput.value = dateStr;

            // Show selected date info
            if (selectedDateInfo && selectedDateDisplay) {
                selectedDateDisplay.textContent = new Date(dateStr).toLocaleDateString('en-US', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                selectedDateInfo.style.display = 'block';
            }

            // Show loading state
            if (timeSlotsGrid) {
                timeSlotsGrid.innerHTML = '<p style="text-align: center; color: #666;">Loading available time slots...</p>';
            }

            fetch(`/donation/available-slots?date=${dateStr}`)
                .then(response => response.json())
                .then(data => {
                    if (timeSlotsGrid) {
                        timeSlotsGrid.innerHTML = '';

                        if (data.success && data.slots.length > 0) {
                            const buttonGroup = document.createElement('div');
                            buttonGroup.className = 'time-slot-buttons';
                            buttonGroup.style.cssText = 'display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px; margin-top: 10px;';

                            data.slots.forEach(slot => {
                                const btn = document.createElement('button');
                                btn.type = 'button';
                                btn.className = 'time-slot-btn';

                                // Format time display
                                const timeDisplay = new Date(`1970-01-01T${slot}`).toLocaleTimeString('en-US', {
                                    hour: 'numeric',
                                    minute: '2-digit',
                                    hour12: true
                                });

                                btn.innerHTML = `
                                    <div style="font-weight: bold;">${timeDisplay}</div>
                                    <div style="font-size: 12px; color: #666;">1 hour slot</div>
                                `;
                                btn.dataset.slot = slot;

                                btn.onclick = () => {
                                    const timeInput = document.getElementById(formType + 'TimeModal');
                                    timeInput.value = slot;
                                    document.querySelectorAll('#' + formType + 'Modal .time-slot-btn').forEach(b => b.classList.remove('selected'));
                                    btn.classList.add('selected');
                                };

                                buttonGroup.appendChild(btn);
                            });

                            timeSlotsGrid.appendChild(buttonGroup);
                        } else {
                            timeSlotsGrid.innerHTML = `
                                <div style="text-align: center; padding: 20px; color: #666;">
                                    <p>No available time slots for this date.</p>
                                    <p style="font-size: 14px;">Please select a different date highlighted in pink.</p>
                                </div>
                            `;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error loading slots:', error);
                    if (timeSlotsGrid) {
                        timeSlotsGrid.innerHTML = `
                            <div style="text-align: center; padding: 20px; color: #dc3545;">
                                <p>Error loading time slots.</p>
                                <p style="font-size: 14px;">Please try again or select a different date.</p>
                            </div>
                        `;
                    }
                });
        }

        function pollHealthScreeningStatus() {
            fetch('/health-screening/check-existing')
                .then(r => r.json())
                .then(data => {
                    if (data && data.hasExisting) {
                        addScreeningNotificationIfUpdated(data.status, data.admin_notes, data.updated_at || data.created_at);
                    }
                })
                .catch(() => {});
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateNotificationBadge();
            pollHealthScreeningStatus();
            setInterval(pollHealthScreeningStatus, 8000); // ~8s for near real-time
            // Prefill donor details for the screening form date etc when page loads
            const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val ?? '—'; };
            const today = new Date();
            setVal('form_date', today.toLocaleDateString());
            
            // Load user profile information
            fetch('/profile/current')
                .then(r => r.json())
                .then(info => {
                    if (info && info.success) {
                        setVal('donor_full_name', info.user.full_name);
                        setVal('donor_dob', new Date(info.user.date_of_birth).toLocaleDateString());
                        setVal('donor_age', info.user.age);
                        setVal('donor_sex', info.user.sex);
                        setVal('donor_address', info.user.address);
                        setVal('donor_contact', info.user.contact_number);
                    }
                })
                .catch(() => {});
            
            // Load infant information
            fetch('/infant-information/current')
                .then(r => r.json())
                .then(data => {
                    if (data && data.success && data.hasInfant) {
                        setVal('infant_full_name', data.infant.full_name);
                        setVal('infant_sex', data.infant.sex);
                        setVal('infant_dob', new Date(data.infant.date_of_birth).toLocaleDateString());
                        setVal('infant_age', data.infant.age + ' months');
                        setVal('infant_birthweight', data.infant.birthweight);
                    }
                })
                .catch(() => {});

            // Auto-hide success message after 5 seconds
            const successMessage = document.getElementById('success-message');
            if (successMessage) {
                setTimeout(function() {
                    hideSuccessMessage();
                }, 5000); // 5 seconds
            }
        });

        // Function to hide success message with animation
        function hideSuccessMessage() {
            const successMessage = document.getElementById('success-message');
            if (successMessage) {
                successMessage.style.opacity = '0';
                successMessage.style.transform = 'translateY(-20px)';
                setTimeout(function() {
                    successMessage.style.display = 'none';
                }, 500); // Wait for animation to complete
            }
        }

        // Sidebar toggle for mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('open');
        }

        // Navigation functions
        function showDashboard() {
            document.getElementById('pageTitle').textContent = 'DASHBOARD';
            document.getElementById('dashboardContent').innerHTML = `
                <div class="content-box">
                    <h1 class="content-title">Welcome, {{ session('user_name', 'User') }}!</h1>
                    <h2 class="content-title">Step-by-step guide on how to donate breastmilk:</h2>
                    
                    <div class="step-guide">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-title">Undergo Health Screening</div>
                            <div class="step-description">
                                The milk bank or hospital will inquire about your medical history, lifestyle, medications, and travel history. They may also require blood tests to ensure you are healthy and free from diseases like HIV or hepatitis.
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div class="step-title">Get Approved as a Donor</div>
                            <div class="step-description">
                                Once your health screening is successful, you will be approved as a donor and can begin the donation process.
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div class="step-title">Follow Safe Milk Expression and Storage</div>
                            <div class="step-description">
                                Use clean hands and sterilized equipment when expressing milk. Store the expressed milk in clean, labeled containers with the date and time.
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">4</div>
                            <div class="step-title">Freeze and Store the Milk Properly</div>
                            <div class="step-description">
                                Freeze the milk immediately after pumping and store it in a deep freezer until collection, as required by some milk banks.
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">5</div>
                            <div class="step-title">Coordinate Milk Pickup or Drop-off</div>
                            <div class="step-description">
                                Some milk banks offer pickup services, while others may require you to drop off the milk at a hospital or milk bank location.
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">6</div>
                            <div class="step-title">Repeat as Needed</div>
                            <div class="step-description">
                                Continue donating as long as you are approved and producing excess milk. Regular donations help maintain a steady supply for babies in need.
                            </div>
                        </div>
                    </div>
                </div>
            `;
            updateActiveNav('dashboard');
        }

        function showHealthScreening() {
            console.log('showHealthScreening function called');
            
            // Check if user already has a health screening
            fetch('/health-screening/check-existing')
                .then(response => response.json())
                .then(data => {
                    if (data.hasExisting) {
                        document.getElementById('pageTitle').textContent = 'HEALTH SCREENING';
                        document.getElementById('dashboardContent').innerHTML = `
                            <div class="card">
                                <div class="card-header">📋 Health Screening Status</div>
                                <div class="card-body">
                                    <div class="section">
                                        <div class="section-title">Status Overview</div>
                                        <div class="section-content">
                                            <div class="section-grid">
                                                <div>
                                                    <div class="field"><label>Status</label>
                                                        <div><span class="pill ${data.status}">${data.status.toUpperCase()}</span></div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="field"><label>Submitted</label>
                                                        <div>${new Date(data.created_at_iso || data.created_at).toLocaleString()}</div>
                                                    </div>
                                                </div>
                                                ${data.status !== 'pending' ? `
                                                <div>
                                                    <div class="field"><label>${data.status === 'accepted' ? 'Date Accepted' : 'Date Declined'}</label>
                                                        <div>${new Date((data.updated_at_iso || data.updated_at || data.created_at_iso || data.created_at)).toLocaleString()}</div>
                                                    </div>
                                                </div>` : ''}
                                            </div>
                                            ${data.admin_notes ? `<div class="field" style="margin-top:12px"><label>Admin Notes</label><div class="helper">${data.admin_notes}</div></div>` : ''}
                                            <div class="helper" style="margin-top:12px">Only one health screening is allowed per user.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    } else {
                        // Show the health screening form
                        document.getElementById('pageTitle').textContent = 'HEALTH SCREENING';
                        console.log('Page title updated');
                        document.getElementById('dashboardContent').innerHTML = `
                            <div class=\"card\">
                                <div class=\"card-header\">❤️ Health Screening Form</div>
                                <div class=\"card-body\">
                                    <p class=\"subtext\">Please complete this health screening form to be eligible for breastmilk donation.</p>
                                    <form id=\"healthScreeningForm\" method=\"POST\" action=\"{{ route('health-screening.submit') }}\">
                                        @csrf
                                        <details class=\"section\" open>
                                            <summary class=\"section-title\">Personal Information <span class=\"chevron\">▾</span></summary>
                                            <div class=\"section-content\">
                                                <div class=\"section-grid\">
                                                    <div class=\"field\">
                                                        <label>Civil Status</label>
                                                        <select name=\"civil_status\" required>
                                                            <option value=\"\">Select Civil Status</option>
                                                            <option value=\"Single\">Single</option>
                                                            <option value=\"Married\">Married</option>
                                                            <option value=\"Divorced\">Divorced</option>
                                                            <option value=\"Widowed\">Widowed</option>
                                                        </select>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Occupation</label>
                                                        <input type=\"text\" name=\"occupation\" required>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Type of Donor</label>
                                                        <select name=\"type_of_donor\" required>
                                                            <option value=\"\">Select Type</option>
                                                            <option value=\"community\">Community</option>
                                                            <option value=\"private\">Private</option>
                                                            <option value=\"employee\">Employee</option>
                                                            <option value=\"network_office_agency\">Network Office/Agency</option>
                                                        </select>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Full Name</label>
                                                        <input id=\"donor_full_name\" type=\"text\" readonly placeholder=\"Loading...\">
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Date of Birth</label>
                                                        <input id=\"donor_dob\" type=\"text\" readonly placeholder=\"Loading...\">
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Age</label>
                                                        <input id=\"donor_age\" type=\"text\" readonly placeholder=\"Loading...\">
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Sex</label>
                                                        <input id=\"donor_sex\" type=\"text\" readonly placeholder=\"Loading...\">
                                                    </div>
                                                    <div class=\"field\" style=\"grid-column: 1 / -1;\">
                                                        <label>Home Address</label>
                                                        <input id=\"donor_address\" type=\"text\" readonly placeholder=\"Loading...\">
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Cell Phone Number</label>
                                                        <input id=\"donor_contact\" type=\"text\" readonly placeholder=\"Loading...\">
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Form Date</label>
                                                        <input id=\"form_date\" type=\"text\" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </details>

                                        <details class=\"section\" open>
                                            <summary class=\"section-title\">Infant Information (Auto-filled) <span class=\"chevron\">▾</span></summary>
                                            <div class=\"section-content\">
                                                <div class=\"section-grid\">
                                                    <div class=\"field\">
                                                        <label>Infant Name</label>
                                                        <input id=\"infant_full_name\" type=\"text\" readonly placeholder=\"Loading...\">
                                                        <div class=\"helper\">Auto-filled from your registration</div>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Sex</label>
                                                        <input id=\"infant_sex\" type=\"text\" readonly placeholder=\"Loading...\">
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Date of Birth</label>
                                                        <input id=\"infant_dob\" type=\"text\" readonly placeholder=\"Loading...\">
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Age</label>
                                                        <input id=\"infant_age\" type=\"text\" readonly placeholder=\"Loading...\">
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>Birthweight</label>
                                                        <input id=\"infant_birthweight\" type=\"text\" readonly placeholder=\"Loading...\">
                                                    </div>
                                                </div>
                                            </div>
                                        </details>

                                        <details class=\"section\">
                                            <summary class=\"section-title\">Medical History <span class=\"chevron\">▾</span></summary>
                                            <div class=\"section-content\">
                                                <div class=\"question-group\">
                                                    <p><strong>1. Have you donated breastmilk before?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_1\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_1\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>2. Have you for any reason been deferred as a breastmilk donor?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_2\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_2\" value=\"no\" required> No</label>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>If yes, for what reason?</label>
                                                        <textarea name=\"mhq_2_reason\" rows=\"2\"></textarea>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>3. Did you have a normal pregnancy and delivery for your most recent pregnancy?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_3\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_3\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>4. Do you have any acute or chronic infection such as but not limited to: tuberculosis, hepatitis, systemic disorders?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_4\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_4\" value=\"no\" required> No</label>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>If yes, what specific disease(s)?</label>
                                                        <textarea name=\"mhq_4_reason\" rows=\"2\"></textarea>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>5. Have you been diagnosed with a chronic non-infectious illness such as but not limited to: diabetes, hypertension, heart disease?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_5\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_5\" value=\"no\" required> No</label>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>If yes, what specific disease(s)?</label>
                                                        <textarea name=\"mhq_5_reason\" rows=\"2\"></textarea>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>6. Have you received any blood transfusion or any blood products within the last twelve (12) months?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_6\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_6\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>7. Have you received any organ or tissue transplant within the last twelve (12) months?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_7\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_7\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>8. Have you had any intake of any alcohol or hard liquor within the last twenty four (24) hours?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_8\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_8\" value=\"no\" required> No</label>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>If yes, how much (in cc or ml)?</label>
                                                        <input type=\"text\" name=\"mhq_8_amount\">
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>9. Do you use megadose vitamins or pharmacologically active herbal preparations?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_9\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_9\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>10. Do you regularly use over-the-counter medications or systemic preparations such as replacement hormones, birth control hormones, anti-hypoglycemics, blood thinners?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_10\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_10\" value=\"no\" required> No</label>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>If yes, what specific medication(s)?</label>
                                                        <textarea name=\"mhq_10_reason\" rows=\"2\"></textarea>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>11. Are you a total vegetarian/vegan?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_11\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_11\" value=\"no\" required> No</label>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>If yes, do you supplement your diet with vitamins?</label>
                                                        <div class=\"radio-group\">
                                                            <label><input type=\"radio\" name=\"mhq_11_supplement\" value=\"yes\"> Yes</label>
                                                            <label><input type=\"radio\" name=\"mhq_11_supplement\" value=\"no\"> No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>12. Do you use illicit drugs?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_12\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_12\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>13. Do you smoke?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_13\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_13\" value=\"no\" required> No</label>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>If yes, how many sticks or packs per day?</label>
                                                        <input type=\"text\" name=\"mhq_13_amount\">
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>14. Are you around people who smoke (passive smoking)?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_14\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_14\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>15. Have you had breast augmentation surgery, using silicone breast implants?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"mhq_15\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"mhq_15\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </details>

                                        <details class=\"section\">
                                            <summary class=\"section-title\">Sexual History <span class=\"chevron\">▾</span></summary>
                                            <div class=\"section-content\">
                                                <div class=\"question-group\">
                                                    <p><strong>1. Have you ever had syphilis, HIV, herpes or any sexually transmitted disease (STD)?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"shq_1\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"shq_1\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>2. Do you have multiple sexual partners?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"shq_2\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"shq_2\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>3. Have you had a sexual partner who is:</strong></p>
                                                    <div class=\"checkbox-group\">
                                                        <label><input type=\"checkbox\" name=\"shq_3_bisexual\"> Bisexual</label>
                                                        <label><input type=\"checkbox\" name=\"shq_3_promiscuous\"> Promiscuous</label>
                                                        <label><input type=\"checkbox\" name=\"shq_3_std\"> Has had an STD, AIDS/HIV</label>
                                                        <label><input type=\"checkbox\" name=\"shq_3_blood\"> Received blood for a long period of time for a bleeding problem</label>
                                                        <label><input type=\"checkbox\" name=\"shq_3_drugs\"> Is an intravenous drug user</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>4. Have you had a tattoo applied or had an accidental needlestick injury or contact with someone else's blood?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"shq_4\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"shq_4\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </details>

                                        <details class=\"section\">
                                            <summary class=\"section-title\">Donor's Infant <span class=\"chevron\">▾</span></summary>
                                            <div class=\"section-content\">
                                                <div class=\"question-group\">
                                                    <p><strong>1. Is your child healthy?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"diq_1\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"diq_1\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>2. Was your child delivered full term?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"diq_2\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"diq_2\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>3. Are you exclusively breastfeeding your child?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"diq_3\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"diq_3\" value=\"no\" required> No</label>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>4. Is/was your youngest child jaundiced?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"diq_4\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"diq_4\" value=\"no\" required> No</label>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>If yes, at what age and how long did it last?</label>
                                                        <textarea name=\"diq_4_reason\" rows=\"2\"></textarea>
                                                    </div>
                                                </div>
                                                <div class=\"question-group\">
                                                    <p><strong>5. Has your child ever received milk from another mother?</strong></p>
                                                    <div class=\"radio-group\">
                                                        <label><input type=\"radio\" name=\"diq_5\" value=\"yes\" required> Yes</label>
                                                        <label><input type=\"radio\" name=\"diq_5\" value=\"no\" required> No</label>
                                                    </div>
                                                    <div class=\"field\">
                                                        <label>If yes, when did this happen?</label>
                                                        <textarea name=\"diq_5_reason\" rows=\"2\"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </details>

                                        <div class=\"actions\">
                                            <button type=\"button\" class=\"btn-secondary-outline\" onclick=\"showDashboard()\">Cancel</button>
                                            <button type=\"submit\" class=\"btn-primary-solid\">Submit Health Screening</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        `;

                        // Fetch infant info and populate the auto-filled fields
                        fetch('/infant-information/current')
                            .then(r => r.json())
                            .then(info => {
                                const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val ?? '—'; };
                                if (info && info.success && info.hasInfant) {
                                    setVal('infant_full_name', info.infant.full_name);
                                    setVal('infant_sex', info.infant.sex);
                                    setVal('infant_dob', new Date(info.infant.date_of_birth).toLocaleDateString());
                                    setVal('infant_age', info.infant.age);
                                    setVal('infant_birthweight', info.infant.birthweight);
                                } else {
                                    setVal('infant_full_name', 'Not found');
                                    setVal('infant_sex', 'Not found');
                                    setVal('infant_dob', 'Not found');
                                    setVal('infant_age', 'Not found');
                                    setVal('infant_birthweight', 'Not found');
                                }
                            })
                            .catch(() => {});

                        // Fetch donor profile AFTER form render so fields exist
                        (function populateDonorProfile() {
                            const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val ?? '—'; };
                            setVal('form_date', new Date().toLocaleDateString());
                            fetch('/profile/current')
                                .then(r => r.json())
                                .then(p => {
                                    if (p && p.success) {
                                        setVal('donor_full_name', p.user.full_name);
                                        setVal('donor_dob', new Date(p.user.date_of_birth).toLocaleDateString());
                                        setVal('donor_age', p.user.age);
                                        setVal('donor_sex', p.user.sex);
                                        setVal('donor_address', p.user.address);
                                        setVal('donor_contact', p.user.contact_number);
                                    }
                                })
                                .catch(() => {});
                        })();
                    }
                    console.log('Health screening form loaded');
                    updateActiveNav('health');
                    console.log('Navigation updated');
                })
                .catch(error => {
                    console.error('Error checking health screening status:', error);
                    // Fallback to showing the form
                    showHealthScreeningForm();
                });
        }

        function showDonate() {
            document.getElementById('pageTitle').textContent = 'DONATE';
            
            // First check health screening status
            fetch('/health-screening/check-existing')
                .then(response => response.json())
                .then(data => {
                    if (!data.hasExisting) {
                        // No health screening submitted yet
                        document.getElementById('dashboardContent').innerHTML = `
                            <div class="content-box">
                                <h1 class="content-title">Donate Breastmilk</h1>
                                <div style="text-align: center; padding: 40px 20px;">
                                    <div style="font-size: 48px; margin-bottom: 20px;">📋</div>
                                    <h2 style="color: #666; margin-bottom: 20px;">Health Screening Required</h2>
                                    <p style="color: #666; margin-bottom: 30px; line-height: 1.6;">
                                        You must complete the health screening process before you can donate breastmilk.<br>
                                        This ensures the safety and quality of donated milk for babies in need.
                                    </p>
                                    <button onclick="showHealthScreening()" class="submit-btn" style="padding: 12px 30px; font-size: 16px;">
                                        Complete Health Screening
                                    </button>
                                </div>
                            </div>
                        `;
                    } else if (data.status === 'pending') {
                        // Health screening is pending
                        document.getElementById('dashboardContent').innerHTML = `
                            <div class="content-box">
                                <h1 class="content-title">Donate Breastmilk</h1>
                                <div style="text-align: center; padding: 40px 20px;">
                                    <div style="font-size: 48px; margin-bottom: 20px;">⏳</div>
                                    <h2 style="color: #666; margin-bottom: 20px;">Health Screening Under Review</h2>
                                    <p style="color: #666; margin-bottom: 30px; line-height: 1.6;">
                                        Your health screening is currently being reviewed by our medical team.<br>
                                        You will be notified once the review is complete.
                                    </p>
                                    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 20px;">
                                        <strong>Status:</strong> <span class="pill pending">PENDING</span><br>
                                        <strong>Submitted:</strong> ${new Date(data.created_at_iso || data.created_at).toLocaleString()}
                                    </div>
                                </div>
                            </div>
                        `;
                    } else if (data.status === 'declined') {
                        // Health screening was declined
                        document.getElementById('dashboardContent').innerHTML = `
                            <div class="content-box">
                                <h1 class="content-title">Donate Breastmilk</h1>
                                <div style="text-align: center; padding: 40px 20px;">
                                    <div style="font-size: 48px; margin-bottom: 20px;">❌</div>
                                    <h2 style="color: #666; margin-bottom: 20px;">Health Screening Not Approved</h2>
                                    <p style="color: #666; margin-bottom: 30px; line-height: 1.6;">
                                        Unfortunately, your health screening was not approved at this time.<br>
                                        Please contact our medical team for more information.
                                    </p>
                                    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 20px;">
                                        <strong>Status:</strong> <span class="pill declined">DECLINED</span><br>
                                        <strong>Date Declined:</strong> ${new Date(data.updated_at_iso || data.updated_at).toLocaleString()}<br>
                                        ${data.admin_notes ? `<strong>Notes:</strong> ${data.admin_notes}` : ''}
                                    </div>
                                </div>
                            </div>
                        `;
                    } else if (data.status === 'accepted') {
                        // Health screening accepted - show donation options
                        document.getElementById('dashboardContent').innerHTML = `
                            <div class="content-box">
                                <h1 class="content-title">Donate Breastmilk</h1>
                                <p style="text-align: center; color: #666; margin-bottom: 30px;">
                                    Choose your preferred donation method below.
                                </p>
                                
                                <div class="donation-options">
                                    <div class="donation-option" onclick="showWalkInForm()">
                                        <div class="option-icon">🚶</div>
                                        <h3>Walk-in Donation</h3>
                                        <p>Visit our facility to donate breastmilk in person</p>
                                    </div>
                                    
                                    <div class="donation-option" onclick="showHomeCollectionForm()">
                                        <div class="option-icon">🏠</div>
                                        <h3>Home Collection</h3>
                                        <p>Schedule a pickup from your home</p>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                    updateActiveNav('donate');
                })
                .catch(error => {
                    console.error('Error checking health screening status:', error);
                });
        }

        function showWalkInForm() {
            openModal('walkInModal');

            // Always recreate the calendar to ensure fresh data
            const calendarEl = document.getElementById('walkInCalendar');
            if (walkInCalendar) {
                walkInCalendar.destroy();
            }

            walkInCalendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth'
                },
                events: function(fetchInfo, successCallback, failureCallback) {
                    // Use the same endpoint as admin calendar
                    fetch('{{ route("admin.availability.get") }}')
                        .then(response => response.json())
                        .then(data => {
                            // Create background events exactly like admin calendar
                            var events = data.map(function(item) {
                                availableDates[item.date] = true;
                                return {
                                    start: item.date,
                                    display: 'background',
                                    backgroundColor: '#ffc0cb',
                                    borderColor: '#ff69b4'
                                };
                            });
                            successCallback(events);
                        })
                        .catch(error => {
                            availableDates = {};
                            successCallback([]);
                        });
                },
                eventDidMount: function(info) {
                    // Same as admin calendar
                    if (info.event.display === 'background') {
                        var dayEl = info.el.closest('.fc-daygrid-day');
                        if (dayEl) {
                            dayEl.style.backgroundColor = '#ffc0cb';
                            dayEl.style.borderColor = '#ff69b4';
                        }
                    }
                },
                dateClick: function(info) {
                    if (!availableDates[info.dateStr]) return;
                    document.querySelectorAll('.fc-daygrid-day').forEach(el => el.classList.remove('day-selected'));
                    info.dayEl.classList.add('day-selected');
                    loadAvailableSlots(info.dateStr, 'walkIn');
                }
            });

            walkInCalendar.render();
        }


        function showHomeCollectionForm() {
            openModal('homeCollectionModal');
        }

        function showDonationHistory() {
            document.getElementById('pageTitle').textContent = 'MY DONATION HISTORY';
            document.getElementById('dashboardContent').innerHTML = `
                <div class="content-box">
                    <h1 class="content-title">My Donation History</h1>
                    <div class="donation-history">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Donation Method</th>
                                    <th>Number of bags</th>
                                    <th>Total Volume</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody id="donationHistoryBody"></tbody>
                        </table>
                    </div>
                </div>
            `;

            fetch('/donation/history')
                .then(response => response.json())
                .then(data => {
                    const historyBody = document.getElementById('donationHistoryBody');
                    if (data.success && data.data.length > 0) {
                        data.data.forEach(donation => {
                            const row = document.createElement('tr');
                            const donationMethod = donation.donation_type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                            const numberOfBags = donation.number_of_bags || 'N/A';
                            const totalVolume = donation.total_volume ? `${donation.total_volume} ml` : 'N/A';
                            const date = new Date(donation.donation_date).toLocaleDateString();
                            const time = new Date(`2000-01-01T${donation.donation_time}`).toLocaleTimeString('en-US', {
                                hour: 'numeric',
                                minute: '2-digit',
                                hour12: true
                            });

                            row.innerHTML = `
                                <td>${donationMethod}</td>
                                <td><strong style="color: #ff69b4;">${numberOfBags}</strong></td>
                                <td>${totalVolume}</td>
                                <td>${date}</td>
                                <td>${time}</td>
                            `;
                            historyBody.appendChild(row);
                        });
                    } else {
                        historyBody.innerHTML = '<tr><td colspan="5">No donation history found.</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching donation history:', error);
                    document.getElementById('donationHistoryBody').innerHTML = '<tr><td colspan="5">Error loading history.</td></tr>';
                });

            updateActiveNav('history');
        }

        function showBreastMilkRequest() {
            document.getElementById('pageTitle').textContent = 'BREASTMILK REQUEST';
            document.getElementById('dashboardContent').innerHTML = `
                <div class="content-box">
                    <h1 class="content-title">Breastmilk Request</h1>

                    <div class="request-form-container">
                        <form id="breastmilk-request-form" enctype="multipart/form-data">
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="icon">👶</i>
                                    Recipient Information
                                </h3>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="icon">👤</i>
                                            Recipient Full Name *
                                        </label>
                                        <input type="text" name="recipient_name" class="form-control" required
                                               placeholder="Enter recipient's full name">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="icon">🎂</i>
                                            Date of Birth *
                                        </label>
                                        <input type="date" name="recipient_dob" class="form-control" required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="icon">⚖️</i>
                                            Weight (kg) *
                                        </label>
                                        <input type="number" name="recipient_weight" class="form-control"
                                               step="0.01" min="0" required placeholder="Enter weight in kg">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="icon">📞</i>
                                            Contact Number *
                                        </label>
                                        <input type="tel" name="contact_number" class="form-control" required
                                               placeholder="Enter contact number">
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="icon">🏥</i>
                                    Medical Information
                                </h3>

                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="icon">🩺</i>
                                        Medical Condition/Reason for Request *
                                    </label>
                                    <textarea name="medical_condition" class="form-control" rows="3" required
                                              placeholder="Describe the medical condition or reason for requesting breastmilk"></textarea>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="icon">🥛</i>
                                            Requested Volume (ml) *
                                        </label>
                                        <input type="number" name="requested_volume" class="form-control"
                                               min="50" max="2000" required placeholder="Enter volume in ml">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="icon">📅</i>
                                            Needed By Date *
                                        </label>
                                        <input type="date" name="needed_by_date" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="icon">📋</i>
                                    Doctor's Prescription
                                </h3>

                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="icon">📄</i>
                                        Upload Scanned Doctor's Prescription *
                                    </label>
                                    <div class="file-upload-container">
                                        <input type="file" name="prescription_image" id="prescription-upload"
                                               class="file-input" accept="image/*,.pdf" required>
                                        <label for="prescription-upload" class="file-upload-label">
                                            <i class="icon">📎</i>
                                            Choose File
                                        </label>
                                        <span class="file-name" id="file-name">No file selected</span>
                                    </div>
                                    <small class="form-help">
                                        Accepted formats: JPG, PNG, PDF (Max size: 5MB)
                                    </small>
                                </div>

                                <div class="prescription-preview" id="prescription-preview" style="display: none;">
                                    <img id="preview-image" src="" alt="Prescription Preview" style="max-width: 100%; height: auto; border-radius: 8px; border: 2px solid #ddd;">
                                </div>
                            </div>

                            <div class="warning-section">
                                <div class="warning-box">
                                    <i class="warning-icon">⚠️</i>
                                    <div class="warning-content">
                                        <h4>Important Notice</h4>
                                        <p>There might be a possibility that your request might be declined by the human milk bank staff upon arriving in the unit due to strict policy and rules in dispensing breast milk.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn btn-secondary" onclick="showDashboard()">
                                    <i class="icon">❌</i>
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="icon">📤</i>
                                    Submit Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            `;

            // Add event listeners for file upload
            setupFileUpload();
            setupFormSubmission();
            updateActiveNav('request');
        }

        // Setup file upload functionality
        function setupFileUpload() {
            const fileInput = document.getElementById('prescription-upload');
            const fileName = document.getElementById('file-name');
            const previewContainer = document.getElementById('prescription-preview');
            const previewImage = document.getElementById('preview-image');

            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        // Update file name display
                        fileName.textContent = file.name;

                        // Validate file size (5MB max)
                        if (file.size > 5 * 1024 * 1024) {
                            alert('File size must be less than 5MB');
                            fileInput.value = '';
                            fileName.textContent = 'No file selected';
                            previewContainer.style.display = 'none';
                            return;
                        }

                        // Show preview for images
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                previewImage.src = e.target.result;
                                previewContainer.style.display = 'block';
                            };
                            reader.readAsDataURL(file);
                        } else {
                            previewContainer.style.display = 'none';
                        }
                    } else {
                        fileName.textContent = 'No file selected';
                        previewContainer.style.display = 'none';
                    }
                });
            }
        }

        // Setup form submission
        function setupFormSubmission() {
            const form = document.getElementById('breastmilk-request-form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    // Validate required fields
                    const requiredFields = form.querySelectorAll('[required]');
                    let isValid = true;

                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            isValid = false;
                            field.style.borderColor = '#dc3545';
                        } else {
                            field.style.borderColor = '#28a745';
                        }
                    });

                    if (!isValid) {
                        alert('Please fill in all required fields.');
                        return;
                    }

                    // Validate needed by date is in the future
                    const neededByDate = new Date(form.needed_by_date.value);
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    if (neededByDate <= today) {
                        alert('Needed by date must be in the future.');
                        form.needed_by_date.style.borderColor = '#dc3545';
                        return;
                    }

                    // Show loading state
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="icon">⏳</i> Submitting...';
                    submitBtn.disabled = true;

                    // Create FormData for file upload
                    const formData = new FormData(form);

                    // Static submission for now (backend to be implemented later)
                    setTimeout(() => {
                        alert('Breastmilk request submitted successfully! We will review your request and contact you soon.');

                        // Reset form
                        form.reset();
                        document.getElementById('file-name').textContent = 'No file selected';
                        document.getElementById('prescription-preview').style.display = 'none';

                        // Reset button state
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;

                        // Go back to dashboard
                        showDashboard();
                    }, 1500); // Simulate processing time
                });
            }
        }

        function updateActiveNav(activePage) {
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => {
                item.classList.remove('active');
            });
            document.querySelector(`.nav-item[onclick^="show${activePage.charAt(0).toUpperCase() + activePage.slice(1)}"]`).classList.add('active');
        }

        function logout() {
            // Create a form to submit the logout request
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("logout") }}';
            
            // Add CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>
