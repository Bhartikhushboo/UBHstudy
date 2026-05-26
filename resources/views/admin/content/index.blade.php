@extends('admin.layouts.app')

@section('title', 'All Content - Clariva Admin Panel')
@section('page_title', 'All Study Material')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 class="card-title" style="margin:0;">Study Materials</h2>
        <a href="{{ route('admin.content.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add New
        </a>
    </div>

    <!-- Filters Bar -->
    <form id="filterForm" method="GET" action="{{ route('admin.content.index') }}">
        <div class="filters-bar">
            <select name="class_id" class="form-control" onchange="this.form.submit()">
                <option value="">All Classes</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
            <select name="subject_id" class="form-control" onchange="this.form.submit()">
                <option value="">All Subjects</option>
                @php
                    $subjFilter = request('class_id') 
                        ? \App\Models\Subject::whereHas('classes', fn($q) => $q->where('class_id', request('class_id')))->get()
                        : \App\Models\Subject::all();
                @endphp
                @foreach($subjFilter as $sub)
                    <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                @endforeach
            </select>
            <select name="file_type_id" class="form-control" onchange="this.form.submit()">
                <option value="">All Types</option>
                @foreach($fileTypes as $ft)
                    <option value="{{ $ft->id }}" {{ request('file_type_id') == $ft->id ? 'selected' : '' }}>{{ $ft->name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
            
            <div class="search-bar">
                <i class="fa-solid fa-search"></i>
                <input type="text" id="contentSearch" placeholder="Search by topic name..." onkeyup="filterTable()">
            </div>
            
            <a href="{{ route('admin.content.index') }}" class="btn btn-secondary" style="padding: 8px 12px; height: 38px;">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        </div>
    </form>

    <!-- Table -->
    <div class="table-container">
        <table class="table" id="materialsTable">
            <thead>
                <tr>
                    <th><input type="checkbox"></th>
                    <th>#</th>
                    <th>Topic</th>
                    <th>Class</th>
                    <th>Subject</th>
                    <th>Chapter</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materials as $index => $item)
                    <tr class="material-row" data-topic="{{ strtolower($item->topic?->name) }}">
                        <td><input type="checkbox"></td>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ optional($item->topic)->name }}</strong></td>
                        <td>{{ optional($item->topic?->chapter?->syllabusClass)->name }}</td>
                        <td>{{ optional($item->topic?->chapter?->subject)->name }}</td>
                        <td>{{ optional($item->topic?->chapter)->name }}</td>
                        <td>{{ optional($item->fileType)->name }}</td>
                        <td><span class="status-badge status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                        <td>
                            <a href="{{ route('admin.content.edit', $item->id) }}" class="btn-icon"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.content.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this content?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon text-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No materials found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        function filterTable() {
            const query = document.getElementById('contentSearch').value.toLowerCase();
            const rows = document.querySelectorAll('.material-row');
            rows.forEach(row => {
                const topic = row.dataset.topic;
                row.style.display = topic.includes(query) ? '' : 'none';
            });
        }
    </script>
    
    <!-- Pagination (Static for now) -->
    <div class="pagination mt-4 text-center">
        <button class="btn btn-secondary btn-sm" disabled><i class="fa-solid fa-chevron-left"></i> Prev</button>
        <span class="text-muted mx-2" style="margin: 0 16px;">Page 1 of 1</span>
        <button class="btn btn-secondary btn-sm" disabled>Next <i class="fa-solid fa-chevron-right"></i></button>
    </div>
</div>
@endsection
