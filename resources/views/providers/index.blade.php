@extends('layouts.app')

@section('title', 'Каталог поставщиков услуг')

@section('content')
<div class="filter-section">
    <h2 class="filter-title">Фильтр по категориям</h2>
    <div class="filter-buttons">
        <a href="{{ route('providers.index') }}" 
           class="filter-btn {{ !request('category') ? 'active' : '' }}">
            Все категории
        </a>
        @foreach($categories as $category)
            <a href="{{ route('providers.index', ['category' => $category->slug]) }}" 
               class="filter-btn {{ request('category') === $category->slug ? 'active' : '' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
</div>

@if($selectedCategory)
    <div class="category-header">
        <h2 class="category-title">{{ $selectedCategory->name }}</h2>
        <p class="category-description">{{ $selectedCategory->description }}</p>
    </div>
@endif

@if($providers->count() > 0)
    <div class="providers-grid">
        @foreach($providers as $provider)
            <div class="provider-card">
                <div class="provider-header">
                    @if($provider->logo)
                        <img data-src="{{ asset('storage/' . $provider->logo) }}" 
                             src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg'/%3E" 
                             alt="{{ e($provider->name) }}" 
                             class="provider-logo lazy"
                             loading="lazy">
                    @else
                        <div class="provider-logo"></div>
                    @endif
                    <div class="provider-info">
                        <h3>{{ $provider->name }}</h3>
                        <span class="provider-category">{{ $provider->category->name }}</span>
                    </div>
                </div>
                
                <p class="provider-description">{{ $provider->short_description }}</p>
                
                <a href="{{ route('providers.show', $provider) }}" class="provider-link">
                    Подробнее →
                </a>
            </div>
        @endforeach
    </div>
@else
    <div class="no-results">
        <h3>Поставщики не найдены</h3>
        <p>В выбранной категории нет активных поставщиков.</p>
    </div>
@endif
@endsection
