<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <div class="grid grid-cols-[auto_1fr] items-center gap-3 p-3 md:p-4 xl:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#56ccf280]">
                <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/stethoscope-lg.svg') }}" loading="lazy" alt="stethoscope icon" class="max-lg:max-w-5" />
                </div>
                <div>
                    <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                        {{ $totalDoctors }}
                    </div>
                    <p class="text-xs md:text-sm font-semibold text-[#011C28] mt-0.5">
                        Total Doctor
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-[auto_1fr] items-center gap-3 p-3 md:p-4 xl:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#6fcf9780]">
                <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/online_prediction.svg') }}" loading="lazy" alt="prediction icon" class="max-lg:max-w-5" />
                </div>
                <div>
                    <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                        {{ $availableDoctors }}
                    </div>
                    <p class="text-xs md:text-sm font-semibold text-[#011C28] mt-0.5">
                        Available Today
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-[auto_1fr] items-center gap-3 max-sm:col-span-2 p-3 md:p-4 xl:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#cf6f714d]">
                <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/travel.svg') }}" loading="lazy" alt="travel icon" class="max-lg:max-w-5" />
                </div>
                <div>
                    <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                        {{ $leaveDoctors }}
                    </div>
                    <p class="text-xs md:text-sm font-semibold text-[#011C28] mt-0.5">
                        On Leave
                    </p>
                </div>
            </div>
        </section>

        <!-- Doctor List Table Section  -->
        <section class="mt-5 lg:mt-6">
            <div class="relative flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        Doctors
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li class="text-[#52525B]">Doctors</li>
                        </ul>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-2">
                    <div class="relative sm:max-w-40 md:max-w-48 xl:max-w-56">
                        <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-2 lg:top-2.5 left-2" />

                        <input name="search" type="search" wire:model.live='searchTerm' placeholder="Search" class="rounded-md border-[#CBD5E1] w-full h-[41px] lg:h-11 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-2" autocomplete="off" />
                    </div>
                    <button type="button" wire:click.prevent='exportDoctors' class="flex items-center flex-wrap gap-1 px-2 sm:px-3 xl:px-3.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg border border-[#E2E8F0] transition-colors hover:bg-gray-300 max-sm:absolute max-sm:top-0 max-sm:right-12">
                        <img src="{{ asset('assets/icons/admin/download.svg') }}" loading="lazy" alt="download icon" class="max-w-5 md:max-w-6" />
                        <span class="text-sm font-medium text-[#011C28]">
                            {!! loadingStateWithText('exportDoctors', 'Export') !!}
                        </span>
                    </button>
                    <a href="{{ route('admin.createDoctors') }}" class="flex items-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
                        <img src="{{ asset('assets/icons/admin/person_add_white.svg') }}" loading="lazy" alt="user icon" class="max-w-6" />
                        <span class="text-sm font-medium text-white md:mr-2">Add New Doctor</span>
                    </a>
                </div>
            </div>
            <div class="p-2 rounded-md md:rounded-xl lg:rounded-2xl border border-[#F8FAFC] bg-white mt-6">
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr class="border-none bg-[#F1F5F9]">
                                <th class="px-2 py-2 rounded-tl md:rounded-tl-[8px] rounded-bl md:rounded-bl-[8px]">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 md:pl-3">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" wire:model.live='selectAll' value='1' />
                                        <span class="text-sm font-semibold text-[#011C28]">Doctor</span>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Contact</span>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Available</span>
                                    </div>
                                </th>
                                <th class="px-2 py-2 rounded-tr md:rounded-tr-[8px] rounded-br md:rounded-br-[8px] text-end">
                                    <span class="inline-block text-sm font-semibold text-[#011C28] text-end pr-2">Action</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($doctors as $doctor)
                                <tr>
                                    <td class="p-2 md:p-3">
                                        <div class="flex items-center flex-wrap gap-2 pl-2 min-w-[250px] md:min-w-[300px]">
                                            <input type="checkbox" wire:model.live='selected_ids' value='{{ $doctor->id }}' class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                            <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full ml-1">
                                                <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                                                    @if ($doctor->avatar)
                                                        <img src="{{ asset($doctor->avatar) }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                                                    @else
                                                        <div class="user_img chat-avatar" style="width: 35px; height: 35px;">
                                                            <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                                        {{ $doctor->full_name }}
                                                    </p>
                                                    <div class="flex items-center flex-wrap gap-2 mt-0.5">
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                                            <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ getDesignationByID($doctor->designation_id)->designation_name ?? null }}</span>
                                                        </div>
                                                        <div class="flex items-center flex-wrap gap-1">
                                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star" class="max-w-4 md:max-w-5" />
                                                            <span class="text-xs md:text-sm font-semibold text-[#52525B]">{{ $doctor->review_summary['average'] }}({{ $doctor->review_summary['total'] }})</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-2 md:p-3">
                                        <div class="grid grid-cols-[auto_1fr] items-center gap-1 min-w-52">
                                            <img src="{{ asset('assets/icons/admin/call.svg') }}" loading="lazy" alt="call icon" class="max-w-4 md:max-w-5" />
                                            <a href="tel:{{ $doctor->phone }}" class="text-sm md:text-base font-medium text-[#52525B] line-clamp-1 hover:opacity-80">{{ $doctor->phone }}</a>
                                        </div>
                                        <div class="grid grid-cols-[auto_1fr] items-center gap-1 mt-0.5">
                                            <img src="{{ asset('assets/icons/auth/email.svg') }}" loading="lazy" alt="email" class="max-w-4 md:max-w-5" />
                                            <a href="mailto:{{ $doctor->email }}" class="text-sm md:text-base font-medium text-[#52525B] line-clamp-1 hover:opacity-80">{{ $doctor->email }}</a>
                                        </div>
                                    </td>
                                    <td class="p-2 md:p-3">
                                        <div class="min-w-[140px]">
                                            <div class="text-xs md:text-sm font-medium text-[#52525B] mt-0.5">
                                                {!! doctor_schedule_display($doctor->id) !!}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-2 md:p-3">
                                        <div class="flex justify-end">
                                            <a href="{{ route('admin.doctorsDetails', ['id' => $doctor->id]) }}" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-lg:py-2 min-w-24 xl:min-w-[128px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                                                View Profile
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 border-t border-[#E2E8F0] pt-6 lg:pt-7 pl-4 lg:pl-5 pr-4 lg:pr-5 pb-4 lg:pb-5">
                    <div class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2" wire:ignore>
                        <select class="niceSelect w-[68px]" id="sortingValue">
                            <option selected>10</option>
                            <option>20</option>
                            <option>50</option>
                            <option>100</option>
                        </select>
                        <p class="text-sm md:text-base font-bold lg:font-semibold text-[#52525B]">
                            Rows per page
                        </p>
                    </div>
                    <div class="flex items-center flex-wrap gap-1">
                        {{ $doctors->links('livewire.app-pagination') }}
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
