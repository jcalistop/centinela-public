@extends('voyager::master')

@section('page_title', 'Manual de usuario')

@section('content')
    <div class="user-manual-page">
        <header class="um-hero um-hero--index">
            <div class="um-hero__icon" aria-hidden="true">
                <x-um-icon name="book-open" />
            </div>
            <div class="um-hero__body">
                <div class="um-hero__eyebrow">Centro de ayuda</div>
                <h1 class="um-hero__title">Manual de usuario de Centinela</h1>
                <p class="um-hero__summary">
                    Fichas breves para resolver dudas mientras trabajas. Si no encuentras tu pantalla,
                    abre <strong>Ayuda</strong> dentro de ella.
                </p>
                <div class="um-hero__meta">
                    <span><x-um-icon name="layers" />{{ count($pages) }} fichas</span>
                    <span><x-um-icon name="clock" />Actualización 29-12-2026</span>
                </div>
            </div>
        </header>

        @if (empty($pages))
            <div class="um-empty">
                <div class="um-empty__icon" aria-hidden="true"><x-um-icon name="book-open" /></div>
                <div class="um-empty__title">No hay manuales disponibles</div>
                <p class="um-empty__text">Vuelve a intentarlo más tarde o consulta con el administrador.</p>
            </div>
        @else
            <div class="um-toolbar">
                <label class="um-search" for="um-page-search">
                    <x-um-icon name="search" />
                    <input
                        id="um-page-search"
                        type="search"
                        placeholder="Buscar por título o resumen…"
                        autocomplete="off"
                        aria-label="Buscar fichas de ayuda"
                    >
                </label>
                <span class="um-toolbar__count" id="um-page-count" aria-live="polite">{{ count($pages) }} fichas</span>
            </div>

            <div class="um-card-grid" id="um-card-grid">
                @foreach ($pages as $page)
                    <a
                        class="um-card"
                        href="{{ route('user-manual.show', ['id' => $page['id']]) }}"
                        data-um-search="{{ \Illuminate\Support\Str::lower($page['title'].' '.($page['summary'] ?? '')) }}"
                    >
                        <span class="um-card__icon" aria-hidden="true">
                            <x-um-icon name="file-text" />
                        </span>
                        <span class="um-card__content">
                            <span class="um-card__title">{{ $page['title'] }}</span>
                            <span class="um-card__summary">{{ $page['summary'] ?? '' }}</span>
                            <span class="um-card__footer">
                                <span>Actualizado {{ $page['updated_at'] ?? '—' }}</span>
                                <span class="um-card__arrow" aria-hidden="true">
                                    <x-um-icon name="arrow-right" />
                                </span>
                            </span>
                        </span>
                    </a>
                @endforeach
            </div>

            <div class="um-empty" id="um-empty" hidden>
                <div class="um-empty__icon" aria-hidden="true"><x-um-icon name="search" /></div>
                <div class="um-empty__title">Sin resultados</div>
                <p class="um-empty__text">Prueba con otra palabra o revisa el índice completo.</p>
            </div>

            <script>
                (function () {
                    const input = document.getElementById('um-page-search');
                    if (!input) return;

                    const cards = Array.from(document.querySelectorAll('#um-card-grid .um-card'));
                    const grid = document.getElementById('um-card-grid');
                    const empty = document.getElementById('um-empty');
                    const count = document.getElementById('um-page-count');
                    const normalize = (value) => String(value)
                        .toLocaleLowerCase('es')
                        .normalize('NFD')
                        .replace(/[\u0300-\u036f]/g, '');
                    const labels = cards.map((card) => normalize(card.dataset.umSearch || ''));

                    input.addEventListener('input', function () {
                        const term = normalize(input.value.trim());
                        let visible = 0;

                        cards.forEach(function (card, index) {
                            const match = term === '' || labels[index].includes(term);
                            card.hidden = !match;
                            if (match) visible++;
                        });

                        grid.hidden = visible === 0;
                        empty.hidden = visible !== 0;
                        count.textContent = term === '' ? cards.length + ' fichas' : visible + ' de ' + cards.length + ' fichas';
                    });
                })();
            </script>
        @endif
    </div>
@endsection
