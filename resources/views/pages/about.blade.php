@extends('layouts.frontend')
@section('title', 'About - Muhammad Reyka Agastya')

@section('content')
<div class="container page-section">
    <header style="margin-bottom: 4rem;">
        <div class="bg-accent" style="width: 3rem; height: 0.25rem; margin-bottom: 1.5rem;"></div>
        <h1 style="font-size: 2.25rem; font-weight: 700; margin-bottom: 1rem;">
            About <span class="text-accent">Me</span>
        </h1>
        <p class="text-text-secondary" style="font-size: 1.125rem; max-width: 42rem;">
            Get to know me better, my educational background, and my skills.
        </p>
    </header>

    <!-- Profile Section -->
    <section class="animate-fade-in" style="display: grid; grid-template-columns: 1fr; gap: 3rem; align-items: center; margin-bottom: 6rem;">
        <div style="position: relative; width: 100%; max-width: 280px; aspect-ratio: 1/1; margin: 0 auto;">
            <img src="{{ asset('images/profile2.jpeg') }}" alt="Muhammad Reyka Agastya" style="width: 100%; height: 100%; object-fit: cover; border-radius: 1rem; border: 2px solid rgba(255,255,255,0.05); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <p class="text-text-primary" style="font-size: 1.125rem; line-height: 1.75;">
                I am an <strong class="text-accent">Informatics Engineering</strong> student at Paramadina University, actively involved in various student activities and organizations. Experienced as Vice Chairperson in a social organization, Event Division Coordinator during university orientation programs, and Game Making Division member in the IT Fest competition.
            </p>
            <p class="text-text-secondary" style="font-size: 1.125rem; line-height: 1.75;">
                Skilled in teamwork, able to perform well under pressure, and adaptable to various roles. With this background, I am eager to develop my career in the digital field and contribute positively to a professional environment.
            </p>

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-top: 1.5rem;">
                <div class="bg-bg-secondary" style="padding: 1rem; border-radius: 0.75rem; border: 1px solid rgba(255,255,255,0.05);">
                    <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.25rem;">Full Name</div>
                    <div style="font-size: 0.875rem; font-weight: 500;">Muhammad Reyka Agastya Divaputra</div>
                </div>
                <div class="bg-bg-secondary" style="padding: 1rem; border-radius: 0.75rem; border: 1px solid rgba(255,255,255,0.05);">
                    <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.25rem;">Location</div>
                    <div style="font-size: 0.875rem; font-weight: 500;">Cikarang, West Java</div>
                </div>
                <div class="bg-bg-secondary" style="padding: 1rem; border-radius: 0.75rem; border: 1px solid rgba(255,255,255,0.05);">
                    <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.25rem;">Email</div>
                    <a href="mailto:revka334@gmail.com" class="text-accent" style="font-size: 0.875rem; font-weight: 500;">revka334@gmail.com</a>
                </div>
                <div class="bg-bg-secondary" style="padding: 1rem; border-radius: 0.75rem; border: 1px solid rgba(255,255,255,0.05);">
                    <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.25rem;">University</div>
                    <div style="font-size: 0.875rem; font-weight: 500;">Paramadina University</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Education Section -->
    <section class="animate-fade-in" style="margin-bottom: 6rem; animation-delay: 0.2s;">
        <h2 style="font-size: 1.875rem; font-weight: 700; margin-bottom: 2rem;">Education</h2>
        <div class="bg-bg-secondary" style="padding: 2rem; border-radius: 1rem; border: 1px solid rgba(255,255,255,0.05); display: flex; flex-direction: column; gap: 1.5rem;">
            <div>
                <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.25rem;">Informatics Engineering</h3>
                <p class="text-accent" style="font-weight: 500;">Paramadina University</p>
            </div>
            <div>
                <div class="text-text-muted" style="font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem;">2023 — Present</div>
                <div class="text-accent" style="font-size: 2.25rem; font-weight: 900;">3.67</div>
                <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em;">GPA / 4.00</div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="animate-fade-in" style="margin-bottom: 6rem; animation-delay: 0.3s;">
        <h2 style="font-size: 1.875rem; font-weight: 700; margin-bottom: 2rem;">Key <span class="text-accent">Skills</span></h2>
        
        <div class="bg-bg-secondary" style="border-radius: 1rem; border: 1px solid rgba(255,255,255,0.05); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead class="bg-bg-elevated" style="background-color: rgba(40,40,40,0.5);">
                    <tr>
                        <th class="text-accent" style="padding: 1.5rem; font-size: 0.875rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.05);">Category</th>
                        <th class="text-accent" style="padding: 1.5rem; font-size: 0.875rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.05);">Skills</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <td style="padding: 1.5rem; font-size: 0.875rem; font-weight: 700; vertical-align: top; width: 10rem;">Technical</td>
                        <td style="padding: 1.5rem;">
                            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                <span class="badge">IoT Projects</span>
                                <span class="badge">C++</span>
                                <span class="badge">Figma</span>
                                <span class="badge">Canva</span>
                                <span class="badge">Photoshop</span>
                                <span class="badge">PHP</span>
                                <span class="badge">Laravel</span>
                            </div>
                        </td>
                    </tr>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <td style="padding: 1.5rem; font-size: 0.875rem; font-weight: 700; vertical-align: top;">Organizational</td>
                        <td style="padding: 1.5rem;">
                            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                <span class="badge">Event Management</span>
                                <span class="badge">Project Management</span>
                                <span class="badge">Leadership</span>
                                <span class="badge">Team Coordination</span>
                            </div>
                        </td>
                    </tr>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <td style="padding: 1.5rem; font-size: 0.875rem; font-weight: 700; vertical-align: top;">Analytical</td>
                        <td style="padding: 1.5rem;">
                            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                <span class="badge">Problem Solving</span>
                                <span class="badge">Analytical Thinking</span>
                                <span class="badge">Attention to Detail</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<style>
    @media (min-width: 1024px) {
        .page-section > section:nth-child(2) { grid-template-columns: 1fr 1fr !important; }
        .page-section > section:nth-child(2) > div:first-child { max-width: 100% !important; }
    }
    @media (min-width: 640px) {
        .page-section > section:nth-child(3) > div { flex-direction: row !important; justify-content: space-between !important; align-items: center !important; }
        .page-section > section:nth-child(3) > div > div:last-child { text-align: right !important; }
    }
</style>
@endsection
