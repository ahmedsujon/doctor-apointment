<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <div class="grid grid-cols-[auto_1fr] items-center gap-3 p-3 md:p-4 xl:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#ffe37e80]">
                <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/hotel-gray.svg') }}" loading="lazy" alt="hotel icon" class="max-lg:max-w-5" />
                </div>
                <div>
                    <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                        {{ $totalPatients }}
                    </div>
                    <p class="text-xs md:text-sm font-semibold text-[#011C28] mt-0.5">
                        Total Patients
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-[auto_1fr] items-center gap-3 p-3 md:p-4 xl:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#56ccf280]">
                <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/man_2.svg') }}" loading="lazy" alt="man icon" class="max-lg:max-w-5" />
                </div>
                <div>
                    <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                        {{ $malePatients }}
                    </div>
                    <p class="text-xs md:text-sm font-semibold text-[#011C28] mt-0.5">
                        Male
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-[auto_1fr] items-center gap-3 max-sm:col-span-2 p-3 md:p-4 xl:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#cf6fac4d]">
                <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/woman_2.svg') }}" loading="lazy" alt="woman icon" class="max-lg:max-w-5" />
                </div>
                <div>
                    <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                        {{ $femalePatients }}
                    </div>
                    <p class="text-xs md:text-sm font-semibold text-[#011C28] mt-0.5">
                        Female
                    </p>
                </div>
            </div>
        </section>

        <!-- Doctor List Table Section  -->
        <section class="mt-5 lg:mt-6">
            <div class="relative flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        MY Patients
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li class="text-[#52525B]">Patients</li>
                        </ul>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-2">
                    <div class="relative sm:max-w-40 md:max-w-48 xl:max-w-56">
                        <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-2 lg:top-2.5 left-2" />

                        <input name="search" type="search" wire:model.live.debounce.300ms='searchTerm' placeholder="Search" class="rounded-md border-[#CBD5E1] w-full h-[41px] lg:h-11 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-2" autocomplete="off" />
                    </div>
                    <button type="button" wire:click.prevent='exportPatients' class="flex items-center flex-wrap gap-1 px-2 sm:px-3 xl:px-3.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg border border-[#E2E8F0] transition-colors hover:bg-gray-300 max-sm:absolute max-sm:top-0 max-sm:right-12">
                        <img src="{{ asset('assets/icons/admin/download.svg') }}" loading="lazy" alt="download icon" class="max-w-5 md:max-w-6" />
                        <span class="text-sm font-medium text-[#011C28]">Export</span>
                    </button>
                    <a href="{{ route('admin.createPatients') }}" class="flex items-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
                        <img src="{{ asset('assets/icons/admin/person_add_white.svg') }}" loading="lazy" alt="user icon" class="max-w-6" />
                        <span class="text-sm font-medium text-white md:mr-2">Add New Patient</span>
                    </a>
                </div>
            </div>
            <div class="p-2 rounded-md md:rounded-xl lg:rounded-2xl border border-[#F8FAFC] bg-white mt-6">
                <div class="overflow-x-auto">
                    <table class="table">
                        <!-- head -->
                        <thead>
                            <tr class="border-none bg-[#F1F5F9]">
                                <th class="px-2 py-2 rounded-tl md:rounded-tl-[8px] rounded-bl md:rounded-bl-[8px]">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 md:pl-3">
                                        <input type="checkbox" wire:model.live='selectAll' value='1' class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <span class="text-sm font-semibold text-[#011C28]">Patient</span>
                                        <button type="button" class="flex items-center justify-center rounded-full size-8 transition-all hover:bg-gray-300">
                                            <svg width="10" height="19" viewBox="0 0 10 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
                                                <path d="M9.32337 10.6094H0.675781L4.99943 18.6091L9.32337 10.6094Z" fill="#94A3B8" />
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Age</span>
                                        <button type="button" class="flex items-center justify-center rounded-full size-8 transition-all hover:bg-gray-300">
                                            <svg width="10" height="19" viewBox="0 0 10 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
                                                <path d="M9.32337 10.6094H0.675781L4.99943 18.6091L9.32337 10.6094Z" fill="#94A3B8" />
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Gender</span>
                                        <button type="button" class="flex items-center justify-center rounded-full size-8 transition-all hover:bg-gray-300">
                                            <svg width="10" height="19" viewBox="0 0 10 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
                                                <path d="M9.32337 10.6094H0.675781L4.99943 18.6091L9.32337 10.6094Z" fill="#94A3B8" />
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Last Visit</span>
                                        <button type="button" class="flex items-center justify-center rounded-full size-8 transition-all hover:bg-gray-300">
                                            <svg width="10" height="19" viewBox="0 0 10 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
                                                <path d="M9.32337 10.6094H0.675781L4.99943 18.6091L9.32337 10.6094Z" fill="#94A3B8" />
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th align="right" class="px-2 py-2 rounded-tr md:rounded-tr-[8px] rounded-br md:rounded-br-[8px]">
                                    <span class="inline-block text-sm font-semibold text-[#011C28] text-end pr-2">Action</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($patients->count() > 0)
                                @foreach ($patients as $patient)
                                    <tr>
                                        <td class="p-2 md:p-3">
                                            <div class="flex items-center flex-wrap gap-2 pl-2 min-w-[250px] md:min-w-[300px]">
                                                <input type="checkbox" wire:model.live='selected_ids' value='{{ $patient->id }}' class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full ml-1">
                                                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                                                        @if ($patient->avatar)
                                                            <img src="{{ asset($patient->avatar) }}" loading="lazy" alt="user image" class="size-full object-top" />
                                                        @else
                                                            <div class="user_img chat-avatar" style="width: 35px; height: 35px;">
                                                                <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="user image" class="size-full object-top" />
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                                            {{ $patient->full_name }}
                                                        </p>
                                                        <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 mt-0.5">
                                                            <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                                            <a href="mailto:{{ $patient->email }}" class="text-xs md:text-sm font-medium text-[#52525B] hover:opacity-80">{{ $patient->email }}</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-2 md:p-3">
                                            <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-20">
                                                @if ($patient->date_of_birth)
                                                    {{ \Carbon\Carbon::parse($patient->date_of_birth)->age }} yrs
                                                @else
                                                    N/A
                                                @endif
                                            </p>
                                        </td>
                                        <td class="p-2 md:p-3">
                                            <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-24">
                                                {{ $patient->gender ?? 'N/A' }}
                                            </p>
                                        </td>
                                        <td class="p-2 md:p-3">
                                            <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-32">
                                                @if ($patient->last_visit)
                                                    {{ \Carbon\Carbon::parse($patient->last_visit)->format('d M, Y') }}
                                                @else
                                                    N/A
                                                @endif
                                            </p>
                                        </td>
                                        <td class="p-2 md:p-3">
                                            <div class="flex justify-end">
                                                <a href="{{ route('admin.patientDetails', ['id' => $patient->id]) }}" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-lg:py-2 min-w-24 xl:min-w-[128px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                                                    View Profile
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td class="p-2 md:p-3 align-middle text-center">
                                        <div class="flex flex-col items-center justify-center" style="height:300px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="mb-3 w-12 h-12 text-[#94A3B8]" fill="none" viewBox="0 0 48 48">
                                                <rect width="40" height="28" x="4" y="12" rx="4" fill="#F1F5F9" />
                                                <rect width="36" height="20" x="6" y="16" rx="2" fill="#E2E8F0" />
                                                <path d="M14 8v8M34 8v8" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" />
                                                <rect x="18" y="24" width="12" height="2" rx="1" fill="#94A3B8" />
                                            </svg>
                                            <p class="text-sm md:text-base font-medium text-[#52525B]">
                                                No patient found
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 border-t border-[#E2E8F0] pt-6 lg:pt-7 pl-4 lg:pl-5 pr-4 lg:pr-5 pb-4 lg:pb-5">
                    <div wire:ignore class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2">
                        <select class="niceSelect w-[68px]" id="sortingValue">
                            <option value="10" {{ $sortingValue == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ $sortingValue == 20 ? 'selected' : '' }}>20</option>
                            <option value="50" {{ $sortingValue == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $sortingValue == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <p class="text-sm md:text-base font-bold lg:font-semibold text-[#52525B]">
                            Rows per page
                        </p>
                    </div>
                    <div class="flex items-center flex-wrap gap-1">
                        {{ $patients->links('livewire.app-pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#sortingValue').on('change', function() {
                var value = $(this).val();
                @this.set('sortingValue', value);
            });
        });
    </script>
@endpush
