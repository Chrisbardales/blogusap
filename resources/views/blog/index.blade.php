@extends('layouts.app')

@section('title', 'Blog USAP - ' . $categoriaActual)

@section('content')

{{-- Banner promocional verde --}}
<div class="top-banner">
    <div class="top-banner__content">
        <span class="top-banner__text">
            Need something else? Access over 39,000+ Commercial Mockups with <strong>Placeit</strong> <em>by envato</em>
        </span>
        <a href="#" class="top-banner__btn">Download Now</a>
    </div>
</div>

{{-- Navbar negra --}}
<header class="navbar">
    <div class="navbar__container">
        <a href="{{ route('blog.index') }}" class="navbar__logo">
            <span class="navbar__logo-icon">[ ]</span>
            <span class="navbar__logo-text">BLOG USAP</span>
        </a>

        <nav class="navbar__menu" id="navbarMenu">
            <a href="?categoria=DESIGN" class="navbar__link {{ $categoriaActual === 'DESIGN' ? 'is-active' : '' }}">DESIGN</a>
            <a href="?categoria=RESOURCES" class="navbar__link {{ $categoriaActual === 'RESOURCES' ? 'is-active' : '' }}">RESOURCES</a>
            <a href="?categoria=PROTOTYPING" class="navbar__link {{ $categoriaActual === 'PROTOTYPING' ? 'is-active' : '' }}">PROTOTYPING</a>
            <a href="?categoria=CODE" class="navbar__link {{ $categoriaActual === 'CODE' ? 'is-active' : '' }}">CODE</a>
            <a href="?categoria=UX" class="navbar__link {{ $categoriaActual === 'UX' ? 'is-active' : '' }}">UX</a>
        </nav>

        <button class="navbar__search-icon" aria-label="Buscar">&#128269;</button>

        <button class="navbar__toggle" id="navbarToggle" aria-label="Abrir menú">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

{{-- Sección de búsqueda --}}
<section class="search-section">
    <form action="{{ route('blog.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="q"
            class="search-form__input"
            placeholder="Search..."
            value="{{ $busqueda }}"
        >
        <select name="categoria" class="search-form__select">
            @foreach($categorias as $cat)
                <option value="{{ $cat }}" {{ $cat === $categoriaActual ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="search-form__btn">Search</button>
    </form>

    <p class="search-section__caption">
        Displaying category <em>"{{ $categoriaActual }}"</em>
    </p>
</section>

{{-- Grid de artículos --}}
<main class="articles">
    <div class="articles__grid">
        @forelse($articulos as $articulo)
            <article class="card">
                <div class="card__image-wrapper">
                    <img src="{{ $articulo['imagen'] }}" alt="{{ $articulo['titulo'] }}" class="card__image" loading="lazy">
                </div>

                <div class="card__body">
                    <div class="card__tags">
                        @foreach($articulo['tags'] as $tag)
                            <span class="card__tag">{{ $tag }}</span>
                        @endforeach
                    </div>

                    <h2 class="card__title">{{ $articulo['titulo'] }}</h2>

                    <p class="card__excerpt">
                        <span class="card__quote">&ldquo;</span> {{ $articulo['extracto'] }}
                    </p>
                </div>
            </article>
        @empty
            <p class="articles__empty">No se encontraron artículos para esta categoría.</p>
        @endforelse
    </div>
</main>

{{-- Footer --}}
<footer class="footer">
    <div class="footer__container">
        <p>&copy; {{ date('Y') }} Blog USAP. Todos los derechos reservados.</p>
        <p class="footer__small">Proyecto desarrollado de Aplicaciones Web — USAP</p>
    </div>
</footer>

@section('scripts')
<script>
    // Toggle del menú en pantallas pequeñas
    const toggle = document.getElementById('navbarToggle');
    const menu = document.getElementById('navbarMenu');

    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            menu.classList.toggle('is-open');
        });
    }
</script>
@endsection

@endsection
