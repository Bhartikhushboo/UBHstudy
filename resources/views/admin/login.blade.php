<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Clariva Admin Panel</title>
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('clariva-admin/css/style.css') }}">
</head>
<body class="login-page">
    <div class="login-wrapper">
        <div class="login-card card">
            <div class="login-header">
                <div class="sidebar-logo" style="padding: 0; justify-content: center; align-items: center; flex-direction: column; font-size: 24px; margin-bottom: 8px;">
                    <div>⬡ CLARIVA</div>
                    <div style="font-size: 16px; margin-top: 4px; color: var(--text-primary);">Admin Panel</div>
                </div>
                <p style="color: var(--text-muted); font-size: 14px; text-align: center;">Sign in to access the admin panel</p>
            </div>
            
            @if ($errors->any())
                <div style="background-color: var(--danger); color: white; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="login-form">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="admin@clariva.edu" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Sign In</button>
            </form>
            <div class="login-footer" style="text-align: center; margin-top: 20px;">
                <a href="#" style="color: var(--text-muted); text-decoration: none; font-size: 14px; display: block; margin-bottom: 15px;">Forgot password?</a>
                <div style="color: var(--text-muted); font-size: 13px;">Clariva CMS v1.0 &copy; 2026</div>
            </div>
        </div>
    </div>
</body>
</html>
