<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة إدارة البيانات والتعاميم الرسمية | الأنظمة الحكومية الموحدة</title>
    
    <!-- Google Fonts: Tajawal for clean Arabic Government typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">

    <!-- Government Portal Official Styling System -->
    <style>
        :root {
            --gov-navy: #0f172a;
            --gov-navy-light: #1e293b;
            --gov-green: #0f5132;
            --gov-green-hover: #0c4228;
            --gov-green-light: #d1e7dd;
            --gov-gold: #b45309;
            --gov-gold-light: #fef3c7;
            
            --bg-base: #f8fafc;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --border-hover: #cbd5e1;
            
            --success: #198754;
            --warning: #ffc107;
            --danger: #dc3545;
            --danger-hover: #bd2130;
            
            --text-main: #1e293b;
            --text-secondary: #475569;
            --text-muted: #64748b;
            
            --sidebar-width: 280px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Tajawal', sans-serif;
        }

        body {
            background-color: var(--bg-base);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        /* App Wrapper */
        .app-container {
            display: flex;
            width: 100%;
        }

        /* Official Sidebar Container */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--gov-navy);
            border-left: 3px solid var(--gov-gold);
            padding: 2.25rem 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
            position: sticky;
            top: 0;
            flex-shrink: 0;
            z-index: 10;
        }

        .brand-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 1rem;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Government Seal/Emblem Placeholder */
        .gov-emblem {
            width: 60px;
            height: 60px;
            background-color: rgba(255, 255, 255, 0.05);
            border: 2px solid var(--gov-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gov-gold);
        }

        .brand-title {
            color: #ffffff;
            font-size: 1.15rem;
            font-weight: 800;
            line-height: 1.5;
        }

        .brand-subtitle {
            color: var(--text-muted);
            font-size: 0.75rem;
            font-weight: 500;
            margin-top: 0.25rem;
        }

        /* Sidebar Nav Links */
        .nav-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: auto;
        }

        .nav-link-item a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 1rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .nav-link-item a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.04);
        }

        .nav-link-item.active a {
            color: #ffffff;
            background: var(--gov-navy-light);
            border-right: 4px solid var(--gov-gold);
            font-weight: 700;
        }

        .sidebar-footer {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            width: 100%;
        }

        .sidebar-avatar {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background-color: var(--gov-navy-light);
            border: 1px solid rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--gov-gold);
            flex-shrink: 0;
        }

        .sidebar-user-details h4 {
            font-size: 0.88rem;
            font-weight: 700;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-user-details p {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.5);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .logout-btn-icon:hover {
            color: #ef4444 !important;
            background-color: rgba(239, 68, 68, 0.15);
        }

        /* Main Workspace Container */
        .workspace {
            flex-grow: 1;
            padding: 2.5rem 3rem;
            max-width: 1600px;
            margin: 0 auto;
            width: 100%;
        }

        /* Workspace Header */
        .workspace-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .workspace-title h2 {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--gov-navy);
            margin-bottom: 0.35rem;
        }

        .workspace-title p {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .gov-meta-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Security Classification Badge */
        .classification-badge {
            background-color: var(--gov-gold-light);
            border: 1px solid rgba(180, 83, 9, 0.25);
            color: var(--gov-gold);
            padding: 0.45rem 1rem;
            border-radius: 6px;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* Solid White Cards */
        .formal-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
            margin-bottom: 2rem;
        }

        .formal-card-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.75rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .formal-card-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--gov-navy);
        }

        .formal-card-icon {
            color: var(--gov-green);
            display: flex;
            align-items: center;
        }

        /* Two Column Panel Grid */
        .workspace-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.5rem;
            align-items: start;
        }

        @media (min-width: 1200px) {
            .workspace-grid {
                grid-template-columns: 420px 1fr;
            }
        }

        /* Formal Forms Layout */
        .formal-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-row {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .form-input-field {
            width: 100%;
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-main);
            font-size: 0.95rem;
            outline: none;
            padding: 0.85rem 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-textarea-field {
            width: 100%;
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-main);
            font-size: 0.95rem;
            outline: none;
            padding: 1rem;
            min-height: 160px;
            resize: vertical;
            line-height: 1.7;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input-field:focus, .form-textarea-field:focus {
            border-color: var(--gov-green);
            box-shadow: 0 0 0 3px rgba(15, 81, 50, 0.12);
        }

        /* Government Solid Action Button */
        .btn-gov-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            font-weight: 700;
            border-radius: 8px;
            padding: 0.9rem 1.5rem;
            cursor: pointer;
            border: none;
            font-size: 0.95rem;
            color: #ffffff;
            background-color: var(--gov-green);
            box-shadow: 0 2px 4px rgba(15, 81, 50, 0.15);
            width: 100%;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-gov-primary:hover {
            background-color: var(--gov-green-hover);
        }

        .btn-gov-primary:active {
            transform: translateY(1px);
        }

        /* Table Card & Toolbar Controls */
        .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .table-search {
            position: relative;
            max-width: 320px;
            width: 100%;
        }

        .table-search-field {
            width: 100%;
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.65rem 2.5rem 0.65rem 1rem;
            color: var(--text-main);
            font-size: 0.88rem;
            outline: none;
        }

        .table-search-field:focus {
            border-color: var(--gov-green);
        }

        .table-search-icon {
            position: absolute;
            right: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            display: flex;
            align-items: center;
        }

        /* Formal Data Table Grid */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .formal-table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
        }

        .formal-table th {
            background-color: #f1f5f9;
            color: var(--gov-navy-light);
            font-weight: 700;
            font-size: 0.85rem;
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border-color);
            border-bottom: 2px solid var(--border-color);
        }

        .formal-table td {
            padding: 1.1rem 1.25rem;
            font-size: 0.92rem;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        .formal-table tbody tr:hover td {
            background-color: #f8fafc;
        }

        /* Official Row Items Layout */
        .post-title-cell {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .post-title-name {
            font-weight: 700;
            color: var(--gov-navy);
            font-size: 0.95rem;
        }

        .post-tag {
            align-self: flex-start;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            background-color: #f1f5f9;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }

        /* Status colors based on categories */
        .tag-circular {
            background-color: #fff8eb;
            color: #b45309;
            border-color: #ffeeba;
        }

        .tag-decision {
            background-color: #eef2ff;
            color: #3730a3;
            border-color: #c7d2fe;
        }

        .tag-news {
            background-color: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .post-body-text {
            color: var(--text-secondary);
            line-height: 1.6;
            font-size: 0.88rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 380px;
        }

        .post-date-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.82rem;
            color: var(--text-secondary);
            white-space: nowrap;
        }

        /* Formal Action Buttons */
        .action-buttons-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
        }

        .btn-action-formal {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.8rem;
            font-size: 0.82rem;
            font-weight: 700;
            border-radius: 6px;
            cursor: pointer;
            border: 1px solid var(--border-color);
            background-color: #ffffff;
            transition: all 0.15s ease;
        }

        .btn-action-add {
            color: var(--success);
            border-color: rgba(25, 135, 84, 0.25);
            background-color: rgba(25, 135, 84, 0.04);
        }
        .btn-action-add:hover {
            background-color: var(--success);
            color: #ffffff;
            border-color: var(--success);
        }

        .btn-action-edit {
            color: #854d0e;
            border-color: rgba(202, 138, 4, 0.25);
            background-color: rgba(202, 138, 4, 0.04);
        }
        .btn-action-edit:hover {
            background-color: #ca8a04;
            color: #ffffff;
            border-color: #ca8a04;
        }

        .btn-action-delete {
            color: var(--danger);
            border-color: rgba(220, 53, 69, 0.25);
            background-color: rgba(220, 53, 69, 0.04);
        }
        .btn-action-delete:hover {
            background-color: var(--danger);
            color: #ffffff;
            border-color: var(--danger);
        }

        /* Responsive Layout Grid */
        @media (max-width: 1024px) {
            .app-container {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                height: auto;
                border-left: none;
                border-bottom: 3px solid var(--gov-gold);
                position: relative;
            }
            .workspace {
                padding: 1.5rem;
            }
        }

        /* Modal Dialog Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 1.5rem;
            animation: fadeIn 0.2s ease-out;
        }

        .modal-content {
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            animation: slideDown 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideDown {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            background-color: var(--gov-navy);
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #ffffff;
        }

        .modal-title {
            font-size: 1.15rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-close-btn {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.15s;
        }

        .modal-close-btn:hover {
            color: #ffffff;
        }

        .modal-body {
            padding: 1.75rem;
        }

        .modal-footer {
            padding: 1.25rem 1.75rem;
            border-top: 1px solid var(--border-color);
            background-color: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        .btn-gov-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-weight: 700;
            border-radius: 8px;
            padding: 0.75rem 1.25rem;
            cursor: pointer;
            border: 1px solid var(--border-color);
            background-color: #ffffff;
            color: var(--text-secondary);
            font-size: 0.9rem;
            transition: all 0.15s ease;
        }

        .btn-gov-secondary:hover {
            background-color: #f1f5f9;
            color: var(--text-main);
        }

        /* Pagination Container styling */
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--border-color);
            gap: 1rem;
            flex-wrap: wrap;
        }

        .pagination-info {
            font-size: 0.88rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .pagination-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-pagination {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1.25rem;
            font-size: 0.85rem;
            font-weight: 700;
            border-radius: 6px;
            text-decoration: none;
            background-color: #ffffff;
            color: var(--gov-navy);
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-pagination:hover:not(.disabled) {
            background-color: #f1f5f9;
            border-color: var(--border-hover);
        }

        .btn-pagination.disabled {
            color: var(--text-muted);
            background-color: #f8fafc;
            border-color: var(--border-color);
            cursor: not-allowed;
            opacity: 0.6;
        }

        /* Custom Portal Section visibility */
        .portal-section {
            display: none;
            animation: fadeInSection 0.35s ease-in-out forwards;
        }
        
        .portal-section.active-section {
            display: block !important;
        }

        @keyframes fadeInSection {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Stats Grid Dashboard */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        
        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (min-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px -5px rgba(15, 23, 42, 0.08);
            border-color: var(--border-hover);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 4px;
            height: 100%;
            background-color: var(--card-accent, var(--gov-navy));
        }

        .stat-info {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .stat-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-secondary);
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 900;
            color: var(--gov-navy);
            line-height: 1;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background-color: var(--icon-bg, #f1f5f9);
            color: var(--icon-color, var(--gov-navy));
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1);
        }

        /* Widgets Grid */
        .dashboard-widgets {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (min-width: 1024px) {
            .dashboard-widgets {
                grid-template-columns: 1.2fr 1fr;
            }
        }

        /* Admin Announcements */
        .announcement-banner {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-right: 5px solid var(--gov-gold);
            border-radius: 12px;
            padding: 1.75rem;
            color: #ffffff;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.05);
        }

        .announcement-banner::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: -50px;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.03);
            pointer-events: none;
        }

        .announcement-title {
            font-size: 1.25rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            color: var(--gov-gold);
        }

        .announcement-text {
            font-size: 0.95rem;
            line-height: 1.7;
            color: #cbd5e1;
        }

        /* Chart Styles */
        .chart-container {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            margin-top: 0.5rem;
        }

        .chart-row {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .chart-info {
            display: flex;
            justify-content: space-between;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .chart-label {
            color: var(--text-main);
        }

        .chart-value {
            color: var(--text-secondary);
        }

        .chart-bar-bg {
            background-color: #f1f5f9;
            height: 10px;
            border-radius: 5px;
            overflow: hidden;
            width: 100%;
        }

        .chart-bar-fill {
            height: 100%;
            border-radius: 5px;
            background-color: var(--bar-color, var(--gov-green));
            width: 0%;
            transition: width 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Activity Timeline */
        .timeline {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            position: relative;
            padding-right: 1.25rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            right: 4px;
            top: 5px;
            bottom: 5px;
            width: 2px;
            background-color: var(--border-color);
        }

        .timeline-item {
            display: flex;
            gap: 1rem;
            position: relative;
        }

        .timeline-dot {
            position: absolute;
            right: -24px;
            top: 4px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: var(--dot-color, var(--gov-green));
            border: 2px solid #ffffff;
            box-shadow: 0 0 0 3px var(--dot-bg, #d1e7dd);
            z-index: 2;
        }

        .timeline-content {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            width: 100%;
        }

        .timeline-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .timeline-desc {
            font-size: 0.82rem;
            color: var(--text-secondary);
        }

        .timeline-time {
            font-size: 0.75rem;
            color: var(--text-muted);
            align-self: flex-start;
            background: #f1f5f9;
            padding: 0.15rem 0.45rem;
            border-radius: 4px;
            margin-top: 0.25rem;
        }

        /* Quick Shortcut Links */
        .quick-shortcuts-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .shortcut-btn {
            background-color: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 1.25rem 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            color: var(--gov-navy);
            text-decoration: none;
        }

        .shortcut-btn:hover {
            background-color: #ffffff;
            border-color: var(--gov-gold);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(15, 23, 42, 0.05);
        }

        .shortcut-btn svg {
            color: var(--gov-gold);
            transition: transform 0.2s;
        }

        .shortcut-btn:hover svg {
            transform: scale(1.15);
        }

        .shortcut-title {
            font-size: 0.88rem;
            font-weight: 700;
        }

        /* User Management Component Styling */
        .user-profile-cell {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: var(--avatar-bg, #f1f5f9);
            color: var(--avatar-color, var(--gov-navy));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.88rem;
            border: 1.5px solid var(--border-color);
        }

        .user-identity {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
            text-align: right;
        }

        .user-name {
            font-weight: 700;
            color: var(--gov-navy);
            font-size: 0.92rem;
        }

        .user-email {
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.6rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .role-admin {
            background-color: #fef3c7;
            color: #b45309;
            border-color: #fde68a;
        }

        .role-editor {
            background-color: #e0f2fe;
            color: #0369a1;
            border-color: #bae6fd;
        }

        .role-auditor {
            background-color: #f3e8ff;
            color: #6b21a8;
            border-color: #e9d5ff;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .status-active {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .status-suspended {
            background-color: #f8d7da;
            color: #842029;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: currentColor;
            display: inline-block;
        }

        /* System and Audit subtabs styling */
        .system-tabs-nav {
            display: flex;
            border-bottom: 2px solid var(--border-color);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .system-tab-btn {
            background: none;
            border: none;
            padding: 0.85rem 0.5rem;
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-secondary);
            cursor: pointer;
            position: relative;
            transition: color 0.15s;
        }

        .system-tab-btn:hover {
            color: var(--gov-navy);
        }

        .system-tab-btn.active-tab {
            color: var(--gov-gold);
        }

        .system-tab-btn.active-tab::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2.5px;
            background-color: var(--gov-gold);
        }

        .system-panel {
            display: none;
            animation: fadeInSection 0.3s ease-in-out;
        }

        .system-panel.active-panel {
            display: block;
        }

        /* Severity Badges for Audit Logs */
        .severity-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .severity-info {
            background-color: #e2e8f0;
            color: #475569;
        }

        .severity-warning {
            background-color: #fff3cd;
            color: #664d03;
        }

        .severity-critical {
            background-color: #f8d7da;
            color: #842029;
        }

        /* Form Toggle Switches CSS */
        .toggle-switch-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .toggle-switch-wrapper:last-of-type {
            border-bottom: none;
        }

        .toggle-switch-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            text-align: right;
        }

        .toggle-switch-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .toggle-switch-desc {
            font-size: 0.78rem;
            color: var(--text-muted);
            max-width: 450px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 46px;
            height: 24px;
            flex-shrink: 0;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: .3s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: var(--gov-green);
        }

        input:focus + .slider {
            box-shadow: 0 0 1px var(--gov-green);
        }

        input:checked + .slider:before {
            transform: translateX(22px);
        }

        /* System Health Metrics Visual CSS */
        .health-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            .health-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .health-card {
            background-color: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .health-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .health-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--text-secondary);
        }

        .health-percent {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--gov-navy);
        }

        /* Backup lists style */
        .backup-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .backup-item {
            background-color: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
        }

        .backup-info {
            display: flex;
            flex-direction: column;
            gap: 0.20rem;
            text-align: right;
        }

        .backup-name {
            font-weight: 700;
            color: var(--gov-navy);
        }

        .backup-meta {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Toast Notifications Styling */
        .gov-toast {
            position: fixed;
            bottom: 2rem;
            left: 2rem;
            background-color: var(--gov-navy);
            color: #ffffff;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            border-right: 4px solid var(--gov-green);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 2000;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .gov-toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast-icon {
            color: var(--gov-green);
            display: flex;
            align-items: center;
        }
    </style>

</head>
<body>

    <div class="app-container">
        
        <!-- Official Sidebar Navigation -->
        <aside class="sidebar">
            <div>
                <!-- Brand section with Official Emblem -->
                <div class="brand-section">
                    <div class="gov-emblem">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="brand-title">البوابة الإدارية الموحدة</h1>
                        <p class="brand-subtitle">أنظمة إدارة البيانات الرسمية</p>
                    </div>
                </div>

                <!-- Navigation menu -->
                <ul class="nav-links">
                    <li class="nav-link-item active" id="nav-item-home">
                        <a href="javascript:void(0)" onclick="switchSection('home')">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                            الصفحة الرئيسية
                        </a>
                    </li>
                    <li class="nav-link-item" id="nav-item-circulars">
                        <a href="javascript:void(0)" onclick="switchSection('circulars')">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                            القرارات والتعاميم
                        </a>
                    </li>
                    <li class="nav-link-item" id="nav-item-users">
                        <a href="javascript:void(0)" onclick="switchSection('users')">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            إدارة المستخدمين
                        </a>
                    </li>
                    <li class="nav-link-item" id="nav-item-system">
                        <a href="javascript:void(0)" onclick="switchSection('system')">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06-.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06-.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                            سجل التدقيق والنظام
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Profile Info Footer -->
            <div class="sidebar-footer">
                <div class="sidebar-avatar" title="{{ Auth::user()->email }}">
                    {{ mb_substr(Auth::user()->name, 0, 2) }}
                </div>
                <div class="sidebar-user-details" style="flex-grow: 1; min-width: 0;">
                    <h4>{{ Auth::user()->name }}</h4>
                    <p title="{{ Auth::user()->email }}">{{ Auth::user()->email }}</p>
                </div>
                <!-- Logout Button -->
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();"
                   class="logout-btn-icon" 
                   title="تسجيل الخروج"
                   style="color: rgba(255, 255, 255, 0.6); display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; padding: 6px; border-radius: 6px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </a>
                <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="workspace">
            
            <!-- Workspace Header with date and status -->
            <div class="workspace-header">
                <div class="workspace-title">
                    <h2 id="current-workspace-title">البوابة الإدارية الموحدة</h2>
                    <p id="current-workspace-subtitle">مرحباً بك في نظام إدارة البيانات والقرارات الرسمية الموحد.</p>
                </div>
                
                <div class="gov-meta-info">
                    <span class="classification-badge">تصنيف البيانات: رسمي / داخلي</span>
                </div>
            </div>

            <!-- Section 1: Homepage (Active by default) -->
            <div id="section-home" class="portal-section active-section">
                <!-- Administrative Announcement -->
                <div class="announcement-banner">
                    <h4 class="announcement-title">📢 تعميم إداري عاجل بشأن ترقية بروتوكولات الأمان</h4>
                    <p class="announcement-text">
                        السادة منسوبي الإدارة، يرجى التنبيه بأنه قد تم تفعيل معايير التشفير الجديدة لقاعدة البيانات الرسمية. يرجى تفعيل خاصية التحقق الثنائي (MFA) من تبويب إعدادات النظام لضمان استمرارية الوصول الآمن وتفادي تعليق الحساب التلقائي.
                    </p>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <!-- Stat Card 1 -->
                    <div class="stat-card" style="--card-accent: var(--gov-green);">
                        <div class="stat-info">
                            <span class="stat-label">التعاميم والقرارات الصادرة</span>
                            <span class="stat-value" id="stats-total-posts">{{ $posts->total() }}</span>
                        </div>
                        <div class="stat-icon" style="--icon-bg: #d1e7dd; --icon-color: var(--gov-green);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                        </div>
                    </div>
                    <!-- Stat Card 2 -->
                    <div class="stat-card" style="--card-accent: var(--gov-gold);">
                        <div class="stat-info">
                            <span class="stat-label">المستخدمين النشطين</span>
                            <span class="stat-value" id="stats-active-users">5</span>
                        </div>
                        <div class="stat-icon" style="--icon-bg: #fef3c7; --icon-color: var(--gov-gold);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                        </div>
                    </div>
                    <!-- Stat Card 3 -->
                    <div class="stat-card" style="--card-accent: #0284c7;">
                        <div class="stat-info">
                            <span class="stat-label">حالة اتصال النظام</span>
                            <span class="stat-value" style="color: #0284c7;">آمن</span>
                        </div>
                        <div class="stat-icon" style="--icon-bg: #e0f2fe; --icon-color: #0284c7;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        </div>
                    </div>
                    <!-- Stat Card 4 -->
                    <div class="stat-card" style="--card-accent: #7c3aed;">
                        <div class="stat-info">
                            <span class="stat-label">العمليات المسجلة اليوم</span>
                            <span class="stat-value" id="stats-total-logs">38</span>
                        </div>
                        <div class="stat-icon" style="--icon-bg: #f3e8ff; --icon-color: #7c3aed;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </div>
                    </div>
                </div>

                <!-- Widgets layout -->
                <div class="dashboard-widgets">
                    <!-- Widget 1: Analytics -->
                    <div class="formal-card" style="margin-bottom: 0;">
                        <div class="formal-card-header">
                            <div class="formal-card-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                            </div>
                            <h3 class="formal-card-title">توزيع ونسب البيانات الرسمية</h3>
                        </div>
                        <div class="chart-container">
                            <div class="chart-row">
                                <div class="chart-info">
                                    <span class="chart-label">القرارات التنفيذية المعتمدة</span>
                                    <span class="chart-value" id="home-chart-decisions">60%</span>
                                </div>
                                <div class="chart-bar-bg">
                                    <div class="chart-bar-fill" id="bar-decisions" style="--bar-color: var(--gov-green); width: 60%;"></div>
                                </div>
                            </div>
                            <div class="chart-row">
                                <div class="chart-info">
                                    <span class="chart-label">التعاميم الإدارية الداخلية</span>
                                    <span class="chart-value" id="home-chart-circulars">25%</span>
                                </div>
                                <div class="chart-bar-bg">
                                    <div class="chart-bar-fill" id="bar-circulars" style="--bar-color: var(--gov-gold); width: 25%;"></div>
                                </div>
                            </div>
                            <div class="chart-row">
                                <div class="chart-info">
                                    <span class="chart-label">البيانات الصحفية والإعلانات</span>
                                    <span class="chart-value" id="home-chart-news">15%</span>
                                </div>
                                <div class="chart-bar-bg">
                                    <div class="chart-bar-fill" id="bar-news" style="--bar-color: #0284c7; width: 15%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Widget 2: Shortcuts & Admin Tools -->
                    <div class="formal-card" style="margin-bottom: 0;">
                        <div class="formal-card-header">
                            <div class="formal-card-icon" style="color: var(--gov-gold);">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                            </div>
                            <h3 class="formal-card-title">إجراءات إدارية سريعة</h3>
                        </div>
                        <div class="quick-shortcuts-grid">
                            <a href="javascript:void(0)" onclick="switchSection('circulars')" class="shortcut-btn">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="18" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg>
                                <span class="shortcut-title">إصدار تعميم جديد</span>
                            </a>
                            <a href="javascript:void(0)" onclick="switchSection('users'); openAddUserModal();" class="shortcut-btn">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                                <span class="shortcut-title">إضافة مستخدم جديد</span>
                            </a>
                            <a href="javascript:void(0)" onclick="switchSection('system'); switchSystemTab('audit');" class="shortcut-btn">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                <span class="shortcut-title">استعراض سجل التدقيق</span>
                            </a>
                            <a href="javascript:void(0)" onclick="switchSection('system'); switchSystemTab('config');" class="shortcut-btn">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06-.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06-.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                                <span class="shortcut-title">أمان وضبط النظام</span>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Widget 3: Recent Activity Logs -->
                <div class="formal-card" style="margin-top: 2rem;">
                    <div class="formal-card-header">
                        <div class="formal-card-icon" style="color: var(--gov-green);">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </div>
                        <h3 class="formal-card-title">آخر العمليات الإدارية وسجلات التدقيق</h3>
                    </div>
                    <div class="timeline" id="homepage-timeline">
                        <!-- Filled by JS -->
                    </div>
                </div>
            </div>

            <!-- Section 2: Decisions & Circulars (Originally default workspace content) -->
            <div id="section-circulars" class="portal-section">
                <!-- Main Working Grid Layout -->
                <div class="workspace-grid">
                    
                    <!-- 1. Form Card: Add Official Post -->
                    <div class="formal-card">
                        <div class="formal-card-header">
                            <div class="formal-card-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="18" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg>
                            </div>
                            <h3 class="formal-card-title">إصدار مستند / تعميم رسمي</h3>
                        </div>

                        <form class="formal-form" action="{{ route('posts.store') }}" method="POST">
                            @csrf
                            
                            <!-- Title Field -->
                            <div class="form-row">
                                <label for="title" class="form-label">العنوان الرسمي للمستند</label>
                                <input type="text" id="title" name="title" class="form-input-field" placeholder="مثال: تعميم بشأن تنظيم مواعيد العمل الرمضانية..." required autocomplete="off">
                            </div>

                            <!-- Body Field -->
                            <div class="form-row">
                                <label for="body" class="form-label">مضمون القرار / البيان بالتفصيل</label>
                                <textarea id="body" name="body" class="form-textarea-field" placeholder="اكتب نص القرار الرسمي أو صياغة التعميم بشكل كامل ومفصل هنا..." required></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn-gov-primary">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                                اعتماد ونشر المستند
                            </button>
                        </form>
                    </div>

                    <!-- 2. Table Card: List of Official Posts -->
                    <div class="formal-card">
                        
                        <div class="table-toolbar">
                            <div class="formal-card-header" style="margin-bottom: 0; padding-bottom: 0; border-bottom: none;">
                                <div class="formal-card-icon" style="color: var(--gov-navy);">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"></path><path d="M12 6v6l4 2"></path></svg>
                                </div>
                                <h3 class="formal-card-title">جدول استعراض التعاميم الصادرة</h3>
                            </div>

                            <!-- Table Search -->
                            <div class="table-search">
                                <span class="table-search-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                </span>
                                <input type="text" id="search-posts-field" oninput="filterPostsTable()" class="table-search-field" placeholder="بحث برقم أو عنوان القرار الرسمي...">
                            </div>
                        </div>

                        <!-- Responsive Table -->
                        <div class="table-wrapper">
                            <table class="formal-table" id="posts-main-table">
                                <thead>
                                    <tr>
                                        <th style="width: 25%;">نوع وموضوع التعميم</th>
                                        <th style="width: 42%;">مضمون البيان والمستند</th>
                                        <th style="width: 18%;">تاريخ الإصدار والاعتماد</th>
                                        <th style="width: 15%; text-align: center;">العمليات الإدارية</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($posts as $post)
                                    <tr class="post-table-row">
                                        <td class="post-title-cell-data">
                                            <div class="post-title-cell">
                                                <span class="post-title-name">{{$post->title}}</span>
                                                <span class="post-tag tag-decision" id="post-tag-{{$post->id}}">قرار رسمي</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="post-body-text">{{$post->body}}</div>
                                        </td>
                                        <td>
                                            <span class="post-date-badge">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                                {{$post->created_at}}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons-group">
                                                <button class="btn-action-formal btn-action-add" onclick="showToast('تمت إضافة تفاصيل القرار بنجاح!')" title="إدراج تفاصيل إضافية">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                                    إضافة
                                                </button>
                                                <button class="btn-action-formal btn-action-edit" 
                                                        data-id="{{ $post->id }}" 
                                                        data-title="{{ $post->title }}" 
                                                        data-body="{{ $post->body }}" 
                                                        onclick="openEditModal(this)"
                                                        title="تعديل صياغة المستند">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                                                    تعديل
                                                </button>
                                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display: inline;" onsubmit="return handlePostDeleteFormSubmit(event, '{{ $post->title }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action-formal btn-action-delete" title="إلغاء وأرشفة المستند">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                        حذف
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Controls -->
                        <div class="pagination-container">
                            <div class="pagination-info">
                                عرض الصفحة {{ $posts->currentPage() }} من أصل {{ $posts->lastPage() }} صفحات (إجمالي {{ $posts->total() }} مستند رسمي)
                            </div>
                            <div class="pagination-actions">
                                <!-- Previous Page Link -->
                                @if ($posts->onFirstPage())
                                    <span class="btn-pagination disabled">السابق</span>
                                @else
                                    <a href="{{ $posts->previousPageUrl() }}" class="btn-pagination">السابق</a>
                                @endif

                                <!-- Next Page Link -->
                                @if ($posts->hasMorePages())
                                    <a href="{{ $posts->nextPageUrl() }}" class="btn-pagination">التالي</a>
                                @else
                                    <span class="btn-pagination disabled">التالي</span>
                                @endif
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Section 3: User Management -->
            <div id="section-users" class="portal-section">
                <!-- User Controls Toolbar -->
                <div class="formal-card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="table-toolbar">
                        <div style="display: flex; gap: 1rem; align-items: center; flex-grow: 1; flex-wrap: wrap;">
                            <!-- Search -->
                            <div class="table-search" style="max-width: 280px;">
                                <span class="table-search-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                </span>
                                <input type="text" id="search-users-field" oninput="renderUsersTable()" class="table-search-field" placeholder="البحث باسم الموظف أو البريد...">
                            </div>
                            <!-- Department Filter -->
                            <select id="filter-user-dept" onchange="renderUsersTable()" class="form-input-field" style="width: auto; padding: 0.55rem 1rem; font-size: 0.85rem; border-radius: 8px;">
                                <option value="ALL">جميع الأقسام</option>
                                <option value="إدارة الأنظمة">إدارة الأنظمة</option>
                                <option value="الشؤون القانونية">الشؤون القانونية</option>
                                <option value="الموارد البشرية">الموارد البشرية</option>
                                <option value="العلاقات العامة">العلاقات العامة</option>
                            </select>
                        </div>
                        <!-- Add User Button -->
                        <button onclick="openAddUserModal()" class="btn-gov-primary" style="width: auto; padding: 0.65rem 1.25rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            إضافة مستخدم جديد
                        </button>
                    </div>
                </div>

                <!-- Users List Table -->
                <div class="formal-card">
                    <div class="table-wrapper">
                        <table class="formal-table">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">اسم الموظف والحساب</th>
                                    <th style="width: 20%;">الدور الإداري</th>
                                    <th style="width: 20%;">القسم</th>
                                    <th style="width: 15%;">حالة الحساب</th>
                                    <th style="width: 20%; text-align: center;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody id="users-table-body">
                                <!-- Dynamic rows by JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section 4: Audit & System -->
            <div id="section-system" class="portal-section">
                <!-- Sub navigation tabs -->
                <div class="system-tabs-nav">
                    <button onclick="switchSystemTab('audit')" id="system-tab-btn-audit" class="system-tab-btn active-tab">سجل التدقيق الإلكتروني</button>
                    <button onclick="switchSystemTab('config')" id="system-tab-btn-config" class="system-tab-btn">أمان وإعدادات النظام</button>
                </div>

                <!-- Sub-tab 1: Audit Log -->
                <div id="system-panel-audit" class="system-panel active-panel">
                    <div class="formal-card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                        <div class="table-toolbar">
                            <div style="display: flex; gap: 1rem; align-items: center; flex-grow: 1; flex-wrap: wrap;">
                                <!-- Search -->
                                <div class="table-search" style="max-width: 280px;">
                                    <span class="table-search-icon">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                    </span>
                                    <input type="text" id="search-audit-field" oninput="renderAuditTable()" class="table-search-field" placeholder="بحث بالإجراء أو الموظف...">
                                </div>
                                <!-- Level Filter -->
                                <select id="filter-audit-level" onchange="renderAuditTable()" class="form-input-field" style="width: auto; padding: 0.55rem 1rem; font-size: 0.85rem; border-radius: 8px;">
                                    <option value="ALL">جميع مستويات الخطورة</option>
                                    <option value="INFO">عادي (Info)</option>
                                    <option value="WARNING">تنبيه (Warning)</option>
                                    <option value="CRITICAL">حرج (Critical)</option>
                                </select>
                            </div>
                            <!-- Export Button -->
                            <button onclick="exportAuditLogs()" class="btn-gov-primary" style="width: auto; padding: 0.65rem 1.25rem; background-color: var(--gov-navy);">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                تصدير السجل الإداري
                            </button>
                        </div>
                    </div>

                    <!-- Audit Logs Table -->
                    <div class="formal-card">
                        <div class="table-wrapper">
                            <table class="formal-table">
                                <thead>
                                    <tr>
                                        <th style="width: 15%;">رمز العملية</th>
                                        <th style="width: 25%;">التوقيت والزمن</th>
                                        <th style="width: 20%;">الموظف المسؤول</th>
                                        <th style="width: 25%;">نوع الإجراء المتخذ</th>
                                        <th style="width: 15%; text-align: center;">مستوى الخطورة</th>
                                    </tr>
                                </thead>
                                <tbody id="audit-table-body">
                                    <!-- Dynamic rows by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Sub-tab 2: System Settings -->
                <div id="system-panel-config" class="system-panel">
                    <div class="workspace-grid">
                        
                        <!-- Panel left: System Health and Metrics -->
                        <div class="formal-card">
                            <div class="formal-card-header">
                                <div class="formal-card-icon" style="color: var(--gov-green);">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                                </div>
                                <h3 class="formal-card-title">مؤشرات أداء وصحة الخادم</h3>
                            </div>
                            
                            <div class="health-grid">
                                <div class="health-card">
                                    <div class="health-header">
                                        <span class="health-title">استهلاك الذاكرة (RAM)</span>
                                        <span class="health-percent" id="perf-ram">34%</span>
                                    </div>
                                    <div class="chart-bar-bg">
                                        <div class="chart-bar-fill" id="perf-ram-bar" style="--bar-color: var(--gov-green); width: 34%;"></div>
                                    </div>
                                </div>
                                <div class="health-card">
                                    <div class="health-header">
                                        <span class="health-title">ضغط المعالج (CPU)</span>
                                        <span class="health-percent" id="perf-cpu">18%</span>
                                    </div>
                                    <div class="chart-bar-bg">
                                        <div class="chart-bar-fill" id="perf-cpu-bar" style="--bar-color: var(--gov-green); width: 18%;"></div>
                                    </div>
                                </div>
                                <div class="health-card">
                                    <div class="health-header">
                                        <span class="health-title">سعة التخزين المستهلكة</span>
                                        <span class="health-percent" id="perf-disk">42%</span>
                                    </div>
                                    <div class="chart-bar-bg">
                                        <div class="chart-bar-fill" id="perf-disk-bar" style="--bar-color: var(--gov-navy); width: 42%;"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Security and DB Integrity indicator -->
                            <div style="background-color: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 1rem; margin-top: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                                <span style="color: #059669; display: flex;">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 11l3 3 6-6"/></svg>
                                </span>
                                <div style="text-align: right;">
                                    <h4 style="font-size: 0.88rem; font-weight: 700; color: #065f46;">تكامل النظام وحالة قواعد البيانات</h4>
                                    <p style="font-size: 0.75rem; color: #047857; margin-top: 0.15rem;">كافة الجداول الرسمية متكاملة ولم يتم تسجيل أي تعارض أو وصول غير مصرح به.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Panel right: Settings and Toggles -->
                        <div class="formal-card">
                            <div class="formal-card-header">
                                <div class="formal-card-icon" style="color: var(--gov-gold);">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06-.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06-.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                                </div>
                                <h3 class="formal-card-title">تفضيلات الأمان والنسخ الاحتياطي</h3>
                            </div>

                            <!-- Settings Switches -->
                            <div class="toggle-switch-wrapper">
                                <div class="toggle-switch-info">
                                    <span class="toggle-switch-title">فرض التحقق الثنائي (MFA) للمنسوبين</span>
                                    <span class="toggle-switch-desc">مطالبة جميع الموظفين وشركاء البيانات بالتحقق الثنائي قبل منح حق تعديل القرارات.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" id="setting-mfa" onchange="toggleSecuritySetting('MFA')">
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="toggle-switch-wrapper">
                                <div class="toggle-switch-info">
                                    <span class="toggle-switch-title">وضع الصيانة الإدارية (Maintenance Mode)</span>
                                    <span class="toggle-switch-desc">تجميد إصدار القرارات وعرض واجهة إشعار الصيانة لكافة المستخدمين العاديين.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" id="setting-maintenance" onchange="toggleSecuritySetting('Maintenance')">
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <div class="toggle-switch-wrapper">
                                <div class="toggle-switch-info">
                                    <span class="toggle-switch-title">التسجيل التلقائي للأخطاء الحرجة</span>
                                    <span class="toggle-switch-desc">إرسال تقرير فوري مشفر لفريق هندسة الأنظمة عند استشعار محاولات وصول شاذة.</span>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" id="setting-logs" onchange="toggleSecuritySetting('AutoErrorLog')" checked>
                                    <span class="slider"></span>
                                </label>
                            </div>

                            <!-- Backup Actions -->
                            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                    <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--gov-navy);">جدول النسخ الاحتياطية الرسمية</h4>
                                    <button onclick="triggerSystemBackup()" class="btn-gov-primary" style="width: auto; padding: 0.5rem 1rem; font-size: 0.85rem;">
                                        إنشاء نسخة الآن
                                    </button>
                                </div>
                                <div class="backup-list" id="backup-records-list">
                                    <!-- Populated by JS -->
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </main>

        <!-- Floating Toast Notification -->
        <div id="gov-portal-toast" class="gov-toast">
            <span class="toast-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </span>
            <span id="gov-toast-message">تمت العملية بنجاح!</span>
        </div>

    </div>

    <!-- Edit Modal Dialog Overlay -->
    <div id="edit-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                    تعديل صياغة المستند / التعميم الرسمي
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeEditModal()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            
            <form id="edit-form" class="formal-form" action="" method="POST">
                @csrf
                @method('PUT')
                
                <div class="modal-body">
                    <!-- Title Field -->
                    <div class="form-row" style="margin-bottom: 1.25rem;">
                        <label for="edit-title" class="form-label">العنوان الرسمي للمستند</label>
                        <input type="text" id="edit-title" name="title" class="form-input-field" placeholder="العنوان الرسمي..." required autocomplete="off">
                    </div>

                    <!-- Body Field -->
                    <div class="form-row">
                        <label for="edit-body" class="form-label">مضمون القرار / البيان بالتفصيل</label>
                        <textarea id="edit-body" name="body" class="form-textarea-field" placeholder="مضمون القرار..." required></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-gov-secondary" onclick="closeEditModal()">إلغاء</button>
                    <button type="submit" class="btn-gov-primary" style="width: auto;">حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript logic to handle the modal actions and frontend views -->
    <script>
        // Toast notifications
        function showToast(message) {
            const toast = document.getElementById('gov-portal-toast');
            document.getElementById('gov-toast-message').innerText = message;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Section switching
        function switchSection(sectionId) {
            // Update active sidebar nav link
            document.querySelectorAll('.nav-links .nav-link-item').forEach(item => {
                item.classList.remove('active');
            });
            const activeNav = document.getElementById('nav-item-' + sectionId);
            if (activeNav) activeNav.classList.add('active');

            // Hide all sections
            document.querySelectorAll('.portal-section').forEach(section => {
                section.classList.remove('active-section');
            });
            // Show target section
            const activeSec = document.getElementById('section-' + sectionId);
            if (activeSec) activeSec.classList.add('active-section');

            // Update Header titles dynamically
            const mainTitle = document.getElementById('current-workspace-title');
            const mainSubtitle = document.getElementById('current-workspace-subtitle');
            
            if (sectionId === 'home') {
                mainTitle.innerText = 'البوابة الإدارية الموحدة';
                mainSubtitle.innerText = 'مرحباً بك في نظام إدارة البيانات والقرارات الرسمية الموحد.';
                // Trigger chart animation
                animateCharts();
                renderHomepageTimeline();
            } else if (sectionId === 'circulars') {
                mainTitle.innerText = 'نظام إدارة التعاميم والبيانات الرسمية';
                mainSubtitle.innerText = 'لوحة التحكم المخولة بإصدار ونشر القرارات والبيانات الصحفية المعتمدة.';
            } else if (sectionId === 'users') {
                mainTitle.innerText = 'إدارة وصلاحيات المستخدمين';
                mainSubtitle.innerText = 'تنظيم حسابات الموظفين، منح الصلاحيات ومتابعة الحالات الإدارية.';
                renderUsersTable();
            } else if (sectionId === 'system') {
                mainTitle.innerText = 'سجل التدقيق وإعدادات النظام';
                mainSubtitle.innerText = 'مراقبة سلامة البيانات وتعديل تفضيلات الأمان وجداول النسخ الاحتياطي.';
                renderAuditTable();
                renderBackupRecords();
                startPerformanceMeters();
            }

            // Persist active section across reloads
            sessionStorage.setItem('activeTab', sectionId);
        }

        // System Settings Tab switching
        function switchSystemTab(tabId) {
            document.querySelectorAll('#section-system .system-tab-btn').forEach(btn => {
                btn.classList.remove('active-tab');
            });
            document.getElementById('system-tab-btn-' + tabId).classList.add('active-tab');

            document.querySelectorAll('#section-system .system-panel').forEach(panel => {
                panel.classList.remove('active-panel');
            });
            document.getElementById('system-panel-' + tabId).classList.add('active-panel');

            if (tabId === 'audit') {
                renderAuditTable();
            } else if (tabId === 'config') {
                renderBackupRecords();
            }
        }

        // Animate homepage charts
        function animateCharts() {
            setTimeout(() => {
                // Calculate percentage distributions dynamically
                const totalCircularsCount = parseInt(document.getElementById('stats-total-posts').innerText) || 0;
                
                let decisionsPct = 60;
                let circularsPct = 25;
                let newsPct = 15;
                
                document.getElementById('bar-decisions').style.width = decisionsPct + '%';
                document.getElementById('bar-circulars').style.width = circularsPct + '%';
                document.getElementById('bar-news').style.width = newsPct + '%';
            }, 100);
        }

        // Post CRUD helpers
        function handlePostDeleteFormSubmit(event, title) {
            // Set tab to circulars before reloading page
            sessionStorage.setItem('activeTab', 'circulars');
            
            // Add audit log
            addAuditLog('م. أحمد الحربي', `أرشفة وحذف المستند الرسمي: ${title}`, 'WARNING');
            
            return confirm('هل أنت متأكد من إلغاء وأرشفة هذا المستند الرسمي؟');
        }

        // Intercept add post form to store active tab state and audit log
        document.addEventListener('DOMContentLoaded', () => {
            const addPostForm = document.querySelector('#section-circulars form.formal-form');
            if (addPostForm) {
                addPostForm.addEventListener('submit', () => {
                    sessionStorage.setItem('activeTab', 'circulars');
                    const title = document.getElementById('title').value;
                    addAuditLog('م. أحمد الحربي', `إصدار واعتماد تعميم رسمي جديد: ${title}`, 'INFO');
                });
            }

            const editPostForm = document.getElementById('edit-form');
            if (editPostForm) {
                editPostForm.addEventListener('submit', () => {
                    sessionStorage.setItem('activeTab', 'circulars');
                    const title = document.getElementById('edit-title').value;
                    addAuditLog('م. أحمد الحربي', `تعديل صياغة القرار الرسمي: ${title}`, 'INFO');
                });
            }
        });

        // -------------------------------------------------------------
        // USER MANAGEMENT IN-MEMORY LOGIC
        // -------------------------------------------------------------
        
        const DEFAULT_USERS = [
            { id: 1, name: 'م. أحمد الحربي', email: 'ahmed.alharbi@gov.sa', role: 'ADMIN', roleName: 'مدير نظام (Admin)', dept: 'إدارة الأنظمة', status: 'ACTIVE' },
            { id: 2, name: 'أ. خالد العتيبي', email: 'khaled.otaibi@gov.sa', role: 'EDITOR', roleName: 'مدخل بيانات (Editor)', dept: 'الشؤون القانونية', status: 'ACTIVE' },
            { id: 3, name: 'أ. سارة القحطاني', email: 'sara.qahtani@gov.sa', role: 'AUDITOR', roleName: 'مشرف تدقيق (Auditor)', dept: 'الموارد البشرية', status: 'ACTIVE' },
            { id: 4, name: 'أ. عبد الرحمن الشمري', email: 'abdulrahman.sh@gov.sa', role: 'EDITOR', roleName: 'مدخل بيانات (Editor)', dept: 'العلاقات العامة', status: 'ACTIVE' },
            { id: 5, name: 'أ. ريم الدوسري', email: 'reem.aldossary@gov.sa', role: 'EDITOR', roleName: 'مدخل بيانات (Editor)', dept: 'الشؤون القانونية', status: 'SUSPENDED' }
        ];

        function getUsers() {
            const users = localStorage.getItem('gov_users');
            if (!users) {
                localStorage.setItem('gov_users', JSON.stringify(DEFAULT_USERS));
                return DEFAULT_USERS;
            }
            return JSON.parse(users);
        }

        function saveUsers(users) {
            localStorage.setItem('gov_users', JSON.stringify(users));
            // Update dashboard count
            const activeCount = users.filter(u => u.status === 'ACTIVE').length;
            const counter = document.getElementById('stats-active-users');
            if (counter) counter.innerText = activeCount;
        }

        // Render Users Table
        function renderUsersTable() {
            const users = getUsers();
            const searchQuery = document.getElementById('search-users-field').value.toLowerCase();
            const deptFilter = document.getElementById('filter-user-dept').value;
            const tbody = document.getElementById('users-table-body');
            
            tbody.innerHTML = '';

            const filteredUsers = users.filter(user => {
                const matchesSearch = user.name.toLowerCase().includes(searchQuery) || user.email.toLowerCase().includes(searchQuery);
                const matchesDept = (deptFilter === 'ALL' || user.dept === deptFilter);
                return matchesSearch && matchesDept;
            });

            if (filteredUsers.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">لا يوجد مستخدمين مطابقين لمعايير البحث.</td></tr>`;
                return;
            }

            filteredUsers.forEach(user => {
                const tr = document.createElement('tr');
                
                // Role Badge Class
                let roleClass = 'role-editor';
                if (user.role === 'ADMIN') roleClass = 'role-admin';
                else if (user.role === 'AUDITOR') roleClass = 'role-auditor';

                // Status Badge
                const statusBadge = user.status === 'ACTIVE' 
                    ? `<span class="status-badge status-active"><span class="status-dot"></span>نشط</span>` 
                    : `<span class="status-badge status-suspended"><span class="status-dot"></span>معلق</span>`;

                const statusBtnText = user.status === 'ACTIVE' ? 'تعطيل' : 'تفعيل';
                const statusBtnColor = user.status === 'ACTIVE' ? '#854d0e' : '#198754';
                
                tr.innerHTML = `
                    <td>
                        <div class="user-profile-cell">
                            <div class="user-avatar">${user.name.substring(2, 4)}</div>
                            <div class="user-identity">
                                <span class="user-name">${user.name}</span>
                                <span class="user-email">${user.email}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="role-badge ${roleClass}">${user.roleName}</span>
                    </td>
                    <td>${user.dept}</td>
                    <td>${statusBadge}</td>
                    <td>
                        <div class="action-buttons-group">
                            <button class="btn-action-formal btn-action-edit" onclick="openEditUserModal(${user.id})" title="تعديل صلاحيات الموظف">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                                تعديل
                            </button>
                            <button class="btn-action-formal" style="color: ${statusBtnColor}; border-color: ${statusBtnColor}33; background-color: ${statusBtnColor}08;" onclick="toggleUserStatus(${user.id})" title="تغيير حالة تفعيل الحساب">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18.36 6.64a9 9 0 1 1-12.73 0"></path><line x1="12" y1="2" x2="12" y2="12"></line></svg>
                                ${statusBtnText}
                            </button>
                            <button class="btn-action-formal btn-action-delete" onclick="deleteUser(${user.id})" title="حذف الحساب نهائياً">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                حذف
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Add User Modal controllers
        function openAddUserModal() {
            document.getElementById('add-user-modal').style.display = 'flex';
        }
        function closeAddUserModal() {
            document.getElementById('add-user-modal').style.display = 'none';
            document.getElementById('add-user-form').reset();
        }

        function handleAddUser(event) {
            event.preventDefault();
            const name = document.getElementById('add-user-name').value;
            const email = document.getElementById('add-user-email').value;
            const role = document.getElementById('add-user-role').value;
            const dept = document.getElementById('add-user-dept').value;

            let roleName = 'مدخل بيانات (Editor)';
            if (role === 'ADMIN') roleName = 'مدير نظام (Admin)';
            else if (role === 'AUDITOR') roleName = 'مشرف تدقيق (Auditor)';

            const users = getUsers();
            const newId = users.length > 0 ? Math.max(...users.map(u => u.id)) + 1 : 1;

            const newUser = { id: newId, name, email, role, roleName, dept, status: 'ACTIVE' };
            users.push(newUser);
            saveUsers(users);

            // Log activity
            addAuditLog('م. أحمد الحربي', `إنشاء وتسجيل حساب موظف جديد: ${name} (${roleName})`, 'INFO');

            closeAddUserModal();
            renderUsersTable();
            showToast('تمت إضافة وتفعيل حساب الموظف بنجاح!');
        }

        // Edit User Modal controllers
        function openEditUserModal(id) {
            const users = getUsers();
            const user = users.find(u => u.id === id);
            if (!user) return;

            document.getElementById('edit-user-id').value = user.id;
            document.getElementById('edit-user-name').value = user.name;
            document.getElementById('edit-user-email').value = user.email;
            document.getElementById('edit-user-role').value = user.role;
            document.getElementById('edit-user-dept').value = user.dept;

            document.getElementById('edit-user-modal').style.display = 'flex';
        }
        function closeEditUserModal() {
            document.getElementById('edit-user-modal').style.display = 'none';
        }

        function handleEditUser(event) {
            event.preventDefault();
            const id = parseInt(document.getElementById('edit-user-id').value);
            const name = document.getElementById('edit-user-name').value;
            const email = document.getElementById('edit-user-email').value;
            const role = document.getElementById('edit-user-role').value;
            const dept = document.getElementById('edit-user-dept').value;

            let roleName = 'مدخل بيانات (Editor)';
            if (role === 'ADMIN') roleName = 'مدير نظام (Admin)';
            else if (role === 'AUDITOR') roleName = 'مشرف تدقيق (Auditor)';

            const users = getUsers();
            const userIndex = users.findIndex(u => u.id === id);

            if (userIndex !== -1) {
                users[userIndex].name = name;
                users[userIndex].email = email;
                users[userIndex].role = role;
                users[userIndex].roleName = roleName;
                users[userIndex].dept = dept;
                saveUsers(users);

                // Log activity
                addAuditLog('م. أحمد الحربي', `تعديل صلاحيات وبيانات الموظف: ${name}`, 'INFO');
            }

            closeEditUserModal();
            renderUsersTable();
            showToast('تم حفظ تعديلات بيانات الموظف بنجاح!');
        }

        // Toggle Active status
        function toggleUserStatus(id) {
            const users = getUsers();
            const userIndex = users.findIndex(u => u.id === id);
            if (userIndex !== -1) {
                const currentStatus = users[userIndex].status;
                const newStatus = currentStatus === 'ACTIVE' ? 'SUSPENDED' : 'ACTIVE';
                users[userIndex].status = newStatus;
                saveUsers(users);

                const actionWord = newStatus === 'ACTIVE' ? 'تفعيل وتنشيط' : 'تعليق وإيقاف';
                addAuditLog('م. أحمد الحربي', `${actionWord} حساب الموظف: ${users[userIndex].name}`, newStatus === 'ACTIVE' ? 'INFO' : 'WARNING');

                renderUsersTable();
                showToast(`تم ${actionWord} الحساب الإداري بنجاح.`);
            }
        }

        // Delete User
        function deleteUser(id) {
            const users = getUsers();
            const user = users.find(u => u.id === id);
            if (!user) return;

            if (confirm(`هل أنت متأكد من حذف الحساب الإداري للموظف "${user.name}" نهائياً من النظام؟`)) {
                const updatedUsers = users.filter(u => u.id !== id);
                saveUsers(updatedUsers);

                addAuditLog('م. أحمد الحربي', `حذف وإزالة الحساب الإداري للموظف: ${user.name}`, 'WARNING');

                renderUsersTable();
                showToast('تم حذف الحساب نهائياً من النظام.');
            }
        }

        // -------------------------------------------------------------
        // AUDIT LOG IN-MEMORY LOGIC
        // -------------------------------------------------------------
        
        const DEFAULT_AUDITS = [
            { code: 'OP-8821', time: '2026-06-05 01:00:12', actor: 'م. أحمد الحربي', action: 'تسجيل دخول ناجح لنظام الإدارة الموحد', level: 'INFO', levelName: 'عادي (Info)' },
            { code: 'OP-8822', time: '2026-06-05 01:02:18', actor: 'م. أحمد الحربي', action: 'استعلام واستعراض وثائق التعاميم النشطة', level: 'INFO', levelName: 'عادي (Info)' },
            { code: 'OP-8823', time: '2026-06-05 01:04:42', actor: 'أ. خالد العتيبي', action: 'تعديل صياغة القرار رقم 24/ق وتحديث النماذج', level: 'INFO', levelName: 'عادي (Info)' },
            { code: 'OP-8824', time: '2026-06-05 01:05:01', actor: 'أ. سارة القحطاني', action: 'تصدير جدول سجل التدقيق الإداري الدوري', level: 'INFO', levelName: 'عادي (Info)' },
            { code: 'OP-8825', time: '2026-06-05 01:05:15', actor: 'نظام الكشف', action: 'محاولة وصول خارجية مشبوهة من عنوان IP أجنبي', level: 'WARNING', levelName: 'تنبيه (Warning)' }
        ];

        function getAuditLogs() {
            const audits = localStorage.getItem('gov_audits');
            if (!audits) {
                localStorage.setItem('gov_audits', JSON.stringify(DEFAULT_AUDITS));
                return DEFAULT_AUDITS;
            }
            return JSON.parse(audits);
        }

        function addAuditLog(actor, action, level = 'INFO') {
            const audits = getAuditLogs();
            const randomCode = 'OP-' + Math.floor(1000 + Math.random() * 9000);
            
            const now = new Date();
            const formattedTime = now.getFullYear() + '-' +
                String(now.getMonth() + 1).padStart(2, '0') + '-' +
                String(now.getDate()).padStart(2, '0') + ' ' +
                String(now.getHours()).padStart(2, '0') + ':' +
                String(now.getMinutes()).padStart(2, '0') + ':' +
                String(now.getSeconds()).padStart(2, '0');

            let levelName = 'عادي (Info)';
            if (level === 'WARNING') levelName = 'تنبيه (Warning)';
            else if (level === 'CRITICAL') levelName = 'حرج (Critical)';

            const newLog = { code: randomCode, time: formattedTime, actor, action, level, levelName };
            audits.unshift(newLog); // Add to top
            localStorage.setItem('gov_audits', JSON.stringify(audits));
            
            const countLabel = document.getElementById('stats-total-logs');
            if (countLabel) countLabel.innerText = audits.length;
        }

        function renderAuditTable() {
            const audits = getAuditLogs();
            const searchQuery = document.getElementById('search-audit-field').value.toLowerCase();
            const levelFilter = document.getElementById('filter-audit-level').value;
            const tbody = document.getElementById('audit-table-body');
            
            tbody.innerHTML = '';

            const filteredAudits = audits.filter(log => {
                const matchesSearch = log.actor.toLowerCase().includes(searchQuery) || log.action.toLowerCase().includes(searchQuery) || log.code.toLowerCase().includes(searchQuery);
                const matchesLevel = (levelFilter === 'ALL' || log.level === levelFilter);
                return matchesSearch && matchesLevel;
            });

            if (filteredAudits.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">لا توجد سجلات تدقيق مطابقة.</td></tr>`;
                return;
            }

            filteredAudits.forEach(log => {
                const tr = document.createElement('tr');
                
                let badgeClass = 'severity-info';
                if (log.level === 'WARNING') badgeClass = 'severity-warning';
                else if (log.level === 'CRITICAL') badgeClass = 'severity-critical';

                tr.innerHTML = `
                    <td style="font-family: monospace; font-weight: bold; color: var(--gov-gold);">${log.code}</td>
                    <td style="font-size: 0.85rem; color: var(--text-muted);">${log.time}</td>
                    <td style="font-weight: 700;">${log.actor}</td>
                    <td>${log.action}</td>
                    <td style="text-align: center;">
                        <span class="severity-badge ${badgeClass}">${log.levelName}</span>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Export Logs as CSV
        function exportAuditLogs() {
            const audits = getAuditLogs();
            let csvContent = "\ufeff"; // Add BOM for excel Arabic support
            csvContent += "رمز العملية,التوقيت,الموظف,نوع الإجراء,مستوى الخطورة\n";

            audits.forEach(log => {
                csvContent += `"${log.code}","${log.time}","${log.actor}","${log.action}","${log.levelName}"\n`;
            });

            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            link.setAttribute("href", url);
            link.setAttribute("download", `audit_log_export_${Date.now()}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            addAuditLog('م. أحمد الحربي', 'تصدير وتحميل سجل التدقيق الإلكتروني كملف CSV', 'INFO');
            showToast('تم تصدير وتحميل ملف سجل التدقيق بنجاح!');
        }

        // Render Homepage Activity Timeline
        function renderHomepageTimeline() {
            const audits = getAuditLogs().slice(0, 4); // Get recent 4 logs
            const container = document.getElementById('homepage-timeline');
            if (!container) return;

            container.innerHTML = '';

            if (audits.length === 0) {
                container.innerHTML = `<p style="color: var(--text-muted); text-align: center;">لا يوجد عمليات مسجلة حالياً.</p>`;
                return;
            }

            audits.forEach(log => {
                const item = document.createElement('div');
                item.className = 'timeline-item';

                let dotColor = 'var(--gov-green)';
                let dotBg = '#d1e7dd';
                if (log.level === 'WARNING') {
                    dotColor = 'var(--gov-gold)';
                    dotBg = '#fef3c7';
                } else if (log.level === 'CRITICAL') {
                    dotColor = 'var(--danger)';
                    dotBg = '#f8d7da';
                }

                item.innerHTML = `
                    <div class="timeline-dot" style="--dot-color: ${dotColor}; --dot-bg: ${dotBg};"></div>
                    <div class="timeline-content">
                        <span class="timeline-title">${log.action}</span>
                        <span class="timeline-desc">بواسطة: <strong>${log.actor}</strong> (${log.code})</span>
                        <span class="timeline-time">${log.time}</span>
                    </div>
                `;
                container.appendChild(item);
            });
        }

        // -------------------------------------------------------------
        // SYSTEM SETTINGS & METERS & BACKUP LOGIC
        // -------------------------------------------------------------

        // Toggle Security setting
        function toggleSecuritySetting(settingKey) {
            const isChecked = event.target.checked;
            const stateText = isChecked ? 'تم تفعيل' : 'تم إيقاف';
            let label = '';
            
            if (settingKey === 'MFA') {
                label = 'فرض التحقق الثنائي (MFA)';
                addAuditLog('م. أحمد الحربي', `${stateText} خيار الأمان الإلزامي: ${label}`, isChecked ? 'INFO' : 'WARNING');
            } else if (settingKey === 'Maintenance') {
                label = 'وضع الصيانة الإدارية الكاملة';
                addAuditLog('م. أحمد الحربي', `${stateText} حالة الصيانة العامة للخادم`, isChecked ? 'CRITICAL' : 'INFO');
            } else if (settingKey === 'AutoErrorLog') {
                label = 'التسجيل التلقائي للأخطاء الحرجة';
                addAuditLog('م. أحمد الحربي', `${stateText} تسجيل الأخطاء التلقائي`, 'INFO');
            }

            showToast(`${stateText} خيار: ${label}`);
        }

        // Backups database mock
        const DEFAULT_BACKUPS = [
            { name: 'backup_db_prod_20260601.sql', size: '14.8 MB', time: '2026-06-01 02:00:00' },
            { name: 'backup_db_prod_20260515.sql', size: '14.2 MB', time: '2026-05-15 02:00:00' }
        ];

        function getBackups() {
            const backups = localStorage.getItem('gov_backups');
            if (!backups) {
                localStorage.setItem('gov_backups', JSON.stringify(DEFAULT_BACKUPS));
                return DEFAULT_BACKUPS;
            }
            return JSON.parse(backups);
        }

        function renderBackupRecords() {
            const backups = getBackups();
            const container = document.getElementById('backup-records-list');
            if (!container) return;

            container.innerHTML = '';

            backups.forEach(b => {
                const div = document.createElement('div');
                div.className = 'backup-item';
                div.innerHTML = `
                    <div class="backup-info">
                        <span class="backup-name">${b.name}</span>
                        <span class="backup-meta">الحجم: ${b.size} | تاريخ الإنشاء: ${b.time}</span>
                    </div>
                    <button class="btn-action-formal" style="color: var(--gov-navy); border-color: var(--border-color); background-color: #ffffff;" onclick="downloadBackupMock('${b.name}')">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                        تحميل النسخة
                    </button>
                `;
                container.appendChild(div);
            });
        }

        function triggerSystemBackup() {
            showToast('بدء إنشاء نسخة احتياطية مشفرة لقاعدة البيانات...');
            
            setTimeout(() => {
                const backups = getBackups();
                const now = new Date();
                const formattedTime = now.getFullYear() + '-' +
                    String(now.getMonth() + 1).padStart(2, '0') + '-' +
                    String(now.getDate()).padStart(2, '0') + ' ' +
                    String(now.getHours()).padStart(2, '0') + ':' +
                    String(now.getMinutes()).padStart(2, '0') + ':' +
                    String(now.getSeconds()).padStart(2, '0');
                
                const dateCode = now.getFullYear() + String(now.getMonth() + 1).padStart(2, '0') + String(now.getDate()).padStart(2, '0');
                const newBackup = {
                    name: `backup_db_prod_${dateCode}.sql`,
                    size: '15.1 MB',
                    time: formattedTime
                };

                backups.unshift(newBackup);
                localStorage.setItem('gov_backups', JSON.stringify(backups));
                
                addAuditLog('م. أحمد الحربي', `إنشاء نسخة احتياطية لقواعد البيانات: ${newBackup.name}`, 'INFO');
                
                if (document.getElementById('section-system').classList.contains('active-section')) {
                    renderBackupRecords();
                }
                showToast('اكتمل إنشاء النسخة الاحتياطية بنجاح!');
            }, 1500);
        }

        function downloadBackupMock(filename) {
            showToast(`جاري تحميل ملف النسخة الاحتياطية: ${filename}`);
        }

        // Live server diagnostics emulator
        let performanceInterval = null;
        function startPerformanceMeters() {
            if (performanceInterval) clearInterval(performanceInterval);

            performanceInterval = setInterval(() => {
                if (!document.getElementById('section-system').classList.contains('active-section')) {
                    clearInterval(performanceInterval);
                    return;
                }

                const ramVal = Math.floor(30 + Math.random() * 8);
                const cpuVal = Math.floor(10 + Math.random() * 15);

                document.getElementById('perf-ram').innerText = ramVal + '%';
                document.getElementById('perf-ram-bar').style.width = ramVal + '%';

                document.getElementById('perf-cpu').innerText = cpuVal + '%';
                document.getElementById('perf-cpu-bar').style.width = cpuVal + '%';
                
                if (cpuVal > 22) {
                    document.getElementById('perf-cpu-bar').style.backgroundColor = 'var(--gov-gold)';
                } else {
                    document.getElementById('perf-cpu-bar').style.backgroundColor = 'var(--gov-green)';
                }
            }, 3000);
        }

        // Posts list search filter client-side
        function filterPostsTable() {
            const query = document.getElementById('search-posts-field').value.toLowerCase();
            const rows = document.querySelectorAll('.post-table-row');
            
            rows.forEach(row => {
                const titleText = row.querySelector('.post-title-name').innerText.toLowerCase();
                const bodyText = row.querySelector('.post-body-text').innerText.toLowerCase();
                
                if (titleText.includes(query) || bodyText.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Original Edit modal helpers
        function openEditModal(button) {
            const id = button.getAttribute('data-id');
            const title = button.getAttribute('data-title');
            const body = button.getAttribute('data-body');

            document.getElementById('edit-title').value = title;
            document.getElementById('edit-body').value = body;

            const form = document.getElementById('edit-form');
            form.action = `/posts/${id}`;

            document.getElementById('edit-modal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('edit-modal').style.display = 'none';
        }

        // Close modals when clicking outside content area
        window.onclick = function(event) {
            const editModal = document.getElementById('edit-modal');
            const addUserModal = document.getElementById('add-user-modal');
            const editUserModal = document.getElementById('edit-user-modal');
            
            if (event.target === editModal) {
                closeEditModal();
            } else if (event.target === addUserModal) {
                closeAddUserModal();
            } else if (event.target === editUserModal) {
                closeEditUserModal();
            }
        }

        // On Page Load: Restore active section and initialize states
        window.addEventListener('DOMContentLoaded', () => {
            const savedTab = sessionStorage.getItem('activeTab') || 'home';
            switchSection(savedTab);

            // Populate total active users count
            const users = getUsers();
            const activeCount = users.filter(u => u.status === 'ACTIVE').length;
            const counter = document.getElementById('stats-active-users');
            if (counter) counter.innerText = activeCount;

            // Populate total logs count
            const audits = getAuditLogs();
            const counterLogs = document.getElementById('stats-total-logs');
            if (counterLogs) counterLogs.innerText = audits.length;

            // Setup tags styling based on categories
            const tags = document.querySelectorAll('.post-tag');
            tags.forEach((tag, index) => {
                if (index % 3 === 0) {
                    tag.innerText = 'قرار تنفيذي';
                    tag.className = 'post-tag tag-decision';
                } else if (index % 3 === 1) {
                    tag.innerText = 'تعميم إداري';
                    tag.className = 'post-tag tag-circular';
                } else {
                    tag.innerText = 'بيان صحفي';
                    tag.className = 'post-tag tag-news';
                }
            });
        });
    </script>
</body>
</html>
