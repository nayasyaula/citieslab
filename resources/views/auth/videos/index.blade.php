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
    }

    .container {
        max-width: 1400px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--primary-color);
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-color);
        margin: 0;
    }

    /* Alert */
    .alert {
        padding: 1rem 1.25rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        animation: slideIn 0.3s ease;
    }

    .alert-success {
        background: rgba(56, 161, 105, 0.15);
        border: 2px solid #16a34a;
        color: #16a34a;
    }

    .alert-error {
        background: rgba(239, 68, 68, 0.15);
        border: 2px solid #dc2626;
        color: #dc2626;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Main Card */
    .section-card {
        background: white;
        border-radius: 16px;
        padding: 2.5rem;
        margin-bottom: 2.5rem;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(226, 232, 240, 0.8);
        position: relative;
        overflow: hidden;
    }

    .section-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        border-radius: 5px 0 0 5px;
    }

    .section-header {
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--border-color);
    }

    .section-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--dark-color);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .section-title svg {
        width: 28px;
        height: 28px;
        color: var(--primary-color);
    }

    /* Table Container */
    .table-container {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border-color);
    }

    .videos-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
    }

    .videos-table thead {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    }

    .videos-table th {
        padding: 1.25rem 1.5rem;
        text-align: left;
        color: white;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border: none;
    }

    .videos-table th:first-child {
        border-top-left-radius: 16px;
    }

    .videos-table th:last-child {
        border-top-right-radius: 16px;
    }

    .videos-table tbody tr {
        border-bottom: 1px solid var(--border-color);
        transition: background-color 0.2s ease;
    }

    .videos-table tbody tr:last-child {
        border-bottom: none;
    }

    .videos-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .videos-table td {
        padding: 1.5rem 1.5rem;
        color: #475569;
        vertical-align: middle;
        border: none;
    }

    /* Image/Thumbnail Cell */
    .thumbnail-cell {
        width: 120px;
    }

    .video-thumbnail {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid var(--border-color);
        background: #000;
        position: relative;
    }

    .video-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .play-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        cursor: pointer;
    }

    .play-overlay:hover {
        opacity: 1;
    }

    .play-overlay svg {
        width: 24px;
        height: 24px;
        color: white;
    }

    /* Content Cells */
    .title-cell {
        min-width: 200px;
        max-width: 300px;
    }

    .title-text {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.25rem;
        line-height: 1.4;
    }

    .description-text {
        font-size: 0.875rem;
        color: var(--medium-color);
        line-height: 1.5;
    }

    .duration-cell {
        width: 100px;
    }

    .duration-badge {
        background: var(--primary-color);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .date-cell {
        width: 120px;
        font-size: 0.875rem;
        color: var(--medium-color);
    }

    .actions-cell {
        width: 150px;
    }

    /* Action Buttons */
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        background: #F8FAFC;
        padding: 1.5rem;
        border-radius: 12px;
        border: 1px solid var(--border-color);
    }

    .count-info h3 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.25rem;
    }

    .count-info p {
        font-size: 0.875rem;
        color: var(--medium-color);
    }

    .add-new-btn {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .add-new-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(29, 84, 108, 0.3);
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        text-decoration: none;
        min-width: 80px;
        justify-content: center;
    }

    .edit-btn {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .edit-btn:hover {
        background: #3b82f6;
        color: white;
    }

    .delete-btn {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .delete-btn:hover {
        background: #ef4444;
        color: white;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--medium-color);
    }

    .empty-icon {
        font-size: 3.5rem;
        margin-bottom: 1.5rem;
        opacity: 0.5;
    }

    .empty-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--dark-color);
    }

    .empty-text {
        font-size: 1rem;
        margin-bottom: 1.5rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    }

    /* Video Modal */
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

    /* Responsive */
    @media (max-width: 1024px) {
        .table-container {
            overflow-x: auto;
        }
        
        .videos-table {
            min-width: 900px;
        }
    }

    @media (max-width: 768px) {
        .container {
            padding: 0 1rem;
            margin: 1.5rem auto;
        }

        .section-card {
            padding: 1.5rem;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .page-title {
            font-size: 1.75rem;
        }

        .section-title {
            font-size: 1.5rem;
        }

        .header-actions {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }

        .add-new-btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 0 0.75rem;
        }

        .section-card {
            padding: 1.25rem;
        }

        .page-title {
            font-size: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
        }

        .videos-table td,
        .videos-table th {
            padding: 1rem;
        }

        .action-buttons {
            flex-direction: column;
            width: 100%;
        }

        .action-btn {
            width: 100%;
        }
    }
