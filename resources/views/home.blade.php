@extends('layouts.app')

@section('nav_action')
<a href="{{ route('viewer') }}" class="btn btn-primary">Get Started</a>
@endsection

@section('content')
  <!-- Hero Section -->
  <header class="hero">
    <div class="container" style="text-align: center; max-width: 800px;">
      <h1 class="hero-title">Study smarter.<br>Score higher.</h1>
      <p class="text-secondary" style="font-size: 18px; margin: var(--spacing-lg) 0;">
        Topic-wise practice papers, solved guides and<br>
        worksheets for Class 9 & 10 — free, forever.
      </p>
      <div class="flex justify-center gap-md">
        <a href="{{ route('viewer') }}" class="btn btn-primary">Browse Study Material</a>
        <a href="#how-it-works" class="btn btn-ghost">See How It Works</a>
      </div>
    </div>
  </header>

  <!-- Stats Bar -->
  <section class="stats-bar">
    <div class="container flex justify-between items-center" style="flex-wrap: wrap; gap: var(--spacing-md);">
      <div class="stat-item">
        <div class="stat-number">{{ $subjectCount }}</div>
        <div class="stat-label">Subjects</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">{{ number_format($chapterCount) }}</div>
        <div class="stat-label">Chapters</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">{{ $topicCount > 1000 ? number_format($topicCount) . '+' : number_format($topicCount) }}</div>
        <div class="stat-label">Topics</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">{{ $fileCount > 1000 ? number_format($fileCount) . '+' : number_format($fileCount) }}</div>
        <div class="stat-label">Files</div>
      </div>
    </div>
  </section>

  <!-- How It Works -->
  <section id="how-it-works" class="container" style="padding: var(--spacing-2xl) var(--spacing-lg);">
    <h2 class="page-title" style="text-align: center;">How It Works</h2>
    <p class="text-secondary" style="text-align: center; margin-bottom: var(--spacing-xl);">Start studying in 3 simple steps</p>
    
    <div class="steps-container">
      <div class="step-card">
        <div class="step-number">1</div>
        <h3 class="card-title">Pick your class & subject</h3>
        <p class="text-secondary">Select your grade and the subject you want to master.</p>
      </div>
      <div class="step-card">
        <div class="step-number">2</div>
        <h3 class="card-title">Choose a chapter & topic</h3>
        <p class="text-secondary">Drill down into specific chapters and topics seamlessly.</p>
      </div>
      <div class="step-card">
        <div class="step-number">3</div>
        <h3 class="card-title">Download or read online</h3>
        <p class="text-secondary">View the material in our PDF-like viewer or print it as A4.</p>
      </div>
    </div>
  </section>

  <!-- Subject Cards -->
  <section class="container" style="padding: 0 var(--spacing-lg) var(--spacing-2xl);">
    <h2 class="page-title">Explore Subjects</h2>
    <div class="subject-grid">
      @foreach($subjects as $subject)
      <a href="{{ route('viewer.subject', ['classSlug' => 'class-9', 'subjectSlug' => $subject->slug]) }}" class="card">
        <div class="subject-icon" style="background: {{ $subject->color }}15; color: {{ $subject->color }};">{{ $subject->icon ?? '📚' }}</div>
        <h3 class="card-title">{{ $subject->name }}</h3>
        <p class="text-secondary" style="font-size: 14px; margin-bottom: var(--spacing-md);">
          {{ $subject->chapters_count }} chapters, {{ $subject->topics_count }} topics
        </p>
        <div class="text-primary" style="font-weight: 600; font-size: 14px;">Explore &rarr;</div>
      </a>
      @endforeach
    </div>
  </section>
@endsection
