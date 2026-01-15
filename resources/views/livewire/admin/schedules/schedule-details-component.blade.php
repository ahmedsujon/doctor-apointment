<div>
    <main
        class="mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <!-- Calender Section  -->
        <section>
            <div
                class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        Schedule Details
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.schedules') }}">Schedule</a>
                            </li>
                            <li class="text-[#52525B]">Details</li>
                        </ul>
                    </div>
                </div>

            </div>
            <div data-tabs>
                <div class="sm:items-center max-sm:flex-col flex-wrap gap-4">
                    <h6>{{ getUserNameByID($scheduleData->user_id) }}</h6>
                    <small>{{ $scheduleData->date }}</small>
                </div>
                <div data-tab-contents class="p-2 rounded-md md:rounded-xl lg:rounded-2xl border border-[#F8FAFC] bg-white mt-6">
                    <div data-tab-content="allusers" class="active">
                        <div class="overflow-x-auto">
                            <table class="table w-full border border-gray-200 rounded-lg overflow-hidden">
                                <thead>
                                    <tr class="bg-[#F1F5F9]">
                                        <th class="px-4 py-3 w-[25%] text-left">
                                            <span class="text-sm font-semibold text-[#011C28]">Time Slot</span>
                                        </th>
                                        <th class="px-4 py-3 w-[25%] text-start">
                                            <span class="text-sm font-semibold text-[#011C28]">Action</span>
                                        </th>
                                        {{-- vertical divider only once --}}
                                        <th class="px-4 py-3 w-[25%] text-left border-l border-gray-200">
                                            <span class="text-sm font-semibold text-[#011C28]">Time Slot</span>
                                        </th>
                                        <th class="px-4 py-3 w-[25%] text-start">
                                            <span class="text-sm font-semibold text-[#011C28]">Action</span>
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @if ($slots->count() > 0)
                                        @foreach ($slots->chunk(2) as $chunk)
                                            <tr class="border-t border-gray-100">
                                                @foreach ($chunk as $i => $slot)
                                                    <td class="py-4 px-4 align-middle w-[25%] border border-gray-200">
                                                        <span class="text-sm px-3 py-1 font-bold text-[#011C28] bg-[#F1F5F9]" style="border-radius: 5px;">{{ Carbon\Carbon::parse($slot->slot_start_time)->format('H:i A') }}</span>
                                                        -
                                                        <span class="text-sm px-3 py-1 font-bold text-[#011C28] bg-[#F1F5F9]" style="border-radius: 5px;">{{ Carbon\Carbon::parse($slot->slot_end_time)->format('H:i A') }}</span>
                                                    </td>
                                                    <td class="py-4 px-4 align-middle w-[25%] border border-gray-200">
                                                        <div class="flex justify-start items-center">
                                                            @if ($slot->status == 1)
                                                                <button wire:click.prevent='changeSlotStatus({{ $slot->id }})' wire:loading.attr='disabled' type="button" class="flex items-center flex-wrap gap-1 px-2 py-2 rounded border border-[#E2E8F0] transition-colors hover:bg-gray-300 max-sm:absolute max-sm:top-0 max-sm:right-12" title="Enabled">
                                                                    <img src="{{ asset('custom-assets/icons/ban.svg') }}" class="max-w-3 md:max-w-4">
                                                                </button>
                                                            @else
                                                                <button wire:click.prevent='changeSlotStatus({{ $slot->id }})' wire:loading.attr='disabled' type="button" class="flex items-center flex-wrap gap-1 px-2 py-2 rounded border border-[#E2E8F0] transition-colors hover:bg-gray-300 max-sm:absolute max-sm:top-0 max-sm:right-12" title="Disabled">
                                                                    <img src="{{ asset('custom-assets/icons/ban-red.svg') }}" class="max-w-3 md:max-w-4">
                                                                </button>
                                                            @endif
                                                            {{-- <a href="#"
                                                                class="flex items-center justify-center gap-1 rounded h-8 lg:h-10 px-3 transition-colors bg-[#F1F5F9] hover:bg-gray-200">
                                                                <img src="{{ asset('assets/icons/admin/search_activity.svg') }}"
                                                                    loading="lazy" alt="activity icon"
                                                                    class="w-4 h-4 lg:w-5 lg:h-5" />
                                                                <span>Activity</span>
                                                            </a> --}}
                                                        </div>
                                                    </td>
                                                @endforeach

                                                {{-- Fill empty if odd number of slots --}}
                                                @if ($chunk->count() < 2)
                                                    <td class="py-5 px-4 w-[25%] border border-gray-200"></td>
                                                    <td class="py-5 px-4 w-[25%] border border-gray-200"></td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="4" class="p-4 text-center">
                                                <p class="text-sm text-[#52525B]">No time slots available.</p>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>

</div>
@push('scripts')
    <script>
        window.addEventListener('showScheduleInfoModal', event => {
            document.getElementById('scheduleInfoModal').show();
        });
    </script>
@endpush
