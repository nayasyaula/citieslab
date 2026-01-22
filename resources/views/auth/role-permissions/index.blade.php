@extends('auth.layouts.app')

@section('title', 'Role Permissions Management - CITIESLAB')

@section('content')
    <style>
        :root {
            --primary-color: #1D546C;
            --secondary-color: #1A3D64;
            --accent-color: #2A9D8F;
            --success-color: #16a34a;
            --warning-color: #d97706;
            --danger-color: #dc2626;
            --info-color: #2563eb;
            --text-dark: #2D3748;
            --text-muted: #718096;
            --border-color: #E2E8F0;
            --hover-bg: #F7FAFC;
            --card-bg: #FFFFFF;
            --sidebar-bg: #F8FAFC;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
            --gradient-primary: linear-gradient(135deg, #1D546C 0%, #1A3D64 100%);
            --gradient-accent: linear-gradient(135deg, #2A9D8F 0%, #238C7F 100%);
        }

        .container {
            max-width: 1800px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 3px solid var(--primary-color);
        }

        .page-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--primary-color);
            margin: 0;
            position: relative;
            padding-left: 1rem;
        }

        .page-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 70%;
            background: var(--gradient-primary);
            border-radius: 2px;
        }

        /* Main Layout */
        .permissions-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 2.5rem;
            min-height: calc(100vh - 200px);
        }

        /* Roles Sidebar */
        .roles-sidebar {
            background: var(--card-bg);
            border-radius: 18px;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            height: fit-content;
            position: sticky;
            top: 2rem;
        }

        .sidebar-header {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--border-color);
        }

        .sidebar-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-title svg {
            width: 24px;
            height: 24px;
            color: var(--primary-color);
        }

        .sidebar-description {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* Roles List */
        .roles-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .role-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
            background: var(--sidebar-bg);
            border: 2px solid transparent;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .role-item:hover {
            background: white;
            border-color: var(--border-color);
            transform: translateX(5px);
            box-shadow: var(--shadow-md);
        }

        .role-item.active {
            background: white;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(29, 84, 108, 0.1);
        }

        .role-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--gradient-primary);
        }

        .role-info {
            flex: 1;
        }

        .role-name {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .role-name svg {
            width: 16px;
            height: 16px;
            color: var(--accent-color);
        }

        .role-description {
            font-size: 0.85rem;
            color: var(--text-muted);
            line-height: 1.4;
        }

        .role-stats {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.25rem;
        }

        .role-level {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            background: var(--gradient-primary);
            color: white;
        }

        .role-users {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Add Role Button */
        .add-role-btn {
            width: 100%;
            padding: 1rem 1.5rem;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 1.5rem;
            box-shadow: 0 4px 20px rgba(29, 84, 108, 0.3);
        }

        .add-role-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(29, 84, 108, 0.4);
        }

        .add-role-btn:active {
            transform: translateY(0);
        }

        /* Permissions Panel */
        .permissions-panel {
            background: var(--card-bg);
            border-radius: 18px;
            padding: 2.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            min-height: 600px;
        }

        .panel-header {
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--border-color);
        }

        .panel-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 1rem 0;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .panel-title svg {
            width: 28px;
            height: 28px;
            color: var(--primary-color);
            background: rgba(29, 84, 108, 0.1);
            padding: 6px;
            border-radius: 10px;
        }

        .role-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .role-actions {
            display: flex;
            gap: 1rem;
        }

        .action-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            font-size: 0.95rem;
        }

        .edit-btn {
            background: rgba(59, 130, 246, 0.1);
            color: #2563eb;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .edit-btn:hover {
            background: #2563eb;
            color: white;
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .delete-btn:hover {
            background: #dc2626;
            color: white;
        }

        .view-btn {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .view-btn:hover {
            background: #10b981;
            color: white;
        }

        .save-btn {
            background: var(--gradient-accent);
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-weight: 600;
            box-shadow: 0 4px 20px rgba(42, 157, 143, 0.3);
        }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(42, 157, 143, 0.4);
        }

        .save-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Permissions Groups */
        .permissions-groups {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
        }

        .permission-group {
            background: var(--sidebar-bg);
            border-radius: 16px;
            padding: 2rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .permission-group:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-md);
        }

        .group-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .group-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .group-title svg {
            width: 20px;
            height: 20px;
        }

        .select-all {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .select-all:hover {
            color: var(--primary-color);
        }

        .select-all input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        /* Permissions List */
        .permissions-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1rem;
        }

        .permission-item {
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.2s ease;
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .permission-item:hover {
            border-color: var(--accent-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .permission-checkbox {
            flex-shrink: 0;
            margin-top: 0.25rem;
        }

        .permission-checkbox input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            border-radius: 6px;
            border: 2px solid var(--border-color);
            transition: all 0.2s ease;
        }

        .permission-checkbox input[type="checkbox"]:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .permission-info {
            flex: 1;
        }

        .permission-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .permission-description {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.5;
        }

        .permission-slug {
            display: inline-block;
            font-size: 0.75rem;
            color: var(--accent-color);
            background: rgba(42, 157, 143, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            margin-top: 0.5rem;
            font-family: monospace;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            color: var(--text-muted);
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            opacity: 0.5;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .empty-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .empty-text {
            font-size: 1.125rem;
            margin-bottom: 2rem;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        /* Loading State */
        .loading-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4rem 2rem;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid var(--border-color);
            border-top-color: var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1.5rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 1rem;
            animation: fadeIn 0.3s ease;
        }

        .modal {
            background: white;
            border-radius: 18px;
            padding: 2.5rem;
            max-width: 500px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--border-color);
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(29, 84, 108, 0.1);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
        }

        /* Toast Notifications */
        .toast {
            position: fixed;
            top: 2rem;
            right: 2rem;
            background: white;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            box-shadow: var(--shadow-lg);
            border-left: 5px solid;
            display: flex;
            align-items: center;
            gap: 1rem;
            z-index: 1001;
            animation: slideInRight 0.3s ease;
            max-width: 400px;
        }

        .toast-success {
            border-left-color: var(--success-color);
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(34, 197, 94, 0.05) 100%);
        }

        .toast-error {
            border-left-color: var(--danger-color);
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
        }

        .toast-icon {
            width: 24px;
            height: 24px;
        }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
            font-size: 1.1rem;
        }

        .toast-message {
            font-size: 0.95rem;
            color: var(--text-muted);
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .permissions-layout {
                grid-template-columns: 1fr;
            }
            
            .roles-sidebar {
                position: static;
            }
            
            .permissions-list {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
                margin: 1.5rem auto;
            }
            
            .page-title {
                font-size: 1.75rem;
            }
            
            .permissions-panel {
                padding: 1.75rem;
            }
            
            .permission-group {
                padding: 1.5rem;
            }
            
            .permissions-list {
                grid-template-columns: 1fr;
            }
            
            .role-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .role-actions {
                width: 100%;
                justify-content: flex-start;
            }
            
            .modal {
                padding: 1.75rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 0.75rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .permissions-panel {
                padding: 1.25rem;
            }
            
            .permission-group {
                padding: 1.25rem;
            }
            
            .action-btn {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
            }
        }
    </style>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Role Permissions Management</h1>
            <div class="header-breadcrumb">
                <span class="text-gray-600">Super Admin Dashboard</span>
                <span class="mx-2">/</span>
                <span class="font-semibold text-primary-color">Access Control</span>
            </div>
        </div>

        <!-- Main Layout -->
        <div class="permissions-layout" x-data="permissionManager()">
            <!-- Roles Sidebar -->
            <div class="roles-sidebar">
                <div class="sidebar-header">
                    <h2 class="sidebar-title">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 3.75V21m-4.5-7.5V21m-9-11.25V21" />
                        </svg>
                        System Roles
                    </h2>
                    <p class="sidebar-description">
                        Select a role to manage its permissions. Higher level roles have more privileges.
                    </p>
                </div>

                <div class="roles-list">
                    @foreach($roles as $role)
                        <div 
                            class="role-item {{ $loop->first ? 'active' : '' }}" 
                            @click="selectRole({{ $role->id }})"
                            :class="{ 'active': selectedRoleId === {{ $role->id }} }"
                        >
                            <div class="role-info">
                                <h4 class="role-name">
                                    @if($role->is_system)
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    @endif
                                    {{ $role->name }}
                                </h4>
                                <p class="role-description">{{ $role->description }}</p>
                            </div>
                            <div class="role-stats">
                                <span class="role-level">Level {{ $role->level }}</span>
                                <span class="role-users">{{ $role->users_count ?? 0 }} users</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                @can('create_roles')
                    <button 
                        class="add-role-btn"
                        @click="showCreateModal = true"
                    >
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Create New Role
                    </button>
                @endcan
            </div>

            <!-- Permissions Panel -->
            <div class="permissions-panel">
                <div class="panel-header">
                    <div x-show="loading" class="loading-state">
                        <div class="loading-spinner"></div>
                        <p>Loading permissions...</p>
                    </div>

                    <div x-show="!loading && selectedRole" x-cloak>
                        <h2 class="panel-title">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span x-text="selectedRole.name"></span> Permissions
                        </h2>
                        
                        <div class="role-header">
                            <div>
                                <p class="text-gray-600" x-text="selectedRole.description"></p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Level: <span x-text="selectedRole.level" class="font-semibold"></span> • 
                                    Users: <span x-text="selectedRole.users_count" class="font-semibold"></span>
                                    <template x-if="selectedRole.is_system">
                                        • <span class="text-blue-600 font-semibold">System Role</span>
                                    </template>
                                </p>
                            </div>
                            
                            <div class="role-actions">
                                <a 
                                    :href="'/role-permissions/' + selectedRole.id" 
                                    class="action-btn view-btn"
                                >
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    View Details
                                </a>
                                
                                @can('edit_roles')
                                    <button 
                                        class="action-btn edit-btn"
                                        @click="showEditModal = true"
                                        :disabled="selectedRole.is_system && !hasSuperAdmin"
                                    >
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit Role
                                    </button>
                                @endcan
                                
                                @can('delete_roles')
                                    <form 
                                        :action="'/role-permissions/' + selectedRole.id" 
                                        method="POST"
                                        @submit.prevent="deleteRole(selectedRole.id)"
                                        x-show="!selectedRole.is_system && selectedRole.users_count === 0"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete-btn">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Permissions Content -->
                <div x-show="!loading && selectedRole" x-cloak>
                    <form @submit.prevent="savePermissions">
                        <div class="permissions-groups">
                            @foreach($permissions as $group => $groupPermissions)
                                <div class="permission-group">
                                    <div class="group-header">
                                        <h3 class="group-title">
                                            @switch($group)
                                                @case('user')
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 3.75V21m-4.5-7.5V21m-9-11.25V21" />
                                                    </svg>
                                                    @break
                                                @case('content')
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                                    </svg>
                                                    @break
                                                @case('system')
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    @break
                                                @case('report')
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                    @break
                                                @case('api')
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    @break
                                            @endswitch
                                            {{ $permissionGroups[$group] ?? ucfirst($group) }}
                                        </h3>
                                        <label class="select-all">
                                            <input 
                                                type="checkbox" 
                                                @change="toggleGroup('{{ $group }}', $event.target.checked)"
                                                :checked="isGroupSelected('{{ $group }}')"
                                            >
                                            Select All
                                        </label>
                                    </div>
                                    
                                    <div class="permissions-list">
                                        @foreach($groupPermissions as $permission)
                                            <div class="permission-item">
                                                <div class="permission-checkbox">
                                                    <input 
                                                        type="checkbox" 
                                                        :id="'permission_{{ $permission->id }}'"
                                                        value="{{ $permission->id }}"
                                                        @change="togglePermission($event)"
                                                        :checked="selectedPermissions.includes({{ $permission->id }})"
                                                    >
                                                </div>
                                                <div class="permission-info">
                                                    <label 
                                                        :for="'permission_{{ $permission->id }}'"
                                                        class="permission-name"
                                                    >
                                                        {{ $permission->name }}
                                                    </label>
                                                    <p class="permission-description">
                                                        {{ $permission->description ?? 'No description provided.' }}
                                                    </p>
                                                    <span class="permission-slug">
                                                        {{ $permission->slug }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-end mt-8 pt-6 border-t border-gray-200">
                            <button 
                                type="submit" 
                                class="save-btn action-btn"
                                :disabled="saving || !hasChanges"
                            >
                                <svg x-show="!saving" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <svg x-show="saving" class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span x-text="saving ? 'Saving...' : 'Save Permissions'"></span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Empty State -->
                <div x-show="!loading && !selectedRole" x-cloak class="empty-state">
                    <div class="empty-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 3.75V21m-4.5-7.5V21m-9-11.25V21" />
                        </svg>
                    </div>
                    <h3 class="empty-title">Select a Role</h3>
                    <p class="empty-text">
                        Choose a role from the sidebar to view and manage its permissions.
                    </p>
                </div>
            </div>
            <!-- End Permissions Panel -->
            
            <!-- Create Role Modal -->
            <div x-show="showCreateModal" class="modal-overlay" x-cloak>
                <div class="modal">
                    <div class="modal-header">
                        <h3 class="modal-title">Create New Role</h3>
                    </div>
                    <form @submit.prevent="createRole">
                        <div class="form-group">
                            <label class="form-label">Role Name</label>
                            <input 
                                type="text" 
                                class="form-input" 
                                placeholder="e.g., Moderator"
                                x-model="newRole.name"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">Role Slug</label>
                            <input 
                                type="text" 
                                class="form-input" 
                                placeholder="e.g., moderator"
                                x-model="newRole.slug"
                                required
                            >
                            <p class="text-sm text-gray-500 mt-1">Use lowercase letters, numbers, and underscores only</p>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea 
                                class="form-input form-textarea" 
                                placeholder="Describe the purpose of this role..."
                                x-model="newRole.description"
                            ></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Level (0-99)</label>
                            <input 
                                type="number" 
                                class="form-input" 
                                min="0" 
                                max="99"
                                x-model="newRole.level"
                                required
                            >
                            <p class="text-sm text-gray-500 mt-1">Higher level roles can override lower level permissions</p>
                        </div>
                        <div class="modal-footer">
                            <button 
                                type="button" 
                                class="action-btn"
                                @click="showCreateModal = false"
                            >
                                Cancel
                            </button>
                            <button 
                                type="submit" 
                                class="action-btn save-btn"
                                :disabled="creatingRole"
                            >
                                <svg x-show="!creatingRole" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <svg x-show="creatingRole" class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span x-text="creatingRole ? 'Creating...' : 'Create Role'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Role Modal -->
            <div x-show="showEditModal" class="modal-overlay" x-cloak>
                <div class="modal">
                    <div class="modal-header">
                        <h3 class="modal-title">Edit Role</h3>
                    </div>
                    <form @submit.prevent="updateRole">
                        <div class="form-group">
                            <label class="form-label">Role Name</label>
                            <input 
                                type="text" 
                                class="form-input" 
                                x-model="selectedRole.name"
                                required
                                :disabled="selectedRole.is_system && !hasSuperAdmin"
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea 
                                class="form-input form-textarea" 
                                x-model="selectedRole.description"
                                :disabled="selectedRole.is_system && !hasSuperAdmin"
                            ></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Level (0-99)</label>
                            <input 
                                type="number" 
                                class="form-input" 
                                min="0" 
                                max="99"
                                x-model="selectedRole.level"
                                required
                            >
                        </div>
                        <div class="modal-footer">
                            <button 
                                type="button" 
                                class="action-btn"
                                @click="showEditModal = false"
                            >
                                Cancel
                            </button>
                            <button 
                                type="submit" 
                                class="action-btn save-btn"
                                :disabled="updatingRole"
                            >
                                <svg x-show="!updatingRole" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <svg x-show="updatingRole" class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span x-text="updatingRole ? 'Updating...' : 'Update Role'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Toast Notifications -->
            <div x-show="toast.show" class="toast" :class="'toast-' + toast.type" x-cloak>
                <svg class="toast-icon" fill="currentColor" viewBox="0 0 20 20">
                    <path x-show="toast.type === 'success'" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    <path x-show="toast.type === 'error'" fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <div class="toast-content">
                    <div class="toast-title" x-text="toast.title"></div>
                    <div class="toast-message" x-text="toast.message"></div>
                </div>
                <button @click="toast.show = false" class="text-gray-400 hover:text-gray-600">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function permissionManager() {
            return {
                // State
                selectedRoleId: {{ $roles->first()->id ?? 0 }},
                selectedRole: null,
                selectedPermissions: [],
                originalPermissions: [],
                hasChanges: false,
                loading: false,
                saving: false,
                creatingRole: false,
                updatingRole: false,
                showCreateModal: false,
                showEditModal: false,
                hasSuperAdmin: {{ auth()->user()->hasRole('super_admin') ? 'true' : 'false' }},
                
                // Toast
                toast: {
                    show: false,
                    type: 'success',
                    title: '',
                    message: ''
                },
                
                // New role
                newRole: {
                    name: '',
                    slug: '',
                    description: '',
                    level: 50
                },
                
                // Initialize
                init() {
                    this.selectRole(this.selectedRoleId);
                },
                
                // Select role
                async selectRole(roleId) {
                    this.selectedRoleId = roleId;
                    this.loading = true;
                    
                    try {
                        const response = await fetch(`/role-permissions/${roleId}/edit`);
                        const html = await response.text();
                        
                        // Create temporary div to parse HTML
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = html;
                        
                        // Extract role data from meta tag
                        const roleMeta = tempDiv.querySelector('meta[name="role-data"]');
                        const permissionsMeta = tempDiv.querySelector('meta[name="role-permissions"]');
                        
                        if (roleMeta) {
                            this.selectedRole = JSON.parse(roleMeta.getAttribute('content'));
                        }
                        
                        if (permissionsMeta) {
                            this.selectedPermissions = JSON.parse(permissionsMeta.getAttribute('content'));
                            this.originalPermissions = [...this.selectedPermissions];
                            this.hasChanges = false;
                        }
                    } catch (error) {
                        console.error('Error loading role:', error);
                        this.showToast('error', 'Error', 'Failed to load role data');
                    } finally {
                        this.loading = false;
                    }
                },
                
                // Toggle permission
                togglePermission(event) {
                    const permissionId = parseInt(event.target.value);
                    const isChecked = event.target.checked;
                    
                    if (isChecked) {
                        if (!this.selectedPermissions.includes(permissionId)) {
                            this.selectedPermissions.push(permissionId);
                        }
                    } else {
                        const index = this.selectedPermissions.indexOf(permissionId);
                        if (index > -1) {
                            this.selectedPermissions.splice(index, 1);
                        }
                    }
                    
                    this.checkForChanges();
                },
                
                // Toggle group
                toggleGroup(group, checked) {
                    // Get all permission IDs in this group
                    const groupPermissions = @json($permissions->map(function($perms, $group) {
                        return [$group => $perms->pluck('id')->toArray()];
                    })->collapse()->toArray());
                    
                    const permissionIds = groupPermissions[group] || [];
                    
                    if (checked) {
                        // Add all permissions in group
                        permissionIds.forEach(id => {
                            if (!this.selectedPermissions.includes(id)) {
                                this.selectedPermissions.push(id);
                            }
                        });
                    } else {
                        // Remove all permissions in group
                        this.selectedPermissions = this.selectedPermissions.filter(
                            id => !permissionIds.includes(id)
                        );
                    }
                    
                    this.checkForChanges();
                },
                
                // Check if group is fully selected
                isGroupSelected(group) {
                    const groupPermissions = @json($permissions->map(function($perms, $group) {
                        return [$group => $perms->pluck('id')->toArray()];
                    })->collapse()->toArray());
                    
                    const permissionIds = groupPermissions[group] || [];
                    
                    if (permissionIds.length === 0) return false;
                    
                    return permissionIds.every(id => 
                        this.selectedPermissions.includes(id)
                    );
                },
                
                // Check for changes
                checkForChanges() {
                    const sortedOriginal = [...this.originalPermissions].sort();
                    const sortedCurrent = [...this.selectedPermissions].sort();
                    
                    this.hasChanges = JSON.stringify(sortedOriginal) !== JSON.stringify(sortedCurrent);
                },
                
                // Save permissions
                async savePermissions() {
                    this.saving = true;
                    
                    try {
                        const response = await fetch(`/role-permissions/${this.selectedRoleId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                permissions: this.selectedPermissions,
                                _method: 'PUT'
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.originalPermissions = [...this.selectedPermissions];
                            this.hasChanges = false;
                            this.showToast('success', 'Success', data.message);
                        } else {
                            throw new Error(data.message || 'Failed to save permissions');
                        }
                    } catch (error) {
                        this.showToast('error', 'Error', error.message);
                    } finally {
                        this.saving = false;
                    }
                },
                
                // Create new role
                async createRole() {
                    this.creatingRole = true;
                    
                    try {
                        const response = await fetch('/role-permissions', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify(this.newRole)
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.showToast('success', 'Success', 'Role created successfully');
                            this.showCreateModal = false;
                            this.newRole = { name: '', slug: '', description: '', level: 50 };
                            
                            // Reload page to show new role
                            setTimeout(() => window.location.reload(), 1500);
                        } else {
                            throw new Error(data.message || 'Failed to create role');
                        }
                    } catch (error) {
                        this.showToast('error', 'Error', error.message);
                    } finally {
                        this.creatingRole = false;
                    }
                },
                
                // Update role
                async updateRole() {
                    this.updatingRole = true;
                    
                    try {
                        const response = await fetch(`/role-permissions/${this.selectedRoleId}/update`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                ...this.selectedRole,
                                _method: 'PUT'
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.showToast('success', 'Success', 'Role updated successfully');
                            this.showEditModal = false;
                        } else {
                            throw new Error(data.message || 'Failed to update role');
                        }
                    } catch (error) {
                        this.showToast('error', 'Error', error.message);
                    } finally {
                        this.updatingRole = false;
                    }
                },
                
                // Delete role
                async deleteRole(roleId) {
                    if (!confirm('Are you sure you want to delete this role? This action cannot be undone.')) {
                        return;
                    }
                    
                    try {
                        const response = await fetch(`/role-permissions/${roleId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                _method: 'DELETE'
                            })
                        });
                        
                        if (response.ok) {
                            this.showToast('success', 'Success', 'Role deleted successfully');
                            setTimeout(() => window.location.reload(), 1500);
                        } else {
                            throw new Error('Failed to delete role');
                        }
                    } catch (error) {
                        this.showToast('error', 'Error', error.message);
                    }
                },
                
                // Show toast notification
                showToast(type, title, message) {
                    this.toast = { show: true, type, title, message };
                    setTimeout(() => {
                        this.toast.show = false;
                    }, 5000);
                }
            }
        }
    </script>
    @endpush
@endsection