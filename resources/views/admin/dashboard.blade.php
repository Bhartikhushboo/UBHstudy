@extends('admin.layouts.app')

@section('title', 'Dashboard - Clariva Admin Panel')
@section('page_title', 'Dashboard')

@section('content')
<!-- Stats Row -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Files</div>
        <div class="stat-value">{{ $totalFiles }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Published</div>
        <div class="stat-value" style="color: var(--success);">{{ $published }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Drafts</div>
        <div class="stat-value" style="color: var(--warning);">{{ $drafts }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Topics Covered</div>
        <div class="stat-value">{{ $topicsCovered }}</div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <a href="{{ route('admin.content.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Content</a>
    <a href="{{ route('admin.content.index') }}" class="btn btn-secondary"><i class="fa-regular fa-folder-open"></i> Browse All Files</a>
    <a href="/" target="_blank" class="btn btn-secondary"><i class="fa-regular fa-eye"></i> View as Student</a>
</div>

<div class="dashboard-grid">
    <!-- Recent Activity -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Recent Activity</h2>
            <a href="{{ route('admin.content.index') }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">View All</a>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Class/Sub</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent as $item)
                        <tr>
                            <td><strong>{{ optional($item->topic)->name }}</strong><br><span class="text-muted" style="font-size: 12px;">{{ optional($item->topic->chapter)->name }}</span></td>
                            <td>{{ optional($item->topic->chapter)->name ?? '' }}<br><span class="text-muted" style="font-size: 12px;">{{ optional($item->fileType)->label ?? $item->file_type ?? '' }}</span></td>
                            <td>{{ optional($item->fileType)->label ?? ucfirst($item->file_type ?? '') }}</td>
                            <td><span class="status-badge status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                            <td><span class="text-muted">{{ optional($item->created_at)->diffForHumans() ?? '—' }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No recent activity found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Content Coverage -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Content Coverage</h2>
        </div>
        <div class="coverage-grid" style="grid-template-columns: 1fr;">
            <!-- Mock data for now, could be dynamic later -->
            <div class="coverage-cell">
                <div class="coverage-header">
                    <span>Class 9 Physics</span>
                    <span class="text-muted">45/50 Topics</span>
                </div>
                <div class="coverage-progress-bg">
                    <div class="coverage-progress-fill" style="width: 90%;"></div>
                </div>
            </div>
            <div class="coverage-cell">
                <div class="coverage-header">
                    <span>Class 10 Physics</span>
                    <span class="text-muted">30/60 Topics</span>
                </div>
                <div class="coverage-progress-bg">
                    <div class="coverage-progress-fill" style="width: 50%; background-color: var(--warning);"></div>
                </div>
            </div>
            <div class="coverage-cell">
                <div class="coverage-header">
                    <span>Class 9 Chemistry</span>
                    <span class="text-muted">20/45 Topics</span>
                </div>
                <div class="coverage-progress-bg">
                    <div class="coverage-progress-fill" style="width: 44%; background-color: var(--danger);"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
