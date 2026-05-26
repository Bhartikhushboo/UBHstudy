@extends('admin.layouts.app')

@section('title', 'Structure - Clariva Admin Panel')
@section('page_title', 'Manage Structure')

@push('styles')
<style>
    /* ── Filter bar ── */
    .filter-bar { display: none; }
    .column-filters {
        padding: 12px 16px;
        border-bottom: 1px solid var(--border-color);
        background: var(--admin-bg);
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .column-filters .form-control {
        font-size: 13px;
        height: 36px;
        padding: 4px 8px;
        flex: 1;
    }
    .column-filters .btn-reset {
        height: 36px;
        width: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        color: var(--text-muted);
        transition: all 0.2s;
    }
    .column-filters .btn-reset:hover {
        background: var(--border-color);
        color: var(--primary);
    }
    .filter-bar .form-group { margin-bottom: 0; flex: 1; min-width: 160px; }
    .filter-bar .filter-actions { display: flex; gap: 8px; padding-top: 22px; }

    /* ── Three-column grid ── */
    .structure-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .structure-column {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        display: flex;
        flex-direction: column;
        height: calc(110vh - 250px);
        box-shadow: var(--shadow-sm);
    }

    .column-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--admin-bg);
        border-radius: var(--radius-lg) var(--radius-lg) 0 0;
    }

    .column-title {
        font-family: var(--font-heading);
        font-weight: 600;
        font-size: 16px;
    }

    .column-body {
        padding: 20px;
        flex: 1;
        overflow-y: auto;
    }

    .tree-group { margin-bottom: 24px; }

    .tree-group-title {
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 12px;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
    }

    .tree-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 12px;
        border: 1px solid transparent;
        border-radius: var(--radius-sm);
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 4px;
    }
    .tree-item:hover {
        background: var(--admin-bg);
        border-color: var(--border-color);
    }
    .tree-item.active {
        background: rgba(45, 106, 79, 0.1);
        border-color: var(--sidebar-active);
        color: var(--sidebar-active);
        font-weight: 600;
    }

    .tree-item-actions {
        opacity: 0;
        transition: opacity 0.2s;
        display: flex;
        gap: 4px;
    }
    .tree-item:hover .tree-item-actions { opacity: 1; }

    .btn-icon {
        background: none;
        border: none;
        cursor: pointer;
        padding: 4px 6px;
        border-radius: var(--radius-sm);
        transition: background 0.15s;
    }
    .btn-icon:hover { background: var(--border-color); }

    .fixed-type {
        padding: 16px;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        margin-bottom: 12px;
        background: var(--admin-bg);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .fixed-type i { color: var(--text-muted); font-size: 18px; }

    /* ── Search Bar in Topics ── */
    .search-wrapper {
        margin-bottom: 16px;
        position: relative;
    }
    .search-wrapper i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 13px;
    }
    .search-input {
        width: 100%;
        padding: 10px 12px 10px 36px;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        background: var(--admin-bg);
        font-size: 13px;
        outline: none;
        transition: border 0.2s;
    }
    .search-input:focus { border-color: var(--sidebar-active); }

    /* ── Modal ── */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(26, 26, 46, 0.55);
        z-index: 1200;
        align-items: center;
        justify-content: center;
    }
    .modal-overlay.active { display: flex; }
    .modal-box {
        background: var(--card-bg);
        border-radius: var(--radius-lg);
        box-shadow: 0 20px 60px rgba(26,26,46,0.2);
        padding: 32px;
        width: 100%;
        max-width: 460px;
        animation: slideUp 0.2s ease;
    }
    @keyframes slideUp {
        from { transform: translateY(16px); opacity: 0; }
        to   { transform: translateY(0);   opacity: 1; }
    }
    .modal-title   { font-family: var(--font-heading); font-weight: 700; font-size: 20px; margin-bottom: 6px; }
    .modal-subtitle { color: var(--text-muted); font-size: 13px; margin-bottom: 24px; }
    .modal-footer  { display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px; }

    /* Flash */
    .flash-success {
        background: rgba(45,106,79,0.1); border: 1px solid var(--sidebar-active);
        color: var(--sidebar-active); border-radius: var(--radius-sm);
        padding: 10px 16px; margin-bottom: 16px; font-size: 14px;
    }

    /* ── Maximize logic ── */
    .structure-column.maximized {
        position: fixed;
        top: 20px;
        left: 20px;
        right: 20px;
        bottom: 20px;
        z-index: 1100;
        height: auto;
        width: auto;
        box-shadow: 0 0 100px rgba(0,0,0,0.3);
        animation: popOut 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    @keyframes popOut {
        from { transform: scale(0.95); opacity: 0.5; }
        to { transform: scale(1); opacity: 1; }
    }
    .structure-column.maximized .column-body {
        max-height: calc(100vh - 120px);
    }
    body.has-maximized {
        overflow: hidden;
    }
</style>
@endpush

@section('content')

@if(session('success'))
    <div class="flash-success"><i class="fa-solid fa-check-circle"></i> {{ session('success') }}</div>
@endif

{{-- ── Filter Bar ── --}}
{{-- ── Hidden Filter Form (Controlled by JS/Internal Filters) ── --}}
<form id="filterForm" method="GET" action="{{ route('admin.structure') }}" style="display: none;">
    <input type="hidden" name="filter_class" id="main_filter_class" value="{{ $filterClass }}">
    <input type="hidden" name="filter_subject" id="main_filter_subject" value="{{ $filterSubject }}">
    <input type="hidden" name="selected_chapter" id="hidden_selected_chapter" value="{{ $selectedChapterId }}">
</form>

{{-- ── Three-Column Grid ── --}}
<div class="structure-grid">

    {{-- Column 1: Chapters --}}
    <div class="structure-column" id="col-chapters">
        <div class="column-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="column-title">Chapters</span>
                <button type="button" class="btn-icon maximize-btn" onclick="toggleMaximize('col-chapters')" title="Toggle Maximize">
                    <i class="fa-solid fa-expand" style="font-size: 12px; color: var(--text-muted);"></i>
                </button>
            </div>
            <button class="btn btn-primary" type="button" style="padding: 6px 12px; font-size: 12px;" onclick="openAddModal()">
                <i class="fa-solid fa-plus"></i> Add Chapter
            </button>
        </div>

        {{-- Column Filters --}}
        <div class="column-filters">
            <select class="form-control" onchange="applyInternalFilter('class', this.value)">
                <option value="">Classes</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ $filterClass == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
            <select class="form-control" onchange="applyInternalFilter('subject', this.value)">
                <option value="">Subjects</option>
                @foreach($subjects as $sub)
                    <option value="{{ $sub->id }}" {{ $filterSubject == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                @endforeach
            </select>
            <a href="{{ route('admin.structure') }}" class="btn-reset" title="Reset Filters">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        </div>

        <div class="column-body">
            @php
                $grouped = $chapters->groupBy(fn($ch) => $ch->class_id . '-' . $ch->subject_id);
            @endphp

            @forelse($grouped as $key => $group)
                @php $first = $group->first(); @endphp
                <div class="tree-group">
                    <div class="tree-group-title">
                        {{ $classes->firstWhere('id', $first->class_id)?->name ?? '' }}
                        &mdash;
                        {{ optional($first->subject)->name }}
                    </div>
                    @foreach($group as $chapter)
                        <div class="tree-item {{ $selectedChapterId == $chapter->id ? 'active' : '' }}" 
                             onclick="selectChapter({{ $chapter->id }})">
                            <span style="flex:1">
                                <i class="fa-solid fa-chevron-right" style="font-size:10px; margin-right:8px;"></i>
                                {{ $chapter->chapter_no }}. {{ $chapter->name }}
                            </span>
                            <div class="tree-item-actions" onclick="event.stopPropagation()">
                                {{-- Edit --}}
                                <button type="button" class="btn-icon" title="Edit chapter"
                                    onclick="openEditModal({{ $chapter->id }}, '{{ addslashes($chapter->name) }}', {{ $chapter->chapter_no }})">
                                    <i class="fa-solid fa-pen" style="font-size:12px; color:var(--primary);"></i>
                                </button>
                                {{-- Delete --}}
                                <form action="{{ route('admin.chapters.destroy', $chapter->id) }}" method="POST"
                                      onsubmit="return confirm('Delete this chapter? All its topics will also be removed.')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="filter_class"   value="{{ $filterClass }}">
                                    <input type="hidden" name="filter_subject" value="{{ $filterSubject }}">
                                    <button type="submit" class="btn-icon" title="Delete chapter">
                                        <i class="fa-solid fa-trash" style="font-size:12px; color:var(--danger);"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @empty
                <p class="text-muted" style="font-size: 13px;">
                    {{ ($filterClass || $filterSubject) ? 'No chapters match the current filter.' : 'No classes found.' }}
                </p>
            @endforelse
        </div>
    </div>

    {{-- Column 2: Topics --}}
    <div class="structure-column" id="col-topics">
        <div class="column-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="column-title">Topics</span>
                <button type="button" class="btn-icon maximize-btn" onclick="toggleMaximize('col-topics')" title="Toggle Maximize">
                    <i class="fa-solid fa-expand" style="font-size: 12px; color: var(--text-muted);"></i>
                </button>
            </div>
            <button class="btn btn-secondary" type="button" style="padding: 6px 12px; font-size: 12px;" 
                {{ !$selectedChapter ? 'disabled' : '' }} onclick="openAddTopicModal()">
                <i class="fa-solid fa-plus"></i> Add Topic
            </button>
        </div>
        <div class="column-body">
            @if($selectedChapter)
                <div class="search-wrapper">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="topicSearch" class="search-input" placeholder="Search topics..." onkeyup="filterTopics()">
                </div>

                <div id="topicsList">
                    @forelse($topics as $topic)
                        <div class="tree-item topic-item" data-name="{{ strtolower($topic->name) }}">
                            <span style="flex:1">
                                <i class="fa-solid fa-circle" style="font-size:6px; margin-right:12px; color:var(--text-muted);"></i>
                                {{ $topic->order_index }}. {{ $topic->name }}
                            </span>
                            <div class="tree-item-actions">
                                {{-- Edit --}}
                                <button type="button" class="btn-icon" title="Edit topic"
                                    onclick="openEditTopicModal({{ $topic->id }}, '{{ addslashes($topic->name) }}', {{ $topic->order_index }})">
                                    <i class="fa-solid fa-pen" style="font-size:12px; color:var(--primary);"></i>
                                </button>
                                {{-- Delete --}}
                                <form action="{{ route('admin.topics.destroy', $topic->id) }}" method="POST"
                                      onsubmit="return confirm('Delete this topic?')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="filter_class" value="{{ $filterClass }}">
                                    <input type="hidden" name="filter_subject" value="{{ $filterSubject }}">
                                    <button type="submit" class="btn-icon" title="Delete topic">
                                        <i class="fa-solid fa-trash" style="font-size:12px; color:var(--danger);"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted" style="font-size: 13px;">No topics found for this chapter.</p>
                    @endforelse
                </div>
            @else
                <p class="text-muted" style="font-size: 13px;">Select a chapter on the left to see its topics.</p>
            @endif
        </div>
    </div>

    {{-- Column 3: File Types --}}
    <div class="structure-column" id="col-filetypes">
        <div class="column-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="column-title">File Types (Fixed)</span>
                <button type="button" class="btn-icon maximize-btn" onclick="toggleMaximize('col-filetypes')" title="Toggle Maximize">
                    <i class="fa-solid fa-expand" style="font-size: 12px; color: var(--text-muted);"></i>
                </button>
            </div>
        </div>
        <div class="column-body">
            <p class="text-muted" style="margin-bottom: 24px; font-size: 13px;">Every topic can contain exactly these three file types. This structure is locked to ensure consistency across the platform.</p>

            <div class="fixed-type">
                <i class="fa-regular fa-file-pdf"></i>
                <div>
                    <div style="font-weight: 600;">Unsolved Practice Paper</div>
                    <div class="text-muted" style="font-size: 12px; margin-top: 4px;">Questions only for student practice</div>
                </div>
            </div>

            <div class="fixed-type">
                <i class="fa-solid fa-file-pdf"></i>
                <div>
                    <div style="font-weight: 600;">Solved Practice Paper</div>
                    <div class="text-muted" style="font-size: 12px; margin-top: 4px;">Contains step-by-step solutions</div>
                </div>
            </div>

            <div class="fixed-type">
                <i class="fa-solid fa-clipboard-list"></i>
                <div>
                    <div style="font-weight: 600;">Worksheet</div>
                    <div class="text-muted" style="font-size: 12px; margin-top: 4px;">Quick revision exercises</div>
                </div>
            </div>
        </div>
    </div>

</div>{{-- /structure-grid --}}

{{-- ══ ADD CHAPTER MODAL ══ --}}
<div class="modal-overlay" id="addModal">
    <div class="modal-box">
        <div class="modal-title">
            <i class="fa-solid fa-book-open" style="color:var(--sidebar-active); margin-right:8px;"></i>Add New Chapter
        </div>
        <div class="modal-subtitle">Choose the class and subject, then give the chapter a name and number.</div>
        <form action="{{ route('admin.chapters.store') }}" method="POST">
            @csrf
            <input type="hidden" name="filter_class"   value="{{ $filterClass }}">
            <input type="hidden" name="filter_subject" value="{{ $filterSubject }}">
            <div class="form-group">
                <label class="form-label">Class</label>
                <select name="class_id" id="add_class_id" class="form-control" required onchange="filterAddSubjects()">
                    <option value="">— Select Class —</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" {{ $filterClass == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Subject</label>
                <select name="subject_id" id="add_subject_id" class="form-control" required>
                    <option value="">— Select Subject —</option>
                    @foreach($classes as $cls)
                        @foreach($cls->subjects as $sub)
                            <option value="{{ $sub->id }}" data-class="{{ $cls->id }}"
                                {{ $filterSubject == $sub->id ? 'selected' : '' }}>
                                {{ $cls->name }} — {{ $sub->name }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div style="display:flex; gap:12px;">
                <div class="form-group" style="flex:3;">
                    <label class="form-label">Chapter Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Force and Laws of Motion" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Ch. No.</label>
                    <input type="number" name="chapter_no" class="form-control" placeholder="1" min="1" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Chapter</button>
            </div>
        </form>
    </div>
</div>

{{-- ══ EDIT CHAPTER MODAL ══ --}}
<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <div class="modal-title">
            <i class="fa-solid fa-pen" style="color:var(--primary); margin-right:8px;"></i>Edit Chapter
        </div>
        <div class="modal-subtitle">Update the name or number. Slug will be auto-regenerated.</div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="filter_class"   value="{{ $filterClass }}">
            <input type="hidden" name="filter_subject" value="{{ $filterSubject }}">
            <div style="display:flex; gap:12px;">
                <div class="form-group" style="flex:3;">
                    <label class="form-label">Chapter Name</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Ch. No.</label>
                    <input type="number" name="chapter_no" id="edit_chapter_no" class="form-control" min="1" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>

{{-- ══ ADD TOPIC MODAL ══ --}}
<div class="modal-overlay" id="addTopicModal">
    <div class="modal-box">
        <div class="modal-title">
            <i class="fa-solid fa-circle-plus" style="color:var(--sidebar-active); margin-right:8px;"></i>Add New Topic
        </div>
        <div class="modal-subtitle">Adding topic to chapter: <strong>{{ optional($selectedChapter)->name }}</strong></div>
        <form action="{{ route('admin.topics.store') }}" method="POST">
            @csrf
            <input type="hidden" name="chapter_id" value="{{ optional($selectedChapter)->id }}">
            <input type="hidden" name="filter_class" value="{{ $filterClass }}">
            <input type="hidden" name="filter_subject" value="{{ $filterSubject }}">
            
            <div style="display:flex; gap:12px;">
                <div class="form-group" style="flex:3;">
                    <label class="form-label">Topic Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Newton's First Law" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Order</label>
                    <input type="number" name="order_index" class="form-control" value="{{ ($topics->max('order_index') ?? 0) + 1 }}" min="1" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addTopicModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Topic</button>
            </div>
        </form>
    </div>
</div>

{{-- ══ EDIT TOPIC MODAL ══ --}}
<div class="modal-overlay" id="editTopicModal">
    <div class="modal-box">
        <div class="modal-title">
            <i class="fa-solid fa-pen" style="color:var(--primary); margin-right:8px;"></i>Edit Topic
        </div>
        <div class="modal-subtitle">Update the name or display order. slug will be auto-regenerated.</div>
        <form id="editTopicForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="filter_class" value="{{ $filterClass }}">
            <input type="hidden" name="filter_subject" value="{{ $filterSubject }}">
            
            <div style="display:flex; gap:12px;">
                <div class="form-group" style="flex:3;">
                    <label class="form-label">Topic Name</label>
                    <input type="text" name="name" id="edit_topic_name" class="form-control" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Order</label>
                    <input type="number" name="order_index" id="edit_topic_order" class="form-control" min="1" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editTopicModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openAddModal()  { document.getElementById('addModal').classList.add('active'); }
    function openAddTopicModal() { document.getElementById('addTopicModal').classList.add('active'); }
    function closeModal(id)  { document.getElementById(id).classList.remove('active'); }

    function openEditModal(id, name, chapterNo) {
        document.getElementById('editForm').action = '/admin/chapters/' + id;
        document.getElementById('edit_name').value        = name;
        document.getElementById('edit_chapter_no').value  = chapterNo;
        document.getElementById('editModal').classList.add('active');
        document.getElementById('edit_name').focus();
    }

    function openEditTopicModal(id, name, order) {
        document.getElementById('editTopicForm').action = '/admin/topics/' + id;
        document.getElementById('edit_topic_name').value  = name;
        document.getElementById('edit_topic_order').value = order;
        document.getElementById('editTopicModal').classList.add('active');
        document.getElementById('edit_topic_name').focus();
    }

    function selectChapter(id) {
        document.getElementById('hidden_selected_chapter').value = id;
        document.getElementById('filterForm').submit();
    }

    function filterTopics() {
        const query = document.getElementById('topicSearch').value.toLowerCase();
        const items = document.querySelectorAll('.topic-item');
        items.forEach(item => {
            const name = item.dataset.name;
            item.style.display = name.includes(query) ? 'flex' : 'none';
        });
    }

    // Backdrop + Escape
    ['addModal', 'editModal', 'addTopicModal', 'editTopicModal'].forEach(id => {
        const el = document.getElementById(id);
        if(el) {
            el.addEventListener('click', e => {
                if (e.target === el) closeModal(id);
            });
        }
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') { 
            ['addModal', 'editModal', 'addTopicModal', 'editTopicModal'].forEach(id => closeModal(id));
        }
    });

    // Filter subjects by selected class in Add modal
    function filterAddSubjects() {
        const classId = document.getElementById('add_class_id').value;
        const opts    = document.getElementById('add_subject_id').options;
        for (let i = 0; i < opts.length; i++) {
            if (!opts[i].value) continue;
            opts[i].style.display = (!classId || opts[i].dataset.class === classId) ? '' : 'none';
        }
        document.getElementById('add_subject_id').value = '';
    }

    @if(session('success'))
        setTimeout(() => {
            const el = document.querySelector('.flash-success');
            if (el) el.style.display = 'none';
        }, 3000);
    @endif

    function toggleMaximize(columnId) {
        const col = document.getElementById(columnId);
        const icon = col.querySelector('.maximize-btn i');
        const isMaximized = col.classList.toggle('maximized');
        
        if (isMaximized) {
            icon.classList.remove('fa-expand');
            icon.classList.add('fa-compress');
            document.body.classList.add('has-maximized');
            // Close other maximized if any (optional, but cleaner)
            document.querySelectorAll('.structure-column.maximized').forEach(other => {
                if(other.id !== columnId) toggleMaximize(other.id);
            });
        } else {
            icon.classList.remove('fa-compress');
            icon.classList.add('fa-expand');
            // Check if any other is still maximized
            if (!document.querySelector('.structure-column.maximized')) {
                document.body.classList.remove('has-maximized');
            }
        }
    }

    function applyInternalFilter(type, value) {
        if (type === 'class') {
            document.getElementById('main_filter_class').value = value;
        } else if (type === 'subject') {
            document.getElementById('main_filter_subject').value = value;
        }
        document.getElementById('filterForm').submit();
    }
</script>
@endpush
