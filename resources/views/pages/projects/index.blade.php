@extends('layouts.frontend')
@section('title', 'Projects - Muhammad Reyka Agastya')

@section('content')
<div class="container page-section">
    <header style="margin-bottom: 4rem;">
        <div class="bg-accent" style="width: 3rem; height: 0.25rem; margin-bottom: 1.5rem;"></div>
        <h1 style="font-size: 2.25rem; font-weight: 700; margin-bottom: 1rem;">
            My <span class="text-accent">Projects</span>
        </h1>
        <p class="text-text-secondary" style="font-size: 1.125rem; max-width: 42rem;">
            A showcase of things I've built, explored, and experimented with.
        </p>
    </header>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
        @foreach($projects as $index => $project)
        <a href="{{ route('projects.detail', $project->slug) }}" class="card animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s; display: block; text-decoration: none;">
            <div style="position: relative; height: 12rem; overflow: hidden;">
                <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                <div style="position: absolute; inset: 0; background: linear-gradient(to top, var(--color-bg-secondary), transparent); opacity: 0.6;"></div>
            </div>
            <div style="padding: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <h3 class="text-text-primary" style="font-size: 1.25rem; font-weight: 600;">{{ $project->title }}</h3>
                    <i data-feather="arrow-right" class="text-accent" style="width: 18px; height: 18px;"></i>
                </div>
                <p class="text-text-secondary" style="font-size: 0.875rem; margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    {{ $project->description }}
                </p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    @foreach(explode(',', $project->technologies) as $tag)
                        <span class="badge">{{ trim($tag) }}</span>
                    @endforeach
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
