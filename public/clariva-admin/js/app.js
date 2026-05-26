/**
 * Clariva Admin Panel - Main Application Logic
 * Dynamic Laravel Backend Integration
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // Auth Token Management
    let authToken = localStorage.getItem('clariva_token');
    
    // --- Login Logic (index.html) ---
    const loginForm = document.querySelector('form[action="dashboard.html"]');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            try {
                const res = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });
                
                if (res.ok) {
                    const data = await res.json();
                    if (data.token) {
                        localStorage.setItem('clariva_token', data.token);
                        window.location.href = 'dashboard.html';
                    } else {
                        // Fallback if using session auth without tokens
                        window.location.href = 'dashboard.html';
                    }
                } else {
                    alert('Invalid credentials');
                }
            } catch (err) {
                console.error(err);
                alert('Login failed');
            }
        });
    }

    // Helper for API calls
    async function apiFetch(url, options = {}) {
        const headers = {
            'Accept': 'application/json',
            ...options.headers
        };
        if (authToken) {
            headers['Authorization'] = `Bearer ${authToken}`;
        }
        
        const res = await fetch(url, { ...options, headers });
        if (res.status === 401) {
            localStorage.removeItem('clariva_token');
            window.location.href = 'index.html';
            throw new Error('Unauthorized');
        }
        return res;
    }

    // --- Dashboard Logic ---
    if (window.location.pathname.includes('dashboard.html')) {
        loadDashboardStats();
    }

    async function loadDashboardStats() {
        try {
            const res = await apiFetch('/api/dashboard-stats');
            const data = await res.json();
            
            // Update stats
            const statValues = document.querySelectorAll('.stat-value');
            if (statValues.length >= 4) {
                statValues[0].textContent = data.total_files;
                statValues[1].textContent = data.published;
                statValues[2].textContent = data.drafts;
                statValues[3].textContent = data.topics_covered;
            }
            
            // Update recent activity table
            const tbody = document.querySelector('.table tbody');
            if (tbody) {
                tbody.innerHTML = '';
                data.recent.forEach(item => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><strong>${item.topic.name}</strong><br><span class="text-muted" style="font-size: 12px;">${item.topic.chapter.name}</span></td>
                        <td>${item.topic.chapter.subject.syllabus_class.name}<br><span class="text-muted" style="font-size: 12px;">${item.topic.chapter.subject.name}</span></td>
                        <td>${item.file_type}</td>
                        <td><span class="status-badge status-${item.status}">${item.status.charAt(0).toUpperCase() + item.status.slice(1)}</span></td>
                        <td><span class="text-muted">${new Date(item.created_at).toLocaleDateString()}</span></td>
                    `;
                    tbody.appendChild(tr);
                });
            }
        } catch (err) {
            console.error('Failed to load stats', err);
        }
    }

    // --- Content Browser Logic ---
    if (window.location.pathname.includes('content-browser.html')) {
        loadStudyMaterials();
    }

    async function loadStudyMaterials() {
        try {
            const res = await apiFetch('/api/study-materials');
            const data = await res.json();
            
            const tbody = document.querySelector('.table tbody');
            if (tbody) {
                tbody.innerHTML = '';
                data.forEach((item, index) => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><input type="checkbox"></td>
                        <td>${index + 1}</td>
                        <td><strong>${item.topic.name}</strong></td>
                        <td>${item.topic.chapter.subject.syllabus_class.name.replace('Class ', '')}</td>
                        <td>${item.topic.chapter.subject.name}</td>
                        <td>${item.topic.chapter.name}</td>
                        <td>${item.file_type}</td>
                        <td><span class="status-badge status-${item.status}">${item.status.charAt(0).toUpperCase() + item.status.slice(1)}</span></td>
                        <td>
                            <button class="btn-icon"><i class="fa-solid fa-pen"></i></button>
                            <button class="btn-icon text-danger"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }
        } catch (err) {
            console.error('Failed to load study materials', err);
        }
    }

    // --- Add Content Logic (Chained Dropdowns & Editor) ---
    const selectClass = document.getElementById('selectClass');
    const selectSubject = document.getElementById('selectSubject');
    const selectChapter = document.getElementById('selectChapter');
    const selectTopic = document.getElementById('selectTopic');
    const selectFileType = document.getElementById('selectFileType');
    let syllabusData = [];

    if (selectClass) {
        // Fetch syllabus tree on load
        apiFetch('/api/syllabus')
            .then(res => res.json())
            .then(data => {
                syllabusData = data;
                populateClasses();
            })
            .catch(err => console.error('Failed to load syllabus tree', err));

        function populateClasses() {
            selectClass.innerHTML = '<option value="">Select Class...</option>';
            syllabusData.forEach(cls => {
                const opt = document.createElement('option');
                opt.value = cls.id;
                opt.textContent = cls.name;
                selectClass.appendChild(opt);
            });
        }

        selectClass.addEventListener('change', (e) => {
            const clsId = parseInt(e.target.value);
            selectSubject.innerHTML = '<option value="">Select Subject...</option>';
            selectChapter.innerHTML = '<option value="">Select Chapter...</option>';
            selectTopic.innerHTML = '<option value="">Select Topic...</option>';
            selectSubject.disabled = true;
            selectChapter.disabled = true;
            selectTopic.disabled = true;
            
            updateLivePreviewHeader();

            const cls = syllabusData.find(c => c.id === clsId);
            if (cls && cls.subjects) {
                selectSubject.disabled = false;
                cls.subjects.forEach(sub => {
                    const opt = document.createElement('option');
                    opt.value = sub.id;
                    opt.textContent = sub.name;
                    selectSubject.appendChild(opt);
                });
            }
        });

        selectSubject.addEventListener('change', (e) => {
            const clsId = parseInt(selectClass.value);
            const subId = parseInt(e.target.value);
            
            selectChapter.innerHTML = '<option value="">Select Chapter...</option>';
            selectTopic.innerHTML = '<option value="">Select Topic...</option>';
            selectChapter.disabled = true;
            selectTopic.disabled = true;
            
            updateLivePreviewHeader();

            const cls = syllabusData.find(c => c.id === clsId);
            const sub = cls?.subjects.find(s => s.id === subId);
            if (sub && sub.chapters) {
                selectChapter.disabled = false;
                sub.chapters.forEach(chap => {
                    const opt = document.createElement('option');
                    opt.value = chap.id;
                    opt.textContent = chap.name;
                    selectChapter.appendChild(opt);
                });
            }
        });

        selectChapter.addEventListener('change', (e) => {
            const clsId = parseInt(selectClass.value);
            const subId = parseInt(selectSubject.value);
            const chapId = parseInt(e.target.value);
            
            selectTopic.innerHTML = '<option value="">Select Topic...</option>';
            selectTopic.disabled = true;
            
            updateLivePreviewHeader();

            const cls = syllabusData.find(c => c.id === clsId);
            const sub = cls?.subjects.find(s => s.id === subId);
            const chap = sub?.chapters.find(c => c.id === chapId);
            if (chap && chap.topics) {
                selectTopic.disabled = false;
                chap.topics.forEach(top => {
                    const opt = document.createElement('option');
                    opt.value = top.id;
                    opt.textContent = top.name;
                    selectTopic.appendChild(opt);
                });
            }
        });

        selectTopic.addEventListener('change', updateLivePreviewHeader);
        selectFileType.addEventListener('change', updateLivePreviewHeader);
    }

    // --- Rich Text Editor Logic ---
    const editor = document.getElementById('editor');
    const toolbarBtns = document.querySelectorAll('.toolbar-btn[data-command]');
    const customBlockBtns = document.querySelectorAll('.custom-block-btn');
    
    if (editor) {
        toolbarBtns.forEach(btn => {
            btn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                const command = btn.getAttribute('data-command');
                const value = btn.getAttribute('data-value') || null;
                document.execCommand(command, false, value);
                updateLivePreviewContent();
            });
        });

        customBlockBtns.forEach(btn => {
            btn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                const blockType = btn.getAttribute('data-block');
                insertCustomBlock(blockType);
                updateLivePreviewContent();
            });
        });

        editor.addEventListener('input', updateLivePreviewContent);
        editor.addEventListener('keyup', updateLivePreviewContent);
        updateLivePreviewContent();
    }

    function insertCustomBlock(type) {
        let html = '';
        const id = 'block-' + Date.now();
        
        switch (type) {
            case 'mcq':
                html = `<div class="mcq-block" id="${id}"><p><strong>Q. Type your question here...</strong></p><ol type="a"><li>Option A</li><li>Option B</li><li>Option C</li><li>Option D</li></ol></div><p><br></p>`;
                break;
            case 'section':
                html = `<h2 class="section-header-block" id="${id}">SECTION NAME</h2><p><br></p>`;
                break;
            case 'answer':
                html = `<div class="answer-box-block" id="${id}"><strong>Answer:</strong> Type explanation here...</div><p><br></p>`;
                break;
            case 'tip':
                html = `<div class="tip-box-block" id="${id}"><strong>Examiner's Tip:</strong> Add important note here...</div><p><br></p>`;
                break;
            case 'blank':
                html = `_______________________`;
                break;
        }
        document.execCommand('insertHTML', false, html);
    }

    // --- Live Preview Synchronization ---
    const previewClassBadge = document.getElementById('previewClassBadge');
    const previewType = document.getElementById('previewType');
    const previewTopicInfo = document.getElementById('previewTopicInfo');
    const livePreviewContent = document.getElementById('livePreviewContent');

    function updateLivePreviewHeader() {
        if (!previewClassBadge) return;

        const clsText = selectClass.options[selectClass.selectedIndex]?.text;
        const chapText = selectChapter.options[selectChapter.selectedIndex]?.text;
        const topText = selectTopic.options[selectTopic.selectedIndex]?.text;
        const typeText = selectFileType.options[selectFileType.selectedIndex]?.text;

        previewClassBadge.textContent = clsText && clsText !== 'Select Class...' ? clsText.replace('Class', 'Cls') : `Cls --`;
        previewType.textContent = typeText ? typeText.toUpperCase() : `UNSOLVED PRACTICE PAPER`;
        
        if (chapText && chapText !== 'Select Chapter...' && topText && topText !== 'Select Topic...') {
            previewTopicInfo.textContent = `${chapText} | ${topText}`;
        } else {
            previewTopicInfo.textContent = `Chapter Name | Topic Name`;
        }
    }

    function updateLivePreviewContent() {
        if (!livePreviewContent || !editor) return;
        livePreviewContent.innerHTML = editor.innerHTML;
    }

    // --- Save / Publish Data Logic ---
    const btnSaveDraft = document.getElementById('btnSaveDraft');
    const btnPublish = document.getElementById('btnPublish');

    if (btnSaveDraft && btnPublish) {
        btnSaveDraft.addEventListener('click', () => saveContent('draft'));
        btnPublish.addEventListener('click', () => saveContent('published'));
    }

    async function saveContent(status) {
        if (!selectTopic.value) {
            alert('Please select a Topic before saving.');
            return;
        }

        const data = {
            topic_id: selectTopic.value,
            file_type: selectFileType.value,
            content: editor.innerHTML,
            difficulty: document.getElementById('selectDifficulty').value,
            total_marks: document.getElementById('inputMarks').value || null,
            time_allowed: document.getElementById('inputTime').value || null,
            total_questions: document.getElementById('inputQuestions').value || null,
            status: status
        };

        try {
            const res = await apiFetch('/api/study-materials', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            if (res.ok) {
                alert(`Content successfully saved as ${status.toUpperCase()}!`);
                window.location.href = 'content-browser.html';
            } else {
                alert('Failed to save content. Check the form.');
            }
        } catch (err) {
            console.error(err);
            alert('An error occurred while saving.');
        }
    }
});
