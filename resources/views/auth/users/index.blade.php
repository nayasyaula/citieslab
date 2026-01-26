@extends('auth.layouts.app')

@section('title', 'User Management')

@section('content')
<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">User Management</h1>
        <div>
            <a href="{{ route('users.create') }}" class="add-new-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add New User
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    <div class="alert-container">
        @if(session('success'))
        <div class="alert alert-success">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="alert-content">
                <div class="alert-title">Success!</div>
                <div class="alert-message">{{ session('success') }}</div>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
            <div class="alert-content">
                <div class="alert-title">Error!</div>
                <div class="alert-message">{{ session('error') }}</div>
            </div>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-error">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
            <div class="alert-content">
                <div class="alert-title">Please fix the following errors:</div>
                <div class="alert-message">
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Main Card -->
    <div class="section-card">
        <div class="section-header">
            <h2 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                Users List
            </h2>
        </div>

        <!-- Header Actions -->
        <div class="header-actions">
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-title">Total Users</div>
                    <div class="stat-value">{{ $users->count() }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Active</div>
                    <div class="stat-value active">{{ $users->where('is_active', true)->count() }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Inactive</div>
                    <div class="stat-value inactive">{{ $users->where('is_active', false)->count() }}</div>
                </div>
            </div>
            
            <div class="action-buttons">
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="filter-section">
            <div class="search-box">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" class="search-input" placeholder="Search users by name or email..." id="searchInput">
            </div>

            <div class="filter-group">
                <select class="filter-select" id="roleFilter">
                    <option value="">All Roles</option>
                    @foreach(\App\Models\User::ROLES as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>

                <select class="filter-select" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="filter-actions">
                <button class="filter-btn" id="applyFilters">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                    </svg>
                    Apply Filters
                </button>
                <button class="filter-btn" id="clearFilters">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Clear
                </button>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            @if($users->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
                <h3 class="empty-title">No Users Found</h3>
                <p class="empty-text">Get started by creating your first user.</p>
                <a href="{{ route('users.create') }}" class="add-new-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add New User
                </a>
            </div>
            @else
            <table class="users-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="user-details">
                                    <div class="user-name">
                                        {{ $user->name }}
                                        @if($user->id === auth()->id())
                                        <span class="badge-text">You</span>
                                        @endif
                                    </div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="role-badge role-{{ $user->role }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-{{ $user->is_active ? 'active' : 'inactive' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="actions-cell">
                            <div class="action-buttons">
                                <a href="{{ route('users.edit', $user->id) }}" class="action-btn edit-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                    Edit
                                </a>
                                
                                @if($user->id !== auth()->id())                                
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn delete-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>

<!-- JavaScript for interactive features -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle Status functionality
    document.querySelectorAll('.toggle-status-btn').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.dataset.id;
            const currentStatus = this.dataset.status;
            
            if (confirm(`Are you sure you want to ${currentStatus === 'active' ? 'deactivate' : 'activate'} this user?`)) {
                fetch(`/auth/users/${userId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to update status');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while updating status');
                });
            }
        });
    });

    // Filter functionality
    const applyFiltersBtn = document.getElementById('applyFilters');
    const clearFiltersBtn = document.getElementById('clearFilters');
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');

    function applyFilters() {
        const params = new URLSearchParams();
        
        if (searchInput.value) {
            params.set('search', searchInput.value);
        }
        
        if (roleFilter.value) {
            params.set('role', roleFilter.value);
        }
        
        if (statusFilter.value) {
            params.set('status', statusFilter.value);
        }
        
        window.location.href = window.location.pathname + '?' + params.toString();
    }

    function clearFilters() {
        searchInput.value = '';
        roleFilter.value = '';
        statusFilter.value = '';
        window.location.href = window.location.pathname;
    }

    if (applyFiltersBtn) {
        applyFiltersBtn.addEventListener('click', applyFilters);
    }

    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', clearFilters);
    }

    // Allow Enter key in search input to apply filters
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });
    }

    // Check for existing filter values in URL
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('search')) {
        searchInput.value = urlParams.get('search');
    }
    
    if (urlParams.has('role')) {
        roleFilter.value = urlParams.get('role');
    }
    
    if (urlParams.has('status')) {
        statusFilter.value = urlParams.get('status');
    }
});
</script>

<!-- Include your existing style here -->
    <style>
        /* ===== CSS VARIABLES ===== */
        :root {
            --primary-color: #1D546C;
            --secondary-color: #1A3D64;
            --accent-color: #2A9D8F;
            --success-color: #16a34a;
            --success-bg: rgba(56, 161, 105, 0.15);
            --danger-color: #dc2626;
            --danger-bg: rgba(239, 68, 68, 0.15);
            --warning-color: #d97706;
            --warning-bg: rgba(245, 158, 11, 0.15);
            --info-color: #2563eb;
            --info-bg: rgba(59, 130, 246, 0.15);
            --text-dark: #2d3748;
            --text-medium: #4a5568;
            --text-light: #718096;
            --bg-light: #f7fafc;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --transition: all 0.3s ease;
        }

        /* ===== BASE STYLES ===== */
        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--primary-color);
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }

        /* ===== ALERT MESSAGES ===== */
        .alert-container {
            margin-bottom: 2rem;
        }

        .alert {
            padding: 1rem 1.25rem;
            border-radius: var(--radius-md);
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
            border-left: 4px solid transparent;
        }

        .alert-success {
            background-color: var(--success-bg);
            border: 1px solid var(--success-color);
            border-left-color: var(--success-color);
            color: var(--success-color);
        }

        .alert-error {
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-color);
            border-left-color: var(--danger-color);
            color: var(--danger-color);
        }

        .alert-info {
            background-color: var(--info-bg);
            border: 1px solid var(--info-color);
            border-left-color: var(--info-color);
            color: var(--info-color);
        }

        .alert-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        .alert-content {
            flex: 1;
        }

        .alert-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
            font-size: 1rem;
        }

        .alert-message {
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .alert-message ul {
            margin: 0;
            padding-left: 1.25rem;
        }

        .alert-message li {
            margin-bottom: 0.25rem;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== MAIN CARD ===== */
        .section-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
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
            background: linear-gradient(135deg, var(--color-secondary) 100%);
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
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 0;
        }

        .section-title svg {
            width: 28px;
            height: 28px;
            color: var(--primary-color);
        }

        /* ===== HEADER ACTIONS ===== */
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .stats-container {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .stat-card {
            background: white;
            padding: 1.25rem 1.5rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            min-width: 150px;
            flex: 1;
        }

        .stat-title {
            font-size: 0.75rem;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary-color);
            line-height: 1;
        }

        .stat-value.active {
            color: var(--success-color);
        }

        .stat-value.inactive {
            color: var(--danger-color);
        }

        .stat-value.trashed {
            color: var(--text-light);
        }

        .add-new-btn {
            background: linear-gradient(135deg, var(--color-secondary) 100%);
            color: white;
            padding: 0.875rem 1.75rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 0.875rem;
            white-space: nowrap;
        }

        .add-new-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(29, 84, 108, 0.3);
        }

        .add-new-btn svg {
            width: 18px;
            height: 18px;
        }

        /* ===== SEARCH AND FILTERS ===== */
        .filter-section {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
            align-items: center;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 2.75rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            font-size: 0.875rem;
            transition: var(--transition);
            background: white;
            color: var(--text-dark);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(29, 84, 108, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            width: 18px;
            height: 18px;
        }

        .filter-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .filter-select {
            padding: 0.875rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            font-size: 0.875rem;
            background: white;
            color: var(--text-dark);
            min-width: 140px;
            cursor: pointer;
            transition: var(--transition);
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23718096'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1rem;
            padding-right: 2.5rem;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(29, 84, 108, 0.1);
        }

        .filter-actions {
            display: flex;
            gap: 0.5rem;
        }

        .filter-btn {
            padding: 0.875rem 1.25rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            background: white;
            color: var(--text-dark);
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        .filter-btn:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .filter-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .filter-btn svg {
            width: 16px;
            height: 16px;
        }

        /* ===== TABLE CONTAINER ===== */
        .table-container {
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
        }

        .users-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.875rem;
        }

        .users-table thead {
            background: linear-gradient(135deg, var(--color-secondary) 100%);
        }

        .users-table th {
            padding: 1.25rem 1.5rem;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: none;
        }

        .users-table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.2s ease;
        }

        .users-table tbody tr:last-child {
            border-bottom: none;
        }

        .users-table tbody tr:hover {
            background-color: rgba(29, 84, 108, 0.02);
        }

        .users-table td {
            padding: 1.25rem 1.5rem;
            color: var(--text-medium);
            vertical-align: middle;
            border: none;
        }

        /* ===== USER INFO ===== */
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-details {
            flex: 1;
            min-width: 0;
        }

        .user-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .user-email {
            font-size: 0.75rem;
            color: var(--text-light);
            word-break: break-all;
        }

        /* ===== BADGES ===== */
        .role-badge,
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.375rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            gap: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .role-super_admin {
            background: linear-gradient(135deg, #7C3AED 0%, #5B21B6 100%);
            color: white;
        }

        .role-admin {
            background: linear-gradient(135deg, #1E40AF 0%, #1E3A8A 100%);
            color: white;
        }

        .role-editor {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: white;
        }

        .role-author {
            background: linear-gradient(135deg, #D97706 0%, #B45309 100%);
            color: white;
        }

        .role-user {
            background: linear-gradient(135deg, #4B5563 0%, #374151 100%);
            color: white;
        }

        .status-active {
            background-color: var(--success-bg);
            color: var(--success-color);
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-inactive {
            background-color: var(--danger-bg);
            color: var(--danger-color);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .badge-text {
            background: rgba(245, 158, 11, 0.15);
            color: #d97706;
            padding: 0.125rem 0.5rem;
            border-radius: 4px;
            font-size: 0.625rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* ===== DATE CELLS ===== */
        .date-cell {
            font-size: 0.75rem;
            color: var(--text-dark);
        }

        .date-label {
            display: block;
            margin-bottom: 0.25rem;
            color: var(--text-light);
            font-size: 0.625rem;
            font-weight: 500;
        }

        /* ===== ACTION BUTTONS ===== */
        .actions-cell {
            min-width: 220px;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.375rem;
        }

        .action-btn {
            padding: 0.5rem 0.875rem;
            border-radius: var(--radius-sm);
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            text-decoration: none;
            min-width: 80px;
            justify-content: center;
        }

        .action-btn svg {
            width: 14px;
            height: 14px;
        }

        .view-btn {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .view-btn:hover {
            background-color: #10b981;
            color: white;
        }

        .edit-btn {
            background-color: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .edit-btn:hover {
            background-color: #3b82f6;
            color: white;
        }

        .delete-btn {
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .delete-btn:hover {
            background-color: #ef4444;
            color: white;
        }

        .restore-btn {
            background-color: rgba(56, 161, 105, 0.1);
            color: #38a169;
            border: 1px solid rgba(56, 161, 105, 0.2);
        }

        .restore-btn:hover {
            background-color: #38a169;
            color: white;
        }

        .force-delete-btn {
            background-color: rgba(124, 58, 237, 0.1);
            color: #7c3aed;
            border: 1px solid rgba(124, 58, 237, 0.2);
        }

        .force-delete-btn:hover {
            background-color: #7c3aed;
            color: white;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: var(--text-light);
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .empty-text {
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            max-width: 350px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.5;
        }

        /* ===== PAGINATION ===== */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
            flex-wrap: wrap;
            gap: 1rem;
        }

        .pagination-info {
            font-size: 0.75rem;
            color: var(--text-light);
            font-weight: 500;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .pagination-link {
            padding: 0.5rem 0.75rem;
            border-radius: var(--radius-sm);
            text-decoration: none;
            color: var(--text-dark);
            border: 1px solid var(--border-color);
            transition: var(--transition);
            font-size: 0.75rem;
            min-width: 36px;
            text-align: center;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pagination-link:hover:not(.disabled) {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .pagination-link.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            font-weight: 600;
        }

        .pagination-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .pagination-link svg {
            width: 14px;
            height: 14px;
        }

        /* ===== FORM STYLES ===== */
        .inline {
            display: inline;
        }

        form.inline {
            display: inline-block;
            margin: 0;
            padding: 0;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1280px) {
            .container {
                max-width: 95%;
            }
        }

        @media (max-width: 1024px) {
            .table-container {
                overflow-x: auto;
            }

            .users-table {
                min-width: 1000px;
            }

            .stats-container {
                width: 100%;
            }

            .stat-card {
                min-width: calc(25% - 1.125rem);
            }
        }

        @media (max-width: 768px) {
            .container {
                margin: 1.5rem auto;
                padding: 0 0.75rem;
            }

            .section-card {
                padding: 1.5rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .section-title {
                font-size: 1.25rem;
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

            .filter-section {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                min-width: auto;
            }

            .filter-group {
                width: 100%;
            }

            .filter-select {
                flex: 1;
                min-width: 0;
            }

            .filter-actions {
                width: 100%;
                justify-content: stretch;
            }

            .filter-btn {
                flex: 1;
                justify-content: center;
            }

            .pagination-container {
                flex-direction: column;
                align-items: stretch;
                gap: 1rem;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 0.5rem;
            }

            .section-card {
                padding: 1.25rem;
            }

            .page-title {
                font-size: 1.25rem;
            }

            .section-title {
                font-size: 1rem;
            }

            .users-table td,
            .users-table th {
                padding: 1rem;
            }

            .user-info {
                gap: 0.75rem;
            }

            .stat-card {
                min-width: calc(50% - 0.75rem);
            }

            .stat-value {
                font-size: 1.5rem;
            }

            .actions-cell {
                min-width: auto;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
                min-width: auto;
            }
        }
    </style>
@endsection