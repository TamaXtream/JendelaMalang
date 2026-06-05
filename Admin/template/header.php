<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Admin' ?> — Jendela Malang</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,400&display=swap" rel="stylesheet">

    <style>
    :root {
        --orange: #FF9C27;
        --orange-dark: #e07d00;
        --orange-light: rgba(255,156,39,0.11);
        --orange-glow: rgba(255,156,39,0.22);
        --text: #1a1a1a;
        --muted: #6b7280;
        --subtle: #9ca3af;
        --light: #f8f7f5;
        --white: #ffffff;
        --card-bg: #fcfcfa;
        --border: rgba(0,0,0,0.07);
        --border-hover: rgba(255,156,39,0.45);
        --shadow: 0 4px 20px rgba(0,0,0,0.07);
        --shadow-hover: 0 16px 48px rgba(0,0,0,0.14);
        --sidebar-w: 260px;
        --radius: 16px;
        --radius-sm: 10px;
    }

    * { box-sizing: border-box; }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--light);
        color: var(--text);
        font-size: 14px;
        line-height: 1.6;
    }

    h1,h2,h3,h4,h5,h6,.font-display {
        font-family: 'Sora', sans-serif;
    }

    /* ---- SIDEBAR ---- */
    .sidebar {
        position: fixed;
        top: 0; left: 0;
        width: var(--sidebar-w);
        height: 100vh;
        background: var(--white);
        border-right: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        z-index: 1000;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: var(--border) transparent;
        transition: transform .3s cubic-bezier(.4,0,.2,1);
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 24px 20px 20px;
        border-bottom: 1px solid var(--border);
        text-decoration: none;
    }

    .sidebar-brand-icon {
        width: 36px; height: 36px;
        background: var(--orange);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 18px;
        flex-shrink: 0;
    }

    .sidebar-brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .sidebar-brand-text span:first-child {
        font-family: 'Sora', sans-serif;
        font-weight: 700;
        font-size: 15px;
        color: var(--text);
    }

    .sidebar-brand-text span:last-child {
        font-size: 11px;
        color: var(--muted);
        font-weight: 400;
    }

    /* PROFILE */

.sidebar-profile{
    margin:18px;
    padding:16px;
    background:linear-gradient(
        135deg,
        rgba(255,156,39,.15),
        rgba(255,156,39,.05)
    );
    border:1px solid rgba(255,156,39,.15);
    border-radius:18px;
    text-align:center;
}

.sidebar-profile .sidebar-avatar{
    width:64px;
    height:64px;
    border-radius:50%;
    margin:auto;
    margin-bottom:12px;
    background:linear-gradient(
        135deg,
        #FF9C27,
        #ffb95c
    );
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    font-weight:700;
    box-shadow:0 8px 25px rgba(255,156,39,.35);
}

.sidebar-profile-info h6{
    margin:0;
    font-size:15px;
    font-weight:700;
    color:#1f2937;
}

.sidebar-profile-info span{
    font-size:12px;
    color:#6b7280;
}

    .sidebar-section {
        padding: 16px 12px 4px;
    }

    .sidebar-section-label {
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--subtle);
        padding: 0 8px;
        margin-bottom: 4px;
    }

    .nav-item-custom{
    margin-bottom:6px;
}

.nav-item-custom a{
    position:relative;
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px 14px;
    border-radius:14px;
    text-decoration:none;
    color:#64748b;
    font-size:13.5px;
    font-weight:600;
    overflow:hidden;
    transition:all .25s ease;
}

.nav-item-custom a::before{
    content:'';
    position:absolute;
    inset:0;
    background:linear-gradient(
        90deg,
        rgba(255,156,39,.12),
        rgba(255,156,39,.02)
    );
    opacity:0;
    transition:.25s;
}

.nav-item-custom a:hover{
    transform:translateX(5px);
    color:#1f2937;
}

.nav-item-custom a:hover::before{
    opacity:1;
}

