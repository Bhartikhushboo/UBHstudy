@extends('admin.layouts.app')

@section('title', 'Settings - Clariva Admin Panel')
@section('page_title', 'Settings')

@section('content')
<div class="dashboard-grid">
    <!-- Left Column -->
    <div style="display: flex; flex-direction: column; gap: 24px;">
        <!-- Site Settings -->
        <div class="card">
            <h2 class="card-title">General Settings</h2>
            <div class="form-group">
                <label class="form-label">Site Name</label>
                <input type="text" class="form-control" value="Clariva Education">
            </div>
            <div class="form-group">
                <label class="form-label">Tagline</label>
                <input type="text" class="form-control" value="Premium Study Material for Class 9 & 10">
            </div>
        </div>
        
        <!-- PDF Export Settings -->
        <div class="card">
            <h2 class="card-title">PDF Export Settings</h2>
            <div class="form-group">
                <label class="form-label">PDF Header Text</label>
                <input type="text" class="form-control" value="Clariva Study Material">
                <p class="text-muted" style="font-size: 12px; margin-top: 4px;">Appears at the top of every exported PDF page.</p>
            </div>
            <div class="form-group">
                <label class="form-label">PDF Footer Text</label>
                <input type="text" class="form-control" value="© 2026 Clariva Education. All rights reserved.">
            </div>
            <div class="form-group">
                <label class="form-label">Watermark</label>
                <input type="text" class="form-control" value="CLARIVA">
            </div>
        </div>
        
        <!-- Branding Settings -->
        <div class="card">
            <h2 class="card-title">Branding</h2>
            <div class="form-group">
                <label class="form-label">Accent Color</label>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <input type="color" value="#2D6A4F" style="width: 50px; height: 36px; padding: 2px; border: 1px solid var(--border-color); border-radius: var(--radius-sm);">
                    <span class="text-muted" style="font-size: 14px;">#2D6A4F</span>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Logo</label>
                <div style="display: flex; gap: 16px; align-items: center;">
                    <div style="width: 60px; height: 60px; background: var(--sidebar-bg); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                        ⬡
                    </div>
                    <button class="btn btn-secondary">Upload New Logo</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div style="display: flex; flex-direction: column; gap: 24px;">
        <!-- Profile Settings -->
        <div class="card">
            <h2 class="card-title">Admin Profile</h2>
            <div style="display: flex; gap: 16px; align-items: center; margin-bottom: 24px;">
                <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--sidebar-active); color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700;">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <button class="btn btn-secondary btn-sm">Change Avatar</button>
            </div>
            <div class="form-group">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" value="{{ auth()->user()->name ?? 'Admin User' }}">
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" value="{{ auth()->user()->email ?? 'admin@clariva.edu' }}">
            </div>
            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 24px 0;">
            <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" class="form-control" placeholder="Leave blank to keep current">
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" class="form-control" placeholder="">
            </div>
        </div>
        
        <div class="text-center mt-4">
            <p class="text-muted">Clariva CMS version 1.0<br>Powered by Laravel Blade.</p>
        </div>
    </div>
</div>
@endsection
