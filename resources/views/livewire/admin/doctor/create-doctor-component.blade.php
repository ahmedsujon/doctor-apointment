<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="{{ route('admin.doctors') }}" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            Add New User
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('admin.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.doctors') }}">User Management</a>
                                </li>
                                <li class="text-[#52525B]">New User</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="flex items-center flex-wrap gap-2.5 w-full sm:basis-44 md:basis-80">
                    <div class="flex items-center justify-between flex-w gap-2 w-full">
                        <p class="text-sm md:text-base font-semibold text-[#52525B]">
                            Profile complete
                        </p>
                        <div class="text-sm md:text-base font-semibold text-[#011C28]">
                            {{ $this->completionPercentage }}%
                        </div>
                    </div>
                    <progress class="progress rounded h-3 lg:h-4 text-[#22C55E] bg-[#E9E9E9] w-full" value="{{ $this->completionPercentage }}" max="100"></progress>
                </div>
            </div>

            <div class="grid lg:grid-cols-[1fr_0.5fr] items-start gap-y-6 space-y-5">
                <div class="space-y-4 lg:space-y-6 xl:space-y-10 lg:pr-8 pt-16 lg:pt-20 xl:pt-[104px] lg:border-r lg:border-[#E2E8F0]">
                    <div class="collapse collapse-arrow bg-transparent">
                        <input type="radio" name="add-new-user-accordion" checked="checked" />
                        <div wire:ignore class="collapse-title flex items-center flex-wrap gap-2 rounded-md lg:rounded-lg p-2 lg:p-3 pr-8 lg:pr-12 bg-[#E2E8F0] after:!top-[1.3rem] lg:after:!top-[1.5rem]">
                            <i data-lucide="info" class="max-w-4 lg:max-w-5"></i>
                            <span class="text-sm md:text-base font-medium lg:font-bold text-[#011C28] flex-1">General Info</span>
                        </div>
                        <div class="collapse-content space-y-5 lg:space-y-6 mt-6 p-0 overflow-auto">
                            <div>
                                <div style="background: #B8B7DF" class="relative rounded-md lg:rounded-xl h-32 lg:h-[150px] w-full overflow-hidden">
                                    <div wire:loading wire:target='cover' wire:key='cover'>
                                        <span class="spinner-border spinner-border-xs" role="status" aria-hidden="true"></span> <small>Uploading...</small>
                                    </div>
                                    @if ($cover)
                                        <img src="{{ $cover->temporaryUrl() }}" class="absolute top-0 left-0 w-full h-full object-cover" />
                                    @elseif($uploadedCover != '')
                                        <img src="{{ asset('uploads/profile') }}/{{ $uploadedCover }}" class="absolute top-0 left-0 w-full h-full object-cover" />
                                    @endif
                                    <div class="absolute top-2 right-2 z-10 flex flex-col gap-1">
                                        <label for="profileCoverInput" class="flex items-center justify-center size-8 lg:size-10 rounded-full transition-colors cursor-pointer bg-white hover:bg-[#f1f1f1]">
                                            <img src="{{ asset('assets/icons/admin/pen-3.svg') }}" loading="lazy" alt="pen icon" class="max-w-5 lg:max-w-6" />
                                            <input type="file" wire:model.blur="cover" id="profileCoverInput" class="hidden" />
                                        </label>
                                    </div>
                                </div>
                                <div class="relative -top-12 flex items-center justify-center rounded-full size-16 md:size-20 lg:size-[100px] border-2 border-white shadow-[var(--box-shadow-md)] bg-[#F4F4F5] mx-auto">
                                    <div wire:loading wire:target='avatar' wire:key='avatar'>
                                        <span class="spinner-border spinner-border-xs" role="status" aria-hidden="true"></span> <small>Uploading...</small>
                                    </div>
                                    @if ($avatar)
                                        <img src="{{ $avatar->temporaryUrl() }}" class="absolute top-0 left-0 rounded-full size-16 md:size-20 lg:size-[100px] object-cover object-top" />
                                    @elseif($uploadedAvatar != '')
                                        <img src="{{ asset('uploads/profile') }}/{{ $uploadedAvatar }}" class="absolute top-0 left-0 rounded-full size-16 md:size-20 lg:size-[100px] object-cover object-top" />
                                    @endif
                                    <label for="userFileUpload" class="absolute bottom-2 -right-1 flex items-center justify-center rounded-full size-[30px] bg-[#3F3F46] cursor-pointer hover:opacity-80">
                                        <img src="{{ asset('assets/icons/admin/pen-4.svg') }}" loading="lazy" alt="pen icon" />
                                    </label>
                                    <input type="file" wire:model.blur="avatar" id="userFileUpload" class="opacity-0 absolute pointer-events-none" />
                                </div>
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="full_name" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Name*</label>
                                <input wire:model.blur="full_name" type="text" placeholder="Enter your name" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" autocomplete="off" />
                                @error('full_name')
                                    <p style="color: red; font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="email" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Email*</label>
                                <input wire:model.blur="email" type="email" placeholder="Enter user email" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" autocomplete="off" />
                                @error('email')
                                    <p style="color: red; font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- <div class="flex flex-col gap-1 md:gap-2">
                                <label for="password" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Password*</label>
                                <input wire:model.blur="password" type="text" placeholder="Enter user password" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" autocomplete="off" />
                                @error('password')
                                    <p style="color: red; font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div> --}}

                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="role" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Department</label>
                                <select id="role" wire:model.blur="department_id" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2">
                                    <option value="">Choose user department</option>
                                    @foreach ($departments as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <p style="color: red; font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="role" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Designation</label>
                                <select id="role" wire:model.blur="designation_id" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2">
                                    <option value="">Choose user designation</option>
                                    @foreach ($designations as $item)
                                        <option value="{{ $item->id }}">{{ $item->designation_name }}</option>
                                    @endforeach
                                </select>
                                @error('designation_id')
                                    <p style="color: red; font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="collapse collapse-arrow bg-transparent">
                        <input type="radio" name="add-new-user-accordion" />
                        <div wire:ignore class="collapse-title flex items-center flex-wrap gap-2 rounded-md lg:rounded-lg p-2 lg:p-3 pr-8 lg:pr-12 bg-[#E2E8F0] after:!top-[1.3rem] lg:after:!top-[1.5rem]">
                            <i data-lucide="user-round-pen" class="max-w-4 lg:max-w-5"></i>
                            <span class="text-sm md:text-base font-medium lg:font-bold text-[#011C28] flex-1">Personal Info</span>
                        </div>
                        <div class="collapse-content space-y-5 lg:space-y-6 mt-6 p-0 overflow-auto">
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="blood_group" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Blood Group</label>
                                <select wire:model.live="blood_group" name="blood_group" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2">
                                    <option value="">Choose blood group</option>
                                    <option value="A+">A Positive (A+)</option>
                                    <option value="A-">A Negative (A-)</option>
                                    <option value="B+">B Positive (B+)</option>
                                    <option value="B-">B Negative (B-)</option>
                                    <option value="AB+">AB Positive (AB+)</option>
                                    <option value="AB-">AB Negative (AB-)</option>
                                    <option value="O+">O Positive (O+)</option>
                                    <option value="O-">O Negative (O-)</option>
                                </select>
                                @error('blood_group')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Date of Birth</label>
                                <div class="relative" wire:ignore>
                                    <input type="text" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2 !pr-8" id="myDatepicker" onchange="@this.set('date_of_birth', this.value)" placeholder="Enter date of birth" autocomplete="off" />
                                    <img src="{{ asset('assets/icons/admin/calender-dot.svg') }}" loading="lazy" alt="calender icon" class="absolute top-3 lg:top-3.5 right-3 max-w-5 lg:max-w-6" />
                                </div>
                                @error('date_of_birth')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="phone" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Mobile No.</label>
                                <input wire:model.blur="phone" type="number" placeholder="Ex. +14065550120" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" autocomplete="off" />
                                @error('phone')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="address" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Address</label>
                                <textarea wire:model.blur="address" data-gramm="false" rows="5" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here" autocomplete="off"></textarea>
                                @error('address')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Gender</label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 items-center gap-2">
                                    <label for="genderMale" class="flex items-center gap-2 md:gap-3 cursor-pointer text-[#94A3B8] has-checked:text-[#1D6886] rounded-md lg:rounded-lg border border-[#E2E8F0] px-3 lg:px-4 h-10 lg:h-12 transition-all hover:bg-gray-200">
                                        <input wire:model.live="gender" id="genderMale" value="male" type="radio" name="gender-radio" class="radio border-2 size-5 lg:size-6 checked:border-[#1D6886] checked:before:bg-[#1D6886]" checked="checked" />
                                        <span class="text-sm md:text-base font-bold lg:font-black">Male</span>
                                    </label>
                                    <label for="genderFemale" class="flex items-center gap-2 md:gap-3 cursor-pointer text-[#94A3B8] has-checked:text-[#1D6886] rounded-md lg:rounded-lg border border-[#E2E8F0] px-3 lg:px-4 h-10 lg:h-12 transition-all hover:bg-gray-200">
                                        <input wire:model.live="gender" id="genderFemale" value="female" type="radio" name="gender-radio" class="radio border-2 size-5 lg:size-6 checked:border-[#1D6886] checked:before:bg-[#1D6886]" />
                                        <span class="text-sm md:text-base font-bold lg:font-black">Female</span>
                                    </label>
                                    <label for="genderOthers" class="flex items-center gap-2 md:gap-3 cursor-pointer text-[#94A3B8] has-checked:text-[#1D6886] rounded-md lg:rounded-lg border border-[#E2E8F0] px-3 lg:px-4 h-10 lg:h-12 transition-all hover:bg-gray-200">
                                        <input wire:model.live="gender" id="genderOthers" value="others" type="radio" name="gender-radio" class="radio border-2 size-5 lg:size-6 checked:border-[#1D6886] checked:before:bg-[#1D6886]" />
                                        <span class="text-sm md:text-base font-bold lg:font-black">Others</span>
                                    </label>
                                </div>
                                @error('gender')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="collapse collapse-arrow bg-transparent">
                        <input type="radio" name="add-new-user-accordion" />
                        <div wire:ignore class="collapse-title flex items-center flex-wrap gap-2 rounded-md lg:rounded-lg p-2 lg:p-3 pr-8 lg:pr-12 bg-[#E2E8F0] after:!top-[1.3rem] lg:after:!top-[1.5rem]">
                            <i data-lucide="briefcase-business" class="max-w-4 lg:max-w-5"></i>
                            <span class="text-sm md:text-base font-medium lg:font-bold text-[#011C28] flex-1">Professional Info</span>
                        </div>
                        <div class="collapse-content space-y-5 lg:space-y-6 mt-6 p-0 overflow-auto">
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="year_of_experience" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Years Of Experience</label>
                                <input wire:model.blur="year_of_experience" type="text" placeholder="5+" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" autocomplete="off" />
                                @error('year_of_experience')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="bio" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Bio</label>
                                <textarea wire:model.blur="bio" rows="5" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here" data-gramm="false" autocomplete="off"></textarea>
                                @error('bio')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="services_offered" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Services Offered
                                </label>
                                <textarea wire:model.blur="services_offered" rows="5" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Cardiology, Oncology, Orthopedics" data-gramm="false" autocomplete="off"></textarea>
                                @error('services_offered')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="expertise" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Areas of Expertise
                                </label>
                                <textarea wire:model.blur="expertise" rows="5" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Family Medicine, Internal Medicine, Pediatrics" data-gramm="false" autocomplete="off"></textarea>
                                @error('expertise')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="education" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Education
                                </label>
                                <textarea wire:model.blur="education" rows="5" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Bachelor’s Degree, USMLE, Fellowship" data-gramm="false" autocomplete="off"></textarea>
                                @error('education')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="insurance_accepted" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Insurance Accepted
                                </label>
                                <textarea wire:model.blur="insurance_accepted" rows="5" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Aetna, BCBS, Cigna, UnitedHealthcare" data-gramm="false" autocomplete="off"></textarea>
                                @error('insurance_accepted')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="collapse collapse-arrow bg-transparent">
                        <input type="radio" name="add-new-user-accordion" />
                        <div wire:ignore class="collapse-title flex items-center flex-wrap gap-2 rounded-md lg:rounded-lg p-2 lg:p-3 pr-8 lg:pr-12 bg-[#E2E8F0] after:!top-[1.3rem] lg:after:!top-[1.5rem]">
                            <i data-lucide="calendar-clock" class="max-w-4 lg:max-w-5"></i>
                            <span class="text-sm md:text-base font-medium lg:font-bold text-[#011C28] flex-1">Appointment Details</span>
                        </div>
                        <div class="collapse-content space-y-3 mt-6 p-0 overflow-auto">
                            <div class="flex items-center justify-between flex-wrap gap-y-4 gap-x-4">
                                <!-- Time Slot -->
                                <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-3">
                                    <span wire:ignore><i data-lucide="clock-fading" class="text-[#52525B] w-5 h-5 -scale-x-[1]"></i></span>
                                    <span class="text-sm font-semibold text-[#94A3B8]">Slot Duration</span>
                                    <input type="number" wire:model.blur='slot_duration' min="1" placeholder="30" class="no-spinner ml-2 rounded-md border border-[var(--color-input-border)] h-[32px] lg:h-[36px] w-20 transition text-sm font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                    <span class="text-sm text-[#52525B] font-medium">Minutes</span>
                                </div>

                                <!-- Time Slot -->
                                <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-3">
                                    <span wire:ignore><i data-lucide="clock-fading" class="text-[#52525B] w-5 h-5 -scale-x-[1]"></i></span>
                                    <span class="text-sm font-semibold text-[#94A3B8]">Slot Gap</span>
                                    <input type="number" wire:model.blur='slot_gap' min="1" placeholder="5" class="no-spinner ml-2 rounded-md border border-[var(--color-input-border)] h-[32px] lg:h-[36px] w-20 transition text-sm font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                    <span class="text-sm text-[#52525B] font-medium">Minutes</span>
                                </div>

                                <!-- Schedule For -->
                                <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-3">
                                    <span wire:ignore><i data-lucide="clock-fading" class="text-[#52525B] w-5 h-5 -scale-x-[1]"></i></span>
                                    <span class="text-sm font-semibold text-[#94A3B8]">Schedule For</span>
                                    <select class="rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold text-gray-700 focus:outline-none focus:border-[var(--color-ring)] px-2 lg:px-3" wire:model.live='schedule_for'>
                                        <option value="1">1 Month</option>
                                        <option value="6">6 Months</option>
                                        <option value="12">12 Months</option>
                                    </select>
                                </div>
                            </div>
                            @if ($this->scheduleDateRange)
                                <div class="px-3 py-2 rounded-md bg-blue-50 border border-blue-200">
                                    <p class="text-sm text-blue-700 font-medium">{{ $this->scheduleDateRange['message'] }}</p>
                                </div>
                            @endif

                            @foreach ($availability as $day => $timeSlots)
                                <div class="grid max-xl:grid-cols-[auto_1fr] sm:grid-cols-[0.3fr_1fr_auto] lg:max-xl:grid-cols-[auto_1fr] xl:grid-cols-[0.3fr_1fr_auto] items-center gap-4 px-3 py-2 md:p-3 lg:p-4 rounded-md lg:rounded-xl border border-[#E2E8F0] bg-white {{ empty($timeSlots['selected']) ? 'inactive' : '' }} [&.inactive]:bg-transparent">
                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                        <div class="flex items-center justify-center rounded-full size-9 lg:size-10 text-sm font-semibold lg:font-black text-[#011C28] bg-[#E2E8F0] [.inactive_&]:text-[#94A3B8]">
                                            {{ Str::upper(Str::limit($day, 2, '')) }}
                                        </div>
                                        <div class="text-base lg:text-lg font-semibold lg:font-black text-[#52525B] [.inactive_&]:text-[#94A3B8]">
                                            {{ ucfirst($day) }}
                                        </div>
                                    </div>
                                    <div class="flex justify-center items-center flex-wrap gap-2 lg:max-xl:row-start-2 lg:max-xl:col-span-2 max-sm:row-start-2 max-sm:col-span-2 [.inactive_&]:pointer-events-none">
                                        <div class="flex items-center gap-2">
                                            <!-- From -->
                                            <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-2 sm:px-4">
                                                <span class="text-sm lg:text-base font-semibold text-[#94A3B8]">From</span>
                                                <input type="time" wire:model.live='availability.{{ $day }}.start' class="rounded-md border-none h-[32px] lg:h-[38px] transition text-sm lg:text-base font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                            </div>

                                            <!-- Arrow -->
                                            <img src="{{ asset('assets/icons/admin/arrow-line.svg') }}" loading="lazy" alt="arrow icon" class="max-md:hidden w-5 h-5" />

                                            <!-- To -->
                                            <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-2 sm:px-4">
                                                <span class="text-sm lg:text-base font-semibold text-[#94A3B8]">To</span>
                                                <input type="time" wire:model.live='availability.{{ $day }}.end' class="rounded-md border-none h-[32px] lg:h-[38px] transition text-sm lg:text-base font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                            </div>

                                            <!-- Arrow -->
                                            <img style="cursor: pointer; {{ in_array($day, $msDay) ? 'pointer-events: none;' : '' }}" src="{{ asset('custom-assets/icons/plus.svg') }}" loading="lazy" wire:click.prevent='addMoreSlot("{{ $day }}")' alt="arrow icon" class="max-md:hidden w-5 h-5" />
                                        </div>

                                        @if (in_array($day, $msDay))
                                            <div class="flex items-center gap-2">
                                                <!-- From -->
                                                <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-2 sm:px-4">
                                                    <span class="text-sm lg:text-base font-semibold text-[#94A3B8]">From</span>
                                                    <input type="time" wire:model.live='availability.{{ $day }}.start_al' class="rounded-md border-none h-[32px] lg:h-[38px] transition text-sm lg:text-base font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                                </div>

                                                <!-- Arrow -->
                                                <img src="{{ asset('assets/icons/admin/arrow-line.svg') }}" loading="lazy" alt="arrow icon" class="max-md:hidden w-5 h-5" />

                                                <!-- To -->
                                                <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-2 sm:px-4">
                                                    <span class="text-sm lg:text-base font-semibold text-[#94A3B8]">To</span>
                                                    <input type="time" wire:model.live='availability.{{ $day }}.end_al' class="rounded-md border-none h-[32px] lg:h-[38px] transition text-sm lg:text-base font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                                </div>

                                                <!-- Arrow -->
                                                <img style="cursor: pointer;" src="{{ asset('custom-assets/icons/trash-x.svg') }}" wire:click.prevent='removeSlot("{{ $day }}")' loading="lazy" alt="arrow icon" class="max-md:hidden w-5 h-5" />
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <input type="checkbox" wire:model.live="availability.{{ $day }}.selected" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>

                                {{-- <tr>
                                    <!-- Day Checkbox -->
                                    <td class="text-left align-middle">
                                        <input type="checkbox" wire:model="availability.{{ $day }}.selected" class="mr-1">
                                        <label>{{ ucfirst($day) }}</label>
                                    </td>

                                    <!-- Before Lunch Time Slots -->
                                    <td class="align-middle">
                                        <div class="d-flex justify-content-center">
                                            <input type="time" wire:model="availability.{{ $day }}.before_lunch_start" class="form-control time-picker w-auto">
                                            <span class="mx-1">-</span>
                                            <input type="time" wire:model="availability.{{ $day }}.before_lunch_end" class="form-control time-picker w-auto">
                                        </div>
                                    </td>

                                    <!-- After Lunch Time Slots -->
                                    <td class="align-middle">
                                        <div class="d-flex justify-content-center">
                                            <input type="time" wire:model="availability.{{ $day }}.after_lunch_start" class="form-control time-picker w-auto">
                                            <span class="mx-1">-</span>
                                            <input type="time" wire:model="availability.{{ $day }}.after_lunch_end" class="form-control time-picker w-auto">
                                        </div>
                                    </td>
                                </tr> --}}
                            @endforeach


                            <div class="mt-6 lg:mt-8">
                                <p class="text-sm md:text-base font-semibold lg:font-bold text-[#27272A]">
                                    Appointment Type
                                </p>
                                <div class="grid sm:grid-cols-2 lg:max-xl:grid-cols-1 xl:grid-cols-2 items-start gap-3 mt-3">
                                    <div class="px-3 py-4 md:p-5 lg:p-6 rounded-md lg:rounded-xl border border-[#E2E8F0] bg-white">
                                        <div class="flex items-start justify-between flex-wrap gap-3">
                                            <div>
                                                <div class="flex items-center justify-center rounded-md lg:rounded-xl size-10 lg:size-12 bg-[#F4F4F5]">
                                                    <img src="{{ asset('assets/icons/admin/home_health_gray.svg') }}" loading="lazy" alt="health icon" />
                                                </div>
                                                <p class="font-(family-name:--roboto) text-sm font-bold text-[#52525B] mt-2">
                                                    In Person
                                                </p>
                                            </div>
                                            <div class="flex justify-end items-center flex-wrap gap-1">
                                                <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                                    Active
                                                </p>
                                                <input type="checkbox" wire:model.live="in_person" value='1' {{ $in_person ? 'checked' : '' }} class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                            </div>
                                        </div>
                                        <div class="flex flex-col gap-1 md:gap-2 mt-3">
                                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Charge ($)</label>
                                            <input name="name" wire:model.blur="in_person_charge" type="number" placeholder="Enter charge" autocomplete="off" class="no-spinner rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                        </div>
                                        <div class="flex flex-col gap-1 md:gap-2 mt-3">
                                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Address</label>
                                            <textarea name="" id="" rows="3" wire:model.blur="in_person_address" data-gramm="false" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here" autocomplete="off"></textarea>
                                        </div>
                                    </div>
                                    <div class="px-3 py-4 md:p-5 lg:p-6 rounded-md lg:rounded-xl border border-[#E2E8F0] bg-white">
                                        <div class="flex items-start justify-between flex-wrap gap-3">
                                            <div>
                                                <div class="flex items-center justify-center rounded-md lg:rounded-xl size-10 lg:size-12 bg-[#F4F4F5]">
                                                    <img src="{{ asset('assets/icons/admin/videocam-gray.svg') }}" loading="lazy" alt="videocam icon" />
                                                </div>
                                                <p class="font-(family-name:--roboto) text-sm font-bold text-[#52525B] mt-2">
                                                    Virtual (Telehealth)
                                                </p>
                                            </div>
                                            <div class="flex justify-end items-center flex-wrap gap-1">
                                                <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                                    Active
                                                </p>
                                                <input type="checkbox" wire:model.live="virtual" value="1" {{ $virtual ? 'checked' : '' }} class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                            </div>
                                        </div>
                                        <div class="flex flex-col gap-1 md:gap-2 mt-3">
                                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Charge ($)</label>
                                            <input name="name" wire:model.blur="virtual_charge" type="number" placeholder="Enter charge" autocomplete="off" class="no-spinner rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                        </div>
                                        <div class="flex flex-col gap-1 md:gap-2 mt-3">
                                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Room/Meeting Link</label>
                                            <textarea name="" id="" rows="3" wire:model.blur="virtual_address" data-gramm="false" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here" autocomplete="off"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:pt-20 xl:pt-[104px] space-y-4 lg:space-y-5 lg:ml-2 xl:ml-8">
                    <div class="{{ $this->generalInfoCompleted ? 'completed' : '' }} grid grid-cols-[auto_1fr_auto] items-center gap-2">
                        <i data-lucide="info" class="max-w-5 text-[#94A3B8] [.completed_&]:text-[#52525B]"></i>
                        <span class="text-sm md:text-base font-medium text-[#94A3B8] [.completed_&]:text-[#011C28]">General Info</span>
                        <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] [.completed_&]:bg-[#16A34A]">
                            <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 hidden [.completed_&]:block" />
                        </div>
                    </div>
                    <div class="{{ $this->personalInfoCompleted ? 'completed' : '' }} grid grid-cols-[auto_1fr_auto] items-center gap-2">
                        <i data-lucide="user-round-pen" class="max-w-5 text-[#94A3B8] [.completed_&]:text-[#52525B]"></i>
                        <span class="text-sm md:text-base font-medium text-[#94A3B8] [.completed_&]:text-[#011C28]">Personal Info</span>
                        <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] [.completed_&]:bg-[#16A34A]">
                            <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 hidden [.completed_&]:block" />
                        </div>
                    </div>
                    <div class="{{ $this->professionalInfoCompleted ? 'completed' : '' }} grid grid-cols-[auto_1fr_auto] items-center gap-2">
                        <i data-lucide="briefcase-business" class="max-w-5 text-[#94A3B8] [.completed_&]:text-[#52525B]"></i>
                        <span class="text-sm md:text-base font-medium text-[#94A3B8] [.completed_&]:text-[#011C28]">Professional Info</span>
                        <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] [.completed_&]:bg-[#16A34A]">
                            <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 hidden [.completed_&]:block" />
                        </div>
                    </div>
                    <div class="{{ $this->appointmentDetailsCompleted ? 'completed' : '' }} grid grid-cols-[auto_1fr_auto] items-center gap-2">
                        <i data-lucide="calendar-clock" class="max-w-5 text-[#94A3B8] [.completed_&]:text-[#52525B]"></i>
                        <span class="text-sm md:text-base font-medium text-[#94A3B8] [.completed_&]:text-[#011C28]">Appointment Details</span>
                        <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] [.completed_&]:bg-[#16A34A]">
                            <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 hidden [.completed_&]:block" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 lg:max-xl:grid-cols-1 xl:grid-cols-2 items-center gap-y-3 gap-x-2 mt-10 lg:mt-20">
                        <a href="{{ route('admin.doctors') }}" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 w-full h-10 lg:h-11 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300">
                            <span class="text-sm font-medium lg:font-bold">Cancel</span>
                        </a>
                        <button type="button" wire:click.prevent='storeDoctorData' wire:loading.attr='disabled' class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 w-full h-10 lg:h-11 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-teal-700 disabled:text-white">
                            <span class="text-sm font-medium lg:font-bold">
                                {!! loadingStateWithText('storeDoctorData', 'Save Changes', '#fff') !!}
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Grab all select elements with .choices
            const selects = document.querySelectorAll("select.choices");

            selects.forEach((select) => {
                const choice = new Choices(select, {
                    removeItemButton: select.hasAttribute("multiple"), // only add remove btn for multiple select
                    searchEnabled: true,
                    searchPlaceholderValue: "Search..",
                    itemSelectText: "", // hides default text
                    placeholder: true,
                    allowHTML: true,
                });
                // choice.showDropdown(); //default open

                // Handle change event for backend debugging
                select.addEventListener("change", (e) => {
                    console.log("Changed:", select.name, e.target.value);
                });
            });

            var picker = new Pikaday({
                field: document.getElementById("myDatepicker"),
            });
        });
    </script>
@endpush
