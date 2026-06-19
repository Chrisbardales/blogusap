@extends('admin.layouts.app')

@section('title', 'Crear artículo')

@section('content')

<form action="{{ route('admin.posts.store') }}" method="POST" class="page-card">
    @csrf

    <div class="page-card__header">
        <h1 class="page-card__title">Crear artículo</h1>
    </div>

    <div class="page-card__body">
        @if($errors->any())
            <div class="alert alert--error">
                <i class="bi bi-exclamation-circle"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="form-row">
            <label for="title" class="form-label">
                Nombre del artículo <span class="required">*</span>
            </label>
            <input type="text" id="title" name="title" class="form-input"
                   value="{{ old('title') }}" required>
        </div>

        <div class="form-row">
            <label for="content" class="form-label">
                Contenido <span class="required">*</span>
            </label>
            <textarea id="content" name="content" class="form-input form-textarea"
                      rows="5" required>{{ old('content') }}</textarea>
        </div>

        <div class="form-row">
            <label for="autor" class="form-label">
                Autor <span class="required">*</span>
            </label>
            <input type="text" id="autor" class="form-input"
                   value="{{ auth()->user()->name }}" readonly>
            <small class="form-help">El autor se asigna automáticamente con el usuario actual.</small>
        </div>

        <div class="form-row">
            <label for="categoria" class="form-label">
                Categoría <span class="required">*</span>
            </label>
            <input type="text" id="categoria" name="categoria" class="form-input"
                   value="{{ old('categoria') }}" placeholder="Ej: DESIGN, CODE, UX..." required>
        </div>
    </div>

    <div class="page-card__footer">
        <span class="page-card__footer-info">
            <i class="bi bi-info-circle"></i>
            Recuerda siempre guardar los cambios.
        </span>
        <div class="page-card__footer-actions">
            <a href="{{ route('admin.posts.index') }}" class="btn btn--secondary">Cancelar</a>
            <button type="submit" class="btn btn--primary">Crear</button>
        </div>
    </div>
</form>

@endsection