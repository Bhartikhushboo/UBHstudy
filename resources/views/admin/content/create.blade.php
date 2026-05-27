@extends('admin.layouts.app')

@section('title', 'Add Content - Clariva Admin Panel')
@section('page_title', 'Add Content')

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
    .editor-content, .editor-source {
        min-height: 400px;
        padding: 20px;
        background: white;
        border: 1px solid var(--input-border);
        border-radius: 0 0 8px 8px;
        overflow-y: auto;
        font-family: var(--font-body);
        line-height: 1.6;
        width: 100%;
    }
    .editor-source {
        display: none;
        font-family: 'Courier New', Courier, monospace;
        font-size: 14px;
        white-space: pre-wrap;
        resize: vertical;
    }
    .editor-content:focus, .editor-source:focus {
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
    .mcq-block { 
        background: #f9f9f9; 
        padding: 20px 24px; 
        border-left: 4px solid var(--primary); 
        margin: 16px 0; 
        border-radius: 4px; 
    }
    .mcq-block ol { 
        margin: 0; 
        padding-left: 0; 
        list-style-position: inside; 
    }
    .mcq-block li {
        margin-bottom: 8px;
    }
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
        <form id="addContentForm" action="{{ route('admin.content.store') }}" method="POST">
            @csrf
            
            <input type="hidden" name="status" id="formStatus" value="draft">
            <input type="hidden" name="content" id="formContent" value="">

            <!-- Step 1: Metadata -->
            <div class="card">
                <h2 class="card-title" style="font-size: 16px; margin-bottom: 16px;">STEP 1 — Metadata</h2>
                
                <div class="form-group">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Distance vs Displacement - Practice Set" required>
                </div>

                <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Class</label>
                        <select class="form-control" id="selectClass">
                            <option value="">Select Class...</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Subject</label>
                        <select class="form-control" id="selectSubject" disabled>
                            <option value="">Select Subject...</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Chapter</label>
                        <select class="form-control" id="selectChapter" disabled>
                            <option value="">Select Chapter...</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Topic</label>
                        <select class="form-control" id="selectTopic" name="topic_id" disabled required>
                            <option value="">Select Topic...</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">File Type</label>
                    <select class="form-control" id="selectFileType" name="file_type_id" required>
                        <option value="">Select Type...</option>
                        @foreach($fileTypes as $ft)
                            <option value="{{ $ft->id }}">{{ $ft->name }}</option>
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
                    <div style="flex-grow: 1;"></div>
                    <button type="button" class="toolbar-btn" id="toggleHtml" title="Toggle HTML Source">
                        <i class="fa-solid fa-code"></i> HTML
                    </button>
                </div>
                
                <!-- Editor Content Area -->
                <div class="editor-content" id="editor" contenteditable="true">
                    <p>Start writing study material here...</p>
                </div>
                <textarea class="editor-source" id="editorSource"></textarea>
            </div>

            <!-- Step 3: Settings -->
            <div class="card">
                <h2 class="card-title" style="font-size: 16px; margin-bottom: 16px;">STEP 3 — Settings</h2>
                <div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 0;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Difficulty</label>
                        <select class="form-control" name="difficulty">
                            <option value="easy">Easy</option>
                            <option value="medium" selected>Medium</option>
                            <option value="hard">Hard</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Total Marks</label>
                        <input type="number" name="total_marks" class="form-control" placeholder="e.g. 50">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Time Allowed (mins)</label>
                        <input type="number" name="time_allowed" class="form-control" placeholder="e.g. 60">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Total Questions</label>
                        <input type="number" name="total_questions" class="form-control" placeholder="e.g. 20">
                    </div>
                </div>
            </div>
            
            <div style="display: flex; gap: 12px; margin-top: 20px; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="submitForm('draft')">Save Draft</button>
                <button type="button" class="btn btn-primary" onclick="submitForm('published')">Publish</button>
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
                <p>Start writing study material here...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const classesData  = @json($classes);   // [{id, name, subjects:[{id, name}]}]
    const chaptersData = @json($chapters);  // [{id, name, class_id, subject_id, topics:[{id, name}]}]

    const selectClass    = document.getElementById('selectClass');
    const selectSubject  = document.getElementById('selectSubject');
    const selectChapter  = document.getElementById('selectChapter');
    const selectTopic    = document.getElementById('selectTopic');
    const selectFileType = document.getElementById('selectFileType');

    function resetSelect(sel, placeholder, disable = true) {
        sel.innerHTML = `<option value="">${placeholder}</option>`;
        if (disable) sel.disabled = true;
    }

    function fillSelect(sel, items, valKey, textKey) {
        items.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item[valKey];
            opt.textContent = item[textKey];
            sel.appendChild(opt);
        });
        sel.disabled = false;
    }

    // Class → Subjects
    selectClass.addEventListener('change', function () {
        const classId = parseInt(this.value);
        resetSelect(selectSubject, 'Select Subject...');
        resetSelect(selectChapter, 'Select Chapter...');
        resetSelect(selectTopic,   'Select Topic...');

        if (!classId) return;

        const cls = classesData.find(c => c.id === classId);
        if (cls && cls.subjects && cls.subjects.length) {
            fillSelect(selectSubject, cls.subjects, 'id', 'name');
        }
        updatePreview();
    });

    // Subject → Chapters (scoped by selected class AND selected subject)
    selectSubject.addEventListener('change', function () {
        const classId   = parseInt(selectClass.value);
        const subjectId = parseInt(this.value);
        resetSelect(selectChapter, 'Select Chapter...');
        resetSelect(selectTopic,   'Select Topic...');

        if (!subjectId) return;

        const filtered = chaptersData.filter(ch => ch.class_id === classId && ch.subject_id === subjectId);
        if (filtered.length) {
            fillSelect(selectChapter, filtered, 'id', 'name');
        }
        updatePreview();
    });

    // Chapter → Topics
    selectChapter.addEventListener('change', function () {
        const chapterId = parseInt(this.value);
        resetSelect(selectTopic, 'Select Topic...');

        if (!chapterId) return;

        const chap = chaptersData.find(ch => ch.id === chapterId);
        if (chap && chap.topics && chap.topics.length) {
            fillSelect(selectTopic, chap.topics, 'id', 'name');
        }
        updatePreview();
    });

    [selectTopic, selectFileType].forEach(el => el.addEventListener('change', updatePreview));

    // Editor Logic
    const editor         = document.getElementById('editor');
    const editorSource   = document.getElementById('editorSource');
    const toggleHtmlBtn  = document.getElementById('toggleHtml');
    const formContent    = document.getElementById('formContent');
    const livePreviewContent = document.getElementById('livePreviewContent');

    toggleHtmlBtn.addEventListener('click', function() {
        const isSourceView = editorSource.style.display === 'block';
        
        if (isSourceView) {
            // Switch to Visual Editor
            editor.innerHTML = editorSource.value;
            editor.style.display = 'block';
            editorSource.style.display = 'none';
            this.innerHTML = '<i class="fa-solid fa-code"></i> HTML';
            this.classList.remove('btn-primary');
        } else {
            // Switch to Source Editor
            editorSource.value = editor.innerHTML;
            editor.style.display = 'none';
            editorSource.style.display = 'block';
            this.innerHTML = '<i class="fa-solid fa-eye"></i> Visual';
            this.classList.add('btn-primary');
        }
        syncEditor();
    });

    document.querySelectorAll('.toolbar-btn[data-command]').forEach(btn => {
        btn.addEventListener('mousedown', function(e) {
            e.preventDefault();
            document.execCommand(this.dataset.command, false, this.dataset.value || null);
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
    editorSource.addEventListener('input', syncEditor);

    function syncEditor() {
        const html = editor.style.display === 'none' ? editorSource.value : editor.innerHTML;
        formContent.value = html;
        livePreviewContent.innerHTML = html;
        
        // If we're in source view, also sync back to editor (invisible) for when we switch back
        if (editor.style.display === 'none') {
            editor.innerHTML = editorSource.value;
        } else {
            editorSource.value = editor.innerHTML;
        }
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
        const clsText  = selectClass.options[selectClass.selectedIndex]?.text || '--';
        const chapText = selectChapter.options[selectChapter.selectedIndex]?.text || 'Chapter Name';
        const topText  = selectTopic.options[selectTopic.selectedIndex]?.text || 'Topic Name';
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

        document.getElementById('addContentForm').submit();
    }
</script>
@endpush
