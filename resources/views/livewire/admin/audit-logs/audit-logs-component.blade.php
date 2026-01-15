<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <!-- Doctor List Table Section  -->
        <section class="mt-5 lg:mt-6">
            <div class="relative flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        Audit Logs
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li class="text-[#52525B]">Audit Logs</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div data-tabs>
                <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 mt-5 md:mt-8">
                    <div class="flex items-center flex-wrap gap-0.5 rounded-md md:rounded-lg p-1 bg-[#E2E8F0]">
                        <button type="button" data-tab="allusers" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 active [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            All Users({{ $totalUsers }})
                        </button>
                        <button type="button" data-tab="patients" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Patient({{ $totalPatients }})
                        </button>
                        <button type="button" data-tab="doctors" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Doctor({{ $totalDoctors }})
                        </button>
                        <button type="button" data-tab="admins" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Admin({{ $totalAdmins }})
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-2">
                        <button type="button" class="flex items-center flex-wrap gap-1 px-2 sm:px-3 xl:px-3.5 h-8 md:h-10 rounded-md md:rounded-lg border border-[#E2E8F0] transition-colors hover:bg-gray-300">
                            <img src="{{ asset('assets/icons/admin/download.svg') }}" loading="lazy" alt="download icon" class="max-w-5 md:max-w-6" />
                            <span class="text-sm font-medium text-[#011C28]">Export</span>
                        </button>
                    </div>
                </div>
                <div data-tab-contents class="p-2 rounded-md md:rounded-xl lg:rounded-2xl border border-[#F8FAFC] bg-white mt-6">
                    <div data-tab-content="allusers" class="active">
                        <div class="overflow-x-auto">
                            <table class="table">
                                <!-- head -->
                                <thead>
                                    <tr class="border-none bg-[#F1F5F9]">
                                        <th class="px-2 py-2 rounded-tl md:rounded-tl-[8px] rounded-bl md:rounded-bl-[8px]">
                                            <div class="flex items-center gap-3 pl-2 md:pl-3">
                                                <span class="text-sm font-semibold text-[#011C28]">Full Name</span>
                                            </div>
                                        </th>
                                        <th class="px-2 py-2">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="text-sm font-semibold text-[#011C28]">Joined</span>
                                            </div>
                                        </th>
                                        <th class="px-2 py-2">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="text-sm font-semibold text-[#011C28]">Role</span>
                                            </div>
                                        </th>
                                        <th align="right" class="px-2 py-2 rounded-tr md:rounded-tr-[8px] rounded-br md:rounded-br-[8px]">
                                            <span class="inline-block text-sm font-semibold text-[#011C28] text-end pr-2">Action</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($all_users as $all_user)
                                        <tr>
                                            <td class="p-2 md:p-3">
                                                <div class="flex items-center flex-wrap gap-2 pl-2 min-w-[250px] md:min-w-[300px]">
                                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full ml-1">
                                                        <div class="relative flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200">
                                                            @if ($all_user->avatar)
                                                                <img src="{{ asset($all_user->avatar) }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                                            @else
                                                                <div class="user_img chat-avatar" style="width: 35px; height: 35px;">
                                                                    <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                                                </div>
                                                            @endif
                                                            <div class="absolute bottom-[1.5px] right-[1px] size-2.5 rounded-full border-[1.5px] border-[#FAFAFA] bg-[#22C55E]"></div>
                                                        </div>
                                                        <div>
                                                            <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                                                {{ $all_user->full_name }}
                                                            </p>
                                                            <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 mt-0.5">
                                                                <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                                                <a href="mailto:{{ $all_user->email }}" class="text-xs md:text-sm font-medium text-[#52525B] hover:opacity-80">{{ $all_user->email }}</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                                    {{ $all_user->created_at->format('d/m/Y, h:ia') }}
                                                </p>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <div class="flex min-w-24">
                                                    <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#6075ff29] px-2.5 py-1 bg-[#6075ff14]">
                                                        <span class="text-xs md:text-sm font-bold text-[#2563EB]">{{ $all_user->role }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <div class="flex justify-end flex-wrap gap-1 min-w-[120px] lg:min-w-[130px]">
                                                    <a href="{{ route('admin.auditLogsDetails', ['id' => $all_user->id]) }}" class="flex items-center justify-center gap-1 rounded h-8 lg:h-10 px-2 transition-colors bg-[#F1F5F9] hover:bg-gray-200">
                                                        <img src="{{ asset('assets/icons/admin/search_activity.svg') }}" loading="lazy" alt="visiblity icon" class="max-w-4 lg:max-w-5" />
                                                        <span>Activity</span>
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
                                <select class="niceSelect w-[68px]">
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
                                {{ $all_users->links('livewire.app-pagination') }}
                            </div>
                        </div>
                    </div>
                    <div data-tab-content="patients" class="hidden">
                        <div class="overflow-x-auto">
                            <table class="table">
                                <!-- head -->
                                <thead>
                                    <tr class="border-none bg-[#F1F5F9]">
                                        <th class="px-2 py-2 rounded-tl md:rounded-tl-[8px] rounded-bl md:rounded-bl-[8px]">
                                            <div class="flex items-center gap-3 pl-2 md:pl-3">
                                                <span class="text-sm font-semibold text-[#011C28]">Full Name</span>
                                            </div>
                                        </th>
                                        <th class="px-2 py-2">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="text-sm font-semibold text-[#011C28]">Joined</span>
                                            </div>
                                        </th>
                                        <th class="px-2 py-2">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="text-sm font-semibold text-[#011C28]">Role</span>
                                            </div>
                                        </th>
                                        <th align="right" class="px-2 py-2 rounded-tr md:rounded-tr-[8px] rounded-br md:rounded-br-[8px]">
                                            <span class="inline-block text-sm font-semibold text-[#011C28] text-end pr-2">Action</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($patients as $patient)
                                        <tr>
                                            <td class="p-2 md:p-3">
                                                <div class="flex items-center flex-wrap gap-2 pl-2 min-w-[250px] md:min-w-[300px]">
                                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full ml-1">
                                                        <div class="relative flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200">
                                                            @if ($patient->avatar)
                                                                <img src="{{ asset($patient->avatar) }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                                            @else
                                                                <div class="user_img chat-avatar" style="width: 35px; height: 35px;">
                                                                    <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                                                </div>
                                                            @endif
                                                            <div class="absolute bottom-[1.5px] right-[1px] size-2.5 rounded-full border-[1.5px] border-[#FAFAFA] bg-[#22C55E]"></div>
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
                                                <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                                    {{ $patient->created_at->format('d/m/Y, h:ia') }}
                                                </p>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <div class="flex min-w-24">
                                                    <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#6075ff29] px-2.5 py-1 bg-[#6075ff14]">
                                                        <span class="text-xs md:text-sm font-bold text-[#2563EB]">{{ $patient->role }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <div class="flex justify-end flex-wrap gap-1 min-w-[120px] lg:min-w-[130px]">
                                                    <a href="{{ route('admin.auditLogsDetails', ['id' => $patient->id]) }}" class="flex items-center justify-center gap-1 rounded h-8 lg:h-10 px-2 transition-colors bg-[#F1F5F9] hover:bg-gray-200">
                                                        <img src="{{ asset('assets/icons/admin/search_activity.svg') }}" loading="lazy" alt="visiblity icon" class="max-w-4 lg:max-w-5" />
                                                        <span>Activity</span>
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
                                <select class="niceSelect w-[68px]">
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
                                {{ $patients->links('livewire.app-pagination') }}
                            </div>
                        </div>
                    </div>
                    <div data-tab-content="doctors" class="hidden">
                        <div class="overflow-x-auto">
                            <table class="table">
                                <!-- head -->
                                <thead>
                                    <tr class="border-none bg-[#F1F5F9]">
                                        <th class="px-2 py-2 rounded-tl md:rounded-tl-[8px] rounded-bl md:rounded-bl-[8px]">
                                            <div class="flex items-center gap-3 pl-2 md:pl-3">
                                                <span class="text-sm font-semibold text-[#011C28]">Full Name</span>
                                            </div>
                                        </th>
                                        <th class="px-2 py-2">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="text-sm font-semibold text-[#011C28]">Joined</span>
                                            </div>
                                        </th>
                                        <th class="px-2 py-2">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="text-sm font-semibold text-[#011C28]">Role</span>
                                            </div>
                                        </th>
                                        <th align="right" class="px-2 py-2 rounded-tr md:rounded-tr-[8px] rounded-br md:rounded-br-[8px]">
                                            <span class="inline-block text-sm font-semibold text-[#011C28] text-end pr-2">Action</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($doctors as $doctor)
                                        <tr>
                                            <td class="p-2 md:p-3">
                                                <div class="flex items-center flex-wrap gap-2 pl-2 min-w-[250px] md:min-w-[300px]">
                                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full ml-1">
                                                        <div class="relative flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200">
                                                            @if ($doctor->avatar)
                                                                <img src="{{ asset($doctor->avatar) }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                                            @else
                                                                <div class="user_img chat-avatar" style="width: 35px; height: 35px;">
                                                                    <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                                                </div>
                                                            @endif
                                                            <div class="absolute bottom-[1.5px] right-[1px] size-2.5 rounded-full border-[1.5px] border-[#FAFAFA] bg-[#22C55E]"></div>
                                                        </div>
                                                        <div>
                                                            <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                                                {{ $doctor->full_name }}
                                                            </p>
                                                            <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 mt-0.5">
                                                                <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                                                <a href="mailto:{{ $doctor->email }}" class="text-xs md:text-sm font-medium text-[#52525B] hover:opacity-80">{{ $doctor->email }}</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                                    {{ $doctor->created_at->format('d/m/Y, h:ia') }}
                                                </p>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <div class="flex min-w-24">
                                                    <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#6075ff29] px-2.5 py-1 bg-[#6075ff14]">
                                                        <span class="text-xs md:text-sm font-bold text-[#2563EB]">{{ $doctor->role }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <div class="flex justify-end flex-wrap gap-1 min-w-[120px] lg:min-w-[130px]">
                                                    <a href="{{ route('admin.auditLogsDetails', ['id' => $doctor->id]) }}" class="flex items-center justify-center gap-1 rounded h-8 lg:h-10 px-2 transition-colors bg-[#F1F5F9] hover:bg-gray-200">
                                                        <img src="{{ asset('assets/icons/admin/search_activity.svg') }}" loading="lazy" alt="visiblity icon" class="max-w-4 lg:max-w-5" />
                                                        <span>Activity</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 border-t border-[#E2E8F0] pt-6 lg:pt-7 pl-4 lg:pl-5 pr-4 lg:pr-5 pb-4 lg:pb-5">
                            <div class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2">
                                <select class="niceSelect w-[68px]">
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
                    <div data-tab-content="admins" class="hidden">
                        <div class="overflow-x-auto">
                            <table class="table">
                                <!-- head -->
                                <thead>
                                    <tr class="border-none bg-[#F1F5F9]">
                                        <th class="px-2 py-2 rounded-tl md:rounded-tl-[8px] rounded-bl md:rounded-bl-[8px]">
                                            <div class="flex items-center gap-3 pl-2 md:pl-3">
                                                <span class="text-sm font-semibold text-[#011C28]">Full Name</span>
                                            </div>
                                        </th>
                                        <th class="px-2 py-2">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="text-sm font-semibold text-[#011C28]">Joined</span>
                                            </div>
                                        </th>
                                        <th class="px-2 py-2">
                                            <div class="flex items-center flex-wrap gap-2">
                                                <span class="text-sm font-semibold text-[#011C28]">Role</span>
                                            </div>
                                        </th>
                                        <th align="right" class="px-2 py-2 rounded-tr md:rounded-tr-[8px] rounded-br md:rounded-br-[8px]">
                                            <span class="inline-block text-sm font-semibold text-[#011C28] text-end pr-2">Action</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($admins as $admin)
                                        <tr>
                                            <td class="p-2 md:p-3">
                                                <div class="flex items-center flex-wrap gap-2 pl-2 min-w-[250px] md:min-w-[300px]">
                                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full ml-1">
                                                        <div class="relative flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200">
                                                            @if ($admin->avatar)
                                                                <img src="{{ asset($admin->avatar) }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                                            @else
                                                                <div class="user_img chat-avatar" style="width: 35px; height: 35px;">
                                                                    <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                                                </div>
                                                            @endif
                                                            <div class="absolute bottom-[1.5px] right-[1px] size-2.5 rounded-full border-[1.5px] border-[#FAFAFA] bg-[#22C55E]"></div>
                                                        </div>
                                                        <div>
                                                            <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                                                {{ $admin->full_name }}
                                                            </p>
                                                            <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 mt-0.5">
                                                                <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                                                <a href="mailto:{{ $admin->email }}" class="text-xs md:text-sm font-medium text-[#52525B] hover:opacity-80">{{ $admin->email }}</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                                    {{ $admin->created_at->format('d/m/Y, h:ia') }}
                                                </p>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <div class="flex min-w-24">
                                                    <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#6075ff29] px-2.5 py-1 bg-[#6075ff14]">
                                                        <span class="text-xs md:text-sm font-bold text-[#2563EB]">{{ $admin->role }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-2 md:p-3">
                                                <div class="flex justify-end flex-wrap gap-1 min-w-[120px] lg:min-w-[130px]">
                                                    <a href="{{ route('admin.auditLogsDetails', ['id' => $admin->id]) }}" class="flex items-center justify-center gap-1 rounded h-8 lg:h-10 px-2 transition-colors bg-[#F1F5F9] hover:bg-gray-200">
                                                        <img src="{{ asset('assets/icons/admin/search_activity.svg') }}" loading="lazy" alt="visiblity icon" class="max-w-4 lg:max-w-5" />
                                                        <span>Activity</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 border-t border-[#E2E8F0] pt-6 lg:pt-7 pl-4 lg:pl-5 pr-4 lg:pr-5 pb-4 lg:pb-5">
                            <div class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2">
                                <select class="niceSelect w-[68px]">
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
                                <button type="button" class="flex items-center justify-center size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-[var(--color-primary)] hover:text-white disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                                    <i data-lucide="chevron-left" class="max-lg:max-w-4"></i>
                                </button>
                                <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] active [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                                    1
                                </a>
                                <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                                    2
                                </a>
                                <div class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden pointer-events-none">
                                    ...
                                </div>
                                <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                                    9
                                </a>
                                <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                                    10
                                </a>
                                <button type="button" class="flex items-center justify-center size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-[var(--color-primary)] hover:text-white disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                                    <i data-lucide="chevron-right" class="max-lg:max-w-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
