@extends('layouts.app')

@section('title', 'Страница не найдена')

@section('content')
<div style="text-align: center; padding: 4rem 1rem;">
    <h1 style="font-size: 3rem; color: #64748b; margin-bottom: 1rem;">404</h1>
    <h2 style="font-size: 1.5rem; color: #1e293b; margin-bottom: 1rem;">Страница не найдена</h2>
    <p style="color: #64748b; margin-bottom: 2rem;">
        Запрашиваемая страница не существует или была удалена.
    </p>
    <a href="{{ route('providers.index') }}" 
       style="background: #2563eb; color: white; padding: 0.75rem 1.5rem; border-radius: 0.375rem; text-decoration: none; font-weight: 500;">
        Вернуться на главную
    </a>
</div>
@endsection
