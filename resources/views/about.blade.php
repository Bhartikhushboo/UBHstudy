@extends('layouts.app')

@section('title', 'About Us - Clariva')

@section('content')
  <!-- Immersive Hero Section -->
  <header class="hero" style="background: linear-gradient(180deg, #F8FAFF 0%, #FFFFFF 100%); padding: 100px 0; text-align: center;">
    <div class="container" style="max-width: 900px;">
      <div class="badge badge-green" style="margin-bottom: 24px; backdrop-filter: blur(4px);">OUR MISSION</div>
      <h1 class="hero-title" style="font-size: 64px; margin-bottom: 28px; line-height: 1.1;">Democratizing Education <br><span style="color: var(--accent-primary);">For Every Student.</span></h1>
      <p class="text-secondary" style="font-size: 22px; line-height: 1.6; max-width: 750px; margin: 0 auto;">
        Clariva was born out of a simple yet powerful idea: high-quality study materials should be accessible to everyone, free of charge, forever.
      </p>
      <div style="margin-top: 48px; display: flex; gap: var(--spacing-md); justify-content: center;">
        <a href="{{ route('viewer') }}" class="btn btn-primary" style="padding: 16px 32px; font-size: 18px; border-radius: 50px;">Start Learning</a>
        <a href="#narrative" class="btn btn-ghost" style="padding: 16px 32px; font-size: 18px; border-radius: 50px;">Our Story</a>
      </div>
    </div>
  </header>

  <!-- Stats Section -->
  <section style="padding: 60px 0; background: var(--surface); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
    <div class="container">
      <div style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: var(--spacing-xl);">
        <div style="text-align: center;">
          <div style="font-family: var(--font-display); font-size: 48px; font-weight: 800; color: var(--accent-primary);">100+</div>
          <div class="label text-muted">Practice Papers</div>
        </div>
        <div style="text-align: center;">
          <div style="font-family: var(--font-display); font-size: 48px; font-weight: 800; color: var(--gold-special);">9 & 10</div>
          <div class="label text-muted">Covered Classes</div>
        </div>
        <div style="text-align: center;">
          <div style="font-family: var(--font-display); font-size: 48px; font-weight: 800; color: #3F6AD8;">100%</div>
          <div class="label text-muted">Free Forever</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Narrative Split Section 1 -->
  <section id="narrative" style="padding: var(--spacing-2xl) 0; overflow: hidden;">
    <div class="container">
      <div class="flex items-center gap-xl" style="flex-wrap: wrap;">
        <div style="flex: 1; min-width: 320px;">
          <h2 class="page-title" style="margin-bottom: 24px;">Accessible Excellence</h2>
          <p class="text-secondary" style="font-size: 18px; line-height: 1.8; margin-bottom: 20px;">
            The Indian education landscape is rapidly evolving, but accessibility remains a challenge. Many students lack access to structured, high-quality practice materials that mirror their exact curriculum.
          </p>
          <p class="text-secondary" style="font-size: 18px; line-height: 1.8;">
            Clariva bridges this gap. By focusing on core science and math subjects, we provide a focused, high-impact learning environment where every note, guide, and worksheet is just a click away.
          </p>
        </div>
        <div style="flex: 1; min-width: 320px; background: var(--bg-secondary); padding: 40px; border-radius: 32px; position: relative;">
          <div style="font-size: 64px; margin-bottom: 20px;">🏆</div>
          <h3 class="card-title" style="font-size: 24px; margin-bottom: 16px;">Premium Standard</h3>
          <p class="text-secondary" style="line-height: 1.6;">
            We don't settle for "good enough." Every material is vetted by experts to ensure it meets the highest academic standards of the CBSE board.
          </p>
          <div style="position: absolute; bottom: -20px; right: -20px; width: 100px; height: 100px; background: var(--accent-pale); border-radius: 50%; z-index: -1;"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Narrative Split Section 2 -->
  <section style="padding: var(--spacing-2xl) 0; background: #F8FAFF;">
    <div class="container">
      <div class="flex items-center gap-xl" style="flex-wrap: wrap; flex-direction: row-reverse;">
        <div style="flex: 1; min-width: 320px;">
          <h2 class="page-title" style="margin-bottom: 24px;">Curriculum-Centric Learning</h2>
          <p class="text-secondary" style="font-size: 18px; line-height: 1.8; margin-bottom: 20px;">
            Our "Viewer" isn't just a document reader—it's a curated curriculum journey. We've structured everything to match how students actually prepare for exams.
          </p>
          <ul style="display: flex; flex-direction: column; gap: 16px;">
            <li style="display: flex; gap: 12px; items-start;">
              <span style="color: var(--accent-primary); font-weight: bold;">✓</span>
              <span class="text-secondary">Topic-wise practice papers (SPP & UPP)</span>
            </li>
            <li style="display: flex; gap: 12px; items-start;">
              <span style="color: var(--accent-primary); font-weight: bold;">✓</span>
              <span class="text-secondary">Instant PDF downloads for offline study</span>
            </li>
            <li style="display: flex; gap: 12px; items-start;">
              <span style="color: var(--accent-primary); font-weight: bold;">✓</span>
              <span class="text-secondary">Mobile-friendly, slug-based navigation</span>
            </li>
          </ul>
        </div>
        <div style="flex: 1; min-width: 320px;">
           <div style="background: #fff; padding: 40px; border-radius: 32px; box-shadow: var(--shadow-card);">
             <div style="font-size: 64px; margin-bottom: 20px;">🚀</div>
             <h3 class="card-title" style="font-size: 24px; margin-bottom: 16px;">Building the Future</h3>
             <p class="text-secondary" style="line-height: 1.6;">
               From our unique slug-based navigation to our instant PDF downloads, we're building the future of digital study tools for Indian students.
             </p>
           </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Bento Values Section -->
  <section class="container" style="padding: var(--spacing-2xl) var(--spacing-lg);">
    <div style="text-align: center; margin-bottom: 60px;">
       <div class="label text-muted" style="margin-bottom: 12px;">HOW WE WORK</div>
       <h2 class="page-title">Our Core Principles</h2>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--spacing-lg);">
      
      <!-- Card 1: Free Forever -->
      <div class="card" style="padding: 40px; background: #fff; border-radius: 24px; display: flex; flex-direction: column; gap: 20px; border: 1px solid var(--border);">
        <div style="font-size: 40px;">🎁</div>
        <h3 class="card-title" style="font-size: 24px;">Free, Forever.</h3>
        <p class="text-secondary" style="line-height: 1.6;">Education shouldn't come with a price tag. Our core curriculum guides, practice papers, and worksheets are always free.</p>
      </div>

      <!-- Card 2: Quality First -->
      <div class="card" style="padding: 40px; background: #fff; border-radius: 24px; display: flex; flex-direction: column; gap: 20px; border: 1px solid var(--border);">
        <div style="font-size: 40px;">💎</div>
        <h3 class="card-title" style="font-size: 24px;">Quality Over Quantity.</h3>
        <p class="text-secondary" style="line-height: 1.6;">We don't flood you with irrelevant content. Every material is curated specifically for CBSE students to maximize impact.</p>
      </div>

      <!-- Card 3: Community -->
      <div class="card" style="padding: 40px; background: var(--accent-primary); color: #fff; border-radius: 24px; display: flex; flex-direction: column; gap: 20px; box-shadow: 0 20px 40px rgba(45, 106, 79, 0.2);">
        <div style="font-size: 40px;">🤝</div>
        <h3 class="card-title" style="font-size: 24px; color: #fff;">Student-First.</h3>
        <p style="opacity: 0.9; line-height: 1.6;">Everything we build is based on feedback from students and teachers. Clariva is a community-driven project at its heart.</p>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section style="background: var(--bg-secondary); padding: 100px 0;">
    <div class="container" style="text-align: center;">
      <h2 class="hero-title" style="font-size: 42px; margin-bottom: 24px;">Ready to start your journey?</h2>
      <p class="text-secondary" style="max-width: 600px; margin: 0 auto 40px; font-size: 18px;">Join thousands of students already using Clariva to ace their exams.</p>
      <div class="flex justify-center gap-md">
        <a href="{{ route('viewer') }}" class="btn btn-primary" style="padding: 18px 40px; font-size: 18px; border-radius: 50px;">Browse Material</a>
        <a href="{{ route('home') }}" class="btn btn-ghost" style="padding: 18px 40px; font-size: 18px; border-radius: 50px;">Back to Home</a>
      </div>
    </div>
  </section>
@endsection
