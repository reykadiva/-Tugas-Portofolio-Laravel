@extends('layouts.frontend')
@section('title', $project->title . ' - Projects')

@section('content')
<div class="container page-section">
    <a href="{{ route('projects') }}" class="text-text-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem; transition: color 0.2s;" onmouseover="this.style.color='var(--color-accent)'" onmouseout="this.style.color='var(--color-text-secondary)'">
        <i data-feather="arrow-left" style="width: 18px; height: 18px;"></i> Back to Projects
    </a>

    <div class="bg-bg-secondary" style="border-radius: 1rem; border: 1px solid rgba(255,255,255,0.05); overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
        <div style="position: relative; width: 100%; height: 24rem;">
            <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" style="width: 100%; height: 100%; object-fit: cover;">
            <div style="position: absolute; inset: 0; background: linear-gradient(to top, var(--color-bg-secondary), transparent);"></div>
        </div>

        <div style="padding: 2rem;">
            <h1 style="font-size: 2.25rem; font-weight: 700; margin-bottom: 1.5rem;">{{ $project->title }}</h1>
            
            <div class="text-text-secondary" style="font-size: 1rem; line-height: 1.75; margin-bottom: 2rem;">
                {!! nl2br(e($project->description)) !!}
            </div>

            <div style="display: grid; grid-template-columns: 1fr; gap: 2rem; margin-bottom: 2rem;">
                <div>
                    <h4 class="text-text-muted" style="font-size: 0.875rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem;">Tech Stack</h4>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        @foreach(explode(',', $project->technologies) as $tag)
                            <span class="badge">{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 1rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.05);">
                @if($project->demo_url)
                <a href="{{ $project->demo_url }}" target="_blank" class="btn btn-primary">
                    View Live
                    <i data-feather="external-link" style="width: 16px; height: 16px;"></i>
                </a>
                @endif
                
                @if($project->github_url)
                <a href="{{ $project->github_url }}" target="_blank" class="btn btn-outline">
                    View Source
                    <i data-feather="github" style="width: 16px; height: 16px;"></i>
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    @media (min-width: 768px) {
        .bg-bg-secondary > div:last-child { padding: 3rem !important; }
        .bg-bg-secondary > div:nth-child(2) > h1 { font-size: 3rem !important; }
    }
</style>
@endsection
