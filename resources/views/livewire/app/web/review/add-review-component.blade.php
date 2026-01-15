<div>
    <main class="main_content_wrapper mt-0 lg:mt-1 ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-center items-center mb-0 md:mb-1">
                <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A] text-center">
                    Add Review
                </h3>
            </div>

            <div class="max-w-[840px] w-full mx-auto mt-0 md:mt-1 space-y-2 md:space-y-5 lg:space-y-1">
                @if ($appointment)
                    <div class="rounded-md md:rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] py-3 px-2 lg:p-5 xl:p-6 space-y-3 lg:space-y-5 xl:space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-[auto_auto_1fr] items-center gap-3 xl:gap-x-8 rounded-md md:rounded-lg bg-white py-3 px-2 lg:p-5 xl:p-6">
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 border border-[#E2E8F0]">
                                    <img src="{{ asset('assets/icons/admin/calendar_clock.svg') }}" loading="lazy" alt="calender icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <div>
                                    <p class="text-sm lg:text-base font-semibold lg:font-bold text-[#011C28]">
                                        {{ \Carbon\Carbon::parse($appointment->date)->format('d F Y (D)') }}
                                    </p>
                                    <p class="text-xs lg:text-sm text-[#52525B]">
                                        {{ \Carbon\Carbon::parse($appointment->time)->format('g:i A') }}
                                    </p>
                                </div>
                            </div>
                            @if ($appointment->attend_type == 'inperson')
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                    <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 border border-[#E2E8F0]">
                                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                    </div>
                                    <div>
                                        <p class="text-sm lg:text-base font-semibold lg:font-bold text-[#011C28]">
                                            In-Person
                                        </p>
                                    </div>
                                </div>
                            @else
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                    <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 border border-[#E2E8F0]">
                                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                    </div>
                                    <div>
                                        <p class="text-sm lg:text-base font-semibold lg:font-bold text-[#011C28]">
                                            Virtual
                                        </p>
                                    </div>
                                </div>
                            @endif
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                                @php
                                    $doctor = getUserByID($appointment->doctor_id);
                                @endphp
                                <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                                    @if ($doctor && $doctor->avatar)
                                        <img src="{{ asset($doctor->avatar) }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                                    @else
                                        <img src="{{ asset('assets/images/admin/doctor.png') }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                        Dr. {{ $doctor ? $doctor->full_name : 'N/A' }}
                                    </p>
                                    @if ($doctor && $doctor->specialization)
                                        <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                            {{ $doctor->specialization }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($review)
                        <div class="flex justify-center">
                            <div class="w-full bg-white rounded-xl shadow p-5 md:p-7 flex flex-col gap-4 max-w-2xl border border-[#E2E8F0]">
                                <h3 class="text-xl lg:text-2xl font-bold text-[#27272A] mb-4">Your Review</h3>
                                <div class="flex items-center gap-3">
                                    <div class="flex flex-col">
                                        <span class="font-semibold text-[#011C28] text-base leading-tight">
                                            {{ getUserByID($review->user_id)->full_name ?? 'You' }}
                                        </span>
                                        <span class="text-xs text-[#94A3B8] leading-tight">
                                            Reviewed on {{ \Carbon\Carbon::parse($review->created_at)->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="flex gap-0.5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $review->rating)
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star" class="w-5 h-5" />
                                            @else
                                                <img src="{{ asset('assets/icons/admin/star_border.svg') }}" alt="star outline" class="w-5 h-5 opacity-40" />
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-sm font-medium text-[#f59e42] ml-2 align-middle">
                                        {{ $review->rating }}/5
                                    </span>
                                </div>
                                <div class="border-t border-[#E2E8F0] pt-4">
                                    <p class="text-[#52525B] text-sm md:text-base mb-0">
                                        {{ $review->comment }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-white p-6 rounded-lg shadow-md border border-[#E2E8F0]">
                            <h3 class="text-xl lg:text-2xl font-bold text-[#27272A] mb-4">Submit a Review</h3>
                            <form wire:submit.prevent="submitReview" class="space-y-4" wire:loading.attr='disabled' wire:target='submitReview'>

                                <div>
                                    <label for="review-rating" class="block text-sm font-medium text-[#52525B] mb-2">Rating</label>
                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                        <div class="rating rating-lg">
                                            <input type="radio" name="rating" wire:model.live="starRating" value="1" class="mask mask-star-2 bg-orange-400" aria-label="1 star" />
                                            <input type="radio" name="rating" wire:model.live="starRating" value="2" class="mask mask-star-2 bg-orange-400" aria-label="2 star" />
                                            <input type="radio" name="rating" wire:model.live="starRating" value="3" class="mask mask-star-2 bg-orange-400" aria-label="3 star" />
                                            <input type="radio" name="rating" wire:model.live="starRating" value="4" class="mask mask-star-2 bg-orange-400" aria-label="4 star" />
                                            <input type="radio" name="rating" wire:model.live="starRating" value="5" class="mask mask-star-2 bg-orange-400" aria-label="5 star" />
                                        </div>
                                        @if ($starRating > 0)
                                            <span class="text-sm font-medium text-[#f59e42]">
                                                {{ $starRating }}/5
                                            </span>
                                        @endif
                                    </div>
                                    @error('starRating')
                                        <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label for="review-content" class="block text-sm font-medium text-[#52525B] mb-2">Review</label>
                                    <textarea data-gramm="false"
                                        id="review-content"
                                        wire:model.blur="review_content"
                                        class="form-textarea block w-full rounded-md border border-[#E2E8F0] focus:border-[#115069] focus:ring-[#115069] transition px-3 py-2 text-sm md:text-base"
                                        rows="4"
                                        placeholder="Write your feedback..."></textarea>
                                    @error('review_content')
                                        <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <button type="submit" class="bg-[#115069] hover:bg-[#165b7d] text-white font-bold px-6 py-2 rounded-md transition">
                                        {!! loadingStateWithText('submitReview', 'Submit Review', '#fff') !!}
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                @else
                    <div class="bg-white p-6 rounded-lg shadow-md border border-[#E2E8F0]">
                        <p class="text-center text-[#52525B]">Appointment not found.</p>
                    </div>
                @endif
            </div>
        </section>
    </main>
</div>