.nav-item-custom a.active{
    background:linear-gradient(
        135deg,
        #FF9C27,
        #ffb347
    );
    color:white;
    box-shadow:
        0 12px 24px rgba(255,156,39,.35);
}

.nav-item-custom a.active::before{
    display:none;
}

.nav-item-custom a.active::after{
    content:'';
    position:absolute;
    right:14px;
    width:8px;
    height:8px;
    border-radius:50%;
    background:white;
    box-shadow:0 0 15px white;
}

.nav-icon{
    width:36px;
    height:36px;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:15px;
    transition:.25s;
}

.nav-item-custom a:hover .nav-icon{
    background:rgba(255,156,39,.12);
    color:#FF9C27;
}

.nav-item-custom a.active .nav-icon{
    background:rgba(255,255,255,.2);
    color:white;
}
    .sidebar-footer {
        margin-top: auto;
        padding: 16px;
        border-top: 1px solid var(--border);
    }

    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: var(--radius-sm);
        background: var(--light);
        margin-bottom: 8px;
    }

    .sidebar-avatar {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: var(--orange);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
        flex-shrink: 0;
    }

    .sidebar-user-info {
        overflow: hidden;
    }

    .sidebar-user-info .name {
        font-weight: 600;
        font-size: 13px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sidebar-user-info .role {
        font-size: 11px;
        color: var(--muted);
    }

    .btn-logout {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        padding: 9px;
        border-radius: var(--radius-sm);
        background: transparent;
        border: 1px solid var(--border);
        color: var(--muted);
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: all .15s;
    }

    .btn-logout:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #dc2626;
    }

    /* ---- MAIN CONTENT ---- */
    .main-content {
        margin-left: var(--sidebar-w);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* ---- TOPBAR ---- */
    .topbar {
        background: var(--white);
        border-bottom: 1px solid var(--border);
        padding: 14px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .topbar-left {
        display: flex;
        flex-direction: column;
    }

    .topbar-breadcrumb {
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 1px;
    }

    .topbar-breadcrumb a {
        color: var(--muted);
        text-decoration: none;
    }

    .topbar-breadcrumb a:hover { color: var(--orange); }

    .topbar-title {
        font-family: 'Sora', sans-serif;
        font-size: 17px;
        font-weight: 700;
        color: var(--text);
        line-height: 1.2;
    }

    .topbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-hamburger {
        display: none;
        width: 36px; height: 36px;
        border: 1px solid var(--border);
        background: transparent;
        border-radius: 9px;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--text);
    }

    /* ---- PAGE BODY ---- */
    .page-body {
        padding: 28px;
        flex: 1;
    }

    /* ---- CARDS ---- */
    .card-modern {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .card-modern .card-header-modern {
        padding: 20px 24px 16px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .card-modern .card-header-modern h5 {
        font-family: 'Sora', sans-serif;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        color: var(--text);
    }

    .card-modern .card-body-modern {
        padding: 24px;
    }

    .dashboard-hero{
    background:#fff;
    border-radius:24px;
    padding:32px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 20px rgba(0,0,0,.05);
}

.hero-badge{
    display:inline-block;
    background:rgba(255,156,39,.12);
    color:#FF9C27;
    padding:6px 12px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
    margin-bottom:12px;
}

.dashboard-hero h2{
    font-size:30px;
    font-weight:700;
    margin-bottom:8px;
}

.dashboard-hero p{
    color:#6b7280;
    margin:0;
}

.hero-icon{
    width:90px;
    height:90px;
    border-radius:24px;
    background:rgba(255,156,39,.1);
    color:#FF9C27;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:40px;
}

.summary-card{
    background:#fff;
    border-radius:20px;
    padding:24px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 16px rgba(0,0,0,.05);
    height:100%;
}

.summary-title{
    color:#6b7280;
    font-size:13px;
    margin-bottom:8px;
}

.summary-value{
    font-size:36px;
    font-weight:700;
    line-height:1;
}

.summary-icon{
    width:58px;
    height:58px;
    border-radius:16px;
    background:rgba(255,156,39,.1);
    color:#FF9C27;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
}

.card-modern{
    border:none;
    border-radius:24px;
    box-shadow:0 2px 18px rgba(0,0,0,.05);
}

.card-header-modern{
    background:#fff;
    padding:20px 24px;
}

.card-header-modern h5{
    font-size:17px;
    font-weight:700;
}

    /* ---- STAT CARDS ---- */
.stat-card{
    background:#fff;
    border:none;
    border-radius:20px;
    padding:20px;
    display:flex;
    align-items:center;
    gap:16px;
    box-shadow:0 8px 24px rgba(0,0,0,.06);
    transition:.3s ease;
    height:100%;
    text-decoration:none;
    color:inherit;
    position:relative;
    overflow:hidden;
}

.stat-card::before{
    content:'';
    position:absolute;
    left:0;
    top:0;
    width:5px;
    height:100%;
    background:#FF9C27;
}

.stat-card:hover{
    transform:translateY(-4px);
    box-shadow:0 18px 35px rgba(0,0,0,.12);
}

.stat-icon{
    width:60px;
    height:60px;
    border-radius:18px;
    background:rgba(255,156,39,.12);
    color:#FF9C27;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    flex-shrink:0;
}

.stat-info{
    flex:1;
}

.stat-num{
    font-size:30px;
    font-weight:800;
    line-height:1;
    color:#111827;
}

.stat-label{
    margin-top:6px;
    color:#6b7280;
    font-size:13px;
}
    /* ---- TABLE ---- */
    .table-modern {
        width: 100%;
        border-collapse: collapse;
    }

    .table-modern thead th {
        background: var(--light);
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 16px;
        white-space: nowrap;
        border-bottom: 1px solid var(--border);
    }

    .table-modern tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border);
        color: var(--text);
        font-size: 13.5px;
        vertical-align: middle;
    }

    .table-modern tbody tr:last-child td { border-bottom: none; }

    .table-modern tbody tr:hover td { background: var(--light); }

    .table-modern .col-no { width: 50px; text-align: center; color: var(--muted); font-size: 13px; }

    .table-img {
        width: 44px; height: 44px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--border);
    }

    /* ---- BADGES ---- */
    .badge-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-aktif { background: #dcfce7; color: #16a34a; }
    .badge-nonaktif { background: #fee2e2; color: #dc2626; }
    .badge-admin { background: var(--orange-light); color: var(--orange-dark); }
    .badge-editor { background: #e0f2fe; color: #0369a1; }

    /* ---- ACTION BUTTONS ---- */
    .btn-action {
        width: 32px; height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        border: 1px solid var(--border);
        background: transparent;
        transition: all .15s;
        text-decoration: none;
        color: var(--muted);
    }

    .btn-action:hover { transform: scale(1.08); }
    .btn-action.edit:hover { background: #fef9c3; border-color: #fde047; color: #854d0e; }
    .btn-action.view:hover { background: #e0f2fe; border-color: #93c5fd; color: #1d4ed8; }
    .btn-action.delete:hover { background: #fee2e2; border-color: #fca5a5; color: #dc2626; }

    /* ---- SORT BUTTONS ---- */
    .sort-link {
        text-decoration: none;
        color: inherit;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }

    .sort-link:hover { color: var(--orange); }
    .sort-link .sort-icon { font-size: 10px; opacity: .5; }
    .sort-link.active-sort { color: var(--orange); }
    .sort-link.active-sort .sort-icon { opacity: 1; color: var(--orange); }

    /* ---- FORMS ---- */
    .form-control-modern, .form-select-modern {
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 9px 14px;
        font-size: 13.5px;
        background: var(--white);
        color: var(--text);
        transition: border .15s;
        width: 100%;
        font-family: 'DM Sans', sans-serif;
    }

    .form-control-modern:focus, .form-select-modern:focus {
        outline: none;
        border-color: var(--orange);
        box-shadow: 0 0 0 3px var(--orange-light);
    }

    .form-label-modern {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 6px;
        display: block;
    }

    .form-hint {
        font-size: 11.5px;
        color: var(--muted);
        margin-top: 4px;
    }

    /* ---- BUTTONS ---- */
    .btn-primary-modern {
        background: var(--orange);
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all .15s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        font-family: 'DM Sans', sans-serif;
    }

    .btn-primary-modern:hover {
        background: var(--orange-dark);
        color: #fff;
        box-shadow: 0 4px 16px rgba(255,156,39,0.35);
        transform: translateY(-1px);
    }

    .btn-secondary-modern {
        background: transparent;
        color: var(--muted);
        border: 1px solid var(--border);
        padding: 10px 20px;
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        transition: all .15s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        font-family: 'DM Sans', sans-serif;
    }

    .btn-secondary-modern:hover {
        background: var(--light);
        color: var(--text);
        border-color: rgba(0,0,0,0.12);
    }

    /* ---- SEARCH BAR ---- */
    .search-wrap {
        position: relative;
    }

    .search-wrap .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 14px;
        pointer-events: none;
    }

    .search-wrap input {
        padding-left: 36px !important;
    }

    /* ---- UPLOAD PREVIEW ---- */
    .upload-zone {
        border: 2px dashed var(--border);
        border-radius: var(--radius);
        padding: 32px;
        text-align: center;
        cursor: pointer;
        transition: all .2s;
        position: relative;
    }

    .upload-zone:hover { border-color: var(--orange); background: var(--orange-light); }

    .upload-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }

    .upload-preview {
        max-width: 200px;
        max-height: 160px;
        border-radius: var(--radius-sm);
        object-fit: cover;
        margin-top: 12px;
        border: 1px solid var(--border);
        display: none;
    }

    /* ---- PAGINATION ---- */
    .pagination .page-link {
        border: 1px solid var(--border);
        color: var(--muted);
        font-size: 13px;
        padding: 6px 12px;
        font-family: 'DM Sans', sans-serif;
    }

    .pagination .page-item.active .page-link {
        background: var(--orange);
        border-color: var(--orange);
        color: #fff;
    }

    .pagination .page-link:hover { background: var(--orange-light); color: var(--orange-dark); border-color: var(--border-hover); }

    /* ---- EMPTY STATE ---- */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--muted);
    }

    .empty-state .empty-icon {
        font-size: 48px;
        margin-bottom: 12px;
        opacity: .3;
    }

    /* ---- ALERT TOAST ---- */
    .alert-modern {
        border: none;
        border-radius: var(--radius-sm);
        font-size: 13.5px;
        padding: 12px 16px;
        border-left: 4px solid;
    }

    .alert-modern.success { background: #f0fdf4; border-color: #16a34a; color: #15803d; }
    .alert-modern.error { background: #fef2f2; border-color: #dc2626; color: #b91c1c; }

    /* ---- OVERLAY (mobile) ---- */
    .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.4);
        z-index: 999;
    }

    /* ---- RESPONSIVE ---- */
    @media (max-width: 768px) {
        .sidebar { transform: translateX(-100%); }
        .sidebar.open { transform: translateX(0); }
        .sidebar-overlay.open { display: block; }
        .main-content { margin-left: 0; }
        .btn-hamburger { display: flex; }
        .page-body { padding: 16px; }
        .topbar { padding: 12px 16px; }
    }

    /* ---- MISC ---- */
    .text-orange { color: var(--orange) !important; }
    .bg-orange-light { background: var(--orange-light) !important; }
    .gap-2px { gap: 2px !important; }
    .rounded-xl { border-radius: var(--radius) !important; }

    .section-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 28px 0 16px;
    }

    .section-divider-line {
        flex: 1;
        height: 1px;
        background: var(--border);
    }

    .section-divider-text {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--subtle);
    }
    </style>
</head>
<body>

<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>