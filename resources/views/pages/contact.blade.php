@extends('layouts.frontend')
@section('title', 'Contact - Muhammad Reyka Agastya')

@section('content')
<div class="container page-section">
    <header style="margin-bottom: 4rem;">
        <div class="bg-accent" style="width: 3rem; height: 0.25rem; margin-bottom: 1.5rem;"></div>
        <h1 style="font-size: 2.25rem; font-weight: 700; margin-bottom: 1rem;">
            Get In <span class="text-accent">Touch</span>
        </h1>
        <p class="text-text-secondary" style="font-size: 1.125rem; max-width: 42rem;">
            Want to discuss, collaborate, or just say hi? Don't hesitate to contact me.
        </p>
    </header>

    <div style="display: grid; grid-template-columns: 1fr; gap: 3rem; align-items: start;" class="contact-grid">
        
        <!-- Contact Form -->
        <div class="bg-bg-secondary animate-fade-in" style="padding: 2rem; border-radius: 1rem; border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); order: 2;">
            <h2 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 2rem;">Send a Message</h2>
            
            @if(session('success'))
            <div style="background-color: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); padding: 1rem; border-radius: 0.75rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <i data-feather="check-circle" style="color: #22c55e; width: 18px; height: 18px;"></i>
                <span style="color: #22c55e; font-weight: 700; font-size: 0.875rem;">{{ session('success') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div style="background-color: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); padding: 1rem; border-radius: 0.75rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                    <i data-feather="alert-circle" style="color: #ef4444; width: 18px; height: 18px;"></i>
                    <span style="color: #ef4444; font-weight: 700; font-size: 0.875rem;">Ada kesalahan pada form:</span>
                </div>
                <ul style="color: #f87171; font-size: 0.875rem; list-style: disc inside;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr; gap: 1.5rem;" class="form-grid">
                    <div>
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" required placeholder="Enter your name" class="form-input" value="{{ old('name') }}">
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" required placeholder="email@example.com" class="form-input" value="{{ old('email') }}">
                    </div>
                </div>

                <div>
                    <label class="form-label">Category</label>
                    <select name="category" required class="form-select">
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select a category…</option>
                        <option value="collaboration" {{ old('category') == 'collaboration' ? 'selected' : '' }}>Collaboration</option>
                        <option value="hiring" {{ old('category') == 'hiring' ? 'selected' : '' }}>Hiring / Recruitment</option>
                        <option value="project" {{ old('category') == 'project' ? 'selected' : '' }}>Project Inquiry</option>
                        <option value="just_saying" {{ old('category') == 'just_saying' ? 'selected' : '' }}>Just saying hi!</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" required placeholder="What do you want to discuss?" class="form-input" value="{{ old('subject') }}">
                </div>

                <div>
                    <label class="form-label">Message</label>
                    <textarea name="message" required rows="4" placeholder="Write your message here..." class="form-textarea" style="resize: vertical;">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">
                    Send Message
                    <i data-feather="send" style="width: 16px; height: 16px;"></i>
                </button>
            </form>
        </div>

        <!-- Sidebar Info -->
        <aside class="animate-fade-in" style="display: flex; flex-direction: column; gap: 1.5rem; animation-delay: 0.2s; order: 1;">
            <h2 style="font-size: 1.5rem; font-weight: 600;">Contact Information</h2>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <!-- Email -->
                <div style="display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem; background-color: var(--color-bg-secondary); border-radius: 1rem; border: 1px solid rgba(255,255,255,0.05);">
                    <div style="width: 3rem; height: 3rem; display: flex; align-items: center; justify-content: center; background-color: rgba(29, 185, 84, 0.1); color: var(--color-accent); border-radius: 0.75rem; flex-shrink: 0;">
                        <i data-feather="mail" style="width: 18px; height: 18px;"></i>
                    </div>
                    <div>
                        <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.25rem;">Email</div>
                        <a href="mailto:revka334@gmail.com" class="text-text-primary" style="font-size: 0.875rem; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='var(--color-accent)'" onmouseout="this.style.color='var(--color-text-primary)'">revka334@gmail.com</a>
                    </div>
                </div>

                <!-- Phone -->
                <div style="display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem; background-color: var(--color-bg-secondary); border-radius: 1rem; border: 1px solid rgba(255,255,255,0.05);">
                    <div style="width: 3rem; height: 3rem; display: flex; align-items: center; justify-content: center; background-color: rgba(29, 185, 84, 0.1); color: var(--color-accent); border-radius: 0.75rem; flex-shrink: 0;">
                        <i data-feather="phone" style="width: 18px; height: 18px;"></i>
                    </div>
                    <div>
                        <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.25rem;">Phone</div>
                        <a href="tel:085267900655" class="text-text-primary" style="font-size: 0.875rem; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='var(--color-accent)'" onmouseout="this.style.color='var(--color-text-primary)'">085267900655</a>
                    </div>
                </div>

                <!-- Location -->
                <div style="display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem; background-color: var(--color-bg-secondary); border-radius: 1rem; border: 1px solid rgba(255,255,255,0.05);">
                    <div style="width: 3rem; height: 3rem; display: flex; align-items: center; justify-content: center; background-color: rgba(29, 185, 84, 0.1); color: var(--color-accent); border-radius: 0.75rem; flex-shrink: 0;">
                        <i data-feather="map-pin" style="width: 18px; height: 18px;"></i>
                    </div>
                    <div>
                        <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.25rem;">Location</div>
                        <span class="text-text-primary" style="font-size: 0.875rem; font-weight: 500;">Cikarang, West Java</span>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; padding-top: 1rem;">
                <a href="https://github.com/reykadiva" target="_blank" style="width: 3rem; height: 3rem; display: flex; align-items: center; justify-content: center; background-color: var(--color-bg-secondary); border: 1px solid rgba(255,255,255,0.1); border-radius: 0.75rem; color: var(--color-text-secondary); transition: all 0.2s;" onmouseover="this.style.backgroundColor='var(--color-accent)'; this.style.color='var(--color-bg-primary)'; this.style.transform='translateY(-4px)'" onmouseout="this.style.backgroundColor='var(--color-bg-secondary)'; this.style.color='var(--color-text-secondary)'; this.style.transform='translateY(0)'">
                    <i data-feather="github" style="width: 18px; height: 18px;"></i>
                </a>
                <a href="https://www.linkedin.com/in/reykaagastya/" target="_blank" style="width: 3rem; height: 3rem; display: flex; align-items: center; justify-content: center; background-color: var(--color-bg-secondary); border: 1px solid rgba(255,255,255,0.1); border-radius: 0.75rem; color: var(--color-text-secondary); transition: all 0.2s;" onmouseover="this.style.backgroundColor='var(--color-accent)'; this.style.color='var(--color-bg-primary)'; this.style.transform='translateY(-4px)'" onmouseout="this.style.backgroundColor='var(--color-bg-secondary)'; this.style.color='var(--color-text-secondary)'; this.style.transform='translateY(0)'">
                    <i data-feather="linkedin" style="width: 18px; height: 18px;"></i>
                </a>
            </div>
        </aside>
    </div>
</div>

<style>
    @media (min-width: 640px) {
        .form-grid { grid-template-columns: 1fr 1fr !important; }
        .bg-bg-secondary > form > button { width: auto !important; padding: 1rem 2.5rem !important; }
    }
    @media (min-width: 1024px) {
        .contact-grid { grid-template-columns: 1fr 1fr !important; }
        .contact-grid > div { order: 1 !important; }
        .contact-grid > aside { order: 2 !important; }
    }
</style>
@endsection
