@extends('layouts.app')

@section('title', 'Study Viewer - Clariva')
@section('nav_style', 'max-width: none; padding: 0 var(--spacing-md);')
@section('nav_study_style', 'color: var(--text-primary); font-weight: 600;')
@section('hide_footer', true)

@section('nav_action')
  <a href="{{ route('home') }}" class="btn btn-ghost">Home</a>
@endsection

@section('content')
  <div class="viewer-layout">

    <!-- Left Sidebar -->
    <aside class="sidebar">
      <div style="display: flex; gap: var(--spacing-sm); margin-bottom: var(--spacing-lg); overflow-x: auto;">
        @foreach($classes as $cls)
          <a href="{{ route('viewer.class', ['classSlug' => $cls->slug]) }}"
            class="btn {{ $selectedClassId == $cls->id ? 'btn-primary' : 'btn-ghost' }}"
            style="flex: 1; padding: 6px; white-space: nowrap;">
            {{ $cls->name }}
          </a>
        @endforeach
      </div>

      <h3 class="label text-muted" style="margin-bottom: var(--spacing-sm);">Subjects</h3>

      <div class="tree-nav">
        @php
          $activeClass = $classes->firstWhere('id', (int) $selectedClassId);
          $subjects = $activeClass ? $activeClass->subjects : collect();
        @endphp

        @foreach($subjects as $subject)
          @php
            $chapters = $subject->chapters->filter(fn($c) => (int) $c->class_id === (int) $activeClass->id);
            $subjectRoute = route('viewer.subject', ['classSlug' => $activeClass->slug, 'subjectSlug' => $subject->slug]);
          @endphp
          @if($chapters->count() > 0)
            <div class="tree-item has-children {{ $selectedSubjectId == $subject->id ? 'active' : '' }}"
              data-toggle="subject-{{ $subject->id }}" data-subject-href="{{ $subjectRoute }}">
              <span class="icon" style="font-size: 10px;">{{ $selectedSubjectId == $subject->id ? '▼' : '▶' }}</span>
              <span>{{ $subject->name }}</span>
            </div>
            <div class="tree-children {{ $selectedSubjectId == $subject->id ? 'open' : '' }}"
              data-id="subject-{{ $subject->id }}">
              @foreach($chapters as $chapter)
                <div class="tree-item has-children {{ $selectedChapterId == $chapter->id ? 'active' : '' }}"
                  data-toggle="chapter-{{ $chapter->id }}">
                  <span class="icon" style="font-size: 10px;">{{ $selectedChapterId == $chapter->id ? '▼' : '▶' }}</span>
                  <span>{{ $chapter->name }}</span>
                </div>
                <div class="tree-children {{ $selectedChapterId == $chapter->id ? 'open' : '' }}"
                  data-id="chapter-{{ $chapter->id }}">
                  @foreach($chapter->topics as $topic)
                    @php
                      $material = $topic->studyMaterials->where('status', 'published')->first();
                      $targetRoute = $material ? route('study.material', ['slug' => $material->slug])
                        : route('study.material', ['slug' => "{$activeClass->slug}/{$subject->slug}/{$chapter->slug}/{$topic->slug}/unsolved"]);
                    @endphp
                    <a href="{{ $targetRoute }}" class="tree-item tree-leaf {{ $selectedTopicId == $topic->id ? 'active' : '' }}">
                      {{ $topic->name }}
                    </a>
                  @endforeach
                </div>
              @endforeach
            </div>
          @endif
        @endforeach
      </div>
    </aside>

    <!-- Right Main Area -->
    <main class="main-area" id="main-content">
      @include('partials.viewer-content')
    </main>
  </div>

  <!-- Loading Overlay -->
  <div id="loading-overlay"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.7); z-index: 9999; justify-content: center; align-items: center;">
    <div style="font-family: var(--font-display); font-weight: 700; color: var(--accent-primary); font-size: 24px;">
      Loading...</div>
  </div>

  <!-- Lead Popup Modal -->
  <div class="modal-overlay" id="lead-modal">
    <div class="modal-container">
      <div class="modal-close" onclick="closeLeadModal()">×</div>
      <div class="modal-left"
        style="background-image: url('https://uniboardhub.com/assets/images/about/uniboardhub-college.png');"></div>
      <div class="modal-right">
        <div class="form-badge">Education For Everyone</div>
        <form class="popup-form" id="lead-form">
          @csrf
          <input type="hidden" name="subject" id="lead-subject">
          <input type="hidden" name="grade" id="lead-grade-hidden">

          <div class="form-group">
            <input type="text" name="name" placeholder="Enter Your Name" required>
            <div class="error-msg" data-for="name"></div>
          </div>
          <div class="form-group">
            <input type="email" name="email" placeholder="Enter Your Email">
            <div class="error-msg" data-for="email"></div>
          </div>
          <div class="form-group">
            <input type="tel" name="contact" placeholder="Contact Number" required>
            <div class="error-msg" data-for="contact"></div>
          </div>
          <div class="form-group">
            <select name="grade" id="lead-grade-select" required>
              <option value="">--Select Grade--</option>
              <option value="Class 9">Class 9</option>
              <option value="Class 10">Class 10</option>
            </select>
            <div class="error-msg" data-for="grade"></div>
          </div>

          <div style="margin-bottom: 20px;">
            <!-- Placeholder for ReCAPTCHA -->
            <div
              style="background: #f9f9f9; border: 1px solid #d3d3d3; padding: 10px; border-radius: 4px; display: flex; align-items: center; justify-content: space-between;">
              <div style="display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" required style="width: 20px; height: 20px;">
                <span style="font-size: 14px;">I'm not a robot</span>
              </div>
              <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" width="30">
            </div>
          </div>

          <button type="submit" class="submit-btn" id="lead-submit-btn">
            SUBMIT <span style="font-size: 18px;">→</span>
          </button>
        </form>
      </div>
    </div>
  </div>

  <script>
    let pendingDownloadFilename = null;

    function openLeadModal(fileName, subject, grade) {
      pendingDownloadFilename = fileName;
      document.getElementById('lead-subject').value = subject || '';
      const gradeSelect = document.getElementById('lead-grade-select');
      if (grade) {
        gradeSelect.value = grade;
        document.getElementById('lead-grade-hidden').value = grade;
      }
      document.getElementById('lead-modal').classList.add('active');
    }

    function closeLeadModal() {
      document.getElementById('lead-modal').classList.remove('active');
      document.getElementById('lead-form').reset();
    }

    document.getElementById('lead-form').addEventListener('submit', function (e) {
      e.preventDefault();
      const btn = document.getElementById('lead-submit-btn');
      btn.disabled = true;
      btn.textContent = 'Processing...';

      // Clear errors
      document.querySelectorAll('.error-msg').forEach(el => el.style.display = 'none');

      const formData = new FormData(this);

      fetch('{{ route('lead.store') }}', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
      })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            closeLeadModal();
            // Trigger the actual download
            if (typeof triggerPDFDownload === 'function' && pendingDownloadFilename) {
              triggerPDFDownload(pendingDownloadFilename);
            }
          } else {
            btn.disabled = false;
            btn.innerHTML = 'SUBMIT <span style="font-size: 18px;">→</span>';
            if (data.errors) {
              Object.keys(data.errors).forEach(key => {
                const el = document.querySelector(`.error-msg[data-for="${key}"]`);
                if (el) {
                  el.textContent = data.errors[key][0];
                  el.style.display = 'block';
                }
              });
            }
          }
        })
        .catch(() => {
          btn.disabled = false;
          btn.innerHTML = 'SUBMIT <span style="font-size: 18px;">→</span>';
          alert('Something went wrong. Please try again.');
        });
    });
    // ─── Sidebar Toggle via data-toggle / data-id attributes ─────────────────
    const treeNav = document.querySelector('.tree-nav');


    if (treeNav) {

      treeNav.addEventListener('click', function (e) {
        const header = e.target.closest('[data-toggle]');
        if (!header) return;

        e.preventDefault();
        e.stopPropagation();

        // Subject rows have a data-subject-href — navigate (full reload) instead of toggling
        const subjectHref = header.getAttribute('data-subject-href');
        if (subjectHref) {
          window.location.href = subjectHref;
          return;
        }

        // Chapter rows — accordion toggle only
        const targetId = header.getAttribute('data-toggle');
        const panel = document.querySelector('[data-id="' + targetId + '"]');
        if (!panel) return;

        const icon = header.querySelector('.icon');
        if (panel.classList.contains('open')) {
          panel.classList.remove('open');
          if (icon) icon.textContent = '▶';
        } else {
          panel.classList.add('open');
          if (icon) icon.textContent = '▼';
        }
      });
    }
    // ─── Click handler for topics (AJAX) and class buttons (full reload) ──────
    document.addEventListener('click', function (e) {
      const link = e.target.closest('a');
      if (!link) return;
      const href = link.getAttribute('href');
      if (!href) return;

      // Class buttons → full page reload so sidebar rebuilds
      if (link.classList.contains('btn')) return;

      // Topic / material links → AJAX
      if (href.includes('/study-material/')) {
        e.preventDefault();
        loadContent(href);
      }
    });

    // ─── AJAX content loader ────────────────────────────────────────────
    function loadContent(url) {
      const overlay = document.getElementById('loading-overlay');
      overlay.style.display = 'flex';
      fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        // .then(r => { if (!r.ok) throw new Error(); return r.text(); })
        .then(response => {

          if (!response.ok) {
            throw new Error('Failed to load content');
          }

          return response.text();
        })
        .then(html => {
          document.getElementById('main-content').innerHTML = html;
          history.pushState(null, '', url);
          overlay.style.display = 'none';
          window.scrollTo(0, 0);
          highlightActive(url);
        })
        .catch(() => {
          overlay.style.display = 'none';
          window.location.href = url;
        });
    }

    // ─── Highlight active topic after AJAX nav ────────────────────────────
    function highlightActive(url) {
      const normalized = url.replace(/\/+$/, '');
      document.querySelectorAll('.sidebar a.tree-leaf').forEach(a => {
        a.classList.remove('active');
        if (a.getAttribute('href').replace(/\/+$/, '') === normalized) {
          a.classList.add('active');
        }
      });
    }

    // ─── Auto-expand on page load ─────────────────────────────────────────
    window.addEventListener('DOMContentLoaded', function () {
      // Open panels for server-marked active headers
      document.querySelectorAll('[data-toggle]').forEach(function (header) {
        if (header.classList.contains('active')) {
          const panel = document.querySelector('[data-id="' + header.getAttribute('data-toggle') + '"]');
          if (panel) {
            panel.classList.add('open');
            const icon = header.querySelector('.icon');
            if (icon) icon.textContent = '▼';
          }
        }
      });

      // If nothing was active, open the first subject and first chapter
      const hasActive = document.querySelector('[data-toggle].active');
      if (!hasActive) {
        const first = document.querySelector('[data-toggle]');
        if (first) {
          first.classList.add('active');
          const panel = document.querySelector('[data-id="' + first.getAttribute('data-toggle') + '"]');
          if (panel) {
            panel.classList.add('open');
            const icon = first.querySelector('.icon');
            if (icon) icon.textContent = '▼';
            // First chapter inside
            const firstChap = panel.querySelector('[data-toggle]');
            if (firstChap) {
              firstChap.classList.add('active');
              const chapPanel = document.querySelector('[data-id="' + firstChap.getAttribute('data-toggle') + '"]');
              if (chapPanel) {
                chapPanel.classList.add('open');
                const chapIcon = firstChap.querySelector('.icon');
                if (chapIcon) chapIcon.textContent = '▼';
              }
            }
          }
        }
      }
    });

    window.addEventListener('popstate', function () { location.reload(); });
  </script>
@endsection