<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="javascript:history.back()" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]"></h3>
                        Edit My Profile
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('patient.dashboard') }}">Home</a>
                                </li>
                                <li class="text-[#52525B]">Edit Profile</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="flex items-center flex-wrap gap-2.5 w-full sm:basis-44 md:basis-80">
                    <div class="flex items-center justify-between flex-wrap gap-2 w-full">
                        <p class="text-sm md:text-base font-semibold text-[#52525B]">
                            Profile complete
                        </p>
                        <div class="text-sm md:text-base font-semibold text-[#011C28]">
                            {{ $this->profileCompletion['overall'] }}%
                        </div>
                    </div>
                    <progress class="progress rounded h-3 lg:h-4 text-[#22C55E] bg-[#E9E9E9] w-full" value="{{ $this->profileCompletion['overall'] }}" max="100"></progress>
                </div>
            </div>

            <form wire:submit.prevent='updateData' class="grid lg:grid-cols-[1fr_0.5fr] items-start gap-y-6 space-y-5">
                <div class="space-y-4 lg:space-y-6 xl:space-y-10 lg:pr-8 pt-16 lg:pt-20 xl:pt-[104px] lg:border-r lg:border-[#E2E8F0]">
                    <div class="collapse collapse-arrow bg-transparent">
                        <input type="radio" name="add-new-user-accordion" checked="checked" />
                        <div class="collapse-title flex items-center flex-wrap gap-2 rounded-md lg:rounded-lg p-2 lg:p-3 pr-8 lg:pr-12 bg-[#E2E8F0] after:!top-[1.3rem] lg:after:!top-[1.5rem]">
                            <i data-lucide="info" class="max-w-4 lg:max-w-5"></i>
                            <span class="text-sm md:text-base font-medium lg:font-bold text-[#011C28] flex-1">General Info</span>
                        </div>
                        <div class="collapse-content space-y-5 lg:space-y-6 mt-6 p-0 overflow-auto">
                            <div>
                                <div style="background: #B8B7DF" class="relative rounded-md lg:rounded-xl h-32 lg:h-[150px] w-full overflow-hidden">
                                    <div wire:loading wire:target='cover' wire:key='cover' class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 text-white z-20">
                                        <span class="spinner-border spinner-border-xs" role="status" aria-hidden="true"></span> <small>Uploading</small>
                                    </div>
                                    @if ($cover)
                                        <img src="{{ $cover->temporaryUrl() }}" alt="cover image" class="absolute top-0 left-0 w-full h-full object-cover" />
                                    @elseif($uploadedCover)
                                        <img src="{{ asset($uploadedCover) }}" alt="cover image" class="absolute top-0 left-0 w-full h-full object-cover" />
                                    @endif
                                    <div class="absolute top-2 right-2 z-10 flex flex-col gap-1">
                                        <label for="profileCoverInput" class="flex items-center justify-center size-8 lg:size-10 rounded-full transition-colors cursor-pointer bg-white hover:bg-[#f1f1f1]">
                                            <img src="{{ asset('assets/icons/admin/pen-3.svg') }}" loading="lazy" alt="pen icon" class="max-w-5 lg:max-w-6" />
                                            <input type="file" wire:model.blur="cover" id="profileCoverInput" class="hidden" />
                                        </label>
                                    </div>
                                </div>
                                <div class="relative -top-12 flex items-center justify-center rounded-full size-16 md:size-20 lg:size-[100px] border-2 border-white shadow-[var(--box-shadow-md)] bg-[#F4F4F5] mx-auto">
                                    <div wire:loading wire:target='avatar' wire:key='avatar' class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 rounded-full text-white z-20">
                                        <span class="spinner-border spinner-border-xs" role="status" aria-hidden="true"></span> <small>Uploading</small>
                                    </div>
                                    @if ($avatar)
                                        <img src="{{ $avatar->temporaryUrl() }}" alt="avatar" class="absolute top-0 left-0 rounded-full size-16 md:size-20 lg:size-[100px] object-cover object-top" />
                                    @elseif($uploadedAvatar)
                                        <img src="{{ asset($uploadedAvatar) }}" alt="avatar" class="absolute top-0 left-0 rounded-full size-16 md:size-20 lg:size-[100px] object-cover object-top" />
                                    @else
                                        <img src="{{ asset('assets/images/admin/doctor-lg.png') }}" alt="avatar" class="absolute top-0 left-0 rounded-full size-16 md:size-20 lg:size-[100px] object-cover object-top" />
                                    @endif
                                    <label for="userFileUpload" class="absolute bottom-2 -right-1 flex items-center justify-center rounded-full size-[30px] bg-[#3F3F46] cursor-pointer hover:opacity-80">
                                        <img src="{{ asset('assets/icons/admin/pen-4.svg') }}" loading="lazy" alt="pen icon" />
                                    </label>
                                    <input type="file" wire:model.blur="avatar" id="userFileUpload" class="opacity-0 absolute pointer-events-none" />
                                </div>
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Name*</label>
                                <input name="name" wire:model.blur="full_name" type="text" placeholder="Enter user name" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('full_name')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Email*</label>
                                <input name="email" wire:model.blur="email" type="email" placeholder="Enter user email" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('email')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="collapse collapse-arrow bg-transparent">
                        <input type="radio" name="add-new-user-accordion" />
                        <div class="collapse-title flex items-center flex-wrap gap-2 rounded-md lg:rounded-lg p-2 lg:p-3 pr-8 lg:pr-12 bg-[#E2E8F0] after:!top-[1.3rem] lg:after:!top-[1.5rem]">
                            <i data-lucide="user-round-pen" class="max-w-4 lg:max-w-5"></i>
                            <span class="text-sm md:text-base font-medium lg:font-bold text-[#011C28] flex-1">Personal Info</span>
                        </div>
                        <div class="collapse-content space-y-5 lg:space-y-6 mt-6 p-0 overflow-auto">
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="blood_group" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Blood Group</label>
                                <select id="blood_group" wire:model.blur="blood_group" name="blood_group" class="choices rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2">
                                    <option value="">Choose blood group</option>
                                    <option value="A positive (A+)">A positive (A+)</option>
                                    <option value="A negative (A-)">A negative (A-)</option>
                                    <option value="B positive (B+)">B positive (B+)</option>
                                    <option value="B negative (B-)">B negative (B-)</option>
                                    <option value="AB positive (AB+)">AB positive (AB+)</option>
                                    <option value="AB negative (AB-)">AB negative (AB-)</option>
                                    <option value="O positive (O+)">O positive (O+)</option>
                                    <option value="O negative (O-)">O negative (O-)</option>
                                </select>
                                @error('blood_group')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="date_of_birth" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Date of Birth</label>
                                <div class="relative">
                                    <input type="date" id="date_of_birth" wire:model.blur="date_of_birth" value="{{ $date_of_birth }}" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2 !pr-8" />
                                </div>
                                @error('date_of_birth')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="phone" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Mobile No.*</label>
                                <input name="phone" wire:model.blur="phone" placeholder="Ex. (406) 555-0120" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('phone')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="address" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Address</label>
                                <textarea name="address" wire:model.blur="address" rows="5" data-gramm="false" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here"></textarea>
                                @error('address')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Gender</label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 items-center gap-2">
                                    <label for="genderMale" class="flex items-center gap-2 md:gap-3 cursor-pointer text-[#94A3B8] has-checked:text-[#1D6886] rounded-md lg:rounded-lg border border-[#E2E8F0] px-3 lg:px-4 h-10 lg:h-12 transition-all hover:bg-gray-200">
                                        <input id="genderMale" wire:model.blur="gender" value="male" type="radio" name="gender-radio" class="radio border-2 size-5 lg:size-6 checked:border-[#1D6886] checked:before:bg-[#1D6886]" />
                                        <span class="text-sm md:text-base font-bold lg:font-black">Male</span>
                                    </label>
                                    <label for="genderFemale" class="flex items-center gap-2 md:gap-3 cursor-pointer text-[#94A3B8] has-checked:text-[#1D6886] rounded-md lg:rounded-lg border border-[#E2E8F0] px-3 lg:px-4 h-10 lg:h-12 transition-all hover:bg-gray-200">
                                        <input id="genderFemale" wire:model.blur="gender" value="female" type="radio" name="gender-radio" class="radio border-2 size-5 lg:size-6 checked:border-[#1D6886] checked:before:bg-[#1D6886]" />
                                        <span class="text-sm md:text-base font-bold lg:font-black">Female</span>
                                    </label>
                                    <label for="genderOthers" class="flex items-center gap-2 md:gap-3 cursor-pointer text-[#94A3B8] has-checked:text-[#1D6886] rounded-md lg:rounded-lg border border-[#E2E8F0] px-3 lg:px-4 h-10 lg:h-12 transition-all hover:bg-gray-200">
                                        <input id="genderOthers" wire:model.blur="gender" value="other" type="radio" name="gender-radio" class="radio border-2 size-5 lg:size-6 checked:border-[#1D6886] checked:before:bg-[#1D6886]" />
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
                        <div class="collapse-title flex items-center flex-wrap gap-2 rounded-md lg:rounded-lg p-2 lg:p-3 pr-8 lg:pr-12 bg-[#E2E8F0] after:!top-[1.3rem] lg:after:!top-[1.5rem]">
                            <i data-lucide="hospital" class="max-w-4 lg:max-w-5"></i>
                            <span class="text-sm md:text-base font-medium lg:font-bold text-[#011C28] flex-1">Medical Records</span>
                        </div>
                        <div class="collapse-content space-y-5 lg:space-y-6 mt-6 p-0 overflow-auto">
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="blood_pressure" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Blood Pressure (mmHg)</label>
                                <input name="blood_pressure" id="blood_pressure" wire:model.blur="blood_pressure" type="number" step="0.1" placeholder="Ex. 120/80" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('blood_pressure')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="height" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Height (feet, inch)</label>
                                <input name="height" id="height" wire:model.blur="height" type="text" placeholder="Ex. 5'7''" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('height')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="weight" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Weight (kg)</label>
                                <input name="weight" id="weight" wire:model.blur="weight" type="number" step="0.1" placeholder="Ex. 75" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('weight')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="spo2" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Oxygen Saturation(SpO2)</label>
                                <input name="spo2" id="spo2" wire:model.blur="spo2" type="number" step="0.1" placeholder="Ex. 96" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('spo2')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="blood_glucose" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Blood Glucose(mg/dL)</label>
                                <input name="blood_glucose" id="blood_glucose" wire:model.blur="blood_glucose" type="number" step="0.1" placeholder="Ex. 10.2" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('blood_glucose')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="bmp" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Heart Rate(BPM)</label>
                                <input name="bmp" wire:model.blur="bmp" type="number" placeholder="Ex. 90" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('bmp')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="bmi" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">BMI Score(kg/m²)</label>
                                <input name="bmi" id="bmi" wire:model.blur="bmi" type="number" step="0.1" placeholder="Ex. 12.3" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('bmi')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-1 md:gap-2">
                                <label for="temperature" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Temperature(°F)</label>
                                <input name="temperature" id="temperature" wire:model.blur="temperature" type="number" step="0.1" placeholder="Ex. 97" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('temperature')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:pt-20 xl:pt-[104px] space-y-4 lg:space-y-5 lg:ml-2 xl:ml-8">
                    @php
                        $generalCompleted = $this->profileCompletion['sections']['general']['completed'];
                        $personalCompleted = $this->profileCompletion['sections']['personal']['completed'];
                        $medicalCompleted = $this->profileCompletion['sections']['medical']['completed'];
                    @endphp
                    <div class="{{ $generalCompleted ? 'completed' : '' }} grid grid-cols-[auto_1fr_auto] items-center gap-2">
                        <i data-lucide="info" class="max-w-5 text-[#94A3B8] [.completed_&]:text-[#52525B]"></i>
                        <span class="text-sm md:text-base font-medium text-[#94A3B8] [.completed_&]:text-[#011C28]">General Info</span>
                        <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] {{ $generalCompleted ? 'bg-[#16A34A]' : '' }}">
                            <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 {{ $generalCompleted ? 'block' : 'hidden' }}" />
                        </div>
                    </div>
                    <div class="{{ $personalCompleted ? 'completed' : '' }} grid grid-cols-[auto_1fr_auto] items-center gap-2">
                        <i data-lucide="user-round-pen" class="max-w-5 text-[#94A3B8] [.completed_&]:text-[#52525B]"></i>
                        <span class="text-sm md:text-base font-medium text-[#94A3B8] [.completed_&]:text-[#011C28]">Personal Info</span>
                        <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] {{ $personalCompleted ? 'bg-[#16A34A]' : '' }}">
                            <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 {{ $personalCompleted ? 'block' : 'hidden' }}" />
                        </div>
                    </div>
                    <div class="{{ $medicalCompleted ? 'completed' : '' }} grid grid-cols-[auto_1fr_auto] items-center gap-2">
                        <i data-lucide="hospital" class="max-w-5 text-[#94A3B8] [.completed_&]:text-[#52525B]"></i>
                        <span class="text-sm md:text-base font-medium text-[#94A3B8] [.completed_&]:text-[#011C28]">Medical Records</span>
                        <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] {{ $medicalCompleted ? 'bg-[#16A34A]' : '' }}">
                            <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 {{ $medicalCompleted ? 'block' : 'hidden' }}" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 lg:max-xl:grid-cols-1 xl:grid-cols-2 items-center gap-y-3 gap-x-2 mt-10 lg:mt-20">
                        <a href="{{ route('patient.patientProfile') }}" type="button" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 w-full h-10 lg:h-11 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                            <span class="text-sm font-medium lg:font-bold">Cancel</span>
                        </a>
                        <button type="submit" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 w-full h-10 lg:h-11 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                            <span class="text-sm font-medium lg:font-bold">{!! loadingStateWithText('updateData', 'Save Changes') !!}</span>
                        </button>
                    </div>
                </div>
            </form>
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
                    removeItemButton: select.hasAttribute("multiple"),
                    searchEnabled: true,
                    searchPlaceholderValue: "Search..",
                    itemSelectText: "",
                    placeholder: true,
                    allowHTML: true,
                });

                // Ensure Choices.js sends plain value, not JSON
                select.addEventListener("change", (e) => {
                    const selectedValue = e.target.value;
                    // If Choices.js wrapped it in JSON, extract the value
                    if (selectedValue && selectedValue.startsWith('{')) {
                        try {
                            const parsed = JSON.parse(selectedValue);
                            if (parsed.value) {
                                e.target.value = parsed.value;
                                // Update Livewire model with plain value
                                @this.set(select.name, parsed.value);
                            }
                        } catch (err) {
                            // If parsing fails, use the value as is
                            console.log("Changed:", select.name, selectedValue);
                        }
                    } else {
                        // Update Livewire model with plain value
                        @this.set(select.name, selectedValue);
                    }
                });
            });

        });
    </script>
@endpush
