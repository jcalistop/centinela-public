@extends('voyager::master')

@section('page_title', $doc->title)

@section('content')
    @php
        $frontMatter = $doc->frontMatter;
        $summary = is_string($frontMatter['summary'] ?? null) ? $frontMatter['summary'] : '';
        $updated = is_string($frontMatter['updated_at'] ?? null) ? $frontMatter['updated_at'] : '';
        $owner = is_string($frontMatter['owner'] ?? null) ? $frontMatter['owner'] : '';
        $toc = is_array($doc->toc ?? null) ? $doc->toc : [];
    @endphp

    <div class="user-manual-page">
        <header class="um-hero">
            <div class="um-hero__icon" aria-hidden="true">
                <x-um-icon name="book-open" />
            </div>
            <div class="um-hero__body">
                <div class="um-hero__eyebrow">Ayuda contextual</div>
                <h1 class="um-hero__title">{{ $doc->title }}</h1>
                @if ($summary !== '')
                    <p class="um-hero__summary">{{ $summary }}</p>
                @endif
                @if ($updated !== '' || $owner !== '')
                    <div class="um-hero__meta">
                        @if ($updated !== '')
                            <span><x-um-icon name="calendar" />Actualizado {{ $updated }}</span>
                        @endif
                        @if ($owner !== '')
                            <span><x-um-icon name="user" />{{ $owner }}</span>
                        @endif
                    </div>
                @endif
            </div>
            <div class="um-hero__actions">
                <a class="um-button" href="{{ route('user-manual.index') }}">
                    <x-um-icon name="arrow-left" />
                    <span>Volver al índice</span>
                </a>
            </div>
        </header>

        <div class="um-layout {{ count($toc) > 1 ? '' : 'um-layout--solo' }}">
            @if (count($toc) > 1)
                <aside class="um-toc" aria-label="Secciones de esta ficha">
                    <div class="um-toc__eyebrow">En esta ficha</div>
                    <nav class="um-toc__nav">
                        @foreach ($toc as $item)
                            <a class="um-toc__link" href="#{{ $item['id'] }}">{{ $item['title'] }}</a>
                        @endforeach
                    </nav>
                </aside>
            @endif

            <article class="um-panel user-manual-content">
                {!! $doc->html !!}
            </article>
        </div>
    </div>
@endsection

