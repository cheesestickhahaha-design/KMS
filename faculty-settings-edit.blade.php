<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Faculty Profile - CED's Academic Resources Management</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <style>
        :root {
            --primary-blue: #001f5b;
            --secondary-blue: #0056b3;
            --accent-blue: #4a90e2;
            --success-green: #28a745;
            --warning-yellow: #ffc107;
            --danger-red: #dc3545;
            --light-gray: #f8f9fa;
            --dark-gray: #6c757d;
            --shadow: 0 4px 6px rgba(0,0,0,0.1);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #333;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            box-shadow: var(--shadow);
            padding: 1rem 0;
            position: sticky; top: 0; z-index: 1000;
        }
        .logo { display: flex; align-items: center; font-weight: 700; font-size: 1.2rem; }
        .logo img { height: 50px; width: 50px; border-radius: 8px; margin-right: 12px; }
        .nav-links { display: flex; gap: 1.5rem; align-items: center; }
        .nav-links a { color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border-radius: 8px; transition: var(--transition); position: relative; }
        .nav-links a:hover { background: rgba(255,255,255,0.2); transform: translateY(-2px); }
        .nav-links a.active { background: rgba(255,255,255,0.3); }
        .navbar-toggler { border: none; color: white; font-size: 1.5rem; padding: 8px; border-radius: 8px; transition: var(--transition); }
        .navbar-toggler:hover { background: rgba(255,255,255,0.2); }

        /* Avatar in navbar */
        .profile-section-nav{
            display:flex;
            flex-direction:column;
            align-items:center;
            gap:4px;
            padding:4px 12px;
            border-radius:8px;
            transition:var(--transition);
            text-decoration:none;
        }
        .profile-section-nav:hover{ background:rgba(255,255,255,0.2); }
        .profile-img { width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255,255,255,0.3); transition: var(--transition); }
        .profile-section-nav:hover .profile-img { border-color: rgba(255,255,255,0.7); transform: scale(1.1); }
        .profile-name-nav{
            color:white;
            font-size:.75rem;
            font-weight:500;
            white-space:nowrap;
            max-width:120px;
            overflow:hidden;
            text-overflow:ellipsis;
            text-align:center;
            line-height:1.1;
        }

        /* ===== MOBILE SIDEBAR (consistent with settings) ===== */
        .mobile-sidebar {
            height: 100vh;
            height: 100dvh;
            width: 0;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            overflow-x: hidden;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior: contain;
            touch-action: pan-y;
            transition: var(--transition);
            z-index: 1050;
            padding-top: 60px;
            padding-bottom: calc(24px + env(safe-area-inset-bottom));
        }

        .mobile-sidebar a {
            display: block;
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            font-weight: 500;
            margin: 5px 15px;
            border-radius: 8px;
            transition: var(--transition);
        }

        .mobile-sidebar a:hover,
        .mobile-sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .mobile-sidebar .closebtn {
            position: absolute; top: 15px; right: 25px; font-size: 30px; cursor: pointer; color: white; transition: var(--transition);
        }

        .mobile-sidebar .closebtn:hover { color: var(--warning-yellow); }

        .mobile-sidebar .profile-section {
            text-align: center; margin: 20px 0; padding: 0 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2); padding-bottom: 20px;
        }

        .mobile-sidebar .profile-section img {
            width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .mobile-sidebar .profile-name-nav {
            color: white; font-size: 0.85rem; font-weight: 600; white-space: nowrap;
            max-width: 160px; overflow: hidden; text-overflow: ellipsis; display: block; margin: 4px auto 0;
        }

        .mobile-sidebar .role-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            margin-top: 5px;
        }

        .mobile-sidebar .logout-section {
            width: 100%;
            padding: 15px;
            margin-top: 2rem;
            margin-bottom: env(safe-area-inset-bottom);
        }

        .mobile-sidebar .logout-btn {
            width: 100%; background: var(--danger-red); color: white; border: none; padding: 12px;
            border-radius: 8px; font-weight: 500; transition: var(--transition);
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        }

        .mobile-sidebar .logout-btn:hover { background: #c82333; transform: translateY(-2px); }

        /* Open state width for mobile breakpoints */
        @media (max-width: 480px) {
            .mobile-sidebar.open { width: min(280px, 85vw); }
        }
        @media (min-width: 481px) and (max-width: 991.98px) {
            .mobile-sidebar.open { width: min(260px, 90vw); }
        }

        @media (max-height: 600px) {
            .mobile-sidebar .logout-section { position: relative; bottom: auto; margin-top: 2rem; margin-bottom: 2rem; }
        }

        /* ===== LOGOUT MODAL ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        .modal-overlay.active {
            display: flex;
        }

        .logout-modal {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            width: 90%;
            overflow: hidden;
            animation: slideIn 0.3s ease;
            position: relative;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%);
            color: white;
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .modal-header i { font-size: 2rem; }

        .modal-header-content h3 { margin: 0; font-size: 1.3rem; font-weight: 600; }
        .modal-header-content p { margin: 0.25rem 0 0 0; font-size: 0.9rem; opacity: 0.9; }

        .modal-body { padding: 2rem; text-align: center; }
        .modal-body p { font-size: 1.1rem; color: var(--dark-gray); margin: 0 0 1.5rem 0; line-height: 1.6; }

        .modal-actions { display: flex; gap: 1rem; justify-content: center; }
        .modal-btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .modal-btn-cancel { background: var(--light-gray); color: var(--dark-gray); }
        .modal-btn-cancel:hover { background: #e2e6ea; transform: translateY(-2px); }
        .modal-btn-confirm { background: linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%); color: white; }
        .modal-btn-confirm:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4); }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideIn { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* MAIN CONTENT */
        .main-container { padding: 2rem 0; }
        .page-header { text-align: center; margin-bottom: 3rem; padding: 0 1rem; }
        .page-title { font-size: 2.5rem; font-weight: 700; color: var(--primary-blue); margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .page-subtitle { font-size: 1.1rem; color: var(--dark-gray); font-weight: 400; }

        .form-container { display: grid; grid-template-columns: 350px 1fr; gap: 2rem; margin-bottom: 2rem; }

        /* PROFILE PREVIEW CARD */
        .profile-preview-card { background: white; border-radius: var(--border-radius); box-shadow: var(--shadow); padding: 2rem; text-align: center; height: fit-content; position: sticky; top: 2rem; }
        .profile-image-container { position: relative; display: inline-block; margin-bottom: 1.5rem; }
        .profile-image { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 5px solid var(--accent-blue); box-shadow: var(--shadow); }
        .image-upload-overlay { position: absolute; bottom: 10px; right: 10px; background: var(--accent-blue); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: var(--transition); box-shadow: var(--shadow); }
        .image-upload-overlay:hover { background: var(--secondary-blue); transform: scale(1.1); }
        .profile-name { font-size: 1.5rem; font-weight: 700; color: var(--primary-blue); margin-bottom: 0.5rem; }
        .profile-role { background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white; padding: 8px 20px; border-radius: 25px; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; display: inline-block; margin-bottom: 1rem; }
        .preview-info { text-align: left; margin-top: 1rem; }
        .preview-item { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.8rem; color: var(--dark-gray); font-size: 0.9rem; }
        .preview-item i { width: 16px; text-align: center; color: var(--accent-blue); }

        /* FORM CARD */
        .form-card { background: white; border-radius: var(--border-radius); box-shadow: var(--shadow); overflow: hidden; }
        .form-header { background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white; padding: 1.5rem 2rem; border-bottom: none; }
        .form-title { font-size: 1.4rem; font-weight: 600; margin: 0; display: flex; align-items: center; gap: 0.5rem; }
        .form-body { padding: 2rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--primary-blue); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-label i { margin-right: 0.5rem; color: var(--accent-blue); }
        .form-control { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; transition: var(--transition); outline: none; background: white; }
        .form-control:focus { border-color: var(--accent-blue); box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1); }
        .form-select { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e"); background-position: right 12px center; background-repeat: no-repeat; background-size: 16px; appearance: none; }

        .file-upload-label { display: block; border: 2px dashed #e0e0e0; padding: 20px; border-radius: 8px; text-align: center; cursor: pointer; transition: var(--transition); background: #f9f9f9; }
        .file-upload-label:hover { border-color: var(--accent-blue); background: rgba(74, 144, 226, 0.05); }
        .file-upload-label.has-file { border-color: var(--success-green); background: rgba(40, 167, 69, 0.05); color: var(--success-green); }
        .file-upload-input { display: none; }
        .file-upload-icon { font-size: 2rem; color: var(--accent-blue); margin-bottom: 0.5rem; display: block; }

        .current-image-preview { margin-top: 1rem; text-align: center; }
        .current-image-preview img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--accent-blue); }
        .current-image-preview p { margin-top: 0.5rem; color: var(--dark-gray); font-size: 0.9rem; }

        .section-divider { border: none; border-top: 2px solid var(--light-gray); margin: 1.5rem 0; position: relative; }
        .section-divider::after { content: ''; position: absolute; top: -1px; left: 50%; transform: translateX(-50%); width: 50px; height: 2px; background: var(--accent-blue); }

        .form-actions { padding: 1.5rem 2rem; background: var(--light-gray); border-top: 1px solid rgba(0,0,0,0.1); display: flex; justify-content: space-between; gap: 1rem; align-items: center; }
        .form-btn { padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: var(--transition); border: none; font-size: 1rem; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; }
        .form-btn.primary { background: linear-gradient(135deg, var(--success-green) 0%, #20c997 100%); color: white; }
        .form-btn.secondary { background: var(--dark-gray); color: white; }
        .form-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow); text-decoration: none; }
        .form-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        /* FLASH / TOAST ALERTS (consistent) */
        .flash-alert{
            position:fixed; top:90px; right:20px; display:flex; align-items:center; gap:.6rem;
            padding:12px 16px; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,.15);
            z-index:2001; opacity:0; transform:translateY(-10px);
            transition:opacity .25s ease, transform var(--transition), box-shadow var(--transition), background-color var(--transition);
            max-width:460px;
        }
        .flash-alert.show{ opacity:1; transform:translateY(0); }
        .flash-alert i{ font-size:1.1rem; }
        .flash-alert .message{ flex:1; }
        .flash-alert .close{
            background:transparent; border:0; color:inherit; cursor:pointer; width:32px; height:32px; border-radius:50%;
            display:grid; place-items:center; font-size:18px; transition:var(--transition);
        }
        .flash-alert .close:hover{ background:rgba(255,255,255,.2); transform:rotate(90deg); }
        .flash-alert.success{ background:linear-gradient(135deg, var(--success-green) 0%, #20c997 100%); color:#fff; }
        .flash-alert.danger{ background:linear-gradient(135deg, var(--danger-red) 0%, #c82333 100%); color:#fff; }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .form-container { grid-template-columns: 300px 1fr; gap: 1.5rem; }
            .profile-image { width: 120px; height: 120px; }
        }
        @media (max-width: 992px) {
            .form-container { grid-template-columns: 1fr; gap: 2rem; }
            .profile-preview-card { position: static; text-align: center; }
            .form-actions { flex-direction: column-reverse; }
            .form-btn { width: 100%; }
            .flash-alert{ top:76px; left:12px; right:12px; max-width:none; }
        }
        @media (max-width: 768px) {
            .page-title { font-size: 2rem; }
            .form-body { padding: 1.5rem; }
            .profile-preview-card { padding: 1.5rem; }
            .profile-image { width: 100px; height: 100px; }
        }
        @media (max-width: 480px) {
            .page-title { font-size: 1.7rem; }
            .main-container { padding: 1rem 0; }
            .form-header { padding: 1rem 1.5rem; }
            .form-body { padding: 1rem; }
            .profile-preview-card { padding: 1rem; }
            .profile-name { font-size: 1.3rem; }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <div class="logo">
            <img src="{{ asset('logo.png') }}" alt="CED Logo">
            <span style="color: white;">CED's Academic Resources Management</span>
        </div>
        <button class="navbar-toggler d-lg-none" type="button" onclick="openSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <div class="nav-links d-none d-lg-flex">
            <a href="{{ route('faculty.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
            <a href="{{ route('faculty.research') }}"><i class="fas fa-microscope me-2"></i>Research</a>
            <a href="{{ route('faculty.syllabus') }}"><i class="fas fa-book me-2"></i>Syllabus</a>
            <a href="{{ route('faculty.exam') }}"><i class="fas fa-clipboard-list me-2"></i>Exam Bank</a>
            <a href="{{ route('settings.faculty') }}" class="profile-section-nav active" title="Profile">
                @if(Auth::user()->profile_picture)
                    <img src="{{ asset('profile_pictures/' . Auth::user()->profile_picture) }}" alt="Profile Picture" class="profile-img">
                @else
                    <i class="fas fa-user-circle" style="font-size: 30px; color: white;"></i>
                @endif
                <span class="profile-name-nav">{{ Auth::user()->name }}</span>
            </a>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar -->
<div id="mobileSidebar" class="mobile-sidebar">
    <a href="javascript:void(0)" class="closebtn" onclick="closeSidebar()"><i class="fas fa-times"></i></a>
    
    <!-- Profile Section -->
    <div class="profile-section">
        @if(Auth::user()->profile_picture)
            <img src="{{ asset('profile_pictures/' . Auth::user()->profile_picture) }}" alt="Profile Picture">
        @else
            <img src="{{ asset('images/default-user.png') }}" alt="Default User Icon">
        @endif
        <span class="profile-name-nav">{{ Auth::user()->name }}</span>
        <span class="role-badge">{{ strtoupper(Auth::user()->role) }}</span>
    </div>

    <!-- Navigation Links Container -->
    <div class="nav-links-container">
        <a href="{{ route('faculty.dashboard') }}" onclick="closeSidebar()"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
        <a href="{{ route('faculty.research') }}" onclick="closeSidebar()"><i class="fas fa-microscope me-2"></i>Research</a>
        <a href="{{ route('faculty.syllabus') }}" onclick="closeSidebar()"><i class="fas fa-book me-2"></i>Syllabus</a>
        <a href="{{ route('faculty.exam') }}" onclick="closeSidebar()"><i class="fas fa-clipboard-list me-2"></i>Exam Bank</a>
        <a href="{{ route('settings.faculty') }}" onclick="closeSidebar()"><i class="fas fa-user me-2"></i>Profile</a>
        <a href="{{ route('faculty.settings.edit') }}" class="active" onclick="closeSidebar()"><i class="fas fa-user-edit me-2"></i>Edit Profile</a>
    </div>

    <!-- Logout Section - Scrolls with content -->
    <div class="logout-section">
        <button type="button" class="logout-btn" onclick="showLogoutModal()">
            <i class="fas fa-sign-out-alt me-2"></i>Logout
        </button>
    </div>
</div>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="modal-overlay" onclick="closeModalOnOverlay(event)">
    <div class="logout-modal">
        <div class="modal-header">
            <i class="fas fa-exclamation-triangle"></i>
            <div class="modal-header-content">
                <h3>Confirm Logout</h3>
                <p>Are you sure you want to leave?</p>
            </div>
        </div>
        <div class="modal-body">
            <p>You will be signed out of your account and redirected to the login page.</p>
            <div class="modal-actions">
                <button type="button" class="modal-btn modal-btn-cancel" onclick="closeLogoutModal()">
                    <i class="fas fa-times"></i>
                    Cancel
                </button>
                <button type="button" class="modal-btn modal-btn-confirm" onclick="confirmLogout()">
                    <i class="fas fa-sign-out-alt"></i>
                    Yes, Logout
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Logout Form -->
<form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display: none;">
    @csrf
</form>

<!-- Main Content -->
<div class="main-container">
    <div class="container">

        @if(session('success'))
            <div id="flashSuccess" class="flash-alert success" role="alert" aria-live="polite">
                <i class="fas fa-check-circle"></i>
                <span class="message">{{ session('success') }}</span>
                <button type="button" class="close" data-close aria-label="Dismiss">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div id="flashError" class="flash-alert danger" role="alert" aria-live="assertive">
                <i class="fas fa-exclamation-triangle"></i>
                <span class="message">{{ session('error') }}</span>
                <button type="button" class="close" data-close aria-label="Dismiss">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        <div class="page-header">
            <h1 class="page-title">Edit Faculty Profile</h1>
            <p class="page-subtitle">Update your account information and settings</p>
        </div>

        <div class="form-container">
            <!-- Profile Preview -->
            <div class="profile-preview-card">
                <div class="profile-image-container">
                    @if(Auth::user()->profile_picture)
                        <img src="{{ asset('profile_pictures/' . Auth::user()->profile_picture) }}" alt="Profile Picture" class="profile-image" id="previewImage">
                    @else
                        <img src="{{ asset('images/default-user.png') }}" alt="Default User Icon" class="profile-image" id="previewImage">
                    @endif
                    <div class="image-upload-overlay" onclick="document.getElementById('profilePictureInput').click()">
                        <i class="fas fa-camera"></i>
                    </div>
                </div>
                <div class="profile-name" id="previewName">{{ Auth::user()->name }}</div>
                <div class="profile-role">{{ Auth::user()->role }}</div>
                <div class="preview-info">
                    <div class="preview-item"><i class="fas fa-envelope"></i><span id="previewEmail">{{ Auth::user()->email }}</span></div>
                    <div class="preview-item"><i class="fas fa-map-marker-alt"></i><span id="previewCampus">{{ Auth::user()->campus }}</span></div>
                    <div class="preview-item"><i class="fas fa-graduation-cap"></i><span id="previewCollege">{{ Auth::user()->college }}</span></div>
                    <div class="preview-item"><i class="fas fa-building"></i><span id="previewDepartment">{{ Auth::user()->department ?? 'N/A' }}</span></div>
                </div>
            </div>

            <!-- Form -->
            <div class="form-card">
                <div class="form-header">
                    <h3 class="form-title"><i class="fas fa-user-edit"></i>Update Profile Information</h3>
                </div>

                <form id="profileForm" method="POST" action="{{ route('faculty.settings.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-body">
                        <!-- Picture -->
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-camera"></i>Profile Picture</label>
                            <input type="file" name="profile_picture" id="profilePictureInput" class="file-upload-input" accept="image/*" onchange="previewProfileImage(this)">
                            <label for="profilePictureInput" id="profilePictureLabel" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                                <div>
                                    <strong>Click to upload new profile picture</strong><br>
                                    <small>Supported formats: JPG, PNG, GIF (Max 50MB)</small>
                                </div>
                            </label>
                            @if(Auth::user()->profile_picture)
                                <div class="current-image-preview">
                                    <img src="{{ asset('profile_pictures/' . Auth::user()->profile_picture) }}" alt="Current Profile Picture">
                                    <p>Current Profile Picture</p>
                                </div>
                            @endif
                        </div>

                        <hr class="section-divider">

                        <!-- Switch Role -->
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-exchange-alt"></i>Switch Role</label>
                            <form method="POST" action="{{ route('roles.switch') }}">
                                @csrf
                                <div class="input-group">
                                    <select name="role" class="form-control form-select" required>
                                        @foreach(Auth::user()->availableRoles() as $role)
                                            <option value="{{ $role }}" {{ Auth::user()->role === $role ? 'selected' : '' }}>{{ $role }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-sync-alt me-1"></i>Switch</button>
                                </div>
                                <small class="form-text">Select one of your assigned roles to change your interface.</small>
                            </form>
                        </div>

                        <!-- Add Another Role -->
                        @php
                            $canAddRoles = array_diff(\App\Models\User::ALLOWED_ROLES, Auth::user()->availableRoles());
                        @endphp
                        @if(count($canAddRoles) > 0)
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-user-plus"></i>Add Another Role</label>
                            <form method="POST" action="{{ route('roles.add') }}">
                                @csrf
                                <div class="input-group">
                                    <select name="role" class="form-control form-select" required>
                                        @foreach($canAddRoles as $role)
                                            <option value="{{ $role }}">{{ $role }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-success"><i class="fas fa-plus me-1"></i>Add</button>
                                </div>
                                <small class="form-text">Add another role to this account. You may need admin approval depending on policy.</small>
                            </form>
                        </div>
                        @endif

                        <!-- Basic Info -->
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-signature"></i>Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required oninput="updatePreview('name', this.value)">
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-envelope"></i>Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required oninput="updatePreview('email', this.value)">
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-lock"></i>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                            <small class="text-muted">Only fill this field if you want to change your password</small>
                        </div>

                        <hr class="section-divider">

                        <!-- Institutional Info -->
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-map-marker-alt"></i>Campus</label>
                            <select name="campus" id="campusSelect" class="form-control form-select" required>
                                <option value="" disabled {{ old('campus', Auth::user()->campus) ? '' : 'selected' }}>Select Campus</option>
                                <option value="Caramoan">Caramoan</option>
                                <option value="Goa">Goa</option>
                                <option value="Lagonoy">Lagonoy</option>
                                <option value="Sagnay">Sagnay</option>
                                <option value="Salogon">Salogon</option>
                                <option value="San Jose">San Jose</option>
                                <option value="Tinambac">Tinambac</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-graduation-cap"></i>College</label>
                            <select name="college" id="collegeSelect" class="form-control form-select" required>
                                <option value="" disabled selected>Select College</option>
                            </select>
                            <div class="form-text">Colleges change based on the selected campus.</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-building"></i>Department</label>
                            <select name="department" id="departmentSelect" class="form-control form-select" disabled>
                                <option value="" selected>Not applicable</option>
                            </select>
                            <div id="departmentHint" class="form-text">Departments are only available for specific colleges in Goa campus.</div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('settings.faculty') }}" class="form-btn secondary"><i class="fas fa-arrow-left"></i>Cancel</a>
                        <button type="submit" class="form-btn primary" id="saveChangesBtn"><i class="fas fa-save"></i>Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// ===== NAV UTILS (consistent with settings) =====
function openSidebar() {
    const sidebar = document.getElementById("mobileSidebar");
    const vw = window.innerWidth || document.documentElement.clientWidth;
    const targetWidth = vw <= 480 ? Math.min(280, Math.floor(vw * 0.85)) : Math.min(260, Math.floor(vw * 0.90));
    sidebar.style.width = targetWidth + "px";
    sidebar.classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    const sidebar = document.getElementById("mobileSidebar");
    sidebar.classList.remove('open');
    sidebar.style.width = "0";
    document.body.style.overflow = 'auto';
}

// ===== LOGOUT MODAL FUNCTIONS =====
function showLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}
function closeModalOnOverlay(event) {
    if (event.target.id === 'logoutModal') {
        closeLogoutModal();
    }
}
function confirmLogout() {
    document.getElementById('logoutForm').submit();
}

// ===== DATA MAPS =====
const campusColleges = {
    "Caramoan": ["College of Sustainable Communities and Ecosystems (CSCE)"],
    "Goa": [
        "College of Arts and Humanities (CAH)",
        "College of Business and Management (CBM)",
        "College of Education (CED)",
        "College of Engineering and Computational Science (CEC)",
        "College of Sciences (COS)"
    ],
    "Lagonoy": ["College of Public Safety and Community Health (CPSCH)"],
    "Sagnay": ["College of Fisheries and Marine Science (CFMS)"],
    "Salogon": ["College of Agribusiness and Community Development (CACD)"],
    "San Jose": ["College of Hospitality and Tourism Management (CHTM)"],
    "Tinambac": ["College of Environmental Science and Design (CESD)"]
};

// Departments ONLY for Goa campus, for certain colleges
const collegeDepartments = {
    "College of Education (CED)": [
        "Andragogy Department (CED)",
        "Pedagogy Department (CED)"
    ],
    "College of Engineering and Computational Science (CEC)": [
        "IIT Department (CEC)",
        "Engineering Department (CEC)"
    ],
    "College of Sciences (COS)": [
        "Biological Sciences Department (COS)",
        "Physical Science Department (COS)"
    ]
};

// ===== HELPERS =====
const campusSelect = document.getElementById('campusSelect');
const collegeSelect = document.getElementById('collegeSelect');
const departmentSelect = document.getElementById('departmentSelect');
const departmentHint = document.getElementById('departmentHint');

function setOptions(selectEl, options, placeholderText = 'Select an option') {
    selectEl.innerHTML = '';
    const ph = document.createElement('option');
    ph.value = '';
    ph.disabled = true;
    ph.selected = true;
    ph.textContent = placeholderText;
    selectEl.appendChild(ph);

    options.forEach(opt => {
        const o = document.createElement('option');
        o.value = opt;
        o.textContent = opt;
        selectEl.appendChild(o);
    });
}

function disableDepartment(notApplicable = true) {
    departmentSelect.innerHTML = '';
    const o = document.createElement('option');
    o.value = '';
    o.textContent = notApplicable ? 'Not applicable' : 'Select Department';
    o.selected = true;
    departmentSelect.appendChild(o);

    departmentSelect.disabled = notApplicable;
    departmentSelect.required = !notApplicable;
}

function syncPreview(field, value) {
    const map = {
        campus: document.getElementById('previewCampus'),
        college: document.getElementById('previewCollege'),
        department: document.getElementById('previewDepartment'),
        name: document.getElementById('previewName'),
        email: document.getElementById('previewEmail'),
    };
    if (map[field]) map[field].textContent = value || (field === 'department' ? 'N/A' : 'Not specified');
}

/* ===== FLASH ALERT HELPERS ===== */
function initFlashAutoHide(id, delayMs){
    const el = document.getElementById(id);
    if(!el) return;

    requestAnimationFrame(()=> el.classList.add('show'));

    const remove = () => {
        el.classList.remove('show');
        setTimeout(()=> { if(el && el.parentNode){ el.parentNode.removeChild(el); } }, 250);
    };

    const closeBtn = el.querySelector('[data-close]');
    if(closeBtn){ closeBtn.addEventListener('click', remove); }

    setTimeout(remove, delayMs || 2500);
}

// ===== EVENTS =====
campusSelect.addEventListener('change', function() {
    const campus = this.value;
    const colleges = campusColleges[campus] || [];
    setOptions(collegeSelect, colleges, 'Select College');

    // reset department
    disableDepartment(true);
    departmentHint.style.display = 'block';

    syncPreview('campus', campus);
    syncPreview('college', '');
    syncPreview('department', '');
});

collegeSelect.addEventListener('change', function() {
    const campus = campusSelect.value;
    const college = this.value;

    // Departments available only if campus is Goa and college has mapping
    if (campus === 'Goa' && collegeDepartments[college]) {
        setOptions(departmentSelect, collegeDepartments[college], 'Select Department');
        departmentSelect.disabled = false;
        departmentSelect.required = true;
        departmentHint.style.display = 'block';
    } else {
        disableDepartment(true);
        departmentHint.style.display = 'block';
    }

    syncPreview('college', college);
    syncPreview('department', '');
});

departmentSelect.addEventListener('change', function() {
    syncPreview('department', this.value);
});

// Basic info preview
function updatePreview(field, value) { syncPreview(field, value); }

// Image preview
function previewProfileImage(input) {
    const file = input.files[0];
    const previewImage = document.getElementById('previewImage');
    const label = document.getElementById('profilePictureLabel');

    if (file) {
        if (file.size > 50 * 1024 * 1024) {
            alert('File size must be less than 50MB.');
            input.value = '';
            return;
        }
        const allowed = ['image/jpeg','image/jpg','image/png','image/gif'];
        if (!allowed.includes(file.type)) {
            alert('Please upload a valid image file (JPG, PNG, or GIF).');
            input.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = e => previewImage.src = e.target.result;
        reader.readAsDataURL(file);

        let fileName = file.name;
        if (fileName.length > 30) fileName = fileName.substring(0,27) + '...';
        label.innerHTML = `
            <i class="fas fa-check-circle file-upload-icon" style="color: var(--success-green);"></i>
            <div><strong>${fileName}</strong><br><small>Image selected successfully</small></div>
        `;
        label.classList.add('has-file');
    } else {
        label.innerHTML = `
            <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
            <div><strong>Click to upload new profile picture</strong><br><small>Supported formats: JPG, PNG, GIF (Max 50MB)</small></div>
        `;
        label.classList.remove('has-file');
    }
}

// ===== INITIALIZE WITH EXISTING VALUES + SAVE SPINNER =====
document.addEventListener('DOMContentLoaded', function () {
    // Init auto-dismiss flashes
    initFlashAutoHide('flashSuccess', 2500);
    initFlashAutoHide('flashError', 3500);

    // Preselect campus, college, dept from old()/user
    const initialCampus = @json(old('campus', Auth::user()->campus));
    const initialCollege = @json(old('college', Auth::user()->college));
    const initialDepartment = @json(old('department', Auth::user()->department));

    if (initialCampus && campusColleges[initialCampus]) {
        campusSelect.value = initialCampus;
        syncPreview('campus', initialCampus);

        const colleges = campusColleges[initialCampus] || [];
        setOptions(collegeSelect, colleges, 'Select College');

        if (initialCollege && colleges.includes(initialCollege)) {
            collegeSelect.value = initialCollege;
            syncPreview('college', initialCollege);

            if (initialCampus === 'Goa' && collegeDepartments[initialCollege]) {
                setOptions(departmentSelect, collegeDepartments[initialCollege], 'Select Department');
                departmentSelect.disabled = false;
                departmentSelect.required = true;

                if (initialDepartment && collegeDepartments[initialCollege].includes(initialDepartment)) {
                    departmentSelect.value = initialDepartment;
                    syncPreview('department', initialDepartment);
                } else {
                    syncPreview('department', '');
                }
            } else {
                disableDepartment(true);
                syncPreview('department', '');
            }
        } else {
            setOptions(collegeSelect, colleges, 'Select College');
            disableDepartment(true);
            syncPreview('college', '');
            syncPreview('department', '');
        }
    } else {
        campusSelect.value = '';
        setOptions(collegeSelect, [], 'Select College');
        disableDepartment(true);
        syncPreview('campus', '');
        syncPreview('college', '');
        syncPreview('department', '');
    }

    // Validate + Save spinner
    const profileForm = document.getElementById('profileForm');
    profileForm.addEventListener('submit', function(e) {
        // Department required only when enabled
        if (!departmentSelect.disabled && departmentSelect.required && !departmentSelect.value) {
            e.preventDefault();
            departmentSelect.classList.add('is-invalid');
            alert('Please select a Department.');
            return false;
        }
        const submitBtn = document.getElementById('saveChangesBtn');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving Changes...';
            submitBtn.disabled = true;
        }
        this.setAttribute('aria-busy', 'true');
        return true;
    });

    // Close sidebar, modal, and dismiss flashes with Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSidebar();
            closeLogoutModal();
            ['flashSuccess','flashError'].forEach(id=>{
                const el=document.getElementById(id);
                if(el){ el.classList.remove('show'); setTimeout(()=>{ if(el.parentNode){ el.parentNode.removeChild(el); } },200); }
            });
        }
    });

    // Resize handler to auto-close mobile sidebar
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            if (window.innerWidth >= 992) closeSidebar();
        }, 250);
    });

    // Smooth scrolling for internal links (if any)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
</script>

<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>