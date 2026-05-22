<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <?php
    if ($_SESSION['role'] == 'admin') {
        echo ' <title>لوحة تحكم المدير - عيادتي</title>';
    } elseif ($_SESSION['role'] == 'doctor') {
        echo ' <title>لوحة تحكم المدير - عيادتي</title>';
    }

    ?>
    <title>لوحة تحكم المدير - عيادتي</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            direction: rtl;
        }

        /* ---------- Sidebar ---------- */
        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            box-shadow: -5px 0 30px rgba(0, 0, 0, 0.2);
        }

        .sidebar-header {
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: bold;
        }

        .logo-icon {
            font-size: 28px;
        }

        .logo-text {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .close-sidebar {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            font-size: 20px;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            cursor: default;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-info {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 15px;
            border: 3px solid rgba(255, 255, 255, 0.2);
        }

        .user-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .user-role {
            font-size: 12px;
            color: #f093fb;
            margin-bottom: 5px;
        }

        .user-email {
            font-size: 11px;
            opacity: 0.6;
        }

        .nav {
            flex: 1;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            cursor: default;
            font-size: 15px;
            width: 100%;
            text-align: right;
            position: relative;
        }

        .nav-item.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .nav-icon {
            font-size: 20px;
        }

        .badge {
            position: absolute;
            left: 15px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-btn {
            margin: 20px;
            padding: 12px;
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.5);
            color: #ef4444;
            border-radius: 12px;
            cursor: default;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 15px;
            font-weight: bold;
        }

        /* ---------- Main Content ---------- */
        .main-content {
            margin-right: 280px;
            min-height: 100vh;
        }

        .top-bar {
            background: white;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .menu-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: default;
            color: #333;
        }

        .top-bar-title {
            flex: 1;
        }

        .page-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }

        .add-btn {
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: default;
            font-size: 14px;
            font-weight: bold;
        }

        .search-box {
            width: 250px;
        }

        .search-input {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
        }

        .content {
            padding: 25px;
        }

        /* Stats grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }

        .stat-label {
            font-size: 14px;
            color: #666;
        }

        /* Charts */
        .chart-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .chart-title {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .progress-bar {
            height: 10px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .progress-fill {
            height: 100%;
            width: 45%;
            background: #10b981;
            border-radius: 10px;
        }

        .chart-stats {
            display: flex;
            justify-content: space-around;
            font-size: 14px;
            color: #666;
        }

        /* Doctors grid */
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .doctor-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .doctor-image-wrapper {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .doctor-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
        }

        .doctor-status {
            position: absolute;
            bottom: 25px;
            right: 30px;
            width: 15px;
            height: 15px;
            background: #10b981;
            border-radius: 50%;
            border: 2px solid white;
        }

        .doctor-info {
            padding: 20px;
        }

        .doctor-name {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .doctor-specialty {
            color: #667eea;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .doctor-email {
            font-size: 12px;
            color: #666;
            margin-bottom: 15px;
        }

        .delete-btn {
            width: 100%;
            padding: 10px;
            background: #fee2e2;
            color: #ef4444;
            border: none;
            border-radius: 10px;
            cursor: default;
            font-weight: bold;
        }

        /* Patients list */
        .patients-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .patient-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .patient-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            color: white;
        }

        .patient-info {
            flex: 1;
        }

        .patient-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .patient-email {
            font-size: 12px;
            color: #666;
        }

        .patient-badge {
            padding: 6px 12px;
            background: #e0e7ff;
            color: #667eea;
            border-radius: 20px;
            font-size: 12px;
        }

        /* Appointments list */
        .appointments-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .appointment-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .appointment-patient {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .appointment-doctor {
            font-size: 13px;
            color: #666;
        }

        .appointment-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #fed7aa;
            color: #f59e0b;
        }

        .appointment-details {
            display: flex;
            gap: 20px;
            font-size: 13px;
            color: #666;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
        }

        .empty-icon {
            font-size: 64px;
            display: block;
            margin-bottom: 20px;
        }

        /* Modals (static, hidden) */
        .modal-overlay {
            display: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                display: none;
            }

            .main-content {
                margin-right: 0;
            }
        }

        .doctors-table-wrapper {
            overflow-x: auto;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .doctors-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-family: 'Cairo', sans-serif;
        }

        .doctors-table th,
        .doctors-table td {
            padding: 12px 15px;
            text-align: right;
            border-bottom: 1px solid #e2e8f0;
        }

        .doctors-table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: bold;
        }

        .doctors-table tr:hover {
            background: #f8f9fa;
        }

        .doctors-table th:first-child {
            width: 80px;
        }

        .empty-row td {
            text-align: center;
            padding: 40px !important;
            color: #718096;
        }

        /* Responsive styles for small screens */
        @media (max-width: 768px) {
            .doctors-table-wrapper {
                -webkit-overflow-scrolling: touch;
            }

            .doctors-table {
                min-width: 500px;
            }

            .doctors-table th,
            .doctors-table td {
                padding: 10px 12px;
                font-size: 13px;
                white-space: nowrap;
            }

            .doctors-table th:first-child {
                width: 70px;
            }
        }

        @media (max-width: 480px) {

            .doctors-table th,
            .doctors-table td {
                padding: 8px 10px;
                font-size: 12px;
            }

            .doctors-table th:first-child {
                width: 60px;
            }

            .empty-row td {
                padding: 20px !important;
                font-size: 13px;
            }
        }

        /* تنسيق زر الإضافة وتجاوبه مع الشاشات الصغيرة */
        .add-doctor-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
        }

        /* للشاشات الصغيرة: العنصران فوق بعضهما */
        @media (max-width: 600px) {
            .doctors-header {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .add-doctor-btn {
                justify-content: center;
            }
        }

        /* تنسيق النموذج */
        .doctor-form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .doctor-form-group {
            margin-bottom: 20px;
        }

        .doctor-form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .doctor-form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: 0.3s;
        }

        .doctor-form-group input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
        }

        .message {
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .message.error {
            background: #fee2e2;
            color: #ef4444;
            border: 1px solid #fecaca;
        }

        .message.success {
            background: #d1fae5;
            color: #10b981;
            border: 1px solid #a7f3d0;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .edit-btn,
        .delete-btn {
            display: inline-flex;
            justify-content: center;
            width: 70px;
            /* عرض ثابت لكلا الزرين */
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: 0.3s;
            border: none;
            box-sizing: border-box;
        }

        .edit-btn {
            background: #3b82f6;
            color: white;
        }

        .edit-btn:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }

        .delete-btn {
            background: #ef4444;
            color: white;
        }

        .delete-btn:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .actions {
                flex-direction: column;
                gap: 5px;
            }

            .edit-btn,
            .delete-btn {
                width: 60px;
                /* عرض أصغر للشاشات الصغيرة */
                padding: 4px 10px;
                font-size: 11px;
            }
        }

        /* الصف الأول: 4 مربعات تتوزع تلقائياً */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        /* الصف الثاني: 3 مربعات متساوية في سطر واحد */
        .stats-grid-three {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        /* تنسيق البطاقة موجود مسبقاً */
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        /* للشاشات الصغيرة: اعرض المربعات الثلاثة بشكل عمودي */
        @media (max-width: 768px) {
            .stats-grid-three {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>