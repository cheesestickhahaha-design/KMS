<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CED's Academic Resources Management</title>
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
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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

        /* ===== NAVIGATION ===== */
        .navbar {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            box-shadow: var(--shadow);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo { display: flex; align-items: center; font-weight: 700; font-size: 1.2rem; }

        .logo img { height: 50px; width: 50px; border-radius: 8px; margin-right: 12px; }

        .nav-links { display: flex; gap: 1.5rem; align-items: center; }

        .nav-links a {
            color: white; text-decoration: none; font-weight: 500;
            padding: 8px 16px; border-radius: 8px; transition: var(--transition); position: relative;
        }
        .nav-links a:hover { background: rgba(255, 255, 255, 0.2); transform: translateY(-2px); }
        .nav-links a.active { background: rgba(255, 255, 255, 0.3); }

        .navbar-toggler {
            border: none; color: white; font-size: 1.5rem; padding: 8px; border-radius: 8px; transition: var(--transition);
        }
        .navbar-toggler:hover { background: rgba(255, 255, 255, 0.2); }

        /* ===== MOBILE SIDEBAR ===== */
        .mobile-sidebar {
            height: 100vh; width: 0; position: fixed; top: 0; left: 0;
            background: linear-gradient(180deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            overflow-x: hidden; transition: var(--transition); z-index: 1050; padding-top: 60px;
        }
        .mobile-sidebar a {
            display: block; color: white; padding: 15px 20px; text-decoration: none; font-weight: 500;
            margin: 5px 15px; border-radius: 8px; transition: var(--transition);
        }
        .mobile-sidebar a:hover { background: rgba(255, 255, 255, 0.2); transform: translateX(5px); }
        .mobile-sidebar .closebtn { position: absolute; top: 15px; right: 25px; font-size: 30px; cursor: pointer; color: white; transition: var(--transition); }
        .mobile-sidebar .closebtn:hover { color: var(--warning-yellow); }

        /* ===== MAIN AUTH CONTENT ===== */
        .auth-container {
            display: flex; align-items: center; justify-content: center;
            min-height: calc(100vh - 80px); padding: 2rem 1rem;
        }
        .auth-wrapper {
            background: white; border-radius: var(--border-radius);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15); overflow: hidden;
            width: 100%; max-width: 450px; animation: slideInUp 0.6s ease-out;
        }
        @keyframes slideInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        .auth-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white; padding: 2rem; text-align: center; position: relative;
        }
        .auth-header::after {
            content: ''; position: absolute; bottom: -15px; left: 50%; transform: translateX(-50%);
            width: 0; height: 0; border-left: 15px solid transparent; border-right: 15px solid transparent; border-top: 15px solid var(--secondary-blue);
        }
        .auth-header h2 {
            font-size: 1.8rem; font-weight: 700; margin: 0;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        }
        .auth-header p { margin: 0.5rem 0 0 0; opacity: 0.9; font-size: 0.95rem; }

        .auth-body { padding: 2.5rem; background: white; }

        /* ===== TABS ===== */
        .auth-tabs { display: flex; margin-bottom: 2rem; background: var(--light-gray); border-radius: 10px; padding: 4px; position: relative; }
        .auth-tab {
            flex: 1; text-align: center; padding: 12px 20px; text-decoration: none; color: var(--dark-gray);
            font-weight: 600; border-radius: 8px; transition: var(--transition); position: relative; z-index: 1;
        }
        .auth-tab.active { color: white; background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); box-shadow: 0 2px 8px rgba(0, 31, 91, 0.3); }
        .auth-tab:hover:not(.active) { color: var(--primary-blue); background: rgba(0, 31, 91, 0.1); }

        /* ===== FORM STYLES ===== */
        .form-group { margin-bottom: 1.5rem; position: relative; }
        .form-label { display: block; font-weight: 600; color: var(--primary-blue); margin-bottom: 0.5rem; font-size: 0.95rem; }
        .form-input {
            width: 100%; padding: 12px 16px; padding-left: 45px; border: 2px solid #e1e5e9;
            border-radius: 10px; font-size: 1rem; transition: var(--transition); background: white;
        }
        .form-input:focus { outline: none; border-color: var(--accent-blue); box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1); }
        .form-input:hover { border-color: var(--accent-blue); }
        .input-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--dark-gray); font-size: 1.1rem; z-index: 2; }
        .form-group:focus-within .input-icon { color: var(--accent-blue); }

        /* ===== BUTTON STYLES ===== */
        .submit-btn {
            width: 100%; background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white; border: none; padding: 14px 20px; border-radius: 10px; font-size: 1.1rem; font-weight: 600;
            cursor: pointer; transition: var(--transition); position: relative; overflow: hidden;
        }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0, 31, 91, 0.3); }
        .submit-btn:active { transform: translateY(0); }
        .submit-btn::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent); transition: left 0.5s;
        }
        .submit-btn:hover::before { left: 100%; }

        /* ===== ERROR MESSAGES ===== */
        .error-messages {
            background: linear-gradient(135deg, var(--danger-red), #c82333); color: white; padding: 1rem; border-radius: 10px;
            margin-bottom: 1.5rem; font-weight: 500; box-shadow: 0 4px 12px rgba(220, 53, 69, 0.2);
        }
        .error-messages .error-item { display: flex; align-items: center; margin-bottom: 0.5rem; }
        .error-messages .error-item:last-child { margin-bottom: 0; }
        .error-messages i { margin-right: 0.5rem; }

        /* ===== SWITCH LINK ===== */
        .switch-link { text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e1e5e9; color: var(--dark-gray); }
        .switch-link a { color: var(--primary-blue); font-weight: 600; text-decoration: none; transition: var(--transition); }
        .switch-link a:hover { color: var(--secondary-blue); text-decoration: underline; }

        /* ===== LOGIN MODAL ===== */
        .login-modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(5px); z-index: 1060; justify-content: center; align-items: center; padding: 1rem;
        }
        .login-modal-content {
            background: white; padding: 2.5rem; border-radius: var(--border-radius);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); text-align: center; max-width: 400px; width: 100%;
            animation: modalSlideIn 0.3s ease-out;
        }
        @keyframes modalSlideIn { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .login-modal h3 { color: var(--primary-blue); margin-bottom: 1rem; font-weight: 700; }
        .login-modal p { color: var(--dark-gray); margin-bottom: 2rem; line-height: 1.5; }
        .login-modal .btn-group { display: flex; gap: 1rem; justify-content: center; }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            border: none; padding: 12px 24px; border-radius: 8px; color: white; text-decoration: none; font-weight: 500; transition: var(--transition);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 31, 91, 0.3); }
        .btn-secondary { background: var(--dark-gray); border: none; padding: 12px 24px; border-radius: 8px; color: white; font-weight: 500; cursor: pointer; transition: var(--transition); }
        .btn-secondary:hover { background: #5a6268; transform: translateY(-2px); }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            .auth-container { padding: 1rem; min-height: calc(100vh - 70px); }
            .auth-wrapper { max-width: 100%; }
            .auth-header { padding: 1.5rem; }
            .auth-header h2 { font-size: 1.5rem; }
            .auth-body { padding: 2rem 1.5rem; }
            .login-modal-content { padding: 2rem 1.5rem; margin: 1rem; }
        }
        @media (max-width: 480px) {
            .auth-container { padding: 0.5rem; }
            .auth-header { padding: 1.2rem; }
            .auth-body { padding: 1.5rem 1rem; }
            .auth-tabs { margin-bottom: 1.5rem; }
            .auth-tab { padding: 10px 15px; font-size: 0.9rem; }
        }

        /* ===== LOADING ANIMATION ===== */
        .btn-loading { position: relative; color: transparent !important; }
        .btn-loading::after {
            content: ''; position: absolute; width: 20px; height: 20px; top: 50%; left: 50%;
            margin-left: -10px; margin-top: -10px; border: 2px solid transparent; border-top-color: white; border-radius: 50%; animation: spin 1s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>

    @if(session('status') == 'signup-pending-approval')
    <style>
      /* ===== PENDING APPROVAL MODAL (theme-aligned) ===== */
      .pending-modal {
        display: none; position: fixed; inset: 0; z-index: 1060;
        background: rgba(0,0,0,0.6); backdrop-filter: blur(5px);
        justify-content: center; align-items: center; padding: 1rem;
      }
      .pending-modal-content {
        width: 100%; max-width: 520px; background: #ffffff; border-radius: 12px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3); overflow: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }
      .pending-modal-header {
        padding: 1.25rem 1.5rem;
        background-image: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
        color: #fff;
      }
      .pending-modal-title {
        margin: 0; font-size: 1.1rem; font-weight: 700;
        display: flex; align-items: center; gap: .5rem;
      }
      .pending-modal-body { padding: 1.5rem; color: #333; }
      .pending-modal-body p { margin: 0 0 .75rem; color: var(--dark-gray); }
      .pending-modal-footer {
        padding: 1rem 1.5rem; background: var(--light-gray); text-align: right;
        border-top: 1px solid rgba(0,0,0,0.06);
      }
      .pending-btn {
        background-image: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
        border: none; color: #fff; padding: .6rem 1rem; border-radius: 8px;
        font-weight: 600; cursor: pointer; transition: all .2s ease;
      }
      .pending-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,31,91,.3); }
    </style>
    @endif
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <!-- Logo -->
        <div class="logo">
            <img src="{{ asset('logo.png') }}" alt="CED Logo">
            <span style="color: white;">CED's Academic Resources Management</span>
        </div>

        <!-- Mobile Menu Button -->
        <button class="navbar-toggler d-lg-none" type="button" onclick="openSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Desktop Navigation -->
        <div class="nav-links d-none d-lg-flex">
            <a href="{{ route('dashboard') }}">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </a>
            <a href="#" onclick="showLoginModal(event)">
                <i class="fas fa-microscope me-2"></i>Research
            </a>
            <a href="#" onclick="showLoginModal(event)">
                <i class="fas fa-book me-2"></i>Syllabus
            </a>
            <a href="#" onclick="showLoginModal(event)">
                <i class="fas fa-clipboard-list me-2"></i>Exam Bank
            </a>
            <a href="{{ route('login') }}" class="active">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </a>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar -->
<div id="mobileSidebar" class="mobile-sidebar">
    <a href="javascript:void(0)" class="closebtn" onclick="closeSidebar()">
        <i class="fas fa-times"></i>
    </a>
    <a href="{{ route('dashboard') }}" onclick="closeSidebar()">
        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
    </a>
    <a href="#" onclick="showLoginModal(event); closeSidebar();">
        <i class="fas fa-microscope me-2"></i>Research
    </a>
    <a href="#" onclick="showLoginModal(event); closeSidebar();">
        <i class="fas fa-book me-2"></i>Syllabus
    </a>
    <a href="#" onclick="showLoginModal(event); closeSidebar();">
        <i class="fas fa-clipboard-list me-2"></i>Exam Bank
    </a>
    <a href="{{ route('login') }}" onclick="closeSidebar()">
        <i class="fas fa-sign-in-alt me-2"></i>Login
    </a>
</div>

<!-- Main Auth Container -->
<div class="auth-container">
    <div class="auth-wrapper">
        <!-- Auth Header -->
        <div class="auth-header">
            <h2>
                <i class="fas fa-graduation-cap"></i>
                Welcome Back
            </h2>
            <p>Sign in to access CED's Academic Resources</p>
        </div>

        <!-- Auth Body -->
        <div class="auth-body">
            <!-- Auth Tabs -->
            <div class="auth-tabs">
                <a href="{{ route('login') }}" class="auth-tab active">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
                <a href="{{ route('signup') }}" class="auth-tab">
                    <i class="fas fa-user-plus me-2"></i>Sign Up
                </a>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="error-messages">
                    @foreach ($errors->all() as $error)
                        <div class="error-item">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $error }}
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf
                
                <!-- Email Field -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Email Address
                    </label>
                    <div style="position: relative;">
                        <i class="fas fa-envelope input-icon"></i>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input" 
                            placeholder="Enter your email address"
                            value="{{ old('email') }}"
                            required 
                            autocomplete="email"
                        >
                    </div>
                </div>

                <!-- Role Field -->
                <div class="form-group">
                    <label for="role" class="form-label">
                        <i class="fas fa-user-tag me-2"></i>Role
                    </label>
                    <div style="position: relative;">
                        <i class="fas fa-user-tag input-icon"></i>
                        <select 
                            id="role" 
                            name="role" 
                            class="form-input" 
                            required
                            style="appearance: none; cursor: pointer;"
                        >
                            <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select your role</option>
                            <option value="Dean" {{ old('role') == 'Dean' ? 'selected' : '' }}>Dean</option>
                            <option value="Faculty" {{ old('role') == 'Faculty' ? 'selected' : '' }}>Faculty</option>
                            <option value="Evaluator" {{ old('role') == 'Evaluator' ? 'selected' : '' }}>Evaluator</option>
                        </select>
                    </div>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-2"></i>Password
                    </label>
                    <div style="position: relative;">
                        <i class="fas fa-lock input-icon"></i>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input" 
                            placeholder="Enter your password"
                            required 
                            autocomplete="current-password"
                        >
                        <button 
                            type="button" 
                            id="togglePassword" 
                            style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--dark-gray); cursor: pointer;"
                        >
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn" id="submitBtn">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Sign In to Dashboard
                </button>
            </form>

            <!-- Switch Link -->
            <div class="switch-link">
                <p>Don't have an account? <a href="{{ route('signup') }}">Sign up</a></p>
            </div>
        </div>
    </div>
