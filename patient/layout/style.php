<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>لوحة تحكم المريض - عيادتي (نسخة ثابتة)</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, system-ui, sans-serif;
            background: #f0f2f5;
            direction: rtl;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            right: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            background: #1a1a2e;
            color: white;
            transition: width 0.3s ease;
            overflow-x: hidden;
            z-index: 100;
        }

        .sidebar.closed {
            width: 0;
        }

        .sidebar.closed .sidebar-content {
            display: none;
        }

        .sidebar-content {
            padding: 20px;
            width: 280px;
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .sidebar-header h3 {
            font-size: 1.3rem;
        }

        .close-sidebar {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            display: none;
            /* مخفي افتراضياً على سطح المكتب */
        }

        .user-profile {
            text-align: center;
            margin-bottom: 30px;
        }

        .avatar {
            width: 80px;
            height: 80px;
            background: #667eea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 15px;
        }

        .user-name {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .user-email {
            font-size: 12px;
            opacity: 0.7;
        }

        .nav-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 12px;
            background: transparent;
            border: none;
            color: white;
            border-radius: 8px;
            margin-bottom: 10px;
            text-align: right;
            font-size: 1rem;
            font-family: inherit;
            cursor: pointer;
        }

        .nav-btn.active {
            background: #667eea;
        }

        .logout-btn {
            margin-top: 50px;
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid #ef4444;
            color: #ef4444;
            cursor: pointer;
        }

        .badge {
            background: red;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 12px;
            margin-right: auto;
        }

        /* Main content */
        .main-content {
            margin-right: 280px;
            transition: margin-right 0.3s;
        }

        .main-content.expanded {
            margin-right: 0;
        }

        .header {
            background: white;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .menu-toggle {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            display: none;
            /* مخفي على سطح المكتب */
            color: #333;
        }

        .page-title {
            font-size: 24px;
        }

        .content {
            padding: 25px;
        }

        /* Doctors grid */
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .doctor-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .doctor-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 30px;
            text-align: center;
        }

        .doctor-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid white;
            object-fit: cover;
        }

        .doctor-info {
            padding: 20px;
        }

        .doctor-name {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .doctor-specialty {
            color: #667eea;
            margin-bottom: 8px;
        }

        .doctor-email {
            font-size: 12px;
            color: #666;
            margin-bottom: 15px;
        }

        .book-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 1rem;
            cursor: default;
            display: inline-block;
            text-align: center;
        }

        /* Appointments list */
        .appointment-item {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .appointment-info h4 {
            margin-bottom: 5px;
        }

        .appointment-status {
            font-weight: bold;
        }

        .status-approved {
            color: green;
        }

        .status-pending {
            color: orange;
        }

        .status-cancelled {
            color: red;
        }

        .cancel-btn {
            margin-top: 10px;
            padding: 6px 12px;
            background: #fee2e2;
            color: #ef4444;
            border: none;
            border-radius: 8px;
            cursor: default;
            display: inline-block;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
            }

            .sidebar.open {
                width: 280px;
            }

            .sidebar .close-sidebar {
                display: block;
            }

            .main-content {
                margin-right: 0;
            }

            .menu-toggle {
                display: block;
            }
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #2d3748;
            margin-bottom: 10px;
        }

        .patient-info {
            background: #f7fafc;
            padding: 15px;
            border-radius: 12px;
            margin: 20px 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
        }

        input:focus,
        textarea:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
        }

        .message {
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
        }

        .error {
            background: #fee2e2;
            color: #ef4444;
        }

        .success {
            background: #d1fae5;
            color: #10b981;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #667eea;
            text-decoration: none;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>