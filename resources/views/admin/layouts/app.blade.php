<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Clariva Admin Panel')</title>
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('clariva-admin/css/style.css') }}">
    @stack('styles')
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    ⬡ CLARIVA <span class="badge">Admin</span>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-label">Main Menu</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.content.index') }}" class="nav-item {{ request()->routeIs('admin.content.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-folder-open"></i>
                    <span>All Content</span>
                </a>
                <a href="{{ route('admin.content.create') }}" class="nav-item {{ request()->routeIs('admin.content.create') ? 'active' : '' }}">
                    <i class="fa-solid fa-pen-nib"></i>
                    <span>Add Content</span>
                </a>
                <a href="{{ route('admin.structure') }}" class="nav-item {{ request()->routeIs('admin.structure') ? 'active' : '' }}">
                    <i class="fa-solid fa-sitemap"></i>
                    <span>Structure</span>
                </a>
                
                <div class="nav-label" style="margin-top: 24px;">System</div>
                <a href="/" target="_blank" class="nav-item">
                    <i class="fa-solid fa-eye"></i>
                    <span>Preview Site</span>
                </a>
                <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <div class="admin-avatar">{{ substr(auth()->user()->name ?? 'A', 0, 1) }}</div>
                <div class="admin-info">
                    <div class="admin-name">{{ auth()->user()->name ?? 'Admin User' }}</div>
                    <div class="admin-role">Super Admin</div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color: var(--text-muted); cursor:pointer;" title="Sign Out">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="topbar">
                <h1 class="page-title">@yield('page_title')</h1>
                <div>
                    <button class="btn btn-secondary">
                        <i class="fa-regular fa-bell"></i>
                    </button>
                </div>
            </header>

            <div class="content-area">
                @if(session('success'))
                    <div style="background-color: var(--success); color: white; padding: 12px 16px; border-radius: 4px; margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div style="background-color: var(--danger); color: white; padding: 12px 16px; border-radius: 4px; margin-bottom: 20px;">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
    
    {{-- NOTE: clariva-admin/js/app.js was removed — it is a static prototype file
         that caused random redirects to index.html and content-browser.html.
         Page-specific JS is handled per-view in @push('scripts') stacks. --}}
    @stack('scripts')
</body>
</html>
