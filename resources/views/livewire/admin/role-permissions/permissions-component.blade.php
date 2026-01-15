<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="#" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            Dr. JOHN DOE
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('admin.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.userRoles') }}">Roles</a>
                                </li>
                                <li class="text-[#52525B]">Permissions</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:flex items-center sm:flex-wrap gap-3 xl:gap-4">
                    <a href="#" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="user-round-cog" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">Role</span>
                    </a>
                    <a href="#" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 active [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="folder-git-2" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">Permissions</span>
                    </a>
                </div>
            </div>
            <form action="">
                <div class="rounded-md md:rounded-xl lg:rounded-2xl border border-[#F8FAFC] bg-white mt-6">
                    <div class="grid grid-cols-7 sm:grid-cols-9 gap-1 px-3 lg:px-4 py-2.5 lg:py-3 m-2 rounded-md md:rounded-xl bg-[#F1F5F9]">
                        <div class="text-sm lg:text-base font-semibold lg:font-black text-[#27272A] col-span-3 sm:col-span-5">
                            Module/Feature
                        </div>
                        <div class="text-sm lg:text-base font-semibold lg:font-black text-[#27272A] text-center">
                            View
                        </div>
                        <div class="text-sm lg:text-base font-semibold lg:font-black text-[#27272A] text-center">
                            Create
                        </div>
                        <div class="text-sm lg:text-base font-semibold lg:font-black text-[#27272A] text-center">
                            Edit
                        </div>
                        <div class="text-sm lg:text-base font-semibold lg:font-black text-[#27272A] text-center">
                            Delete
                        </div>
                    </div>

                    @foreach ($permissions as $permission)
                        <div data-accordion-item class="py-3 px-4 [&:not(:last-child)]:border-b border-[#E2E8F0] [&.active_[data-arrow-icon]]:rotate-90 [&.active_[data-accordion-details]]:block">
                            <div class="grid grid-cols-7 sm:grid-cols-9 gap-1">
                                <button data-accordion-btn type="button" class="flex items-center gap-1 sm:gap-2 col-span-3 sm:col-span-5 w-full hover:opacity-80">
                                    <img data-arrow-icon src="{{ asset('assets/icons/admin/chevron_forward.svg') }}" loading="lazy" alt="right arrow icon" class="max-w-5 lg:max-w-6 transition-all" />
                                    <span class="text-sm lg:text-base font-semibold text-[#27272A] text-start line-clamp-1">{{ $permission['label'] }}</span>
                                </button>
                                <div class="lg:flex lg:items-center lg:justify-center lg:size-10 lg:mx-auto lg:rounded-full lg:transition-all lg:hover:bg-gray-300 text-center">
                                    <input type="checkbox" class="checkbox w-[18px] md:w-5 h-[18px] md:h-5 rounded-[2px] border-2 border-[#3F3F46] checked:bg-green-600 checked:border-green-600 checked:before:bg-white" />
                                </div>
                                <div class="lg:flex lg:items-center lg:justify-center lg:size-10 lg:mx-auto lg:rounded-full lg:transition-all lg:hover:bg-gray-300 text-center">
                                    <input type="checkbox" class="checkbox w-[18px] md:w-5 h-[18px] md:h-5 rounded-[2px] border-2 border-[#3F3F46] checked:bg-green-600 checked:border-green-600 checked:before:bg-white" />
                                </div>
                                <div class="lg:flex lg:items-center lg:justify-center lg:size-10 lg:mx-auto lg:rounded-full lg:transition-all lg:hover:bg-gray-300 text-center">
                                    <input type="checkbox" class="checkbox w-[18px] md:w-5 h-[18px] md:h-5 rounded-[2px] border-2 border-[#3F3F46] checked:bg-green-600 checked:border-green-600 checked:before:bg-white" />
                                </div>
                                <div class="lg:flex lg:items-center lg:justify-center lg:size-10 lg:mx-auto lg:rounded-full lg:transition-all lg:hover:bg-gray-300 text-center">
                                    <input type="checkbox" class="checkbox w-[18px] md:w-5 h-[18px] md:h-5 rounded-[2px] border-2 border-[#3F3F46] checked:bg-green-600 checked:border-green-600 checked:before:bg-white" />
                                </div>
                            </div>
                            <div data-accordion-details class="space-y-2 mt-3" style="display: none">
                                @foreach ($permission['items'] as $item)
                                    <div class="grid grid-cols-7 sm:grid-cols-9 gap-1">
                                        <div class="col-span-3 sm:col-span-5 text-sm lg:text-base font-semibold text-[#27272A] text-start ml-3 md:ml-10 line-clamp-2">
                                            {{ $item['base'] }}
                                        </div>

                                        @foreach ($item['perms'] as $perm)
                                            <div class="lg:flex lg:items-center lg:justify-center lg:size-10 lg:mx-auto lg:rounded-full lg:transition-all lg:hover:bg-gray-300 text-center">
                                                <input type="checkbox" id="{{ $perm->permission }}" name="{{ $perm->permission }}" value="{{ $perm->permission }}" class="checkbox w-[18px] md:w-5 h-[18px] md:h-5 rounded-[2px] border-2 border-[#3F3F46] checked:bg-green-600 checked:border-green-600 checked:before:bg-white" />
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 my-4">
                    <div class="grid grid-cols-2 items-center gap-2 sm:col-span-4">
                        <button type="button" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-9 lg:h-11 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                            <span class="text-sm font-medium lg:font-bold">Save Permissions</span>
                        </button>
                    </div>
                </div>
            </form>
        </section>
    </main>
</div>

@push('scripts')
    <script>
        $(document).on("click", "[data-accordion-btn]", function() {
            const $item = $(this).closest("[data-accordion-item]");
            const $details = $item.find("[data-accordion-details]");

            // Close all others
            $item
                .siblings("[data-accordion-item]")
                .removeClass("active")
                .find("[data-accordion-details]")
                .stop(true, true)
                .slideUp(200);

            // Toggle current
            $item.toggleClass("active");
            $details.stop(true, true).slideToggle(200);
        });
    </script>
@endpush
