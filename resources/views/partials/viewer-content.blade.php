@if(isset($emptyState) && $emptyState)
    {{-- ── Empty-state: class has no subjects / subject has no chapters / etc. ── --}}
    <div class="viewer-wrapper">
        <div class="viewer-panel" style="text-align:center; padding: 80px 40px;">
            <div style="font-size: 64px; margin-bottom: 20px;">📭</div>
            <h2 style="font-family: var(--font-display); margin-bottom: 16px; color: var(--text-primary);">
                Nothing here yet
            </h2>
            <p style="color: var(--text-secondary); font-size: 16px; max-width: 480px; margin: 0 auto 32px;">
                {!! $emptyState !!}
            </p>
            <a href="{{ route('home') }}" class="btn btn-ghost">← Back to Home</a>
        </div>
    </div>

@elseif($selectedTopic)

    @php
        $material = null;
        if (isset($selectedTopic->active_material_id)) {
            $material = $selectedTopic->studyMaterials->firstWhere('id', $selectedTopic->active_material_id);
        } else {
            $material = $selectedTopic->studyMaterials->where('status', 'published')->first();
        }
        $cls = $selectedTopic->chapter->syllabusClass;
        $sub = $selectedTopic->chapter->subject;
        $chap = $selectedTopic->chapter;

        $fileTypeSuffix = 'Material';
        if ($material && $material->file_type_id == 2) {
            $fileTypeSuffix = 'SPP';
        } elseif ($material && $material->file_type_id == 1) {
            $fileTypeSuffix = 'UPP';
        } elseif ($material && $material->file_type_id == 3) {
            $fileTypeSuffix = 'Worksheet';
        }

        $cleanTopicName = preg_replace('/[^a-zA-Z0-9]/', '', $selectedTopic->name);
        $downloadFileName = $cleanTopicName . '_' . $fileTypeSuffix . '_Uniboardhub';
    @endphp

    <div style="width: 100%; max-width: 100%; margin: 0 auto;">
        <div class="flex justify-between items-center"
            style="margin-bottom: var(--spacing-lg); flex-wrap: wrap; gap: var(--spacing-md);">
            <div class="breadcrumb">
                {{ $cls->name }} &nbsp;»&nbsp;
                {{ $sub->name }} &nbsp;»&nbsp;
                {{ $chap->name }}
            </div>
            @if ($material)
                <button id="download-pdf-btn" class="btn btn-primary"
                    onclick="openLeadModal('{{ $downloadFileName }}', '{{ $sub->name }}', '{{ $cls->name }}')">
                    <span style="margin-right: 8px;"></span> Download PDF
                </button>
            @endif
        </div>

        <script>
            function triggerPDFDownload(fileName) {
                const element = document.getElementById('content-display');
                if (!element) {
                    alert('Content not found!');
                    return;
                }

                const options = {
                    margin: 8,
                    padding: 3,
                    filename: fileName + '.pdf',
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2, useCORS: true },
                    jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                };

                // Temporary change styles for better PDF look if needed
                html2pdf().set(options).from(element).save();
            }
        </script>
    </div>

    @if($material)
        <div class="viewer-header" style="margin-bottom: var(--spacing-lg);">
            <div
                style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--spacing-sm);">
                <h1 class="h2">{{ $material->title }}</h1>
                <div class="badge badge-accent">{{ $cls->name }}</div>
            </div>
            <p class="text-muted">Chapter: {{ $chap->name }} | Topic: {{ $selectedTopic->name }}</p>
        </div>

        <!-- Material Selection Tabs -->
        <div style="width: 100%; max-width: 100%; margin: 0 auto;">
            <div class="material-tabs"
                style="display: flex; gap: var(--spacing-md); border-bottom: 2px solid var(--border); margin-bottom: var(--spacing-xl); padding-bottom: 2px; overflow-x: auto;">
                @foreach($selectedTopic->studyMaterials->where('status', 'published') as $m)
                    @php
                        $tabRoute = route('study.material', ['slug' => $m->slug]);
                    @endphp
                    <a href="{{ $tabRoute }}" class="tab-item {{ ($material->id == $m->id) ? 'active' : '' }}"
                        style="padding: 10px 16px; text-decoration: none; color: var(--text-secondary); border-bottom: 3px solid transparent; transition: all 0.2s; font-weight: 600; white-space: nowrap; {{ ($material->id == $m->id) ? 'color: var(--accent-primary); border-color: var(--accent-primary);' : '' }}">
                        {{ $m->fileType ? $m->fileType->name : 'Material' }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="viewer-wrapper">
            <div class="viewer-panel">
                <div id="content-display">
                    <div
                        style="display: flex; justify-content: space-between; margin-bottom: 40px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                        <div>
                            <div style="font-family: var(--font-display); font-weight: 800; font-size: 24px;">Clariva.</div>
                            <div style="font-size: 12px; color: #666;">uniboardhub.com</div>
                        </div>
                        <div style="text-align: right;">
                            <span class="badge badge-gold">{{ $cls->name }}</span>
                        </div>
                    </div>

                    <div style="text-align: center; margin-bottom: 40px;">
                        <h2 style="font-family: var(--font-display); font-size: 22px; margin-bottom: 10px;">
                            {{ strtoupper($material->title) }}
                        </h2>
                        <p>Topic: {{ $selectedTopic->name }}</p>
                    </div>

                    <div
                        style="display: flex; justify-content: center; gap: 20px; border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 30px; font-weight: 600;">
                        <span>Time: {{ $material->time_allowed ?? 'N/A' }} mins</span>
                        <span>|</span>
                        <span>Marks: {{ $material->total_marks ?? 'N/A' }}</span>
                        <span>|</span>
                        <span>Difficulty: {{ ucfirst($material->difficulty) }}</span>
                    </div>

                    <div class="content-body">
                        {!! $material->content !!}
                    </div>

                    <div
                        style="margin-top: 60px; border-top: 1px solid #ccc; padding-top: 20px; display: flex; justify-content: space-between; font-size: 14px; opacity: 0.7;">
                        <div>Total: {{ $material->total_marks }} Marks | Time: {{ $material->time_allowed }} mins</div>
                        <div>&copy; Clariva - uniboardhub.com</div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Friendly 404 / Coming Soon State -->
        <div class="viewer-header" style="margin-bottom: var(--spacing-lg);">
            <div
                style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: var(--spacing-sm);">
                <h1 class="h2">{{ $selectedTopic->name }}</h1>
                <div class="badge badge-accent">{{ $cls->name }}</div>
            </div>
            <p class="text-muted">Chapter: {{ $chap->name }}</p>
        </div>

        <div class="viewer-wrapper">
            <div class="viewer-panel" style="text-align: center; padding: 60px 40px;">
                <div style="font-size: 64px; margin-bottom: 20px;">🏗️</div>
                <h2 style="margin-bottom: 10px;">Content Coming Soon!</h2>
                <p
                    style="color: var(--text-secondary); margin-bottom: 30px; font-size: 16px; max-width: 500px; margin-left: auto; margin-right: auto;">
                    Our expert teachers are currently distilling high-quality practice papers and worksheets for
                    <strong>{{ $selectedTopic->name }}</strong>. Check back soon for premium study materials!
                </p>
                <div
                    style="padding: 24px; background: var(--bg-primary); border-radius: var(--radius-md); border: 1px dashed var(--border); max-width: 600px; margin: 0 auto;">
                    <p style="font-weight: 700; margin-bottom: 10px; color: var(--text-primary);">Meanwhile, explore related
                        topics in {{ $chap->name }}:</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;">
                        @foreach($chap->topics->take(4) as $related)
                            @if($related->id != $selectedTopic->id)
                                @php
                                    $relMat = $related->studyMaterials->where('status', 'published')->first();
                                    $relRoute = $relMat ? route('study.material', ['slug' => $relMat->slug])
                                        : route('study.material', ['slug' => "{$cls->slug}/{$sub->slug}/{$chap->slug}/{$related->slug}/unsolved"]);
                                @endphp
                                <a href="{{ $relRoute }}" class="badge"
                                    style="background: var(--surface); border: 1px solid var(--border); padding: 8px 14px; text-decoration: none; color: var(--text-primary); transition: all 0.2s;">
                                    {{ $related->name }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Topic Suggestions at bottom -->
    @if($material)
        <section style="margin-top: var(--spacing-2xl);">
            <h3 class="section-title" style="margin-bottom: var(--spacing-md); font-family: var(--font-display);">Explore more
                topics in {{ $chap->name }}</h3>
            <div class="flex gap-md" style="flex-wrap: wrap;">
                @foreach($chap->topics as $suggestion)
                    @if($suggestion->id != $selectedTopic->id)
                        @php
                            $sugMaterial = $suggestion->studyMaterials->where('status', 'published')->first();
                            $sugRoute = $sugMaterial ? route('study.material', ['slug' => $sugMaterial->slug])
                                : route('study.material', ['slug' => "{$cls->slug}/{$sub->slug}/{$chap->slug}/{$suggestion->slug}/unsolved"]);
                        @endphp
                        <a href="{{ $sugRoute }}" class="badge"
                            style="background: var(--surface); border: 1px solid var(--border); padding: 8px 16px; font-size: 14px; text-decoration: none; color: var(--text-primary); transition: all 0.2s;">
                            {{ $suggestion->name }}
                        </a>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

@else
    <div class="viewer-wrapper">
        <div class="viewer-panel" style="text-align:center; padding: 100px 40px;">
            <h2 class="text-muted" style="font-family: var(--font-display);">Curriculum selection required</h2>
            <p class="text-muted">Please select a topic from the sidebar to view content.</p>
        </div>
    </div>
@endif