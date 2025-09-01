@extends('layouts.app')

@section('title', $provider->name . ' - Каталог поставщиков')

@section('content')
<a href="{{ route('providers.index', request('category') ? ['category' => $provider->category->slug] : []) }}" 
   class="back-link">
   Вернуться к списку
</a>

<div class="provider-detail">
    <div class="provider-detail-header">
        <div class="provider-detail-info">
            @if($provider->logo)
                <img src="{{ asset('storage/' . $provider->logo) }}" 
                     alt="{{ e($provider->name) }}" 
                     class="provider-detail-logo"
                     loading="lazy">
            @else
                <div class="provider-detail-logo"></div>
            @endif
            <div>
                <h1 class="provider-detail-title">{{ $provider->name }}</h1>
                <span class="provider-detail-category">{{ $provider->category->name }}</span>
            </div>
        </div>
    </div>
    
    <div class="provider-detail-content">
        <div class="provider-detail-description">
            {{ $provider->description }}
        </div>
        
        <div class="provider-contacts">
            @if($provider->phone)
                <div class="contact-item">
                    <span class="contact-label">Телефон:</span>
                    <span class="contact-value">
                        <a href="tel:{{ $provider->phone }}">{{ $provider->phone }}</a>
                    </span>
                </div>
            @endif
            
            @if($provider->email)
                <div class="contact-item">
                    <span class="contact-label">Email:</span>
                    <span class="contact-value">
                        <a href="mailto:{{ $provider->email }}">{{ $provider->email }}</a>
                    </span>
                </div>
            @endif
            
            @if($provider->website)
                <div class="contact-item">
                    <span class="contact-label">Сайт:</span>
                    <span class="contact-value">
                        <a href="{{ $provider->website }}" target="_blank" rel="noopener noreferrer">{{ $provider->website }}</a>
                    </span>
                </div>
            @endif
            
            @if($provider->address)
                <div class="contact-item">
                    <span class="contact-label">Адрес:</span>
                    <span class="contact-value">{{ $provider->address }}</span>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