</div>

<!-- Login Required Modal -->
<div id="loginModal" class="login-modal">
    <div class="login-modal-content">
        <i class="fas fa-lock" style="font-size: 3rem; color: var(--primary-blue); margin-bottom: 1rem;"></i>
        <h3>Authentication Required</h3>
        <p>You need to log in or register an account to access this feature.</p>
        <div class="btn-group">
            <a href="{{ route('login') }}" class="btn-primary">
                <i class="fas fa-sign-in-alt me-2"></i>Continue to Login
            </a>
            <button onclick="closeLoginModal()" class="btn-secondary">
                <i class="fas fa-times me-2"></i>Cancel
            </button>
        </div>
    </div>
</div>

@if(session('status') == 'signup-pending-approval'))
<div id="pendingApprovalModal" class="pending-modal" role="dialog" aria-modal="true" aria-labelledby="pendingTitle">
  <div class="pending-modal-content">
    <div class="pending-modal-header">
      <h3 id="pendingTitle" class="pending-modal-title">
        <i class="fas fa-hourglass-half"></i>
        Registration submitted
      </h3>
    </div>
    <div class="pending-modal-body">
      @php $pendingName = session('pending_name'); @endphp
      @if($pendingName)
        <p>Hi {{ $pendingName }}, your account is pending approval.</p>
      @else
        <p>Your account is pending approval.</p>
      @endif
      <p>We’ll email you once it’s reviewed. You can log in after approval.</p>
    </div>
    <div class="pending-modal-footer">
      <button type="button" class="pending-btn" onclick="closePendingApprovalModal()">Got it</button>
    </div>
  </div>