</style>

<div class="container">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Video Management</h1>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success">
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

    <!-- Main Content Card -->
    <div class="section-card">
        <div class="section-header">
            <h2 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                Videos List
            </h2>
        </div>

        <div class="header-actions">
            <div class="count-info">
                <h3>All Videos</h3>
                <p>Total {{ $videos->count() }} videos</p>
            </div>
            <a href="{{ route('videos.create') }}" class="add-new-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add New Video
            </a>
        </div>

        <!-- Videos Table -->
        <div class="table-container">
            @if($videos->count() > 0)
                <table class="videos-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Thumbnail</th>
                            <th>Title & Description</th>
                            <th>Duration</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($videos as $video)
                            @php
                                // Extract YouTube ID and get thumbnail
                                $youtubeId = null;
                                if ($video->url) {
                                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video->url, $matches);
                                    $youtubeId = $matches[1] ?? null;
                                }
                                
                                $thumbnailUrl = $youtubeId ? "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg" : 
                                                'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
                            @endphp
                            
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="thumbnail-cell">
                                    <div class="video-thumbnail">
                                        <img src="{{ $thumbnailUrl }}" 
                                             alt="{{ $video->title }}" 
                                             loading="lazy"
                                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                                        
                                        @if($video->url)
                                            <div class="play-overlay" 
                                                 onclick="playVideo('{{ $video->url }}', '{{ addslashes($video->title) }}', '{{ addslashes($video->description) }}')">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="title-cell">
                                    <div class="title-text">{{ $video->title }}</div>
                                    <div class="description-text">{{ Str::limit($video->description, 100) }}</div>
                                </td>
                                <td class="duration-cell">
                                    @if($video->duration)
                                        <span class="duration-badge">{{ $video->duration }}</span>
                                    @else
                                        <span style="color: var(--medium-color); font-size: 0.875rem;">-</span>
                                    @endif
                                </td>
                                <td class="date-cell">
                                    {{ $video->created_at->format('M d, Y') }}
                                </td>
                                <td class="actions-cell">
                                    <div class="action-buttons">
                                        <a href="{{ route('videos.edit', $video) }}" 
                                           class="action-btn edit-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('videos.destroy', $video) }}" 
                                              method="POST" 
                                              onsubmit="return confirmDelete('{{ addslashes($video->title) }}')"
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete-btn">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <div class="empty-icon">🎬</div>
                    <h3 class="empty-title">No Videos Found</h3>
                    <p class="empty-text">Get started by adding your first video.</p>
                </div>
            @endif
        </div>

        <!-- Pagination Info -->
        @if($videos->count() > 0)
            <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); text-align: center;">
                <p style="color: var(--medium-color); font-size: 0.875rem;">
                    Showing {{ $videos->count() }} of {{ $videos->count() }} videos
                </p>
            </div>
        @endif
    </div>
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
    function confirmDelete(title) {
        return confirm(`Are you sure you want to delete "${title}"?\nThis action cannot be undone.`);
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

        // Loading state for edit buttons
        const editButtons = document.querySelectorAll('.edit-btn');
        
        editButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const originalHTML = this.innerHTML;
                
                this.innerHTML = `
                    <svg class="animate-spin" width="16" height="16" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Loading...
                `;
                this.disabled = true;
            });
        });

        // Loading state for delete buttons
        const deleteForms = document.querySelectorAll('form[onsubmit^="return confirmDelete"]');
        
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('.delete-btn');
                if (button) {
                    const originalHTML = button.innerHTML;
                    
                    button.innerHTML = `
                        <svg class="animate-spin" width="16" height="16" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    `;
                    button.disabled = true;
                }
            });
        });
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