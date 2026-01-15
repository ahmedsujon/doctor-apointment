@if ($paginator->onFirstPage())
    <button type="button" class="flex items-center justify-center size-8 lg:size-10 text-[28px] rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-[var(--color-primary)] hover:text-white disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
        ‹
    </button>
@else
    <button type="button" wire:click.prevent="previousPage" class="flex items-center justify-center size-8 lg:size-10 text-[28px] rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-[var(--color-primary)] hover:text-white disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
        ‹
    </button>
@endif

@foreach ($elements as $element)
    @if (is_string($element))
        <a href="javascript:void(0)" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] active [&.active]:text-[#011C28] [&.active]:pointer-events-none">
            {{ $element }}
        </a>
    @endif

    @if (is_array($element))
        @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
                <a href="javascript:void(0)" wire:key="paginator-page-{{ $page }}" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] active [&.active]:pointer-events-none">
                    {{ $page }}
                </a>
            @else
                <a href="javascript:void(0)" wire:click.prevent="gotoPage({{ $page }})" wire:key="paginator-page-{{ $page }}" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                    {{ $page }}
                </a>
            @endif
        @endforeach
    @endif
@endforeach
@if ($paginator->hasMorePages())
    <button type="button" wire:click.prevent="nextPage" class="flex items-center justify-center size-8 lg:size-10 text-[28px] rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-[var(--color-primary)] hover:text-white disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
        ›
    </button>
@else
    <button type="button" class="flex items-center justify-center size-8 lg:size-10 text-[28px] rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-[var(--color-primary)] hover:text-white disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
        ›
    </button>
@endif

{{-- <ul class="number_list d-flex align-items-center justify-content-center flex-wrap">
    @foreach ($elements as $element)
        @if (is_string($element))
            <li><a href="javascript:void()" class="pagination_active">{{ $element }}</a></li>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <li wire:key="paginator-page-{{ $page }}">
                        <a href="javascript:void()" class="pagination_active">{{ $page }}</a>
                    </li>
                @else
                    <li wire:key="paginator-page-{{ $page }}">
                        <a href="javascript:void()" wire:click.prevent="gotoPage({{ $page }})">{{ $page }}</a>
                    </li>
                @endif
            @endforeach
        @endif
    @endforeach
</ul>

<div class="pagination_action_list d-flex align-items-center justify-content-end flex-wrap g-sm">
    @if ($paginator->onFirstPage())
        <a href="javascript:void()">
            <img src="{{ asset('assets/app/icons/back-arrow-black.svg') }}" alt="back arrow" />
            <span>Previous</span>
        </a>
    @else
        <a href="javascript:void()" wire:click.prevent="previousPage">
            <img src="{{ asset('assets/app/icons/back-arrow-black.svg') }}" alt="back arrow" />
            <span>Previous</span>
        </a>
    @endif

    @if ($paginator->hasMorePages())
        <a href="javascript:void()" wire:click.prevent="nextPage">
            <span>Next</span>
            <img src="{{ asset('assets/app/icons/right-arrow-black.svg') }}" alt="right arrow" />
        </a>
    @else
        <a href="javascript:void()">
            <span>Next</span>
            <img src="{{ asset('assets/app/icons/right-arrow-black.svg') }}" alt="right arrow" />
        </a>
    @endif
</div> --}}
