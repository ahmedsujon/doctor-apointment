<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="relative flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        Doctors
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('patient.dashboard') }}">Home</a>
                            </li>
                            <li class="text-[#52525B]">Doctors</li>
                        </ul>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-2">
                    <div class="relative sm:max-w-48 md:max-w-56 xl:max-w-80">
                        <div class="flex items-center justify-center absolute top-1 left-1 rounded size-8 lg:size-9 bg-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="max-w-4 lg:max-w-5" />
                        </div>

                        <input name="search" type="search" wire:model.live='searchTerm' wire:keyup='resetPage' placeholder="Search Doctors Name" autocomplete="off" class="rounded-md border-[#CBD5E1] w-full h-[41px] lg:h-11 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-10 lg:pl-11 pr-2" />
                    </div>
                    <button type="button" class="flex items-center gap-2 rounded-md border border-[#CBD5E1] p-1 h-[41px] lg:h-11 transition-colors hover:bg-gray-100" onclick="handleToggleSidebar()">
                        <span class="flex items-center justify-center rounded size-8 lg:size-9 bg-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="max-w-4 lg:max-w-5" />
                        </span>
                        <span class="text-xs md:text-sm font-bold text-[#52525B] mr-2">Filter</span>
                    </button>
                </div>
            </div>
            @if ($doctors->count() > 0)
                <div class="grid sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-3 mt-8">

                    @foreach ($doctors as $doctor)
                        <a href="{{ route('patient.doctorsDetails', ['id' => $doctor->id]) }}" class="block p-1 md:p-2 rounded-md md:rounded-[10px] bg-white shadow-[0 0 5px 0 rgba(30, 41, 59, 0.03)] w-full">
                            <div class="h-56 sm:h-48 lg:h-60">
                                @if ($doctor->avatar)
                                    <img src="{{ asset($doctor->avatar) }}" loading="lazy" alt="doctor image" class="object-top size-full" />
                                @else
                                    <img src="{{ asset('assets/images/admin/doctor-lg.png') }}" loading="lazy" alt="doctor image" class="object-top size-full" />
                                @endif
                            </div>

                            <div class="p-2 md:p-3">
                                <div class="grid grid-cols-[1fr_auto] items-center gap-2.5">
                                    <div class="flex items-center flex-wrap gap-0.5 mt-0.5">
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                        <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">{{ $doctor->review_summary['average'] }}({{ $doctor->review_summary['total'] }})</span>
                                    </div>
                                    @if ($doctor->attend_type == 'inperson')
                                        <div class="flex items-center justify-center rounded-full size-8 md:size-9 bg-[#EFF6FF]">
                                            <img src="{{ asset('assets/icons/admin/home_health_gray.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                                        </div>
                                    @else
                                        <div class="flex items-center justify-center rounded-full size-8 md:size-9 bg-[#EFF6FF]">
                                            <img src="{{ asset('assets/icons/admin/videocam.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5">
                                        </div>
                                    @endif
                                </div>
                                <p class="text-base md:text-lg font-bold lg:font-black text-[#011C28]">
                                    {{ $doctor->full_name }}
                                </p>
                                <div class="grid grid-cols-[auto_1fr] max-xl:items-start xl:items-center gap-1">
                                    <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                    <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ getDesignationById($doctor->designation_id)->designation_name ?? 'N/A' }}</span>
                                </div>
                                {!! doctor_schedule_display($doctor->id) !!}
                                <div class="flex items-center justify-between flex-wrap gap-2 mt-2.5">
                                    {!! doctor_pricing_display($doctor->id) !!}
                                    <div class="flex items-center justify-center flex-wrap gap-2 px-3 lg:px-6 py-2 lg:py-3 rounded transition-colors bg-[#115069] hover:bg-[#0d4257]">
                                        <span class="text-sm font-bold text-white"> Book Now </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach

                </div>
            @else
                <div class="flex w-full justify-center items-center py-5">
                    <div class="flex flex-col items-center justify-center text-center">
                        <div class="mb-4">
                            <!-- Empty Search SVG Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 md:w-16 md:h-16 opacity-70" fill="none" viewBox="0 0 64 64">
                                <circle cx="29" cy="29" r="22" stroke="#64748B" stroke-width="2" fill="#F3F6FA" />
                                <rect x="44" y="44" width="14" height="4" rx="2" transform="rotate(45 44 44)" fill="#64748B" />
                                <circle cx="29" cy="29" r="14" stroke="#A9B7C7" stroke-width="2" fill="#E5EAF1" />
                                <path d="M26 25c0-1.657 1.343-3 3-3s3 1.343 3 3" stroke="#64748B" stroke-width="2" stroke-linecap="round" />
                                <ellipse cx="24" cy="31" rx="2" ry="2.2" fill="#64748B" />
                                <ellipse cx="34" cy="31" rx="2" ry="2.2" fill="#64748B" />
                            </svg>
                        </div>
                        <p class="text-sm md:text-base font-medium text-[#52525B] flex items-center gap-2 justify-center text-center">
                            <!-- Stethoscope SVG Left -->
                            <svg class="w-5 h-5 inline-block opacity-60" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="#64748B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 6v4a5 5 0 0 0 10 0V6M7 3v2m6-2v2m-6 10v.5A2.5 2.5 0 0 0 10 18a2.5 2.5 0 0 0 2.5-2.5V15" />
                            </svg>
                            No doctors found
                            <!-- Stethoscope SVG Right -->
                            <svg class="w-5 h-5 inline-block opacity-60" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="#64748B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 6v4a5 5 0 0 0 10 0V6M7 3v2m6-2v2m-6 10v.5A2.5 2.5 0 0 0 10 18a2.5 2.5 0 0 0 2.5-2.5V15" />
                            </svg>
                        </p>
                    </div>
                </div>
            @endif
            <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 pl-4 lg:pl-5 pr-4 lg:pr-5 pb-4 lg:pb-5 mt-8 lg:mt-10">
                <div class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2" wire:ignore>
                    <select class="niceSelect w-[68px]" id="sortingValue">
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="75">75</option>
                        <option value="100">100</option>
                    </select>
                    <p class="text-sm md:text-base font-bold lg:font-semibold text-[#52525B]">
                        Rows per page
                    </p>
                </div>
                <div class="flex items-center flex-wrap gap-1">
                    {{ $doctors->links('livewire.app-pagination') }}
                </div>
            </div>
        </section>
    </main>

    <div class="drawer drawer-end relative z-[1000]">
        <input id="myScheduleSidebarDrawer" type="checkbox" class="drawer-toggle" />
        <div class="drawer-side">
            <label for="myScheduleSidebarDrawer" aria-label="close sidebar" class="drawer-overlay"></label>
            <div class="flex flex-col justify-between bg-white h-dvh max-w-[360px] w-[90%]">
                <div class="grid grid-cols-[1fr_auto] items-start gap-2 p-3">
                    <div>
                        <p class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            Apply Filters
                        </p>
                        <p class="text-xs md:text-sm font-medium text-[#52525B] mt-1 lg:mt-2">
                            Filter doctor data and apply filters.
                        </p>
                    </div>
                    <label for="myScheduleSidebarDrawer" role="button" class="flex items-center justify-center size-8 md:size-9 lg:size-10 rounded-full transition-colors cursor-pointer bg-[#115069] hover:bg-[#126485]">
                        <i data-lucide="x" class="text-white max-w-4 lg:max-w-5"></i>
                    </label>
                </div>
                <div class="flex-1 px-3 space-y-1 overflow-auto">
                    <div class="p-3 lg:p-4 space-y-2 lg:space-y-3 rounded-sm lg:rounded-lg bg-[#F8FAFC]">
                        <p class="text-sm md:text-base font-bold text-[#011C28]">
                            Appointment Date
                        </p>
                        <div class="flex flex-col gap-1 md:gap-2">
                            <div class="flex flex-col gap-1 md:gap-2">
                                <input type="date" placeholder="Enter date" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" wire:model.live="filterDate" />
                            </div>
                        </div>
                        <p class="text-sm md:text-base font-bold text-[#011C28]">
                            Appointment Type
                        </p>
                        <div class="space-y-2">
                            <div role="button" wire:click.prevent="toggleAttendType('inPerson')" class="{{ $filterAttendType == 'inPerson' ? 'completed' : '' }} grid grid-cols-[auto_1fr_auto] items-center gap-2 rounded-md lg:rounded-xl border border-[#E2E8F0] px-3 py-2 lg:p-3 cursor-pointer transition-colors hover:bg-gray-50 [&.completed]:border-[#22C55E]">
                                <div>
                                    <img src="{{ asset('assets/icons/admin/home_health_gray.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                    In-Person
                                </p>
                                <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] [.completed_&]:bg-[#16A34A]">
                                    <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 hidden [.completed_&]:block" />
                                </div>
                            </div>
                            <div role="button" wire:click.prevent="toggleAttendType('virtual')" class="{{ $filterAttendType == 'virtual' ? 'completed' : '' }} grid grid-cols-[auto_1fr_auto] items-center gap-2 rounded-md lg:rounded-xl border border-[#E2E8F0] px-3 py-2 lg:p-3 cursor-pointer transition-colors hover:bg-gray-50 [&.completed]:border-[#22C55E]">
                                <div>
                                    <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                    Virtual
                                </p>
                                <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] [.completed_&]:bg-[#16A34A]">
                                    <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 hidden [.completed_&]:block" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 lg:p-4 space-y-2 lg:space-y-3 rounded-sm lg:rounded-lg bg-[#F8FAFC]" wire:ignore>
                        <p class="text-sm md:text-base font-bold text-[#011C28] mb-2">Fees</p>
                        <div id="rangeSlider"></div>
                        <div class="grid grid-cols-2 items-center gap-8 mt-4">
                            <div class="relative">
                                <input id="priceLeftInput" type="number" placeholder="Start price" class="rounded-md border-[var(--color-input-border)] w-full h-9 transition text-sm font-semibold text-[#52525B] placeholder-[#52525B] focus:outline-none focus:border-[var(--color-ring)] pl-7 pr-2 py-2" />
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="absolute top-2.5 left-2 max-w-4">
                                    <path d="M164 96.3C146.4 94.1 130.4 106.5 128.3 124C126.2 141.5 138.5 157.6 156 159.8L163.9 160.8C179.9 162.8 191.9 176.4 191.9 192.6L191.9 224.1L151.9 224.1C138.6 224.1 127.9 234.8 127.9 248.1C127.9 261.4 138.6 272.1 151.9 272.1L191.9 272.1L191.9 448.1C191.9 501.1 234.9 544.1 287.9 544.1L319.9 544.1C425.9 544.1 511.9 458.1 511.9 352.1L511.9 320.1C511.9 267.1 468.9 224.1 415.9 224.1L399.9 224.1C382.2 224.1 367.9 238.4 367.9 256.1C367.9 273.8 382.2 288.1 399.9 288.1L415.9 288.1C433.6 288.1 447.9 302.4 447.9 320.1L447.9 352.1C447.9 422.8 390.6 480.1 319.9 480.1L287.9 480.1C270.2 480.1 255.9 465.8 255.9 448.1L255.9 272.1L295.9 272.1C309.2 272.1 319.9 261.4 319.9 248.1C319.9 234.8 309.2 224.1 295.9 224.1L255.9 224.1L255.9 192.6C256 144.1 220 103.2 171.9 97.2L164 96.2z" />
                                </svg>
                            </div>
                            <div class="relative">
                                <input id="priceRightInput" type="number" placeholder="End price" class="rounded-md border-[var(--color-input-border)] w-full h-9 transition text-sm font-semibold text-[#52525B] placeholder-[#52525B] focus:outline-none focus:border-[var(--color-ring)] pl-7 pr-2 py-2" />
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="absolute top-2.5 left-2 max-w-4">
                                    <path d="M164 96.3C146.4 94.1 130.4 106.5 128.3 124C126.2 141.5 138.5 157.6 156 159.8L163.9 160.8C179.9 162.8 191.9 176.4 191.9 192.6L191.9 224.1L151.9 224.1C138.6 224.1 127.9 234.8 127.9 248.1C127.9 261.4 138.6 272.1 151.9 272.1L191.9 272.1L191.9 448.1C191.9 501.1 234.9 544.1 287.9 544.1L319.9 544.1C425.9 544.1 511.9 458.1 511.9 352.1L511.9 320.1C511.9 267.1 468.9 224.1 415.9 224.1L399.9 224.1C382.2 224.1 367.9 238.4 367.9 256.1C367.9 273.8 382.2 288.1 399.9 288.1L415.9 288.1C433.6 288.1 447.9 302.4 447.9 320.1L447.9 352.1C447.9 422.8 390.6 480.1 319.9 480.1L287.9 480.1C270.2 480.1 255.9 465.8 255.9 448.1L255.9 272.1L295.9 272.1C309.2 272.1 319.9 261.4 319.9 248.1C319.9 234.8 309.2 224.1 295.9 224.1L255.9 224.1L255.9 192.6C256 144.1 220 103.2 171.9 97.2L164 96.2z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 lg:p-4 space-y-2 lg:space-y-3 rounded-sm lg:rounded-lg bg-[#F8FAFC]">
                        <p class="text-sm md:text-base font-bold text-[#011C28]">
                            Ratings
                        </p>
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <div class="rating rating-sm">
                                <input type="radio" name="rating-2" wire:model.live="filterRating" value="1" class="mask mask-star-2 bg-orange-400" aria-label="1 star" />
                                <input type="radio" name="rating-2" wire:model.live="filterRating" value="2" class="mask mask-star-2 bg-orange-400" aria-label="2 star" checked="checked" />
                                <input type="radio" name="rating-2" wire:model.live="filterRating" value="3" class="mask mask-star-2 bg-orange-400" aria-label="3 star" />
                                <input type="radio" name="rating-2" wire:model.live="filterRating" value="4" class="mask mask-star-2 bg-orange-400" aria-label="4 star" />
                                <input type="radio" name="rating-2" wire:model.live="filterRating" value="5" class="mask mask-star-2 bg-orange-400" aria-label="5 star" />
                            </div>
                            <p class="text-sm md:text-base font-semibold text-[#011C28]">
                                {{ $filterRating }} star
                            </p>
                        </div>
                    </div>
                    <div class="p-3 lg:p-4 space-y-2 lg:space-y-3 rounded-sm lg:rounded-lg bg-[#F8FAFC]">
                        <p class="text-sm md:text-base font-bold text-[#011C28]">
                            Specialty
                        </p>
                        <div class="relative">
                            <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-1.5 left-2" />

                            <input name="search" type="search" wire:model.live="searchSpecialty" placeholder="Search" required class="rounded-md border-[#CBD5E1] w-full h-9 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-3" />
                        </div>
                        <div class="space-y-2 lg:space-y-3 mt-4 max-h-[300px] overflow-y-auto">
                            @if ($specialties->count() > 0)
                                @foreach ($specialties as $specialty)
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" class="checkbox checkbox-sm rounded-md" id="specialty-{{ $specialty->id }}" name="specialty-{{ $specialty->id }}" wire:model.live="filterSpecialty" value="{{ $specialty->id }}" />
                                        <label for="specialty-{{ $specialty->id }}" class="text-sm md:text-base font-normal text-[#52525B] cursor-pointer hover:opacity-90">{{ $specialty->name }}</label>
                                    </div>
                                @endforeach
                            @else
                                <div class="flex items-center justify-center w-full h-full">
                                    <p class="text-sm md:text-base font-medium text-[#52525B]" style="font-size: 11px; margin-top: 10px;">No specialties found</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 items-center gap-2 p-3 mt-2 border-t border-[#E2E8F0]">
                    @if ($apply_filters)
                        <label for="myScheduleSidebarDrawer" wire:click.prevent="resetFilters" role="button" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] w-full h-9 md:h-10 xl:h-11 rounded cursor-pointer transition-colors bg-[#F1F5F9] hover:bg-[#e9eef3]">Reset</label>
                    @else
                        <button type="button" wire:click.prevent="applyFilters" class="flex items-center justify-center text-xs md:text-sm font-bold text-white w-full h-9 md:h-10 xl:h-11 rounded cursor-pointer transition-colors bg-[#115069] hover:bg-[#0c485f]">
                            Apply Filter
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#sortingValue').on('change', function() {
                var value = $(this).val();

                @this.set('sortingValue', value);
            });
            $('#priceLeftInput').on('change', function() {
                var value = $(this).val();
                @this.set('filterMinPrice', value);
            });
            $('#priceRightInput').on('change', function() {
                var value = $(this).val();
                @this.set('filterMaxPrice', value);
            });
        });
        document.addEventListener("DOMContentLoaded", () => {
            window.handleToggleSidebar = () => {
                const drawerCheckbox = document.getElementById(
                    "myScheduleSidebarDrawer"
                );
                if (drawerCheckbox) {
                    drawerCheckbox.checked = true;
                }
            };

            //NoUiSlider
            const rangeSlider = document.getElementById("rangeSlider");
            const leftInputEl = document.getElementById("priceLeftInput");
            const rightInputEl = document.getElementById("priceRightInput");
            const inputs = [leftInputEl, rightInputEl];

            noUiSlider.create(rangeSlider, {
                start: [10, 1000],
                connect: true,
                range: {
                    min: 0,
                    max: 5000,
                },
            });
            rangeSlider.noUiSlider.on("update", function(values, handle) {
                inputs[handle].value = values[handle];
                @this.set('filterMinPrice', values[0]);
                @this.set('filterMaxPrice', values[1]);
            });
        });
    </script>
@endpush
