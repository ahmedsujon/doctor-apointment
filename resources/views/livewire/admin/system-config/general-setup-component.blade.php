<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="javascript:history.back()" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            General Setup
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('admin.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.systemConfiguration') }}">configuration</a>
                                </li>
                                <li class="text-[#52525B]">General Setup</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-3 lg:gap-4">
                    <div class="relative sm:max-w-56">
                        <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-2 lg:top-2.5 left-2" />

                        <input name="search" type="search" placeholder="Search" required class="rounded-md border-[#CBD5E1] w-full h-[41px] lg:h-11
              transition text-sm font-medium placeholder-[#94A3B8] focus:outline
              focus:outline-[var(--color-primary)] pl-9 pr-2" />
                    </div>
                    <a href="/admin-assign-schedule.html" class="flex items-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
                        <img src="{{ asset('assets/icons/admin/support.svg') }}" loading="lazy" alt="support icon" class="max-w-6" />
                        <span class="text-sm font-medium text-white md:mr-2">Need Help?</span>
                    </a>
                </div>
            </div>
            <form wire:submit.prevent='updateClinicData' class="max-w-[840px] w-full mx-auto mt-12 lg:mt-16 xl:mt-[88px]">
                <div class="relative flex items-center justify-center rounded-full size-16 md:size-20 lg:size-24 0 xl:size-[160px] border-2 border-white shadow-[var(--box-shadow-md)] bg-[#F4F4F5] mx-auto mb-7 lg:mb-9">
                    <div wire:loading wire:target='logo' wire:key='logo'>
                        <span class="spinner-border spinner-border-xs" role="status" aria-hidden="true"></span> <small>Uploading</small>
                    </div>
                    @if ($logo)
                        <img src="{{ $logo->temporaryUrl() }}" class="absolute top-0 left-0 rounded-full size-16 md:size-40 lg:size-40 object-cover object-top" />
                    @elseif($uploadedLogo != '')
                        <img src="{{ asset($uploadedLogo) }}" class="absolute top-0 left-0 rounded-full size-16 md:size-40 lg:size-40 object-cover object-top" />
                    @endif
                    <label for="userFileUpload" class="absolute bottom-2 -right-1 flex items-center justify-center rounded-full size-[30px] bg-[#3F3F46] cursor-pointer hover:opacity-80">
                        <img src="{{ asset('assets/icons/admin/pen-4.svg') }}" loading="lazy" alt="pen icon" />
                    </label>
                    <input type="file" wire:model.blur="logo" id="userFileUpload" class="opacity-0 absolute pointer-events-none" />
                </div>
                <div class="space-y-3 lg:space-y-4">
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="clinic_name" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Clinic Name*</label>
                        <input name="name" wire:model.blur="clinic_name" type="text" placeholder="Enter clinic name" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                        @error('clinic_name')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="bio" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Bio</label>
                        <textarea wire:model.blur="bio" rows="4" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here"></textarea>
                        @error('bio')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="address" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Address</label>
                        <textarea wire:model.blur="address" rows="4" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here"></textarea>
                        @error('address')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="role" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Designation</label>
                        <select id="role" wire:model.blur="time_zone" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2">
                            <option value="America/New_York">(UTC−05:00) Eastern Time (New York)</option>
                            <option value="America/Detroit">(UTC−05:00) Eastern Time (Detroit)</option>
                            <option value="America/Kentucky/Louisville">(UTC−05:00) Eastern Time (Louisville, KY)</option>
                            <option value="America/Indiana/Indianapolis">(UTC−05:00) Eastern Time (Indianapolis, IN)</option>
                            <option value="America/Chicago">(UTC−06:00) Central Time (Chicago)</option>
                            <option value="America/Indiana/Knox">(UTC−06:00) Central Time (Knox, IN)</option>
                            <option value="America/Winnipeg">(UTC−06:00) Central Time (Winnipeg)</option>
                            <option value="America/Denver">(UTC−07:00) Mountain Time (Denver)</option>
                            <option value="America/Boise">(UTC−07:00) Mountain Time (Boise, ID)</option>
                            <option value="America/Phoenix">(UTC−07:00) Mountain Time (Arizona – no DST)</option>
                            <option value="America/Los_Angeles">(UTC−08:00) Pacific Time (Los Angeles)</option>
                            <option value="America/Vancouver">(UTC−08:00) Pacific Time (Vancouver)</option>
                            <option value="America/Anchorage">(UTC−09:00) Alaska Time (Anchorage)</option>
                            <option value="America/Juneau">(UTC−09:00) Alaska Time (Juneau)</option>
                            <option value="Pacific/Honolulu">(UTC−10:00) Hawaii-Aleutian Time (Honolulu)</option>
                        </select>
                        @error('time_zone')
                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 w-full h-10 lg:h-11 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">
                            {!! loadingStateWithText('updateClinicData', 'Save Changes') !!}
                        </span>
                    </button>
                </div>
            </form>
            <form action="" class="max-w-[840px] w-full mx-auto mt-12 lg:mt-16 xl:mt-[88px]">
                <div class="space-y-3 lg:space-y-4">
                    <div class="flex flex-col gap-1 md:gap-2 mt-8 md:mt-12 xl:mt-16">
                        <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Clinic Area (Department)</label>
                        <div class="flex items-center flex-wrap gap-2 lg:gap-3">
                            <button type="button" class="flex items-center gap-1 px-2 md:px-3 lg:px-4 py-2 rounded-full transition-colors bg-[#E2E8F0] hover:bg-[#d7dce2]" onclick="departmentDialog.showModal()">
                                <span class="flex items-center justify-center rounded-full size-8 md:size-10 lg:size-11">
                                    <img src="{{ asset('assets/icons/admin/edit.svg') }}" loading="lazy" alt="edit icon" class="max-w-5 lg:max-w-6" />
                                </span>
                                <span class="text-xs md:text-sm font-medium lg:font-bold text-[#52525Bs]">Add New</span>
                            </button>
                            @foreach ($departments as $department)
                                <button type="button" wire:click.prevent='editDepartmentData({{ $department->id }})' class="flex items-center gap-2 lg:gap-3 px-2 md:px-3 lg:px-4 py-2 rounded-full transition-colors bg-[#F8FAFC] hover:bg-[#eaedf0]">
                                    <span class="flex items-center justify-center rounded-full size-8 md:size-10 lg:size-11 shadow-[var(--box-shadow-md)] bg-[#FFF]">
                                        <img src="{{ asset($department->icon) }}" loading="lazy" alt="stethoscope icon" class="max-w-5 lg:max-w-6" />
                                    </span>
                                    <span class="text-xs md:text-sm font-medium lg:font-bold text-[#52525Bs]">{{ $department->name }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2 mt-8 md:mt-12 xl:mt-16">
                        <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Specialist (Designation)</label>
                        <div class="flex items-center flex-wrap gap-2 lg:gap-3">
                            <button type="button" class="flex items-center gap-1 px-2 md:px-3 lg:px-4 py-2 rounded-full transition-colors bg-[#E2E8F0] hover:bg-[#d7dce2]" onclick="designationDialog.showModal()">
                                <span class="flex items-center justify-center rounded-full size-8 md:size-10 lg:size-11">
                                    <img src="{{ asset('assets/icons/admin/edit.svg') }}" loading="lazy" alt="edit icon" class="max-w-5 lg:max-w-6" />
                                </span>
                                <span class="text-xs md:text-sm font-medium lg:font-bold text-[#52525Bs]">Add New</span>
                            </button>
                            @foreach ($designations as $designation)
                                <button type="button" wire:click.prevent='editDesignationData({{ $designation->id }})' class="flex items-center gap-2 lg:gap-3 px-2 md:px-3 lg:px-4 py-2 rounded-full transition-colors bg-[#F8FAFC] hover:bg-[#eaedf0]">
                                    <span class="flex items-center justify-center rounded-full size-8 md:size-10 lg:size-11 shadow-[var(--box-shadow-md)] bg-[#FFF]">
                                        <img src="{{ asset($designation->designation_icon) }}" loading="lazy" alt="stethoscope icon" class="max-w-5 lg:max-w-6" />
                                    </span>
                                    <span class="text-xs md:text-sm font-medium lg:font-bold text-[#52525Bs]">{{ $designation->designation_name }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <!-- Add Department Dialog -->
        <dialog wire:ignore.self id="departmentDialog" class="modal">
            <div class="modal-box rounded-md lg:rounded-xl border lg:border-2 border-[#FAFAFA] p-0 shadow-[0 20px 55px 20px rgba(0, 0, 0, 0.07)] max-w-[400px]">
                <div class="grid grid-cols-[1fr_auto] items-center gap-2 p-3 md:p-4 xl:p-5 bg-[#F1F5F9]">
                    <h3 class="text-sm md:text-base font-bold lg:font-black text-[#011C28] text-start">
                        Add Clinic Area or Department
                    </h3>
                    <form method="dialog">
                        <button class="flex items-center justify-center rounded-md lg:rounded-lg size-8 lg:shadow-[var(--box-shadow-md)] transition-all bg-[#FAFAFA] hover:bg-[#f7f7f7]">
                            <img src="{{ asset('assets/icons/admin/x.svg') }}" loading="lazy" alt="x icon" class="max-w-3 lg:max-w-5" />
                        </button>
                    </form>
                </div>

                <form wire:submit.prevent='storeDepartmentData' class="p-3 md:p-4 xl:p-5 space-y-3 lg:space-y-4">
                    <div class="flex flex-col items-center justify-center rounded-md md:rounded-lg lg:rounded-xl xl:rounded-2xl border border-dashed border-[#4C95B2] w-full min-h-48 p-2 space-y-2.5 bg-[#F1F5F9]">
                        <div class="flex items-center justify-center rounded-full size-10 lg:size-12 xl:size-16 bg-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/perm_media.svg') }}" loading="lazy" alt="media icon" class="max-w-5 lg:max-w-6" />
                        </div>
                        <p class="text-xs md:text-sm font-medium text-[#94A3B8] text-center">
                            File Format jpg, png, svg <br />
                            (max size 5MB, w*h-44*44px)
                        </p>
                        <div class="text-sm md:text-base font-bold lg:font-black text-[#27272A]">
                            <span>Drag And Drop Icon here</span>
                            <label for="departmentFileUpload" class="text-[#2D7E9F] cursor-pointer transition-all hover:opacity-80">
                                or Choose File</label>
                            <input type="file" wire:model.blur='icon' id="departmentFileUpload" class="absolute left-0 -z-10 opacity-0 pointer-events-none" />
                            @error('icon')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div wire:loading wire:target='icon' wire:key='icon'>
                            <span class="spinner-border spinner-border-xs" role="status" aria-hidden="true"></span> <small>Uploading</small>
                        </div>
                        @if ($icon)
                            <img src="{{ $icon->temporaryUrl() }}" class="img-fluid mt-2" style="height: 55px; width: 55px;" />
                        @elseif ($uploadedIcon)
                            <img src="{{ $uploadedIcon }}" class="img-fluid mt-2" style="height: 55px; width: 55px;" />
                        @endif
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="name" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Department Name</label>
                        <input wire:model.blur="name" type="text" placeholder="Enter department name" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                        @error('name')
                            <p style="font-size: 11.5px; color: red;">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <div class="modal-action p-3 md:p-4 xl:p-5 mt-0 bg-[#F1F5F9]">
                    <form method="dialog">
                        <button class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                            <span class="text-sm font-medium lg:font-bold">Cancel</span>
                        </button>
                    </form>
                    <button type="button" wire:click.prevent="storeDepartmentData" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">
                            {!! loadingStateWithText('storeDepartmentData', 'Save', '#fff') !!}
                        </span>
                    </button>
                </div>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>

        <!-- Edit Department Dialog -->
        <dialog wire:ignore.self id="editDepartmentDialog" class="modal">
            <div class="modal-box rounded-md lg:rounded-xl border lg:border-2 border-[#FAFAFA] p-0 shadow-[0 20px 55px 20px rgba(0, 0, 0, 0.07)] max-w-[400px]">
                <div class="grid grid-cols-[1fr_auto] items-center gap-2 p-3 md:p-4 xl:p-5 bg-[#F1F5F9]">
                    <h3 class="text-sm md:text-base font-bold lg:font-black text-[#011C28] text-start">
                        Edit Clinic Area or Department
                    </h3>
                    <form method="dialog">
                        <button class="flex items-center justify-center rounded-md lg:rounded-lg size-8 lg:shadow-[var(--box-shadow-md)] transition-all bg-[#FAFAFA] hover:bg-[#f7f7f7]">
                            <img src="{{ asset('assets/icons/admin/x.svg') }}" loading="lazy" alt="x icon" class="max-w-3 lg:max-w-5" />
                        </button>
                    </form>
                </div>

                <form wire:submit.prevent='updateDepartmentData' class="p-3 md:p-4 xl:p-5 space-y-3 lg:space-y-4">
                    <div class="flex flex-col items-center justify-center rounded-md md:rounded-lg lg:rounded-xl xl:rounded-2xl border border-dashed border-[#4C95B2] w-full min-h-48 p-2 space-y-2.5 bg-[#F1F5F9]">
                        <div class="flex items-center justify-center rounded-full size-10 lg:size-12 xl:size-16 bg-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/perm_media.svg') }}" loading="lazy" alt="media icon" class="max-w-5 lg:max-w-6" />
                        </div>
                        <p class="text-xs md:text-sm font-medium text-[#94A3B8] text-center">
                            File Format jpg, png, svg <br />
                            (max size 5MB, w*h-44*44px)
                        </p>
                        <div class="text-sm md:text-base font-bold lg:font-black text-[#27272A]">
                            <span>Drag And Drop Icon here</span>
                            <label for="departmentFileUpload" class="text-[#2D7E9F] cursor-pointer transition-all hover:opacity-80">
                                or Choose File</label>
                            <input type="file" wire:model.blur='icon' id="departmentFileUpload" class="absolute left-0 -z-10 opacity-0 pointer-events-none" />
                            @error('icon')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div wire:loading wire:target='icon' wire:key='icon'>
                            <span class="spinner-border spinner-border-xs" role="status" aria-hidden="true"></span> <small>Uploading</small>
                        </div>
                        @if ($icon)
                            <img src="{{ $icon->temporaryUrl() }}" class="img-fluid mt-2" style="height: 55px; width: 55px;" />
                        @elseif ($uploadedIcon)
                            <img src="{{ $uploadedIcon }}" class="img-fluid mt-2" style="height: 55px; width: 55px;" />
                        @endif
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="name" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Department Name</label>
                        <input wire:model.blur="name" type="text" placeholder="Enter department name" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                        @error('name')
                            <p style="font-size: 11.5px; color: red;">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <div class="modal-action p-3 md:p-4 xl:p-5 mt-0 bg-[#F1F5F9]">
                    <form method="dialog">
                        <button class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                            <span class="text-sm font-medium lg:font-bold">Cancel</span>
                        </button>
                    </form>
                    <button type="button" wire:click.prevent="updateDepartmentData" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">
                            {!! loadingStateWithText('updateDepartmentData', 'Save', '#fff') !!}
                        </span>
                    </button>
                </div>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>

        <!-- Add Designation Dialog -->
        <dialog wire:ignore.self id="designationDialog" class="modal">
            <div class="modal-box rounded-md lg:rounded-xl border lg:border-2 border-[#FAFAFA] p-0 shadow-[0 20px 55px 20px rgba(0, 0, 0, 0.07)] max-w-[400px]">
                <div class="grid grid-cols-[1fr_auto] items-center gap-2 p-3 md:p-4 xl:p-5 bg-[#F1F5F9]">
                    <h3 class="text-sm md:text-base font-bold lg:font-black text-[#011C28] text-start">
                        Add Specialist (Designation)
                    </h3>
                    <form method="dialog">
                        <button class="flex items-center justify-center rounded-md lg:rounded-lg size-8 lg:shadow-[var(--box-shadow-md)] transition-all bg-[#FAFAFA] hover:bg-[#f7f7f7]">
                            <img src="{{ asset('assets/icons/admin/x.svg') }}" loading="lazy" alt="x icon" class="max-w-3 lg:max-w-5" />
                        </button>
                    </form>
                </div>
                <form wire:submit.prevent='storeDesignationData' class="p-3 md:p-4 xl:p-5 space-y-3 lg:space-y-4">
                    <div class="flex flex-col items-center justify-center rounded-md md:rounded-lg lg:rounded-xl xl:rounded-2xl border border-dashed border-[#4C95B2] w-full min-h-48 p-2 space-y-2.5 bg-[#F1F5F9]">
                        <div class="flex items-center justify-center rounded-full size-10 lg:size-12 xl:size-16 bg-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/perm_media.svg') }}" loading="lazy" alt="media icon" class="max-w-5 lg:max-w-6" />
                        </div>
                        <p class="text-xs md:text-sm font-medium text-[#94A3B8] text-center">
                            File Format jpg, png, svg <br />
                            (max size 5MB, w*h-44*44px)
                        </p>
                        <div class="text-sm md:text-base font-bold lg:font-black text-[#27272A]">
                            <span>Drag And Drop Icon here</span>
                            <label for="designationFileUpload" class="text-[#2D7E9F] cursor-pointer transition-all hover:opacity-80">
                                or Choose File</label>
                            <input type="file" wire:model.blur='designation_icon' id="designationFileUpload" class="absolute left-0 -z-10 opacity-0 pointer-events-none" />
                            @error('designation_icon')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div wire:loading wire:target='designation_icon' wire:key='designation_icon'>
                            <span class="spinner-border spinner-border-xs" role="status" aria-hidden="true"></span> <small>Uploading</small>
                        </div>
                        @if ($designation_icon)
                            <img src="{{ $designation_icon->temporaryUrl() }}" class="img-fluid mt-2" style="height: 55px; width: 55px;" />
                        @elseif ($uploadedDesignationIcon)
                            <img src="{{ $uploadedDesignationIcon }}" class="img-fluid mt-2" style="height: 55px; width: 55px;" />
                        @endif
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="designation_name" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Designation Name</label>
                        <input name="name" wire:model.blur="designation_name" type="text" placeholder="Ex. Neurologist" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                        @error('designation_name')
                            <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <div class="modal-action p-3 md:p-4 xl:p-5 mt-0 bg-[#F1F5F9]">
                    <form method="dialog">
                        <button class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                            <span class="text-sm font-medium lg:font-bold">Cancel</span>
                        </button>
                    </form>
                    <button type="button" wire:click.prevent="storeDesignationData" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">
                            {!! loadingStateWithText('storeDesignationData', 'Save') !!}
                        </span>
                    </button>
                </div>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>

        <!-- Edit Designation Dialog -->
        <dialog wire:ignore.self id="editDesignationDialog" class="modal">
            <div class="modal-box rounded-md lg:rounded-xl border lg:border-2 border-[#FAFAFA] p-0 shadow-[0 20px 55px 20px rgba(0, 0, 0, 0.07)] max-w-[400px]">
                <div class="grid grid-cols-[1fr_auto] items-center gap-2 p-3 md:p-4 xl:p-5 bg-[#F1F5F9]">
                    <h3 class="text-sm md:text-base font-bold lg:font-black text-[#011C28] text-start">
                        Edit Specialist (Designation)
                    </h3>
                    <form method="dialog">
                        <button class="flex items-center justify-center rounded-md lg:rounded-lg size-8 lg:shadow-[var(--box-shadow-md)] transition-all bg-[#FAFAFA] hover:bg-[#f7f7f7]">
                            <img src="{{ asset('assets/icons/admin/x.svg') }}" loading="lazy" alt="x icon" class="max-w-3 lg:max-w-5" />
                        </button>
                    </form>
                </div>
                <form wire:submit.prevent='storeDesignationData' class="p-3 md:p-4 xl:p-5 space-y-3 lg:space-y-4">
                    <div class="flex flex-col items-center justify-center rounded-md md:rounded-lg lg:rounded-xl xl:rounded-2xl border border-dashed border-[#4C95B2] w-full min-h-48 p-2 space-y-2.5 bg-[#F1F5F9]">
                        <div class="flex items-center justify-center rounded-full size-10 lg:size-12 xl:size-16 bg-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/perm_media.svg') }}" loading="lazy" alt="media icon" class="max-w-5 lg:max-w-6" />
                        </div>
                        <p class="text-xs md:text-sm font-medium text-[#94A3B8] text-center">
                            File Format jpg, png, svg <br />
                            (max size 5MB, w*h-44*44px)
                        </p>
                        <div class="text-sm md:text-base font-bold lg:font-black text-[#27272A]">
                            <span>Drag And Drop Icon here</span>
                            <label for="designation_icon" class="text-[#2D7E9F] cursor-pointer transition-all hover:opacity-80">
                                or Choose File</label>
                            <input type="file" wire:model.blur='designation_icon' id="designationFileUpload" class="absolute left-0 -z-10 opacity-0 pointer-events-none" />
                            @error('designation_icon')
                                <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                            @enderror
                        </div>
                        <div wire:loading wire:target='designation_icon' wire:key='designation_icon'>
                            <span class="spinner-border spinner-border-xs" role="status" aria-hidden="true"></span> <small>Uploading</small>
                        </div>
                        @if ($designation_icon)
                            <img src="{{ $designation_icon->temporaryUrl() }}" class="img-fluid mt-2" style="height: 55px; width: 55px;" />
                        @elseif ($uploadedDesignationIcon)
                            <img src="{{ $uploadedDesignationIcon }}" class="img-fluid mt-2" style="height: 55px; width: 55px;" />
                        @endif
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="name" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Designation Name</label>
                        <input name="name" wire:model.blur="name" type="text" placeholder="Ex. Neurologist" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                        @error('name')
                            <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <div class="modal-action p-3 md:p-4 xl:p-5 mt-0 bg-[#F1F5F9]">
                    <form method="dialog">
                        <button class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                            <span class="text-sm font-medium lg:font-bold">Cancel</span>
                        </button>
                    </form>
                    <button type="button" wire:click.prevent="storeDesignationData" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">
                            {!! loadingStateWithText('storeDesignationData', 'Save') !!}
                        </span>
                    </button>
                </div>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>

    </main>
</div>

@push('scripts')
    <script>
        window.addEventListener('openDepartmentEditModal', event => {
            document.getElementById('editDepartmentDialog').show();
        });
        window.addEventListener('closeModal', event => {
            document.getElementById('departmentDialog').close();
            document.getElementById('editDepartmentDialog').close();
        });

        window.addEventListener('openDesignationEditModal', event => {
            document.getElementById('designationDialog').show();
            document.getElementById('editDesignationDialog').show();
        });
        window.addEventListener('closeModal', event => {
            document.getElementById('designationDialog').close();
            document.getElementById('editDesignationDialog').close();
        });

        window.addEventListener('admin_deleted', event => {
            $('#deleteDataModal').modal('hide');
            Swal.fire(
                "Deleted!",
                "The admin has been deleted.",
                "success"
            );
        });
    </script>
@endpush
