@extends('layouts.app')

@section('title', 'About Us - Clariva')

@section('content')
  <!-- Hero Section -->
  <header class="hero" style="background: linear-gradient(180deg, #F8FAFF 0%, #FFFFFF 100%); padding: 100px 0 60px;">
    <div class="container" style="text-align: center; max-width: 900px;">
      <div class="form-badge" style="margin-bottom: 20px;">OUR MISSION</div>
      <h1 class="hero-title" style="font-size: 56px; margin-bottom: 24px;">Democratizing Education <br><span style="color: var(--accent-primary);">For Every Student.</span></h1>
      <p class="text-secondary" style="font-size: 20px; line-height: 1.6; max-width: 700px; margin: 0 auto;">
        Clariva was born out of a simple yet powerful idea: high-quality study materials should be accessible to everyone, free of charge, forever.
      </p>
    </div>
  </header>

  <!-- Bento Values Section -->
  <section class="container" style="padding: var(--spacing-2xl) var(--spacing-lg);">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--spacing-lg);">
      
      <!-- Card 1: Free Forever -->
      <div class="card" style="padding: 40px; background: #fff; border-radius: 24px; display: flex; flex-direction: column; gap: 20px;">
        <div style="font-size: 40px;">🎁</div>
        <h3 class="card-title" style="font-size: 24px;">Free, Forever.</h3>
        <p class="text-secondary" style="line-height: 1.6;">Education shouldn't come with a price tag. Our core curriculum guides, practice papers, and worksheets are always free.</p>
      </div>

      <!-- Card 2: Quality First -->
      <div class="card" style="padding: 40px; background: #fff; border-radius: 24px; display: flex; flex-direction: column; gap: 20px;">
        <div style="font-size: 40px;">💎</div>
        <h3 class="card-title" style="font-size: 24px;">Premium Quality.</h3>
        <p class="text-secondary" style="line-height: 1.6;">We don't settle for "good enough." Every material is vetted by experts to ensure it meets the highest academic standards.</p>
      </div>

      <!-- Card 3: Innovation -->
      <div class="card" style="padding: 40px; background: #3F6AD8; color: #fff; border-radius: 24px; display: flex; flex-direction: column; gap: 20px;">
        <div style="font-size: 40px;">🚀</div>
        <h3 class="card-title" style="font-size: 24px; color: #fff;">Modern Learning.</h3>
        <p style="opacity: 0.9; line-height: 1.6;">From our unique slug-based navigation to our instant PDF downloads, we're building the future of digital study tools.</p>
      </div>
    </div>
  </section>

  <!-- Narrative Section -->
  <section style="background: #F8FAFF; padding: var(--spacing-3xl) var(--spacing-lg);">
    <div class="container" style="max-width: 800px; text-align: center;">
      <h2 class="page-title" style="margin-bottom: 32px;">Why Clariva?</h2>
      <div style="text-align: left; background: #fff; padding: 40px; border-radius: 24px; box-shadow: var(--shadow-panel);">
        <p class="text-secondary" style="font-size: 17px; margin-bottom: 20px; line-height: 1.8;">
          The Indian education landscape is rapidly evolving, but accessibility remains a challenge. Many students lack access to structured, high-quality practice materials that mirror their exact curriculum.
        </p>
        <p class="text-secondary" style="font-size: 17px; margin-bottom: 20px; line-height: 1.8;">
          Clariva bridges this gap. By focusing on **Physics, Chemistry, Biology, and Mathematics** for Classes 9 and 10, we provide a focused, high-impact learning environment. Our "Viewer" isn't just a document reader—it's a curated curriculum journey.
        </p>
        <p class="text-secondary" style="font-size: 17px; line-height: 1.8;">
          Whether you're looking for Solved Practice Papers (SPP), Unsolved challenges (UPP), or quick Worksheets, Clariva is your partner in scoring higher and studying smarter.
        </p>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="container" style="padding: var(--spacing-3xl) 0; text-align: center;">
    <h2 class="h2" style="margin-bottom: 24px;">Ready to start your journey?</h2>
    <div class="flex justify-center gap-md">
      <a href="{{ route('viewer') }}" class="btn btn-primary" style="padding: 16px 32px; font-size: 18px;">Browse Material</a>
      <a href="{{ route('home') }}" class="btn btn-ghost" style="padding: 16px 32px; font-size: 18px;">Back to Home</a>
    </div>
  </section>
@endsection