</div>
@endif

<script>
// ===== UTILITY FUNCTIONS =====
function showLoginModal(event) {
    event.preventDefault();
    document.getElementById('loginModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLoginModal() {
    document.getElementById('loginModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}
function openSidebar() {
    document.getElementById("mobileSidebar").style.width = "280px";
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById("mobileSidebar").style.width = "0";
    document.body.style.overflow = 'auto';
}

// ===== PASSWORD TOGGLE =====
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            const icon = this.querySelector('i');
            icon.className = (type === 'password') ? 'fas fa-eye' : 'fas fa-eye-slash';
        });
    }

    // Submit loading state
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');
    if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', function() {
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
            setTimeout(() => {
                submitBtn.classList.remove('btn-loading');
                submitBtn.disabled = false;
            }, 5000);
        });
    }

    // Focus effects
    const formInputs = document.querySelectorAll('.form-input');
    formInputs.forEach(input => {
        input.addEventListener('focus', function() { this.parentElement.style.transform = 'scale(1.02)'; });
        input.addEventListener('blur', function() { this.parentElement.style.transform = 'scale(1)'; });
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeLoginModal();
            closeSidebar();
            closePendingApprovalModal();
        }
    });

    // Close modals on outside click
    document.addEventListener('click', function(event) {
        const loginModal = document.getElementById('loginModal');
        if (event.target === loginModal) closeLoginModal();

        const pendingModal = document.getElementById('pendingApprovalModal');
        if (event.target === pendingModal) closePendingApprovalModal();
    });

    // Handle resize
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            if (window.innerWidth >= 992) closeSidebar();
        }, 250);
    });

    // Auto-show pending approval modal if flashed
    @if(session('status') == 'signup-pending-approval')
    const m = document.getElementById('pendingApprovalModal');
    if (m) {
        m.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    @endif
});

function closePendingApprovalModal() {
    const m = document.getElementById('pendingApprovalModal');
    if (!m) return;
    m.style.display = 'none';
    document.body.style.overflow = 'auto';
}
</script>

<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>