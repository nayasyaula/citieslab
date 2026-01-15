@extends('auth.layouts.app')

@section('title', 'Manage Videos - CITIESLAB')

@section('content')
<style>
    :root {
        --primary-color: #1D546C;
        --secondary-color: #1A3D64;
        --accent-color: #2A9D8F;
        --danger-color: #e53e3e;
        --dark-color: #2d3748;
        --medium-color: #4a5568;
        --light-color: #f7fafc;
        --border-color: #e2e8f0;
        --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
        --shadow-md: 0 6px 20px rgba(0, 0, 0, 0.12);
    }

    .admin-container {
        max-width: 1400px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid var(--primary-color);
    }

    .admin-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-color);
        margin: 0;
    }

    .btn-create {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        text-decoration: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(29, 84, 108, 0.2);
    }

    .alert {
        padding: 1rem 1.25rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        background: #C6F6D5;
        color: #22543D;
        border: 1px solid rgba(34, 84, 61, 0.2);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        animation: slideIn 0.3s ease;
    }

    .alert-error {
        background: #FED7D7;
        color: #742A2A;
        border: 1px solid rgba(116, 42, 42, 0.2);
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .search-container {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
    }

    .search-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(29, 84, 108, 0.1);
    }

    /* Video Grid */
    .videos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .video-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .video-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .video-thumbnail {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
        background: #1a202c;
        flex-shrink: 0;
    }

    .video-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .video-card:hover .video-thumbnail img {
        transform: scale(1.05);
    }

    .video-play-btn {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        padding: 0;
    }

    .video-play-btn:hover {
        background: white;
        transform: translate(-50%, -50%) scale(1.1);
    }

    .video-play-btn svg {
        width: 24px;
        height: 24px;
        color: var(--primary-color);
        margin-left: 4px;
    }

    .video-content {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .video-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.75rem;
        line-height: 1.4;
        flex-grow: 1;
    }

    .video-description {
        color: var(--medium-color);
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex-grow: 1;
    }

    .video-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid var(--border-color);
        font-size: 0.85rem;
        color: var(--medium-color);
        margin-top: auto;
    }

    .video-date {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .video-duration {
        background: var(--primary-color);
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .video-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        padding: 0;
    }

    .btn-view {
        background: #BEE3F8;
        color: #2A4365;
    }

    .btn-view:hover {
        background: #2A4365;
        color: white;
        transform: translateY(-1px);
    }

    .btn-edit {
        background: var(--primary-color);
        color: white;
    }

    .btn-edit:hover {
        background: var(--secondary-color);
        transform: translateY(-1px);
    }

    .btn-delete {
        background: #FED7D7;
        color: #742A2A;
    }

    .btn-delete:hover {
        background: var(--danger-color);
        color: white;
        transform: translateY(-1px);
    }

    .btn-action svg {
        width: 14px;
        height: 14px;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
        grid-column: 1 / -1;
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }

    .empty-text {
        color: var(--medium-color);
        margin-bottom: 1.5rem;
    }

    /* Modal for Video Preview */
    .video-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        box-sizing: border-box;
    }

    .video-modal.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        width: 100%;
        max-width: 800px;
        max-height: 90vh;
        overflow: hidden;
        animation: modalIn 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.5rem;
        background: var(--primary-color);
        color: white;
        flex-shrink: 0;
    }

    .modal-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
        flex-grow: 1;
    }

    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        transition: background 0.3s ease;
        padding: 0;
        margin-left: 1rem;
    }

    .modal-close:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .modal-body {
        padding: 1.5rem;
        overflow-y: auto;
        max-height: 60vh;
    }

    .video-player {
        width: 100%;
        aspect-ratio: 16/9;
        margin-bottom: 1.5rem;
        border-radius: 8px;
        overflow: hidden;
        background: #000;
    }

    .video-player iframe,
    .video-player video {
        width: 100%;
        height: 100%;
        border: none;
    }

    .modal-description {
        color: var(--medium-color);
        line-height: 1.6;
        margin: 0;
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .pagination .page-item {
        list-style: none;
    }

    .pagination .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 0.75rem;
        border-radius: 8px;
        background: white;
        color: var(--dark-color);
        text-decoration: none;
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .pagination .page-link:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .pagination .page-item.active .page-link {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .pagination .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .admin-header {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }

        .admin-title {
            font-size: 1.75rem;
        }

        .btn-create {
            width: 100%;
            justify-content: center;
        }

        .videos-grid {
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        }

        .modal-content {
            margin: 0 1rem;
        }

        .modal-body {
            padding: 1rem;
        }
    }

    @media (max-width: 640px) {
        .videos-grid {
            grid-template-columns: 1fr;
        }

        .video-thumbnail {
            height: 180px;
        }

        .video-content {
            padding: 1.25rem;
        }

        .video-title {
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .admin-title {
            font-size: 1.5rem;
        }

        .search-container {
            padding: 1rem;
        }

        .video-actions {
            justify-content: center;
        }

        .pagination .page-link {
            min-width: 36px;
            height: 36px;
            padding: 0 0.5rem;
            font-size: 0.875rem;
        }
    }
</style>

<div class="admin-container">
    <!-- Header -->
    <div class="admin-header">
        <h1 class="admin-title">Video Management</h1>
        <a href="{{ route('videos.create') }}" class="btn-create">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add New Video
        </a>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <!-- Search -->
    <div class="search-container">
        <form method="GET" action="{{ route('videos.index') }}">
            <input type="text" 
                   name="search" 
                   placeholder="Search videos by title or description..." 
                   value="{{ request('search') }}"
                   class="search-input">
        </form>
    </div>

    <!-- Videos Grid -->
    @if($videos->count() > 0)
        <div class="videos-grid">
            @foreach($videos as $video)
                <div class="video-card">
                    <!-- Video Thumbnail -->
                    <div class="video-thumbnail">
                        @php
                            // Extract YouTube ID and get thumbnail
                            $youtubeId = null;
                            if ($video->url) {
                                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video->url, $matches);
                                $youtubeId = $matches[1] ?? null;
                            }
                            
                            // Get thumbnail URL from YouTube
                            $thumbnailUrl = $youtubeId ? "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg" : 
                                            'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
                        @endphp
                        
                                                <img src="{{ $thumbnailUrl }}" 
                             alt="{{ $video->title }}" 
                             loading="lazy"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">

                        @if($video->url)
                            <button class="video-play-btn" 
                                    onclick="playVideo('{{ $video->url }}', '{{ addslashes($video->title) }}', '{{ addslashes($video->description) }}')">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </button>
                        @endif
                    </div>

                    <!-- Video Content -->
                    <div class="video-content">
                        <h3 class="video-title">{{ Str::limit($video->title, 60) }}</h3>
                        <p class="video-description">{{ Str::limit($video->description, 120) }}</p>
                        
                        <div class="video-meta">
                            <div class="video-date">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $video->created_at->format('M d, Y') }}
                            </div>
                            
                            @if($video->duration)
                                <span class="video-duration">{{ $video->duration }}</span>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="video-actions">
                            <a href="{{ route('videos.edit', $video) }}" 
                               class="btn-action btn-edit"
                               title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>

                            <form action="{{ route('videos.destroy', $video) }}" 
                                  method="POST" 
                                  onsubmit="return confirmDelete()"
                                  style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn-action btn-delete" 
                                        title="Delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($videos->hasPages())
            <div class="pagination">
                {{ $videos->links() }}
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">🎬</div>
            <h3 class="empty-title">No Videos Found</h3>
            <p class="empty-text">Get started by adding your first video.</p>
        </div>
    @endif
