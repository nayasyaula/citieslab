{{-- resources/views/admin/contact/index.blade.php --}}
@extends('auth.layouts.app')

@section('title', 'Contact Settings')

@section('content')
    <style>
        :root {
            --primary-color: #1D546C;
            --secondary-color: #1A3D64;
            --success-color: #22543D;
            --success-bg: #C6F6D5;
            --danger-color: #742A2A;
            --danger-bg: #FED7D7;
            --info-color: #2A4365;
            --info-bg: #BEE3F8;
            --edit-color: #3182CE;
            --edit-hover: #2C6CB0;
            --delete-color: #F56565;
            --delete-hover: #E53E3E;
            --text-dark: #2D3748;
            --text-muted: #718096;
            --border-color: #E2E8F0;
            --hover-bg: #F7FAFC;
        }

        .contact-container {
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
        }

        /* Section Cards */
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
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 5px 0 0 5px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title svg {
            width: 24px;
            height: 24px;
            color: var(--primary-color);
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label svg {
            width: 18px;
            height: 18px;
            color: var(--primary-color);
        }

        .required::after {
            content: '*';
            color: var(--danger-color);
            margin-left: 0.25rem;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(29, 84, 108, 0.1);
            background: white;
        }

        .form-control::placeholder {
            color: #A0AEC0;
        }

        .help-text {
            font-size: 0.875rem;
            color: #718096;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .help-text svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        /* Contact Info Items */
        .contact-info-item {
            background: var(--hover-bg);
            border-radius: 14px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .contact-info-item:hover {
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .contact-info-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .contact-info-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* Social Media Items */
        .social-item {
            background: var(--hover-bg);
            border-radius: 14px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .social-item:hover {
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .social-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .social-item-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .social-item-icon {
            width: 40px;
            height: 40px;
            background: var(--hover-bg);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
        }

        .remove-social-btn {
            background: rgba(229, 62, 62, 0.1);
            color: var(--danger-color);
            border: 1px solid rgba(229, 62, 62, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .remove-social-btn:hover {
            background: var(--danger-color);
            color: white;
        }

        .add-social-btn {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .add-social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(29, 84, 108, 0.3);
        }

        /* Map Section */
        .map-settings {
            margin-top: 1rem;
        }

        .map-container {
            width: 100%;
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .map-input-group {
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
        }

        /* Social Media Selector */
        .social-selector {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-option {
            border: 2px solid #E2E8F0;
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .social-option:hover {
            border-color: var(--primary-color);
            background: rgba(29, 84, 108, 0.05);
        }

        .social-option.selected {
            border-color: var(--primary-color);
            background: rgba(29, 84, 108, 0.1);
        }

        .social-option-icon {
            width: 40px;
            height: 40px;
            margin: 0 auto 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .social-option-name {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.9rem;
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid var(--border-color);
        }

        .btn {
            padding: 1rem 2.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            min-width: 160px;
        }

        .btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 2px solid #E2E8F0;
        }

        .btn-cancel:hover {
            background: #F7FAFC;
            border-color: var(--text-dark);
            transform: translateY(-2px);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            box-shadow: 0 8px 25px rgba(29, 84, 108, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(29, 84, 108, 0.4);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        /* Grid Layouts */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        /* Alert Messages */
        .alert {
            padding: 1.25rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            border: 1px solid transparent;
        }

        .alert-success {
            background: rgba(56, 161, 105, 0.1);
            color: #065f46;
            border-color: rgba(56, 161, 105, 0.3);
        }

        .alert-error {
            background: rgba(229, 62, 62, 0.1);
            color: #991b1b;
            border-color: rgba(229, 62, 62, 0.3);
        }

        .alert svg {
            width: 1.5rem;
            height: 1.5rem;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .section-card {
                padding: 1.75rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .section-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .map-container {
                height: 300px;
            }
        }

        @media (max-width: 480px) {
            .section-card {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.75rem;
            }

            .form-control {
                padding: 0.875rem 1rem;
            }

            .map-container {
                height: 250px;
            }
        }
    </style>

    <div class="contact-container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Contact Settings</h1>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <form action="{{ route('admin.contact.update') }}" method="POST" enctype="multipart/form-data" id="contact-form">
            @csrf
            @method('PUT')

            <!-- Contact Information -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        Contact Information
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- Address -->
                    <div class="contact-info-item">
                        <div class="contact-info-header">
                            <div class="contact-info-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Address
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Address Line 1</label>
                            <input type="text" name="address_line1"
                                value="{{ old('address_line1', $contactData->address_line1 ?? 'Jalan Guntur No 9, Bogor Tengah') }}"
                                class="form-control" placeholder="Street address" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Address Line 2</label>
                            <input type="text" name="address_line2"
                                value="{{ old('address_line2', $contactData->address_line2 ?? 'Kota Bogor. 16128') }}"
                                class="form-control" placeholder="City, State, ZIP" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-info-item">
                        <div class="contact-info-header">
                            <div class="contact-info-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                Email Addresses
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label required">Primary Email</label>
                                <input type="email" name="email_primary"
                                    value="{{ old('email_primary', $contactData->email_primary ?? 'citieslab@nuadvisory.id') }}"
                                    class="form-control" placeholder="primary@example.com" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Secondary Email</label>
                                <input type="email" name="email_secondary"
                                    value="{{ old('email_secondary', $contactData->email_secondary ?? 'nua.citieslab@gmail.com') }}"
                                    class="form-control" placeholder="secondary@example.com">
                            </div>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="contact-info-item">
                        <div class="contact-info-header">
                            <div class="contact-info-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                Phone Number
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Phone Number</label>
                            <input type="tel" name="phone_number"
                                value="{{ old('phone_number', $contactData->phone_number ?? '+62 51 8365701') }}"
                                class="form-control" placeholder="+62 123 456 7890" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        Map Settings
                    </div>
                </div>

                <div class="map-settings">
                    <!-- Map Preview -->
                    <div id="map-preview-container"
                        style="'display: none;'">
                        @if (
                            $mapEmbedUrl =
                                $contactData->map_embed_url ??
                                'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.952912260219!2d106.79782757583244!3d-6.597539793447922!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c5a8e2c89d2f%3A0x363a8d3618df33e0!2sJalan%20Guntur%20No.9%2C%20RT.01%2FRW.07%2C%20Baranangsiang%2C%20Kec.%20Bogor%20Tim.%2C%20Kota%20Bogor%2C%20Jawa%20Barat%2016143!5e0!3m2!1sen!2sid!4v1694761234567!5m2!1sen!2sid')
                            <div class="map-container">
                                <iframe src="{{ $mapEmbedUrl }}" width="100%" height="100%" style="border:0;"
                                    allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        @endif
                    </div>

                    <!-- Map Embed URL Input -->
                    <div class="map-input-group">
                        <div class="form-group">
                            <label class="form-label" for="map_embed_url">Google Maps Embed URL</label>
                            <input type="url" id="map_embed_url" name="map_embed_url" class="form-control"
                                placeholder="https://www.google.com/maps/embed?pb=..."
                                value="{{ old('map_embed_url', $contactData->map_embed_url ?? '') }}">
                            <div class="help-text">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Get embed URL from Google Maps → Share → Embed a map
                            </div>
                        </div>

                        <!-- Optional: Coordinates -->
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label" for="latitude">Latitude</label>
                                <input type="text" id="latitude" name="latitude" class="form-control"
                                    value="{{ old('latitude', $contactData->latitude ?? '-6.597540') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="longitude">Longitude</label>
                                <input type="text" id="longitude" name="longitude" class="form-control"
                                    value="{{ old('longitude', $contactData->longitude ?? '106.800000') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                        Social Media
                    </div>
                    <button type="button" class="add-social-btn" onclick="addSocialMedia()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Social Media
                    </button>
                </div>

                <div id="social-media-container">
                    @php
                        $socialMedia = $contactData->social_media ?? [];
                        if (is_string($socialMedia)) {
                            $socialMedia = json_decode($socialMedia, true) ?? [];
                        }

                        // Default social media jika tidak ada data
                        if (empty($socialMedia)) {
                            $socialMedia = [
                                [
                                    'platform' => 'instagram',
                                    'name' => 'Instagram',
                                    'handle' => '@citieslab',
                                    'url' => 'https://instagram.com/citieslab',
                                ],
                                [
                                    'platform' => 'linkedin',
                                    'name' => 'LinkedIn',
                                    'handle' => 'CitiesLab',
                                    'url' => 'https://linkedin.com/company/citieslab',
                                ],
                                [
                                    'platform' => 'youtube',
                                    'name' => 'YouTube',
                                    'handle' => 'CitiesLab Channel',
                                    'url' => 'https://youtube.com/@citieslab',
                                ],
                            ];
                        }
                    @endphp

                    @foreach ($socialMedia as $index => $social)
                        <div class="social-item" data-index="{{ $index }}">
                            <div class="social-item-header">
                                <div class="social-item-title">
                                    <div class="social-item-icon">
                                        @if (($social['platform'] ?? '') === 'instagram')
                                            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                                <path
                                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z" />
                                            </svg>
                                        @elseif(($social['platform'] ?? '') === 'linkedin')
                                            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                                <path
                                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                            </svg>
                                        @elseif(($social['platform'] ?? '') === 'youtube')
                                            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                                <path
                                                    d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                            </svg>
                                        @elseif(($social['platform'] ?? '') === 'facebook')
                                            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                                <path
                                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                            </svg>
                                        @elseif(($social['platform'] ?? '') === 'twitter')
                                            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                                <path
                                                    d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.213c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                            </svg>
                                        @else
                                            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                                <path
                                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                                            </svg>
                                        @endif
                                    </div>
                                    {{ $social['name'] ?? 'Social Media' }}
                                </div>
                                @if ($index > 0)
                                    <button type="button" class="remove-social-btn"
                                        onclick="removeSocialMedia({{ $index }})">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Remove
                                    </button>
                                @endif
                            </div>

                            <div class="social-selector" style="display: none;"
                                id="social-platform-{{ $index }}">
                                <div class="social-option {{ ($social['platform'] ?? '') === 'instagram' ? 'selected' : '' }}"
                                    data-platform="instagram" onclick="selectPlatform({{ $index }}, 'instagram')">
                                    <div class="social-option-icon">
                                        <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                            <path
                                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z" />
                                        </svg>
                                    </div>
                                    <div class="social-option-name">Instagram</div>
                                </div>

                                <div class="social-option {{ ($social['platform'] ?? '') === 'linkedin' ? 'selected' : '' }}"
                                    data-platform="linkedin" onclick="selectPlatform({{ $index }}, 'linkedin')">
                                    <div class="social-option-icon">
                                        <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                            <path
                                                d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                        </svg>
                                    </div>
                                    <div class="social-option-name">LinkedIn</div>
                                </div>

                                <div class="social-option {{ ($social['platform'] ?? '') === 'youtube' ? 'selected' : '' }}"
                                    data-platform="youtube" onclick="selectPlatform({{ $index }}, 'youtube')">
                                    <div class="social-option-icon">
                                        <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                            <path
                                                d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                        </svg>
                                    </div>
                                    <div class="social-option-name">YouTube</div>
                                </div>

                                <div class="social-option {{ ($social['platform'] ?? '') === 'facebook' ? 'selected' : '' }}"
                                    data-platform="facebook" onclick="selectPlatform({{ $index }}, 'facebook')">
                                    <div class="social-option-icon">
                                        <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                            <path
                                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                        </svg>
                                    </div>
                                    <div class="social-option-name">Facebook</div>
                                </div>

                                <div class="social-option {{ ($social['platform'] ?? '') === 'twitter' ? 'selected' : '' }}"
                                    data-platform="twitter" onclick="selectPlatform({{ $index }}, 'twitter')">
                                    <div class="social-option-icon">
                                        <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                            <path
                                                d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.213c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                        </svg>
                                    </div>
                                    <div class="social-option-name">Twitter</div>
                                </div>
                            </div>

                            <input type="hidden" name="social_media[{{ $index }}][platform]"
                                value="{{ $social['platform'] ?? '' }}" class="platform-input">

                            <div class="form-group">
                                <label class="form-label required">Display Name</label>
                                <input type="text" name="social_media[{{ $index }}][name]"
                                    value="{{ $social['name'] ?? '' }}" class="form-control"
                                    placeholder="e.g., Instagram" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label required">Username/Handle</label>
                                <input type="text" name="social_media[{{ $index }}][handle]"
                                    value="{{ $social['handle'] ?? '' }}" class="form-control"
                                    placeholder="e.g., @citieslab" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label required">Profile URL</label>
                                <input type="url" name="social_media[{{ $index }}][url]"
                                    value="{{ $social['url'] ?? '' }}" class="form-control"
                                    placeholder="https://instagram.com/citieslab" required>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="btn-group">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-cancel">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Cancel
                </a>
                <button type="submit" class="btn btn-submit" id="submit-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Contact Page
                </button>
            </div>
        </form>
    </div>

    <script>
        let socialMediaCount = {{ count($socialMedia) }};

        function addSocialMedia() {
            const container = document.getElementById('social-media-container');
            const template = `
            <div class="social-item" data-index="${socialMediaCount}">
                <div class="social-item-header">
                    <div class="social-item-title">
                        <div class="social-item-icon">
                            <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                        </div>
                        New Social Media
                    </div>
                    <button type="button" class="remove-social-btn" onclick="removeSocialMedia(${socialMediaCount})">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Remove
                    </button>
                </div>
                
                <div class="social-selector" id="social-platform-${socialMediaCount}">
                    <div class="social-option" data-platform="instagram" onclick="selectPlatform(${socialMediaCount}, 'instagram')">
                        <div class="social-option-icon">
                            <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/>
                            </svg>
                        </div>
                        <div class="social-option-name">Instagram</div>
                    </div>
                    
                    <div class="social-option" data-platform="linkedin" onclick="selectPlatform(${socialMediaCount}, 'linkedin')">
                        <div class="social-option-icon">
                            <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </div>
                        <div class="social-option-name">LinkedIn</div>
                    </div>
                    
                    <div class="social-option" data-platform="youtube" onclick="selectPlatform(${socialMediaCount}, 'youtube')">
                        <div class="social-option-icon">
                            <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </div>
                        <div class="social-option-name">YouTube</div>
                    </div>
                </div>
                
                <input type="hidden" name="social_media[${socialMediaCount}][platform]" value="" class="platform-input">
                
                <div class="form-group">
                    <label class="form-label required">Display Name</label>
                    <input type="text" 
                           name="social_media[${socialMediaCount}][name]" 
                           class="form-control" 
                           placeholder="e.g., Instagram"
                           required>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Username/Handle</label>
                    <input type="text" 
                           name="social_media[${socialMediaCount}][handle]" 
                           class="form-control" 
                           placeholder="e.g., @citieslab"
                           required>
                </div>
                
                <div class="form-group">
                    <label class="form-label required">Profile URL</label>
                    <input type="url" 
                           name="social_media[${socialMediaCount}][url]" 
                           class="form-control" 
                           placeholder="https://instagram.com/citieslab"
                           required>
                </div>
            </div>
        `;

            container.insertAdjacentHTML('beforeend', template);
            socialMediaCount++;
        }

        function removeSocialMedia(index) {
            const element = document.querySelector(`.social-item[data-index="${index}"]`);
            if (element && confirm('Are you sure you want to remove this social media?')) {
                element.remove();
            }
        }

        function selectPlatform(index, platform) {
            const container = document.querySelector(`.social-item[data-index="${index}"]`);
            const platformInput = container.querySelector('.platform-input');
            const socialIcon = container.querySelector('.social-item-icon');
            const socialTitle = container.querySelector('.social-item-title span');

            // Update hidden input
            platformInput.value = platform;

            // Update icon based on platform
            let iconSvg = '';
            let platformName = '';

            switch (platform) {
                case 'instagram':
                    iconSvg = `<svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/>
                    </svg>`;
                    platformName = 'Instagram';
                    break;
                case 'linkedin':
                    iconSvg = `<svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>`;
                    platformName = 'LinkedIn';
                    break;
                case 'youtube':
                    iconSvg = `<svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>`;
                    platformName = 'YouTube';
                    break;
            }

            socialIcon.innerHTML = iconSvg;
            if (socialTitle) {
                socialTitle.textContent = platformName;
            }

            // Hide selector
            const selector = document.getElementById(`social-platform-${index}`);
            if (selector) {
                selector.style.display = 'none';
            }

            // Auto-fill URL based on platform
            const urlInput = container.querySelector('input[name*="[url]"]');
            const handleInput = container.querySelector('input[name*="[handle]"]');
            const nameInput = container.querySelector('input[name*="[name]"]');

            if (handleInput && handleInput.value && urlInput && !urlInput.value) {
                let baseUrl = '';
                switch (platform) {
                    case 'instagram':
                        baseUrl = 'https://instagram.com/';
                        if (nameInput) nameInput.value = nameInput.value || 'Instagram';
                        break;
                    case 'linkedin':
                        baseUrl = 'https://linkedin.com/company/';
                        if (nameInput) nameInput.value = nameInput.value || 'LinkedIn';
                        break;
                    case 'youtube':
                        baseUrl = 'https://youtube.com/';
                        if (nameInput) nameInput.value = nameInput.value || 'YouTube';
                        break;
                }

                // Remove @ from handle if present
                let cleanHandle = handleInput.value.replace(/^@/, '');
                urlInput.value = baseUrl + cleanHandle;
            }
        }

        // Form submission
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Updating...
            `;
        });
    </script>
@endsection
