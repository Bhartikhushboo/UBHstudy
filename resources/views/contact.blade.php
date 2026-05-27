@extends('layouts.app')

@section('title', 'Contact Us - Clariva')

@section('content')
<section class="hero" style="padding: var(--spacing-xl) 0;">
  <div class="container">
    <div class="badge badge-green" style="margin-bottom: var(--spacing-sm);">Get in Touch</div>
    <h1 class="hero-title" style="margin-bottom: var(--spacing-md);">How can we help you?</h1>
    <p class="text-secondary" style="max-width: 600px; font-size: 18px;">
      Have questions about our study materials? Want to collaborate or just say hello? We'd love to hear from you.
    </p>
  </div>
</section>

<section style="padding-bottom: var(--spacing-2xl);">
  <div class="container">
    <div class="contact-card-wrapper" style="display: flex; gap: var(--spacing-2xl); flex-wrap: wrap;">
      
      <!-- Left: Contact Info -->
      <div class="contact-info" style="flex: 1; min-width: 320px;">
        <div class="card" style="padding: var(--spacing-xl); height: 100%; display: flex; flex-direction: column; gap: var(--spacing-xl);">
          <div>
            <h3 class="section-title" style="margin-bottom: var(--spacing-md);">Support Center</h3>
            <p class="text-secondary" style="line-height: 1.6;">Our dedicated support team is available to help you with any queries related to our content or platform.</p>
          </div>

          <div style="display: flex; flex-direction: column; gap: var(--spacing-lg);">
            <div style="display: flex; gap: var(--spacing-md); items-center;">
              <div style="width: 40px; height: 40px; background: var(--accent-pale); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--accent-primary);">
                <span style="font-size: 20px;">✉</span>
              </div>
              <div>
                <div class="label text-muted">Email Us</div>
                <div style="font-weight: 600;">hello@clariva.study</div>
              </div>
            </div>

            <div style="display: flex; gap: var(--spacing-md); items-center;">
              <div style="width: 40px; height: 40px; background: var(--gold-pale); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--gold-special);">
                <span style="font-size: 20px;">📍</span>
              </div>
              <div>
                <div class="label text-muted">Office</div>
                <div style="font-weight: 600;">Sector 62, Noida, UP, India</div>
              </div>
            </div>

            <div style="display: flex; gap: var(--spacing-md); items-center;">
              <div style="width: 40px; height: 40px; background: #E8EEFF; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #3F6AD8;">
                <span style="font-size: 20px;">📞</span>
              </div>
              <div>
                <div class="label text-muted">Call Us</div>
                <div style="font-weight: 600;">+91 98765 43210</div>
              </div>
            </div>
          </div>

          <div style="margin-top: auto; padding-top: var(--spacing-lg); border-top: 1px solid var(--border);">
            <p class="text-muted" style="font-size: 14px; line-height: 1.5;">Follow our journey on social media for latest updates and study tips.</p>
          </div>
        </div>
      </div>

      <!-- Right: Form -->
      <div class="contact-form-area" style="flex: 1.5; min-width: 300px;">
        <div class="card" style="padding: var(--spacing-xl); border-radius: 20px;">
          <h2 class="section-title" style="margin-bottom: var(--spacing-lg);">Send us a Message</h2>
          
          <form id="contact-form" class="popup-form">
            @csrf
            <input type="hidden" name="formname" value="ContactPage">
            <input type="hidden" name="form_type" value="FullPage">
            <input type="hidden" name="inquiryType" value="General Inquiry">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-md); margin-bottom: var(--spacing-md);">
              <div class="form-group">
                <label class="label" style="display: block; margin-bottom: 8px;">Full Name</label>
                <input type="text" name="name" placeholder="John Doe" required>
                <div class="error-msg" data-for="name"></div>
              </div>
              <div class="form-group">
                <label class="label" style="display: block; margin-bottom: 8px;">Email Address</label>
                <input type="email" name="email" placeholder="john@example.com">
                <div class="error-msg" data-for="email"></div>
              </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-md); margin-bottom: var(--spacing-md);">
              <div class="form-group">
                <label class="label" style="display: block; margin-bottom: 8px;">Contact Number</label>
                <input type="tel" name="contact" placeholder="9876543210" required>
                <div class="error-msg" data-for="contact"></div>
              </div>
              <div class="form-group">
                <label class="label" style="display: block; margin-bottom: 8px;">Your Grade</label>
                <select name="grade" required>
                  <option value="">Select Grade</option>
                  <option value="Class 9">Class 9</option>
                  <option value="Class 10">Class 10</option>
                  <option value="Other">Other</option>
                </select>
                <div class="error-msg" data-for="grade"></div>
              </div>
            </div>

            <div class="form-group" style="margin-bottom: var(--spacing-lg);">
              <label class="label" style="display: block; margin-bottom: 8px;">How can we help?</label>
              <textarea name="message" placeholder="Tell us more about your inquiry..." style="width: 100%; min-height: 120px; padding: 14px 16px; border: 1px solid #E1E6F0; border-radius: 10px; font-family: inherit; font-size: 15px; resize: vertical;"></textarea>
              <div class="error-msg" data-for="message"></div>
            </div>

            <button type="submit" class="submit-btn" id="contact-submit-btn">
              SEND MESSAGE <span style="font-size: 18px;">→</span>
            </button>
          </form>

          <div id="contact-success" style="display: none; text-align: center; padding: var(--spacing-xl);">
            <div style="width: 64px; height: 64px; background: var(--accent-pale); color: var(--accent-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--spacing-lg); font-size: 32px;">✓</div>
            <h3 class="section-title">Message Sent!</h3>
            <p class="text-secondary">We've received your inquiry and will get back to you shortly.</p>
            <button class="btn btn-ghost" style="margin-top: var(--spacing-lg);" onclick="resetContactForm()">Send Another</button>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
  document.getElementById('contact-form').addEventListener('submit', function (e) {
      e.preventDefault();
      const btn = document.getElementById('contact-submit-btn');
      const form = this;
      const successDiv = document.getElementById('contact-success');
      
      btn.disabled = true;
      btn.textContent = 'Sending Message...';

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
          form.style.display = 'none';
          successDiv.style.display = 'block';
        } else {
          btn.disabled = false;
          btn.innerHTML = 'SEND MESSAGE <span style="font-size: 18px;">→</span>';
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
        btn.innerHTML = 'SEND MESSAGE <span style="font-size: 18px;">→</span>';
        alert('Something went wrong. Please try again.');
      });
  });

  function resetContactForm() {
    const form = document.getElementById('contact-form');
    const successDiv = document.getElementById('contact-success');
    const btn = document.getElementById('contact-submit-btn');
    
    form.reset();
    form.style.display = 'block';
    successDiv.style.display = 'none';
    btn.disabled = false;
    btn.innerHTML = 'SEND MESSAGE <span style="font-size: 18px;">→</span>';
  }
</script>
@endsection
