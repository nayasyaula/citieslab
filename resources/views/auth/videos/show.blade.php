@extends('auth.layouts.app')

@section('title', $video->title . ' - CITIESLAB')

@section('content')
<style>
    :root {
        --color-primary: #1D546C;
        --color-secondary: #1A3D64;
        --color-accent: #2A9D8F;
        --color-dark: #2d3748;
        --color-medium: #4a5568;
        --color-light: #f7fafc;
        --color-border: #e2e8f0;
        --shadow-md: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    .container {
        max-width: 1000px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--color-medium);
        text-decoration: none;
        font-weight: 500;
        margin-bottom: 2rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .back-link:hover {
        background: var(--color-light);
        color: var(--color-primary);
    }

    .section-card {
        background: white;
        border-radius: 16px;
        padding: 2.5rem;
        box-shadow: var(--shadow-md);
        border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .video-preview-container {
        margin-bottom: 2.5rem;
    }

    .video-preview {
        width: 100%;
        aspect-ratio: 16/9;
        border-radius: 12px;
        overflow: hidden;
        background: #1a202c;
        position: relative;
    }

    .video-preview iframe,
    .video-preview video {
        width: 100%;
        height: 100%;
        border: none;
    }

    .video-info {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .video-header {
        margin-bottom: 0.5rem;
    }

    .video-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--color-dark);
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .video-subtitle {
        color: var(--color-medium);
        font-size: 1rem;
        font-weight: 400;
    }

    .video-description {
        color: var(--color-medium);
        line-height: 1.7;
        font-size: 1.05rem;
        white-space: pre-line;
    }

    .video-details {
        background: var(--color-light);
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 1rem;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .detail-item {
        padding: 0.75rem 0;
    }

    .detail-label {
        color: var(--color-medium);
        font-weight: 500;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }

    .detail-value {
        color: var(--color-dark);
        font-weight: 600;
        font-size: 1rem;
    }

    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-draft {
        background: #FEF3C7;
        color: #92400E;
    }

    .badge-published {
        background: #D1FAE5;
        color: #065F46;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 2px solid var(--color-light);
        flex-wrap: wrap;
    }

    .btn {
        padding: 0.875rem 1.75rem;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.625rem;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        font-size: 0.95rem;
        cursor: pointer;
    }

    .btn-back {
        background: white;
        color: var(--color-medium);
        border-color: var(--color-border);
    }

    .btn-back:hover {
        background: var(--color-light);
        color: var(--color-primary);
        border-color: var(--color-primary);
        transform: translateY(-2px);
    }

    .btn-edit {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        color: white;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(29, 84, 108, 0.25);
    }

    .btn-delete {
        background: white;
        color: #DC2626;
        border-color: #FCA5A5;
    }

    .btn-delete:hover {
        background: #DC2626;
        color: white;
        transform: translateY(-2px);
    }

    .btn svg {
        width: 18px;
        height: 18px;
    }

    .loading-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
        height: 100%;
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
    }

    @media (max-width: 768px) {
        .container {
            padding: 0 0.75rem;
            margin: 1.5rem auto;
        }
        
        .section-card {
            padding: 1.75rem;
        }
        
        .video-title {
            font-size: 1.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }
        
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .section-card {
            padding: 1.25rem;
        }
        
        .video-title {
            font-size: 1.35rem;
        }
        
        .video-description {
            font-size: 0.95rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
        }
    }
</style>

<div class="container">
    <!-- Back Navigation -->
    <a href="{{ route('videos.index') }}" class="back-link">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="18" height="18">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Videos
    </a>

    <div class="section-card">
        <!-- Video Preview -->
        <div class="video-preview-container">
            <div class="video-preview" id="videoPreview">
                @if(str_contains($video->url, 'youtube.com') || str_contains($video->url, 'youtu.be'))
                    @php
                        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video->url, $matches);
                        $youtubeId = $matches[1] ?? '';
                    @endphp
                    @if($youtubeId)
                        <iframe 
                            src="https://www.youtube.com/embed/{{ $youtubeId }}" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen
                            loading="lazy"
                            title="YouTube video player">
                        </iframe>
                    @else
                        <div class="loading-placeholder">
                            <div class="text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="white" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                                <p style="margin-top: 0.5rem;">Invalid YouTube URL</p>
                            </div>
                        </div>
                    @endif
                @elseif(str_contains($video->url, 'vimeo.com'))
                    @php
                        preg_match('/vimeo\.com\/([0-9]+)/', $video->url, $matches);
                        $vimeoId = $matches[1] ?? '';
                    @endphp
                    @if($vimeoId)
                        <iframe 
                            src="https://player.vimeo.com/video/{{ $vimeoId }}" 
                            frameborder="0" 
                            allow="autoplay; fullscreen; picture-in-picture" 
                            allowfullscreen
                            loading="lazy"
                            title="Vimeo video player">
                        </iframe>
                    @else
                        <div class="loading-placeholder">
                            <div class="text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="white" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                                <p style="margin-top: 0.5rem;">Invalid Vimeo URL</p>
                            </div>
                        </div>
                    @endif
                @else
                    <video controls style="width: 100%; height: 100%;">
                        <source src="{{ $video->url }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                @endif
            </div>
        </div>

        <!-- Video Information -->
        <div class="video-info">
            <div class="video-header">
                <h1 class="video-title">{{ $video->title }}</h1>
                @if($video->subtitle)
                    <p class="video-subtitle">{{ $video->subtitle }}</p>
                @endif
            </div>

            @if($video->description)
                <div class="video-description">
                    {{ $video->description }}
                </div>
            @endif

            <!-- Video Details Grid -->
            <div class="video-details">
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">
                            <span class="badge badge-{{ $video->status }}">
                                {{ ucfirst($video->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Created</div>
                        <div class="detail-value">
                            {{ $video->created_at->format('M d, Y') }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Updated</div>
                        <div class="detail-value">
                            {{ $video->updated_at->format('M d, Y') }}
                        </div>
                    </div>

                    @if($video->duration)
                    <div class="detail-item">
                        <div class="detail-label">Duration</div>
                        <div class="detail-value">
                            {{ $video->duration }}
                        </div>
                    </div>
                    @endif

                    @if($video->category)
                    <div class="detail-item">
                        <div class="detail-label">Category</div>
                        <div class="detail-value">
                            {{ $video->category }}
                        </div>
                    </div>
                    @endif

                    @if($video->tags)
                    <div class="detail-item">
                        <div class="detail-label">Tags</div>
                        <div class="detail-value">
                            {{ $video->tags }}
                        </div>
                    </div>
                    @endif

                    @if($video->view_count !== null)
                    <div class="detail-item">
                        <div class="detail-label">Views</div>
                        <div class="detail-value">
                            {{ number_format($video->view_count) }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="{{ route('videos.index') }}" class="btn btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Videos
            </a>
            
            <a href="{{ route('videos.edit', $video) }}" class="btn btn-edit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Video
            </a>

            <form action="{{ route('videos.destroy', $video) }}" method="POST" class="delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete" onclick="return confirmDelete()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Delete Video
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function confirmDelete() {
        return confirm('Are you sure you want to delete this video? This action cannot be undone.');
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Add loading state to delete button
        const deleteForms = document.querySelectorAll('.delete-form');
        
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('.btn-delete');
                if (button) {
                    const originalHTML = button.innerHTML;
                    
                    button.innerHTML = `
                        <svg class="animate-spin" width="18" height="18" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Deleting...
                    `;
                    button.disabled = true;
                    button.style.opacity = '0.7';
                    button.style.cursor = 'wait';
                }
            });
        });

        // Lazy load video iframes
        const videoPreview = document.getElementById('videoPreview');
        const iframe = videoPreview.querySelector('iframe');
        
        if (iframe) {
            iframe.addEventListener('load', function() {
                iframe.style.opacity = '1';
            });
            
            iframe.style.opacity = '0.7';
            iframe.style.transition = 'opacity 0.3s ease';
        }
    });
</script>

<style>
    .animate-spin {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .delete-form {
        display: inline;
    }
</style>
@endsection