<!-- resources/views/admin/categories/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Edit ' . ucfirst($type) . ' Category')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-edit me-2"></i>
                Edit Category
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('categories.index', $type) }}">{{ ucfirst($type) }} Categories</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('categories.index', $type) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas 
                            @if($type == 'news') fa-newspaper 
                            @elseif($type == 'publication') fa-file-alt
                            @elseif($type == 'event') fa-calendar-alt
                            @elseif($type == 'video') fa-video
                            @else fa-images @endif
                        me-2"></i>
                        Edit Category Details
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.update', ['type' => $type, 'category' => $category->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Hidden Type Field -->
                        <input type="hidden" name="type" value="{{ $type }}">

                        <!-- Category Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag me-1"></i>
                                Category Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $category->name) }}"
                                   placeholder="Enter category name"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Parent Category (with validation) -->
                        <div class="mb-3">
                            <label for="parent_id" class="form-label">
                                <i class="fas fa-folder-tree me-1"></i>
                                Parent Category
                            </label>
                            <select class="form-control @error('parent_id') is-invalid @enderror" 
                                    id="parent_id" 
                                    name="parent_id">
                                <option value="">Select Parent Category (Optional)</option>
                                @foreach($parentCategories as $parent)
                                    @if($parent->id != $category->id)
                                        <option value="{{ $parent->id }}" 
                                            {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}
                                            {{ $parent->id == $category->id ? 'disabled' : '' }}>
                                            {{ $parent->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Cannot select itself or its children as parent.
                            </div>
                        </div>

                        <!-- Display Order -->
                        <div class="mb-4">
                            <label for="order" class="form-label">
                                <i class="fas fa-sort-numeric-up me-1"></i>
                                Display Order
                            </label>
                            <input type="number" 
                                   class="form-control @error('order') is-invalid @enderror" 
                                   id="order" 
                                   name="order" 
                                   value="{{ old('order', $category->order) }}"
                                   min="0"
                                   placeholder="0">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current Info -->
                        <div class="alert alert-light mb-4">
                            <h6><i class="fas fa-info-circle me-2"></i> Current Information:</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Type:</strong></p>
                                    <span class="badge bg-secondary">{{ $category->type }}</span>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Created:</strong></p>
                                    <span>{{ $category->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                            @if($category->children->count() > 0)
                                <hr>
                                <p class="mb-1"><strong>Sub-categories:</strong></p>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($category->children as $child)
                                        <span class="badge bg-info">{{ $child->name }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <!-- Delete Button -->
                                <button type="button" 
                                        class="btn btn-outline-danger me-2" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </button>
                                
                                <!-- Cancel -->
                                <a href="{{ route('categories.index', $type) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </a>
                            </div>
                            <div>
                                <button type="reset" class="btn btn-outline-warning me-2">
                                    <i class="fas fa-redo me-1"></i> Reset Changes
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Category
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Related Content -->
            @if($category->news->count() > 0 || $category->events->count() > 0)
            <div class="card mt-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Related Content
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        This category is used in the following content:
                    </p>
                    
                    @if($type == 'news' && $category->news->count() > 0)
                        <div class="mb-3">
                            <h6>News Articles ({{ $category->news->count() }})</h6>
                            <div class="list-group">
                                @foreach($category->news->take(5) as $item)
                                    <a href="{{ route('news.edit', $item->id) }}" 
                                       class="list-group-item list-group-item-action">
                                        {{ $item->title }}
                                    </a>
                                @endforeach
                                @if($category->news->count() > 5)
                                    <div class="list-group-item text-center text-muted">
                                        ... and {{ $category->news->count() - 5 }} more
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    @if($type == 'event' && $category->events->count() > 0)
                        <div>
                            <h6>Events ({{ $category->events->count() }})</h6>
                            <div class="list-group">
                                @foreach($category->events->take(5) as $item)
                                    <a href="{{ route('events.edit', $item->id) }}" 
                                       class="list-group-item list-group-item-action">
                                        {{ $item->title }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning:</strong> This action cannot be undone!
                </div>
                <p>Are you sure you want to delete <strong>{{ $category->name }}</strong>?</p>
                
                @if($category->children->count() > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        This category has {{ $category->children->count() }} sub-categories. 
                        They will also be deleted.
                    </div>
                @endif
                
                @if(($type == 'news' && $category->news->count() > 0) || 
                    ($type == 'event' && $category->events->count() > 0))
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        This category is used in {{ 
                            ($type == 'news' ? $category->news->count() : $category->events->count()) 
                        }} content items.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('categories.destroy', ['type' => $type, 'category' => $category->id]) }}" 
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Category</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Prevent selecting self or children as parent
    document.addEventListener('DOMContentLoaded', function() {
        const parentSelect = document.getElementById('parent_id');
        const categoryId = {{ $category->id }};
        
        // Disable self option if exists
        Array.from(parentSelect.options).forEach(option => {
            if (parseInt(option.value) === categoryId) {
                option.disabled = true;
            }
        });
        
        // Check for circular reference on submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const selectedParent = parentSelect.value;
            if (selectedParent) {
                // You can add additional validation here
                // For example, check if selected parent is a child of current category
                // This would require an AJAX call to check the hierarchy
            }
        });
    });
</script>
@endsection