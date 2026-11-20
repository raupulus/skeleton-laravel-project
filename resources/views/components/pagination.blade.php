{{-- Contenedor de paginación sin anidar etiquetas nav duplicadas --}}
@props(['paginator'])

@if ($paginator->hasPages())
    <div class="mt-8 flex justify-center">
        {{ $paginator->links() }}
    </div>
@endif
