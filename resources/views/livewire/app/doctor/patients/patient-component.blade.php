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

                        <input name="search" type="search" wire:model.live='searchTerm' wire:keyup='resetPage' placeholder="Search" class="rounded-md border-[#CBD5E1] w-full h-[41px] lg:h-11 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-2" autocomplete="off" />
                    </div>
                    <button type="button" wire:click.prevent='exportPatients' class="flex items-center flex-wrap gap-1 px-2 sm:px-3 xl:px-3.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg border border-[#E2E8F0] transition-colors hover:bg-gray-300 max-sm:absolute max-sm:top-0 max-sm:right-12">
                        <img src="{{ asset('assets/icons/admin/download.svg') }}" loading="lazy" alt="download icon" class="max-w-5 md:max-w-6" />
                        <span class="text-sm font-medium text-[#011C28]">Export</span>
                    </button>
                    <a href="{{ route('doctor.createPatients') }}" class="flex items-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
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
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Age</span>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Gender</span>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Last Visit</span>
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
                                                {{ $patient->date_of_birth ? \Carbon\Carbon::parse($patient->date_of_birth)->age . ' yrs' : 'N/A' }}
                                            </p>
                                        </td>
                                        <td class="p-2 md:p-3">
                                            <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-24">
                                                {{ $patient->gender }}
                                            </p>
                                        </td>
                                        <td class="p-2 md:p-3">
                                            <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-32">
                                                {{ $patient->created_at->format('d M, Y') }}
                                            </p>
                                        </td>
                                        <td class="p-2 md:p-3">
                                            <div class="flex justify-end">
                                                <a href="{{ route('doctor.patientDetails', ['id' => $patient->id]) }}" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-lg:py-2 min-w-24 xl:min-w-[128px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                                                    View Profile
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="p-6 py-8 text-center bg-gray-50 rounded-b-lg">
                                        <div class="flex flex-col items-center justify-center gap-2 py-6">
                                            <svg class="w-14 h-14 opacity-70 mb-2" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                                                <rect x="8" y="18" width="48" height="32" rx="4" fill="#F3F4F6" />
                                                <rect x="12" y="22" width="40" height="24" rx="2" fill="#E0E7EF" />
                                                <path d="M21 29h22M21 35h22" stroke="#CBD5E1" stroke-width="2" stroke-linecap="round" />
                                                <circle cx="18" cy="46" r="2" fill="#D1D5DB" />
                                                <circle cx="32" cy="46" r="2" fill="#D1D5DB" />
                                                <circle cx="46" cy="46" r="2" fill="#D1D5DB" />
                                                <rect x="24" y="7" width="16" height="6" rx="3" fill="#FACC15" />
                                                <rect x="28" y="40" width="8" height="2" rx="1" fill="#CBD5E1" />
                                            </svg>
                                            <p class="text-base md:text-lg text-gray-400">
                                                No patients found
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 border-t border-[#E2E8F0] pt-6 lg:pt-7 pl-4 lg:pl-5 pr-4 lg:pr-5 pb-4 lg:pb-5">
                    <div class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2" wire:ignore>
                        <select class="niceSelect w-[68px]" id="sortingValue">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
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
