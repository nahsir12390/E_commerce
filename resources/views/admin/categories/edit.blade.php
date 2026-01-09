@extends('layouts.admin')

@section('title', 'Edit Category: ' . $category->name)

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Livewire Component -->
        @livewire('admin.categories.edit', ['category' => $category])
    </div>
</div>
@endsection