</div>

<!-- Video Modal -->
<div class="video-modal" id="videoModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="modalVideoTitle"></h3>
            <button class="modal-close" onclick="closeVideo()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="video-player" id="videoPlayer">
                <!-- Video will be loaded here -->
            </div>
            <p class="modal-description" id="modalVideoDescription"></p>
        </div>
    </div>
</div>

<script>
    // Delete confirmation
    function confirmDelete() {
        return confirm('Are you sure you want to delete this video? This action cannot be undone.');
    }

    // Video modal functions
    function playVideo(videoUrl, title, description) {
        const modal = document.getElementById('videoModal');
        const videoPlayer = document.getElementById('videoPlayer');
        const modalTitle = document.getElementById('modalVideoTitle');
        const modalDescription = document.getElementById('modalVideoDescription');
        
        // Set modal content
        modalTitle.textContent = title;
        modalDescription.textContent = description;
        
        // Clear previous content
        videoPlayer.innerHTML = '';
        
        // Create video embed based on URL type
        if (videoUrl.includes('youtube.com') || videoUrl.includes('youtu.be')) {
            // YouTube video
            const videoId = extractYouTubeId(videoUrl);
            if (videoId) {
                const iframe = document.createElement('iframe');
                iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                iframe.setAttribute('frameborder', '0');
                iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
                iframe.setAttribute('allowfullscreen', '');
                videoPlayer.appendChild(iframe);
            } else {
                videoPlayer.innerHTML = '<p style="color: white; text-align: center; padding: 2rem;">Invalid YouTube URL</p>';
            }
        } else if (videoUrl.includes('vimeo.com')) {
            // Vimeo video
            const videoId = extractVimeoId(videoUrl);
            if (videoId) {
                const iframe = document.createElement('iframe');
                iframe.src = `https://player.vimeo.com/video/${videoId}?autoplay=1`;
                iframe.setAttribute('frameborder', '0');
                iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
                iframe.setAttribute('allowfullscreen', '');
                videoPlayer.appendChild(iframe);
            } else {
                videoPlayer.innerHTML = '<p style="color: white; text-align: center; padding: 2rem;">Invalid Vimeo URL</p>';
            }
        } else {
            // Direct video file
            const video = document.createElement('video');
            video.controls = true;
            video.autoplay = true;
            
            const source = document.createElement('source');
            source.src = videoUrl;
            source.type = 'video/mp4';
            
            video.appendChild(source);
            video.innerHTML += 'Your browser does not support the video tag.';
            videoPlayer.appendChild(video);
        }
        
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeVideo() {
        const modal = document.getElementById('videoModal');
        const videoPlayer = document.getElementById('videoPlayer');
        
        // Stop video playback
        const iframe = videoPlayer.querySelector('iframe');
        const video = videoPlayer.querySelector('video');
        
        if (iframe) {
            iframe.src = '';
        }
        if (video) {
            video.pause();
            video.currentTime = 0;
        }
        
        videoPlayer.innerHTML = '';
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Extract YouTube video ID
    function extractYouTubeId(url) {
        const regExp = /^.*(youtu\.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
        const match = url.match(regExp);
        return (match && match[2].length === 11) ? match[2] : null;
    }

    // Extract Vimeo video ID
    function extractVimeoId(url) {
        const regExp = /(?:vimeo\.com\/|player\.vimeo\.com\/video\/)([0-9]+)/;
        const match = url.match(regExp);
        return match ? match[1] : null;
    }

    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeVideo();
        }
    });

    // Close modal on outside click
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('videoModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeVideo();
                }
            });
        }

        // Loading state for delete buttons
        const deleteForms = document.querySelectorAll('form[onsubmit="return confirmDelete()"]');
        
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('.btn-delete');
                if (button) {
                    const originalHTML = button.innerHTML;
                    
                    button.innerHTML = `
                        <svg class="animate-spin" width="14" height="14" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    `;
                    button.disabled = true;
                    button.style.opacity = '0.7';
                    button.style.cursor = 'wait';
                }
            });
        });

        // Auto-submit search on Enter key
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.form.submit();
                }
            });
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
</style>
@endsection