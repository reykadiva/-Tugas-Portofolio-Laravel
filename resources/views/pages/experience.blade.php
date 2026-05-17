@extends('layouts.frontend')
@section('title', 'Experience - Muhammad Reyka Agastya')

@section('content')
<div class="container page-section">
    <header style="margin-bottom: 4rem;">
        <div class="bg-accent" style="width: 3rem; height: 0.25rem; margin-bottom: 1.5rem;"></div>
        <h1 style="font-size: 2.25rem; font-weight: 700; margin-bottom: 1rem;">
            Organizational <span class="text-accent">Experience</span>
        </h1>
        <p class="text-text-secondary" style="font-size: 1.125rem; max-width: 42rem;">
            A timeline of my organizational experiences and university activities.
        </p>
    </header>

    <!-- Stats Summary -->
    <section class="animate-fade-in" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 6rem;">
        <div class="bg-bg-secondary" style="padding: 2rem; border-radius: 1rem; border: 1px solid rgba(255,255,255,0.05); text-align: center; display: flex; flex-direction: column; align-items: center; transition: all 0.3s;" onmouseover="this.style.borderColor='rgba(29, 185, 84, 0.2)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.05)'">
            <div class="text-accent" style="margin-bottom: 1rem;">
                <i data-feather="clipboard" style="width: 24px; height: 24px;"></i>
            </div>
            <div class="text-accent" style="font-size: 2.25rem; font-weight: 900; margin-bottom: 0.25rem;">4</div>
            <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 700;">Total Organizations</div>
        </div>
        <div class="bg-bg-secondary" style="padding: 2rem; border-radius: 1rem; border: 1px solid rgba(255,255,255,0.05); text-align: center; display: flex; flex-direction: column; align-items: center; transition: all 0.3s;" onmouseover="this.style.borderColor='rgba(29, 185, 84, 0.2)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.05)'">
            <div class="text-accent" style="margin-bottom: 1rem;">
                <i data-feather="users" style="width: 24px; height: 24px;"></i>
            </div>
            <div class="text-accent" style="font-size: 2.25rem; font-weight: 900; margin-bottom: 0.25rem;">350+</div>
            <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 700;">People Managed</div>
        </div>
        <div class="bg-bg-secondary" style="padding: 2rem; border-radius: 1rem; border: 1px solid rgba(255,255,255,0.05); text-align: center; display: flex; flex-direction: column; align-items: center; transition: all 0.3s;" onmouseover="this.style.borderColor='rgba(29, 185, 84, 0.2)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.05)'">
            <div class="text-accent" style="margin-bottom: 1rem;">
                <i data-feather="clock" style="width: 24px; height: 24px;"></i>
            </div>
            <div class="text-accent" style="font-size: 2.25rem; font-weight: 900; margin-bottom: 0.25rem;">1+</div>
            <div class="text-text-muted" style="font-size: 0.625rem; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 700;">Years of Experience</div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section>
        <h2 style="font-size: 1.875rem; font-weight: 700; margin-bottom: 3rem;">Timeline</h2>
        
        <div class="timeline">
            <!-- Experience 1 -->
            <article class="timeline-item animate-fade-in" style="animation-delay: 0.1s;">
                <div class="timeline-dot"></div>
                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <h3 class="text-text-primary" style="font-size: 1.5rem; font-weight: 700;">Event Coordinator</h3>
                        <p class="text-accent" style="font-weight: 500;">Exmazarts — Campus Orientation Program</p>
                    </div>
                    <span class="bg-bg-elevated text-text-muted" style="align-self: flex-start; padding: 0.25rem 1rem; font-size: 0.75rem; font-weight: 700; border-radius: 9999px; border: 1px solid rgba(255,255,255,0.05);">
                        Jul 2025 — Sep 2025
                    </span>
                </div>
                <ul style="display: flex; flex-direction: column; gap: 1rem;">
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Led a team of 10 members in organizing the Campus Orientation Program attended by over 350 participants.
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Collaborated with the Event Chairperson to design and execute the main event agenda, ensuring smooth coordination across all committees.
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Achieved a successful and well-received event, gaining positive feedback from participants and appreciation from university executives.
                    </li>
                </ul>
            </article>

            <!-- Experience 2 -->
            <article class="timeline-item animate-fade-in" style="animation-delay: 0.2s;">
                <div class="timeline-dot"></div>
                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <h3 class="text-text-primary" style="font-size: 1.5rem; font-weight: 700;">Vice Chairperson</h3>
                        <p class="text-accent" style="font-weight: 500;">Paramadina Social Care</p>
                    </div>
                    <span class="bg-bg-elevated text-text-muted" style="align-self: flex-start; padding: 0.25rem 1rem; font-size: 0.75rem; font-weight: 700; border-radius: 9999px; border: 1px solid rgba(255,255,255,0.05);">
                        Jan 2024 — Mar 2025
                    </span>
                </div>
                <ul style="display: flex; flex-direction: column; gap: 1rem;">
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Led and coordinated a team of over 80 active members in managing multiple social and educational programs focused on elementary to high school students.
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Successfully served as the person-in-charge for several major initiatives such as PSC Peduli Kasih, Biru Muda, and Inauguration Events, ensuring smooth execution and strong team collaboration.
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Fostered unity and collaboration across all divisions by integrating ideas from various team members, resulting in well-executed and impactful community programs.
                    </li>
                </ul>
            </article>

            <!-- Experience 3 -->
            <article class="timeline-item animate-fade-in" style="animation-delay: 0.3s;">
                <div class="timeline-dot"></div>
                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <h3 class="text-text-primary" style="font-size: 1.5rem; font-weight: 700;">Event Division Member</h3>
                        <p class="text-accent" style="font-weight: 500;">Exmazarts — Campus Orientation Program</p>
                    </div>
                    <span class="bg-bg-elevated text-text-muted" style="align-self: flex-start; padding: 0.25rem 1rem; font-size: 0.75rem; font-weight: 700; border-radius: 9999px; border: 1px solid rgba(255,255,255,0.05);">
                        Jul 2024 — Sep 2024
                    </span>
                </div>
                <ul style="display: flex; flex-direction: column; gap: 1rem;">
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Contributed to the planning and development of event concepts, themes, and activity schedules as part of a 40+ member organizing team.
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Assisted in managing event logistics and ensuring smooth execution for an event attended by around 180 participants.
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Gained valuable experience in teamwork, event coordination, and creative planning — serving as a foundation for leadership role in the following year's orientation program.
                    </li>
                </ul>
            </article>

            <!-- Experience 4 -->
            <article class="timeline-item animate-fade-in" style="animation-delay: 0.4s; margin-bottom: 0;">
                <div class="timeline-dot"></div>
                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <h3 class="text-text-primary" style="font-size: 1.5rem; font-weight: 700;">Game Making Division Member</h3>
                        <p class="text-accent" style="font-weight: 500;">IT Fest 4.0 — Universitas Paramadina</p>
                    </div>
                    <span class="bg-bg-elevated text-text-muted" style="align-self: flex-start; padding: 0.25rem 1rem; font-size: 0.75rem; font-weight: 700; border-radius: 9999px; border: 1px solid rgba(255,255,255,0.05);">
                        May 2024 — Sep 2024
                    </span>
                </div>
                <ul style="display: flex; flex-direction: column; gap: 1rem;">
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Contributed to the successful execution of one of IT Fest's key sub-events, promoting creativity and innovation among student participants.
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Organized the Game Making competition, handling the development of themes, subthemes, technical guidelines, jury selection, and overall event logistics.
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.75rem; color: var(--color-text-secondary); line-height: 1.625;">
                        <span class="text-accent" style="margin-top: 0.125rem;">▹</span>
                        Collaborated with fellow committee members to ensure a well-structured and engaging competition involving 5–7 participating teams.
                    </li>
                </ul>
            </article>
        </div>
    </section>
</div>

<style>
    @media (max-width: 639px) {
        .page-section > section:nth-child(2) { grid-template-columns: 1fr !important; }
        .page-section > section:nth-child(2) > div { padding: 1.5rem !important; }
    }
</style>
@endsection
