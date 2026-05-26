@extends('admin.layouts.app')

@section('title', 'Edit Content - Clariva Admin Panel')
@section('page_title', 'Edit Content')

@push('styles')
<style>
    .editor-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        padding: 8px;
        background: var(--bg-secondary);
        border: 1px solid var(--input-border);
        border-bottom: none;
        border-radius: 8px 8px 0 0;
    }
    .toolbar-btn {
        padding: 4px 8px;
        background: white;
        border: 1px solid var(--input-border);
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
        color: var(--text-primary);
        transition: all 0.2s;
    }
    .toolbar-btn:hover {
        background: var(--primary-light);
        border-color: var(--primary);
    }
    .editor-content {
        min-height: 400px;
        padding: 20px;
        background: white;
        border: 1px solid var(--input-border);
        border-radius: 0 0 8px 8px;
        overflow-y: auto;
        font-family: var(--font-body);
        line-height: 1.6;
    }
    .editor-content:focus {
        outline: none;
        border-color: var(--primary);
    }
    .custom-block-btn {
        font-weight: 600;
        color: var(--primary);
    }
    
    /* Live Preview Styles */
    #livePreviewContent h1 { font-size: 24px; margin-bottom: 16px; border-bottom: 2px solid #333; }
    #livePreviewContent h2 { font-size: 20px; margin-top: 24px; margin-bottom: 12px; color: var(--primary); }
    #livePreviewContent p { margin-bottom: 12px; }
    .mcq-block { background: #f9f9f9; padding: 16px; border-left: 4px solid var(--primary); margin: 16px 0; border-radius: 4px; }
    .answer-box-block { background: #e8f5e9; padding: 12px; border: 1px dashed #2e7d32; margin: 12px 0; border-radius: 4px; }
    .tip-box-block { background: #fffde7; padding: 12px; border: 1px solid #fbc02d; margin: 12px 0; border-radius: 4px; }
    .question-block { background: #f0f4f8; padding: 16px; border-left: 4px solid var(--primary); margin: 16px 0; border-radius: 4px; }
    .section-header-block { background: #333; color: white; padding: 8px 16px; display: inline-block; margin-top: 20px; border-radius: 4px; }
</style>
@endpush

@section('content')
<div class="split-layout">
    <!-- LEFT: Content Form -->
    <div class="split-left">
        <form id="editContentForm" action="{{ route('admin.content.update', $material->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <input type="hidden" name="status" id="formStatus" value="{{ $material->status }}">
            <input type="hidden" name="content" id="formContent" value="{{ $material->content }}">

            <!-- Step 1: Metadata -->
            <div class="card">
                <h2 class="card-title" style="font-size: 16px; margin-bottom: 16px;">STEP 1 — Metadata</h2>
                
                <div class="form-group">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Distance vs Displacement - Practice Set" value="{{ $material->title }}" required>
                </div>

                <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Class</label>
                        <select class="form-control" id="selectClass">
                            <option value="">Select Class...</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ $currentClassId == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Subject</label>
                        <select class="form-control" id="selectSubject">
                            <option value="">Select Subject...</option>
                            <!-- Initial values for Subjects -->
                            @php
                                $subjects = $classes->find($currentClassId)?->subjects ?? [];
                            @endphp
                            @foreach($subjects as $sub)
                                <option value="{{ $sub->id }}" {{ $currentSubjectId == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Chapter</label>
                        <select class="form-control" id="selectChapter">
                            <option value="">Select Chapter...</option>
                            @php
                                $chapters = $subjects->find($currentSubjectId)?->chapters ?? [];
                            @endphp
                            @foreach($chapters as $chap)
                                <option value="{{ $chap->id }}" {{ $currentChapterId == $chap->id ? 'selected' : '' }}>{{ $chap->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Topic</label>
                        <select class="form-control" id="selectTopic" name="topic_id" required>
                            <option value="">Select Topic...</option>
                            @php
                                $topics = $chapters->find($currentChapterId)?->topics ?? [];
                            @endphp
                            @foreach($topics as $top)
                                <option value="{{ $top->id }}" {{ $material->topic_id == $top->id ? 'selected' : '' }}>{{ $top->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">File Type</label>
                    <select class="form-control" id="selectFileType" name="file_type_id" required>
                        <option value="">Select Type...</option>
                        @foreach($fileTypes as $ft)
                            <option value="{{ $ft->id }}" {{ $material->file_type_id == $ft->id ? 'selected' : '' }}>{{ $ft->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Step 2: Content Editor -->
            <div class="card" style="display: flex; flex-direction: column;">
                <h2 class="card-title" style="font-size: 16px; margin-bottom: 16px;">STEP 2 — Content</h2>
                
                <!-- Editor Toolbar -->
                <div class="editor-toolbar">
                    <button type="button" class="toolbar-btn" data-command="formatBlock" data-value="H2" title="Heading">H</button>
                    <button type="button" class="toolbar-btn" data-command="bold" title="Bold"><i class="fa-solid fa-bold"></i></button>
                    <button type="button" class="toolbar-btn" data-command="italic" title="Italic"><i class="fa-solid fa-italic"></i></button>
                    <div style="width: 1px; background: var(--input-border); margin: 0 4px;"></div>
                    <button type="button" class="toolbar-btn" data-command="insertOrderedList" title="Numbered List"><i class="fa-solid fa-list-ol"></i></button>
                    <button type="button" class="toolbar-btn" data-command="insertUnorderedList" title="Bullet List"><i class="fa-solid fa-list-ul"></i></button>
                    <div style="width: 1px; background: var(--input-border); margin: 0 4px;"></div>
                    <button type="button" class="toolbar-btn" data-command="undo" title="Undo"><i class="fa-solid fa-rotate-left"></i></button>
                    <button type="button" class="toolbar-btn" data-command="redo" title="Redo"><i class="fa-solid fa-rotate-right"></i></button>
                    
                    <div style="width: 100%; height: 1px; background: var(--input-border); margin: 4px 0;"></div>
                    <button type="button" class="toolbar-btn custom-block-btn" data-block="mcq" title="Insert MCQ Block">[ MCQ ]</button>
                    <button type="button" class="toolbar-btn custom-block-btn" data-block="question" title="Insert Question Block">[ Question ]</button>
                    <button type="button" class="toolbar-btn custom-block-btn" data-block="section" title="Insert Section Header">[ Section ]</button>
                    <button type="button" class="toolbar-btn custom-block-btn" data-block="answer" title="Insert Answer Box">[ Answer ]</button>
                    <button type="button" class="toolbar-btn custom-block-btn" data-block="tip" title="Insert Tip Box">[ Tip ]</button>
                </div>
                
                <!-- Editor Content Area -->
                <div class="editor-content" id="editor" contenteditable="true">
                    {!! $material->content !!}
                </div>
            </div>

            <!-- Step 3: Settings -->
            <div class="card">
                <h2 class="card-title" style="font-size: 16px; margin-bottom: 16px;">STEP 3 — Settings</h2>
                <div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 0;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Difficulty</label>
                        <select class="form-control" name="difficulty">
                            <option value="easy" {{ $material->difficulty == 'easy' ? 'selected' : '' }}>Easy</option>
                            <option value="medium" {{ $material->difficulty == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="hard" {{ $material->difficulty == 'hard' ? 'selected' : '' }}>Hard</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Total Marks</label>
                        <input type="number" name="total_marks" class="form-control" placeholder="e.g. 50" value="{{ $material->total_marks }}">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Time Allowed (mins)</label>
                        <input type="number" name="time_allowed" class="form-control" placeholder="e.g. 60" value="{{ $material->time_allowed }}">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Total Questions</label>
                        <input type="number" name="total_questions" class="form-control" placeholder="e.g. 20" value="{{ $material->total_questions }}">
                    </div>
                </div>
            </div>
            
            <div style="display: flex; gap: 12px; margin-top: 20px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="submitForm('draft')">Update as Draft</button>
                <button type="button" class="btn btn-primary" onclick="submitForm('published')">Update & Publish</button>
            </div>
        </form>
    </div>

    <!-- RIGHT: Live Preview -->
    <div class="split-right" id="previewPane">
        <div class="preview-header">
            <div style="font-family: var(--font-heading); font-weight: 700; letter-spacing: 1px;">CLARIVA</div>
            <div class="preview-badge" id="previewClassBadge">Cls --</div>
        </div>
        <div class="preview-body">
            <div style="text-align: center; border-bottom: 2px solid var(--text-primary); padding-bottom: 16px; margin-bottom: 24px;">
                <h1 style="margin: 0; font-size: 24px; text-transform: uppercase;" id="previewType">UNSOLVED PRACTICE PAPER</h1>
                <p style="margin: 8px 0 0 0; color: var(--text-secondary); font-family: var(--font-body); font-weight: 500;" id="previewTopicInfo">Chapter Name | Topic Name</p>
            </div>
            
            <div id="livePreviewContent" style="font-family: 'Times New Roman', serif;">
                {!! $material->content !!}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const syllabusData = @json($classes);
    
    // Cascading Dropdowns
    const selectClass = document.getElementById('selectClass');
    const selectSubject = document.getElementById('selectSubject');
    const selectChapter = document.getElementById('selectChapter');
    const selectTopic = document.getElementById('selectTopic');
    const selectFileType = document.getElementById('selectFileType');

    selectClass.addEventListener('change', function() {
        const classId = parseInt(this.value);
        resetSelect(selectSubject, 'Select Subject...');
        resetSelect(selectChapter, 'Select Chapter...');
        resetSelect(selectTopic, 'Select Topic...');
        
        if (classId) {
            const cls = syllabusData.find(c => c.id === classId);
            if (cls && cls.subjects) {
                selectSubject.disabled = false;
                cls.subjects.forEach(sub => {
                    addOption(selectSubject, sub.id, sub.name);
                });
            }
        }
        updatePreview();
    });

    selectSubject.addEventListener('change', function() {
        const classId = parseInt(selectClass.value);
        const subId = parseInt(this.value);
        resetSelect(selectChapter, 'Select Chapter...');
        resetSelect(selectTopic, 'Select Topic...');
        
        if (subId) {
            const cls = syllabusData.find(c => c.id === classId);
            const sub = cls.subjects.find(s => s.id === subId);
            if (sub && sub.chapters) {
                selectChapter.disabled = false;
                sub.chapters.forEach(chap => {
                    addOption(selectChapter, chap.id, chap.name);
                });
            }
        }
        updatePreview();
    });

    selectChapter.addEventListener('change', function() {
        const classId = parseInt(selectClass.value);
        const subId = parseInt(selectSubject.value);
        const chapId = parseInt(this.value);
        resetSelect(selectTopic, 'Select Topic...');
        
        if (chapId) {
            const cls = syllabusData.find(c => c.id === classId);
            const sub = cls.subjects.find(s => s.id === subId);
            const chap = sub.chapters.find(c => c.id === chapId);
            if (chap && chap.topics) {
                selectTopic.disabled = false;
                chap.topics.forEach(top => {
                    addOption(selectTopic, top.id, top.name);
                });
            }
        }
        updatePreview();
    });

    [selectTopic, selectFileType].forEach(el => el.addEventListener('change', updatePreview));

    function addOption(select, value, text) {
        const opt = document.createElement('option');
        opt.value = value;
        opt.textContent = text;
        select.appendChild(opt);
    }

    function resetSelect(select, placeholder) {
        select.innerHTML = `<option value="">${placeholder}</option>`;
        select.disabled = true;
    }

    // Editor Logic
    const editor = document.getElementById('editor');
    const formContent = document.getElementById('formContent');
    const livePreviewContent = document.getElementById('livePreviewContent');

    document.querySelectorAll('.toolbar-btn[data-command]').forEach(btn => {
        btn.addEventListener('mousedown', function(e) {
            e.preventDefault();
            const command = this.dataset.command;
            const value = this.dataset.value || null;
            document.execCommand(command, false, value);
            syncEditor();
        });
    });

    document.querySelectorAll('.custom-block-btn').forEach(btn => {
        btn.addEventListener('mousedown', function(e) {
            e.preventDefault();
            insertCustomBlock(this.dataset.block);
            syncEditor();
        });
    });

    editor.addEventListener('input', syncEditor);

    function syncEditor() {
        formContent.value = editor.innerHTML;
        livePreviewContent.innerHTML = editor.innerHTML;
    }

    function insertCustomBlock(type) {
        let html = '';
        switch(type) {
            case 'mcq':
                html = `<div class="mcq-block"><p><strong>Q. Type your question here...</strong></p><ol type="a"><li>Option A</li><li>Option B</li><li>Option C</li><li>Option D</li></ol></div><p><br></p>`;
                break;
            case 'question':
                html = `<div class="question-block"><p><strong>Q. Type your question here...</strong></p></div><p><br></p>`;
                break;
            case 'section':
                html = `<h2 class="section-header-block">SECTION NAME</h2><p><br></p>`;
                break;
            case 'answer':
                html = `<div class="answer-box-block"><strong>Answer:</strong> Type explanation here...</div><p><br></p>`;
                break;
            case 'tip':
                html = `<div class="tip-box-block"><strong>Examiner's Tip:</strong> Add important note here...</div><p><br></p>`;
                break;
        }
        document.execCommand('insertHTML', false, html);
    }

    function updatePreview() {
        const clsText = selectClass.options[selectClass.selectedIndex]?.text || '--';
        const chapText = selectChapter.options[selectChapter.selectedIndex]?.text || 'Chapter Name';
        const topText = selectTopic.options[selectTopic.selectedIndex]?.text || 'Topic Name';
        const typeText = selectFileType.options[selectFileType.selectedIndex]?.text || 'Practice Paper';

        document.getElementById('previewClassBadge').textContent = clsText.replace('Class ', 'Cls ');
        document.getElementById('previewType').textContent = typeText.toUpperCase();
        document.getElementById('previewTopicInfo').textContent = `${chapText} | ${topText}`;
    }

    function submitForm(status) {
        document.getElementById('formStatus').value = status;
        document.getElementById('formContent').value = editor.innerHTML;
        
        if (!selectTopic.value || !selectFileType.value) {
            alert('Please select a Topic and File Type.');
            return;
        }
        
        document.getElementById('editContentForm').submit();
    }
    
    // Initial Preview Load
    window.addEventListener('load', updatePreview);
</script>
@endpush
