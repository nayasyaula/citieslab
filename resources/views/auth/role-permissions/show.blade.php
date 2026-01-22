@extends('auth.layouts.app')

@section('title', $role->display_name . ' - Role Details - CITIESLAB')

@section('content')
    <style>
        :root {
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-accent: #2A9D8F;
            --color-danger: #E53E3E;
            --color-success: #38A169;
            --color-warning: #D69E2E;
            --color-light: #F7FAFC;
            --color-dark: #2D3748;
            --color-border: #E2E8F0;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .section-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--color-border);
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
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            border-radius: 5px 0 0 5px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--color-light);
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--color-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title svg {
            width: 28px;
            height: 28px;
            color: var(--color-primary);
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            gap: 0.375rem;
        }

        .role-super_admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .role-admin {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            color: white;
        }

        .role-editor {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            color: white;
        }

        .role-author {
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
            color: white;
        }

        .role-user {
            background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);
            color: white;
        }

        .system-badge {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .info-card {
            background: var(--color-light);
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid var(--color-border);
        }

        .info-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .info-content {
            font-size: 1rem;
            color: var(--color-dark);
            line-height: 1.6;
        }

        .permissions-section {
            background: var(--color-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .permission-group {
            margin-bottom: 2rem;
        }

        .permission-group:last-child {
            margin-bottom: 0;
        }

        .permission-group-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--color-border);
        }

        .permissions-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 0.75rem;
        }

        .permission-item {
            background: white;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            padding: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .permission-check {
            width: 20px;
            height: 20px;
            border: 2px solid var(--color-primary);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: var(--color-primary);
        }

        .permission-check svg {
            color: white;
            width: 12px;
            height: 12px;
        }

        .permission-info {
            flex: 1;
        }

        .permission-name {
            font-weight: 500;
            color: var(--color-dark);
            font-size: 0.9rem;
        }

        .permission-description {
            font-size: 0.75rem;
            color: #718096;
            margin-top: 0.125rem;
        }

        .users-section {
            background: var(--color-light);
            border-radius: 12px;
            padding: 1.5rem;
        }

        .users-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1rem;
        }

        .user-item {
            background: white;
            border: 1px solid var(--color-border);
            border-radius: 10px;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
        }

        .user-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--color-border);
        }

        .user-info {
            flex: 1;
        }

        .user-name {
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 0.125rem;
        }

        .user-email {
            font-size: 0.875rem;
            color: #718096;
        }

        .user-status {
            font-size: 0.75rem;
            padding: 0.125rem 0.5rem;
            border-radius: 12px;
            font-weight: 600;
        }

        .status-active {
            background: rgba(34, 197, 94, 0.1);
            color: #16a34a;
        }

        .status-inactive {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #718096;
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-text {
            font-size: 1rem;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid var(--color-light);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-edit {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .btn-edit:hover {
            background: #3b82f6;
            color: white;
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn-delete:hover {
            background: #ef4444;
            color: white;
        }

        .btn-back {
            background: white;
            color: var(--color-dark);
            border: 2px solid var(--color-border);
        }

        .btn-back:hover {
            background: var(--color-light);
            border-color: var(--color-dark);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
                margin: 1rem auto;
            }

            .section-card {
                padding: 1.5rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .permissions-list,
            .users-list {
                grid-template-columns: 1fr;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>

    <div class="container">
        <div class="section-card">
            <div class="section-header">
                <div>
                    <h2 class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 5.197a4 4 0 00-5.197-5.197" />
                        </svg>
                        {{ $role->display_name }}
                    </h2>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="role-badge role-{{ $role->name }}">
                            {{ $role->name }}
                        </span>
                        @if($role->is_system)
                            <span class="system-badge">System Role</span>
                        @endif
                    </div>
                </div>
                <div>
                    <span class="text-sm text-gray-600">{{ $role->users_count ?? 0 }} users</span>
                </div>
            </div>

            <!-- Role Information -->
            <div class="info-grid">
                <div class="info-card">
                    <div class="info-title">Role Name</div>
                    <div class="info-content font-mono">{{ $role->name }}</div>
                </div>
                <div class="info-card">
                    <div class="info-title">Display Name</div>
                    <div class="info-content">{{ $role->display_name }}</div>
                </div>
                <div class="info-card">
                    <div class="info-title">Created</div>
                    <div class="info-content">{{ $role->created_at->format('F d, Y') }}</div>
                </div>
                <div class="info-card">
                    <div class="info-title">Last Updated</div>
                    <div class="info-content">{{ $role->updated_at->format('F d, Y') }}</div>
                </div>
            </div>

            <!-- Description -->
            @if($role->description)
                <div class="info-card mb-6">
                    <div class="info-title">Description</div>
                    <div class="info-content">{{ $role->description }}</div>
                </div>
            @endif

            <!-- Permissions -->
            <div class="permissions-section">
                <h3 class="permission-group-title mb-4">Assigned Permissions</h3>
                
                @php
                    $permissionGroups = $permissions->groupBy('group');
                @endphp

                @if($permissionGroups->count() > 0)
                    @foreach($permissionGroups as $group => $groupPermissions)
                        <div class="permission-group">
                            <h4 class="text-lg font-semibold mb-3 text-gray-800 capitalize">{{ str_replace('_', ' ', $group) }}</h4>
                            <div class="permissions-list">
                                @foreach($groupPermissions as $permission)
                                    @php
                                        $hasPermission = $role->permissions && $role->permissions->contains('id', $permission->id);
                                    @endphp
                                    @if($hasPermission)
                                        <div class="permission-item">
                                            <div class="permission-check">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                            <div class="permission-info">
                                                <div class="permission-name">{{ $permission->display_name }}</div>
                                                <div class="permission-description">{{ $permission->description ?? 'No description' }}</div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <div class="empty-icon">🔒</div>
                        <p class="empty-text">No permissions assigned to this role.</p>
                    </div>
                @endif
            </div>

            <!-- Users with this role -->
            <div class="users-section">
                <h3 class="permission-group-title mb-4">Users with this Role</h3>
                
                @if($role->users && $role->users->count() > 0)
                    <div class="users-list">
                        @foreach($role->users as $user)
                            <a href="{{ route('users.show', $user) }}" class="user-item">
                                <img src="{{ $user->avatar_url }}" 
                                     alt="{{ $user->name }}" 
                                     class="user-avatar">
                                <div class="user-info">
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                                <div class="user-status {{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">👤</div>
                        <p class="empty-text">No users assigned to this role.</p>
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="btn-group">
                <a href="{{ route('roles.index') }}" class="btn btn-back">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Roles
                </a>
                
                @can('roles.edit')
                @if(!$role->is_system || auth()->user()->role === 'super_admin')
                <a href="{{ route('roles.edit', $role) }}" class="btn btn-edit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Role
                </a>
                @endif
                @endcan

                @can('roles.delete')
                @if(!$role->is_system)
                <form action="{{ route('roles.destroy', $role) }}" 
                      method="POST" 
                      onsubmit="return confirmDelete('{{ $role->display_name }}')"
                      style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Delete Role
                    </button>
                </form>
                @endif
                @endcan
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(roleName) {
            return confirm(`Are you sure you want to delete "${roleName}"?\n\n⚠️ This action cannot be undone.`);
        }
    </script>
@endsection