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
                            User Roles & Permissions
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('admin.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.users') }}">User Management</a>
                                </li>
                                <li class="text-[#52525B]">Roles & Permissions</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="flex items-center flex-wrap gap-2 xl:gap-4">
                    <button type="button" class="flex items-center flex-wrap gap-1 px-4 py-2 h-[41px] lg:h-11 rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700" onclick="addNewRole.showModal()">
                        <img src="{{ asset('assets/icons/admin/plus-white.svg') }}" loading="lazy" alt="plus icon" class="max-w-5 lg:max-w-6" />
                        <span class="text-sm font-medium text-white">Add New Role</span>
                    </button>
                </div>
            </div>
            <div class="grid sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 items-start gap-4 mt-6">
                @foreach ($roles as $role)
                    <a href="{{ route('admin.rolesPermissions', ['role_id' => $role->id]) }}" class="{{ $role->status == 1 ? 'block rounded-lg' : 'inactive' }} rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC] transition-all hover:shadow">
                        <div class="px-3 py-4 md:p-5 xl:p-6">
                            <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                {{ $role->name }}
                            </p>
                            <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                {{ $role->description ?? 'No description added' }}
                            </p>
                            <div class="flex items-center flex-wrap gap-2 mt-2 [.inactive_&]:opacity-80">
                                <div class="avatar-group -space-x-2">
                                    <div class="avatar border-none">
                                        <div class="size-8 rounded-full overflow-hidden">
                                            <img src="https://img.daisyui.com/images/profile/demo/batperson@192.webp" loading="lazy" class="size-full" />
                                        </div>
                                    </div>
                                    <div class="avatar border">
                                        <div class="size-8 rounded-full overflow-hidden bg-[#FFEDD5]">
                                            <span class="flex items-center justify-center size-full text-sm font-black text-[#C2410C]">M</span>
                                        </div>
                                    </div>
                                    <div class="avatar border-none">
                                        <div class="size-8 rounded-full overflow-hidden">
                                            <img src="https://img.daisyui.com/images/profile/demo/averagebulk@192.webp" loading="lazy" class="size-full" />
                                        </div>
                                    </div>
                                    <div class="avatar avatar-placeholder border bg-[#115069]">
                                        <div class="h-8 min-w-8 w-auto rounded-full">
                                            <span class="text-sm font-semibold text-white">2k+</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-sm font-normal text-[#52525B] [.inactive_&]:text-[#94A3B8]">
                                    people joined
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                            <button type="button" onclick="openEditRole({{ $role->id }})" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                Edit Role
                            </button>

                            <div class="flex justify-end items-center flex-wrap gap-1">
                                <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                    {{ $role->status == 1 ? 'Active' : 'In-Active' }}
                                </p>
                                <input type="checkbox" wire:click="changeStatus({{ $role->id }}, {{ $role->status == 1 ? 0 : 1 }})" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" {{ $role->status == 1 ? 'checked' : '' }} />
                            </div>

                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

    <!-- Add New Role Modal  -->
    <dialog wire:ignore.self id="addNewRole" class="modal">
        <div class="modal-box">
            <div class="border-b border-gray-200 pb-1">
                <h3 class="text-lg font-bold">Create New Role</h3>
                <form method="dialog">
                    <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">
                        ✕
                    </button>
                </form>
            </div>
            <form wire:submit.prevent='storeData' class="mt-4 space-y-4 lg:space-y-5">
                <div class="flex flex-col gap-1 md:gap-2">
                    <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Role Name*</label>
                    <input name="name" wire:model.blur='name' type="text" placeholder="Enter role name" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                    @error('name')
                        <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-1 md:gap-2">
                    <label for="description" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Role Description</label>
                    <textarea wire:model.blur='description' rows="5" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here"></textarea>
                    @error('description')
                        <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" class="flex items-center flex-wrap gap-1 px-3 lg:px-4 h-10 lg:h-11 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Cancel</span>
                    </button>
                    <button type="submit" class="flex items-center flex-wrap gap-1 px-3 lg:px-4 h-10 lg:h-11 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">
                            {!! loadingStateWithText('storeData', 'Save') !!}
                        </span>
                    </button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

    <!-- Edit Role Modal  -->
    <dialog wire:ignore.self id="editRoleModal" class="modal">
        <div class="modal-box">
            <div class="border-b border-gray-200 pb-1">
                <h3 class="text-lg font-bold">Create New Role</h3>
                <form method="dialog">
                    <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">
                        ✕
                    </button>
                </form>
            </div>
            <form wire:submit.prevent='updateData' class="mt-4 space-y-4 lg:space-y-5">
                <div class="flex flex-col gap-1 md:gap-2">
                    <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Role Name*</label>
                    <input name="name" wire:model.blur='name' type="text" placeholder="Enter role name" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                    @error('name')
                        <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-col gap-1 md:gap-2">
                    <label for="description" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Role Description</label>
                    <textarea wire:model.blur='description' rows="5" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here"></textarea>
                    @error('description')
                        <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" class="flex items-center flex-wrap gap-1 px-3 lg:px-4 h-10 lg:h-11 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Cancel</span>
                    </button>
                    <button type="submit" class="flex items-center flex-wrap gap-1 px-3 lg:px-4 h-10 lg:h-11 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">
                            {!! loadingStateWithText('storeData', 'Save') !!}
                        </span>
                    </button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>
</div>

@push('scripts')
    <script>
        function openEditRole(roleId) {
            // set hidden input or call Livewire method
            document.getElementById('editRoleId').value = roleId;
            document.getElementById('editRoleModal').showModal();
        }
    </script>
@endpush
