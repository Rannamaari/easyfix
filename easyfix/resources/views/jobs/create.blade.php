<x-app-layout>
    @php
        // The wizard has its own bottom bar (Back / Next), so the app tab bar is hidden on this screen.
        view()->share('hideTabbar', true);

        $selectedCategoryId = old('service_category_id', $preselectedCategoryId ?? null);
        $defaultAddressId = $addresses->firstWhere('is_default', true)?->id ?? $addresses->first()?->id;
        $addressMode = old('address_mode', $addresses->isNotEmpty() ? 'saved' : 'new');
        $pickedAddressId = old('address_id', $defaultAddressId);
        $newLabel = old('new_address_label', 'home');
        $visitCharge = number_format((float) $bookingSettings->visit_charge_amount, 0);
        $urgentCharge = number_format((float) $bookingSettings->urgent_surcharge_amount, 0);
        $input = 'block w-full rounded-2xl border-gray-300 text-base shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white';
        $pill = 'cursor-pointer rounded-full border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition peer-checked:border-blue-600 peer-checked:bg-blue-600 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-blue-300 dark:border-slate-600 dark:text-slate-200';
        $stepTitle = 'text-2xl font-bold text-gray-900 dark:text-white';
        $stepHint = 'mt-1 text-sm text-gray-600 dark:text-slate-300';

        // Open on the step that has a problem when the server sends the form back.
        $errorStep = match (true) {
            $errors->has('service_category_id') => 1,
            $errors->has('description') || $errors->has('photos') || $errors->has('photos.*') => 2,
            $errors->has('address_id') || $errors->has('new_address') || $errors->has('new_address_label') => 3,
            $errors->has('preferred_date') || $errors->has('preferred_time_slot') || $errors->has('preferred_time') => 4,
            $errors->any() => 5,
            default => null,
        };
        $startStep = $errorStep ?? ($selectedCategoryId ? 2 : 1);
        $stepNames = ['Service', 'Problem', 'Address', 'Time', 'Confirm'];
    @endphp

    <style>
        /* Selected states. Written as plain CSS so the white / dark base colours can never win over them. */
        .service-chip[aria-pressed="true"] { background-color: #2563eb !important; border-color: #2563eb !important; color: #ffffff !important; }
        .category-card[aria-pressed="true"] { border-color: #2563eb !important; background-color: #eff6ff !important; }
        .dark .category-card[aria-pressed="true"] { border-color: #3b82f6 !important; background-color: rgba(59, 130, 246, 0.15) !important; }
        .service-chip, .category-card { -webkit-tap-highlight-color: transparent; }
    </style>

    <div class="pb-28 pt-4 sm:pt-8">
        <div class="mx-auto max-w-xl px-4 sm:px-6">

            {{-- Progress --}}
            <div class="mb-5">
                <div class="flex items-center justify-between text-xs font-medium text-gray-500 dark:text-slate-400">
                    <span id="wizard-step-label">Step 1 of 5</span>
                    <a href="{{ route('dashboard') }}" class="hover:text-gray-900 dark:hover:text-white">Cancel</a>
                </div>
                <ol class="mt-2 grid grid-cols-5 gap-1.5" aria-label="Progress">
                    @foreach($stepNames as $index => $name)
                        <li>
                            <button type="button" data-progress="{{ $index + 1 }}" class="group block w-full text-left" disabled>
                                <span class="progress-bar block h-1.5 rounded-full bg-gray-200 transition-colors dark:bg-slate-700"></span>
                                <span class="progress-name mt-1 block text-[11px] font-medium text-gray-400 dark:text-slate-500">{{ $name }}</span>
                            </button>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- What has been chosen so far (from step 2 on) --}}
            <button type="button" id="chosen-service" data-goto="1"
                class="mb-4 hidden w-full items-center gap-3 rounded-2xl border border-gray-200 bg-white p-2.5 text-left dark:border-slate-800 dark:bg-slate-900">
                <span id="chosen-service-icon" class="flex h-11 w-11 flex-shrink-0 items-center justify-center"></span>
                <span class="min-w-0 flex-1">
                    <span class="block text-xs text-gray-500 dark:text-slate-400">Service</span>
                    <span id="chosen-service-name" class="block truncate font-semibold text-gray-900 dark:text-white"></span>
                </span>
                <span class="pr-2 text-sm font-semibold text-blue-600 dark:text-blue-400">Change</span>
            </button>

            @if($errors->any())
                <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-200" role="alert">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="request-form" action="{{ route('jobs.store') }}" method="POST" enctype="multipart/form-data" novalidate data-start-step="{{ $startStep }}">
                @csrf
                <input type="hidden" name="service_category_id" id="service_category_id" value="{{ $selectedCategoryId }}">
                <input type="hidden" name="service_id" id="service_id" value="{{ old('service_id') }}">
                <input type="hidden" name="address_mode" id="address_mode" value="{{ $addressMode }}">
                <input type="hidden" name="address_id" id="address_id" value="{{ $pickedAddressId }}">

                {{-- STEP 1: service --}}
                <section data-step="1" class="wizard-step">
                    <h1 class="{{ $stepTitle }}" tabindex="-1">What do you need help with?</h1>
                    <p class="{{ $stepHint }}">Tap a service to continue.</p>
                    <div class="mt-5 grid grid-cols-3 gap-2 sm:gap-3">
                        @foreach($categories as $category)
                            <button type="button"
                                class="category-card relative flex flex-col items-center rounded-2xl border-2 border-gray-200 bg-white p-3 text-center transition hover:border-blue-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 active:scale-95 dark:border-slate-800 dark:bg-slate-900"
                                data-category-id="{{ $category->id }}"
                                data-category-name="{{ $category->name }}"
                                data-services='@json($category->services->map->only(['id', 'name'])->values())'
                                aria-pressed="false">
                                <span class="category-check absolute right-1.5 top-1.5 hidden h-5 w-5 items-center justify-center rounded-full bg-blue-600 text-white">
                                    <x-heroicon-s-check class="h-3.5 w-3.5" />
                                </span>
                                <span class="category-icon"><x-service-icon :name="$category->illustrationName()" class="h-16 w-16" /></span>
                                <span class="mt-2 text-xs font-semibold leading-tight text-gray-900 dark:text-white sm:text-sm">{{ $category->name }}</span>
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-5 text-center text-sm text-gray-500 dark:text-slate-400">
                        Not sure which one? <a href="tel:+9609996210" class="font-semibold text-blue-600 dark:text-blue-400">Call 999 6210</a>
                    </p>
                </section>

                {{-- STEP 2: problem --}}
                <section data-step="2" class="wizard-step hidden">
                    <h1 class="{{ $stepTitle }}" tabindex="-1">What is the problem?</h1>
                    <p class="{{ $stepHint }}">Pick what fits, or describe it in your own words.</p>

                    <div id="service-chips" class="mt-4 flex flex-wrap gap-2"></div>

                    <label for="description" class="mt-5 block text-sm font-medium text-gray-700 dark:text-slate-200">Details <span id="description-optional" class="hidden text-gray-400">(optional)</span></label>
                    <textarea name="description" id="description" rows="3" maxlength="2000" class="{{ $input }} mt-2"
                        placeholder="e.g. It stopped working this morning and makes a noise">{{ old('description') }}</textarea>

                    <input type="file" id="photo-picker" multiple accept="image/*" class="hidden">
                    <button type="button" id="add-photos-btn"
                        class="mt-3 inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                        <x-heroicon-o-camera class="h-5 w-5" />
                        <span id="add-photos-label">Add Photos</span>
                        <span class="text-gray-400">(optional)</span>
                    </button>
                    <div id="photo-preview-list" class="mt-3 space-y-3"></div>
                    <p id="photo-help" class="mt-2 hidden text-xs text-gray-500 dark:text-slate-400"></p>
                </section>

                {{-- STEP 3: address --}}
                <section data-step="3" class="wizard-step hidden">
                    <h1 class="{{ $stepTitle }}" tabindex="-1">Where should we come?</h1>
                    <p class="{{ $stepHint }}">We serve Malé, Hulhumalé and Villingili.</p>

                    @if($addresses->isNotEmpty())
                        <div class="mt-5 space-y-2">
                            @foreach($addresses as $address)
                                <label class="block">
                                    <input type="radio" name="address_pick" value="{{ $address->id }}" class="peer sr-only"
                                        data-address-text="{{ $address->displayLabel() }}: {{ $address->address }}"
                                        {{ $addressMode === 'saved' && (string) $pickedAddressId === (string) $address->id ? 'checked' : '' }}>
                                    <span class="flex cursor-pointer items-start gap-3 rounded-2xl border-2 border-gray-200 bg-white p-4 transition peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-300 dark:border-slate-700 dark:bg-slate-900 dark:peer-checked:border-blue-500 dark:peer-checked:bg-blue-500/10">
                                        <x-heroicon-o-map-pin class="mt-0.5 h-5 w-5 flex-shrink-0 text-blue-600 dark:text-blue-400" />
                                        <span class="min-w-0">
                                            <span class="block text-sm font-semibold text-gray-900 dark:text-white">{{ $address->displayLabel() }}</span>
                                            <span class="block text-sm text-gray-600 dark:text-slate-300">{{ $address->address }}</span>
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                            <label class="block">
                                <input type="radio" name="address_pick" value="new" class="peer sr-only" {{ $addressMode === 'new' ? 'checked' : '' }}>
                                <span class="flex cursor-pointer items-center gap-3 rounded-2xl border-2 border-dashed border-gray-300 p-4 text-sm font-semibold text-gray-700 transition peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-300 dark:border-slate-600 dark:text-slate-200 dark:peer-checked:border-blue-500 dark:peer-checked:bg-blue-500/10">
                                    <x-heroicon-o-plus-circle class="h-5 w-5 flex-shrink-0 text-blue-600 dark:text-blue-400" />
                                    Use a different address
                                </span>
                            </label>
                        </div>
                    @endif

                    <div id="new-address-fields" class="{{ $addressMode === 'new' ? '' : 'hidden' }} mt-5 space-y-3">
                        <label for="new_address" class="sr-only">Address</label>
                        <textarea name="new_address" id="new_address" rows="3" maxlength="500" class="{{ $input }}"
                            placeholder="House or building name, floor / apartment, road, island">{{ old('new_address') }}</textarea>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm text-gray-600 dark:text-slate-300">Save as</span>
                            @foreach(['home' => 'Home', 'work' => 'Work', 'other' => 'Other'] as $value => $text)
                                <label>
                                    <input type="radio" name="new_address_label" value="{{ $value }}" class="peer sr-only" {{ $newLabel === $value ? 'checked' : '' }}>
                                    <span class="{{ $pill }} inline-block">{{ $text }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div id="new-address-custom-label-field" class="{{ $newLabel === 'other' ? '' : 'hidden' }}">
                            <label for="new_address_custom_label" class="sr-only">Address name</label>
                            <input type="text" name="new_address_custom_label" id="new_address_custom_label" value="{{ old('new_address_custom_label') }}"
                                placeholder="Name this address, e.g. Parents' house" maxlength="50" class="{{ $input }}">
                        </div>
                    </div>
                </section>

                {{-- STEP 4: time --}}
                <section data-step="4" class="wizard-step hidden">
                    <h1 class="{{ $stepTitle }}" tabindex="-1">When do you need it?</h1>
                    <p class="{{ $stepHint }}">We will contact you to confirm the time.</p>

                    <div id="when-pills" class="mt-5 grid grid-cols-2 gap-2">
                        @foreach(['asap' => ['As soon as possible', 'bolt'], 'today' => ['Today', 'sun'], 'tomorrow' => ['Tomorrow', 'calendar'], 'pick' => ['Pick a date', 'calendar-days']] as $value => [$text, $icon])
                            <label>
                                <input type="radio" name="when_choice" value="{{ $value }}" class="peer sr-only" {{ old('when_choice', old('preferred_date') ? 'pick' : 'asap') === $value ? 'checked' : '' }}>
                                <span class="flex h-full cursor-pointer items-center gap-2 rounded-2xl border-2 border-gray-200 bg-white p-3.5 text-sm font-semibold text-gray-800 transition peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:peer-checked:border-blue-500 dark:peer-checked:bg-blue-500/10">
                                    <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5 flex-shrink-0 text-blue-600 dark:text-blue-400" />
                                    {{ $text }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <div id="when-fields" class="mt-3 hidden grid-cols-2 gap-3">
                        <div>
                            <label for="preferred_date" class="mb-1 block text-xs font-medium text-gray-600 dark:text-slate-300">Date</label>
                            <input type="date" name="preferred_date" id="preferred_date" value="{{ old('preferred_date') }}" class="{{ $input }}">
                        </div>
                        <div>
                            <label for="preferred_time_slot" class="mb-1 block text-xs font-medium text-gray-600 dark:text-slate-300">Around</label>
                            <select name="preferred_time_slot" id="preferred_time_slot" class="{{ $input }}">
                                @foreach(['09:00' => '9:00 AM', '11:00' => '11:00 AM', '13:00' => '1:00 PM', '15:00' => '3:00 PM', '17:00' => '5:00 PM', '19:00' => '7:00 PM'] as $value => $text)
                                    <option value="{{ $value }}" {{ old('preferred_time_slot') === $value ? 'selected' : '' }}>{{ $text }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <p id="when-help" class="mt-3 text-sm text-gray-600 dark:text-slate-300"></p>

                    <label class="mt-5 flex cursor-pointer items-start gap-3 rounded-2xl border border-orange-200 bg-orange-50 p-4 dark:border-orange-500/30 dark:bg-orange-500/10">
                        <input type="checkbox" name="urgent_service" id="urgent_service" value="1" {{ old('urgent_service') ? 'checked' : '' }}
                            class="mt-0.5 h-5 w-5 rounded border-gray-300 text-orange-600 focus:ring-orange-500 dark:border-slate-600 dark:bg-slate-950">
                        <span class="text-sm">
                            <span class="font-semibold text-gray-900 dark:text-white">It is urgent (+MVR {{ $urgentCharge }})</span>
                            <span class="block text-gray-600 dark:text-slate-300">Priority visit. If we cannot come urgently, this fee is waived.</span>
                        </span>
                    </label>
                </section>

                {{-- STEP 5: confirm --}}
                <section data-step="5" class="wizard-step hidden">
                    <h1 class="{{ $stepTitle }}" tabindex="-1">Check and send</h1>
                    <p class="{{ $stepHint }}">Tap any line to change it.</p>

                    <dl class="mt-5 divide-y divide-gray-100 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:divide-slate-800 dark:border-slate-800 dark:bg-slate-900">
                        @foreach([1 => ['Service', 'wrench-screwdriver'], 2 => ['Problem', 'chat-bubble-left-ellipsis'], 3 => ['Address', 'map-pin'], 4 => ['When', 'clock']] as $step => [$label, $icon])
                            <button type="button" data-goto="{{ $step }}" class="flex w-full items-start gap-3 p-4 text-left hover:bg-gray-50 dark:hover:bg-slate-800/60">
                                <x-dynamic-component :component="'heroicon-o-' . $icon" class="mt-0.5 h-5 w-5 flex-shrink-0 text-blue-600 dark:text-blue-400" />
                                <span class="min-w-0 flex-1">
                                    <dt class="text-xs text-gray-500 dark:text-slate-400">{{ $label }}</dt>
                                    <dd id="summary-{{ $step }}" class="mt-0.5 whitespace-pre-line break-words text-sm font-medium text-gray-900 dark:text-white"></dd>
                                </span>
                                <x-heroicon-o-pencil-square class="mt-0.5 h-4 w-4 flex-shrink-0 text-gray-400" />
                            </button>
                        @endforeach
                    </dl>

                    <div class="mt-4 flex items-start gap-3 rounded-2xl border border-blue-200 bg-blue-50 p-4 text-sm text-gray-700 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-slate-200">
                        <x-heroicon-o-banknotes class="mt-0.5 h-5 w-5 flex-shrink-0 text-blue-600 dark:text-blue-300" />
                        <p>
                            A minimum <span class="font-semibold">MVR {{ $visitCharge }}</span> visit charge is paid before the technician comes.
                            Small fixes may be covered by it; extra work or parts are quoted first. Refundable if we cannot attend or resolve the issue.
                        </p>
                    </div>
                </section>

                {{-- Bottom bar: Back / Next (stays on screen like a native app) --}}
                <div class="fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-white/95 backdrop-blur dark:border-slate-800 dark:bg-slate-950/95" style="padding-bottom: env(safe-area-inset-bottom)">
                    <div class="mx-auto max-w-xl px-4 py-3 sm:px-6">
                        <p id="wizard-error" class="mb-2 hidden text-center text-sm font-medium text-red-600" role="alert"></p>
                        <div class="flex gap-3">
                            <button type="button" id="wizard-back" class="hidden min-h-[3.25rem] items-center justify-center gap-1 rounded-2xl border border-gray-300 px-5 font-semibold text-gray-800 hover:bg-gray-50 dark:border-slate-600 dark:text-slate-100 dark:hover:bg-slate-800">
                                <x-heroicon-o-chevron-left class="h-5 w-5" />
                                Back
                            </button>
                            <button type="button" id="wizard-next" class="flex min-h-[3.25rem] flex-1 items-center justify-center gap-2 rounded-2xl bg-blue-600 px-6 text-base font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-300">
                                <span id="wizard-next-label">Next</span>
                                <x-heroicon-o-chevron-right class="h-5 w-5" />
                            </button>
                            <button type="submit" id="submit-request" class="hidden min-h-[3.25rem] flex-1 items-center justify-center gap-2 rounded-2xl bg-green-600 px-6 text-base font-semibold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-300 disabled:opacity-60">
                                <x-heroicon-o-paper-airplane class="h-5 w-5" />
                                <span id="submit-request-label">Send Request</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('request-form');
        const TOTAL_STEPS = 5;
        const track = (name, params) => { if (window.efTrack) window.efTrack(name, params); };

        // ----- fields -----
        const categoryInput = document.getElementById('service_category_id');
        const serviceIdInput = document.getElementById('service_id');
        const serviceChips = document.getElementById('service-chips');
        const categoryCards = Array.from(document.querySelectorAll('.category-card'));
        const description = document.getElementById('description');
        const addressMode = document.getElementById('address_mode');
        const addressId = document.getElementById('address_id');
        const newAddressFields = document.getElementById('new-address-fields');
        const newAddress = document.getElementById('new_address');
        const customLabelField = document.getElementById('new-address-custom-label-field');
        const addressPicks = Array.from(document.querySelectorAll('input[name="address_pick"]'));
        const whenFields = document.getElementById('when-fields');
        const whenHelp = document.getElementById('when-help');
        const preferredDate = document.getElementById('preferred_date');
        const preferredSlot = document.getElementById('preferred_time_slot');
        const urgentCheckbox = document.getElementById('urgent_service');
        const whenRadios = Array.from(document.querySelectorAll('input[name="when_choice"]'));
        let chosenServiceName = '';

        // ----- step 1: service -----
        function renderServices(services, keepSelected) {
            serviceChips.innerHTML = '';
            if (!keepSelected) { serviceIdInput.value = ''; chosenServiceName = ''; }

            services.forEach((service) => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'service-chip rounded-full border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition active:scale-95 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-200';
                chip.textContent = service.name;
                chip.setAttribute('aria-pressed', 'false');
                if (String(serviceIdInput.value) === String(service.id)) { chip.setAttribute('aria-pressed', 'true'); chosenServiceName = service.name; }
                chip.addEventListener('click', () => {
                    const alreadyOn = String(serviceIdInput.value) === String(service.id);
                    serviceChips.querySelectorAll('.service-chip').forEach((other) => other.setAttribute('aria-pressed', 'false'));
                    serviceIdInput.value = alreadyOn ? '' : service.id;
                    chosenServiceName = alreadyOn ? '' : service.name;
                    if (!alreadyOn) chip.setAttribute('aria-pressed', 'true');
                    syncProblemStep();
                    clearError();
                });
                serviceChips.appendChild(chip);
            });
            syncProblemStep();
        }

        function syncProblemStep() {
            // Details are optional once a common problem has been picked.
            document.getElementById('description-optional').classList.toggle('hidden', !serviceIdInput.value);
        }

        function selectCategory(card, keepSelected) {
            categoryCards.forEach((other) => {
                other.setAttribute('aria-pressed', 'false');
                other.querySelector('.category-check').classList.replace('flex', 'hidden');
            });
            card.setAttribute('aria-pressed', 'true');
            card.querySelector('.category-check').classList.replace('hidden', 'flex');
            categoryInput.value = card.dataset.categoryId;

            document.getElementById('chosen-service-name').textContent = card.dataset.categoryName;
            const icon = card.querySelector('.category-icon svg').cloneNode(true);
            icon.setAttribute('class', 'h-11 w-11');
            document.getElementById('chosen-service-icon').replaceChildren(icon);

            renderServices(card.dataset.services ? JSON.parse(card.dataset.services) : [], keepSelected);
        }

        categoryCards.forEach((card) => card.addEventListener('click', () => {
            const changed = categoryInput.value !== card.dataset.categoryId;
            selectCategory(card, !changed);
            // Tapping a service moves straight on to the next screen.
            window.setTimeout(() => goTo(2), 180);
        }));

        if (categoryInput.value) {
            const chosen = categoryCards.find((card) => card.dataset.categoryId === String(categoryInput.value));
            if (chosen) selectCategory(chosen, true);
            else categoryInput.value = '';
        }

        // ----- step 3: address -----
        function syncAddress() {
            const picked = addressPicks.find((radio) => radio.checked);
            const useNew = addressPicks.length === 0 || !picked || picked.value === 'new';
            addressMode.value = useNew ? 'new' : 'saved';
            addressId.value = useNew ? '' : picked.value;
            newAddressFields.classList.toggle('hidden', !useNew);
            newAddressFields.querySelectorAll('input, textarea').forEach((field) => { field.disabled = !useNew; });
            const label = document.querySelector('input[name="new_address_label"]:checked')?.value;
            customLabelField.classList.toggle('hidden', label !== 'other');
        }

        addressPicks.forEach((radio) => radio.addEventListener('change', () => {
            syncAddress();
            clearError();
            if (radio.value === 'new' && radio.checked) newAddress.focus();
        }));
        document.querySelectorAll('input[name="new_address_label"]').forEach((radio) => radio.addEventListener('change', syncAddress));
        syncAddress();

        // ----- step 4: time -----
        const toIso = (date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        const todayIso = toIso(new Date());
        const tomorrowDate = new Date(); tomorrowDate.setDate(tomorrowDate.getDate() + 1);
        const tomorrowIso = toIso(tomorrowDate);
        preferredDate.min = todayIso;
        let slotsLeftToday = true;

        function refreshSlots() {
            const now = new Date();
            const cutoff = now.getHours() + 1 + now.getMinutes() / 60;
            let firstOpen = null;
            Array.from(preferredSlot.options).forEach((option) => {
                const passed = preferredDate.value === todayIso && Number(option.value.split(':')[0]) < cutoff;
                option.disabled = passed;
                option.hidden = passed;
                if (!passed && firstOpen === null) firstOpen = option.value;
            });
            if (preferredSlot.selectedOptions[0]?.disabled) preferredSlot.value = firstOpen ?? '';
            return firstOpen !== null;
        }

        function syncWhen() {
            const choice = whenRadios.find((radio) => radio.checked)?.value ?? 'asap';
            const urgent = urgentCheckbox.checked;
            const wantsDate = !urgent && choice !== 'asap';

            whenRadios.forEach((radio) => { radio.disabled = urgent; });
            document.getElementById('when-pills').classList.toggle('opacity-50', urgent);

            if (choice === 'today') preferredDate.value = todayIso;
            if (choice === 'tomorrow') preferredDate.value = tomorrowIso;
            if (choice === 'pick' && !preferredDate.value) preferredDate.value = tomorrowIso;

            whenFields.classList.toggle('hidden', !wantsDate);
            whenFields.classList.toggle('grid', wantsDate);
            preferredDate.disabled = !wantsDate;
            preferredSlot.disabled = !wantsDate;
            slotsLeftToday = true;

            let help = '';
            if (urgent) {
                help = 'Marked urgent: we will contact you straight away.';
            } else if (wantsDate) {
                slotsLeftToday = refreshSlots();
                const day = preferredDate.value ? new Date(preferredDate.value + 'T12:00:00').getDay() : null;
                if (!slotsLeftToday) help = 'No time slots are left today. Choose tomorrow, or mark the request urgent.';
                else if (day === 5) help = 'We are closed on Fridays. We will contact you to arrange the nearest working day.';
            }
            whenHelp.textContent = help;
        }

        whenRadios.forEach((radio) => radio.addEventListener('change', () => { syncWhen(); clearError(); }));
        preferredDate.addEventListener('change', () => {
            const pick = whenRadios.find((radio) => radio.value === 'pick');
            if (pick && preferredDate.value !== todayIso && preferredDate.value !== tomorrowIso) pick.checked = true;
            syncWhen();
        });
        urgentCheckbox.addEventListener('change', syncWhen);
        syncWhen();

        // ----- step 5: summary -----
        function whenText() {
            if (urgentCheckbox.checked) return 'Urgent - as soon as possible';
            const choice = whenRadios.find((radio) => radio.checked)?.value ?? 'asap';
            if (choice === 'asap' || !preferredDate.value) return 'As soon as possible';
            const date = new Date(preferredDate.value + 'T12:00:00');
            const day = preferredDate.value === todayIso ? 'Today' : preferredDate.value === tomorrowIso ? 'Tomorrow'
                : date.toLocaleDateString(undefined, { weekday: 'short', day: 'numeric', month: 'short' });
            return `${day}, around ${preferredSlot.selectedOptions[0]?.textContent.trim() ?? ''}`;
        }

        function fillSummary() {
            const card = categoryCards.find((item) => item.dataset.categoryId === String(categoryInput.value));
            const problem = [chosenServiceName, description.value.trim()].filter(Boolean).join('\n');
            const photos = document.querySelectorAll('#photo-preview-list input[type="file"]').length;
            const picked = addressPicks.find((radio) => radio.checked);
            document.getElementById('summary-1').textContent = card?.dataset.categoryName ?? '';
            document.getElementById('summary-2').textContent = problem + (photos ? `\n${photos} photo${photos > 1 ? 's' : ''} attached` : '');
            document.getElementById('summary-3').textContent = addressMode.value === 'new' ? newAddress.value.trim() : (picked?.dataset.addressText ?? '');
            document.getElementById('summary-4').textContent = whenText();
        }

        // ----- wizard navigation -----
        const steps = Array.from(document.querySelectorAll('.wizard-step'));
        const backButton = document.getElementById('wizard-back');
        const nextButton = document.getElementById('wizard-next');
        const submitButton = document.getElementById('submit-request');
        const errorBox = document.getElementById('wizard-error');
        const chosenBar = document.getElementById('chosen-service');
        let currentStep = 1;
        let furthestStep = 1;

        function clearError() { errorBox.classList.add('hidden'); }
        function showError(message) { errorBox.textContent = message; errorBox.classList.remove('hidden'); }

        function problemWith(step) {
            if (step === 1 && !categoryInput.value) return 'Please tap a service.';
            if (step === 2 && !serviceIdInput.value && description.value.trim().length < 3) return 'Pick a problem above or write a few words.';
            if (step === 3 && addressMode.value === 'new' && newAddress.value.trim().length < 3) return 'Please enter the address for the visit.';
            if (step === 3 && addressMode.value === 'saved' && !addressId.value) return 'Please choose an address.';
            if (step === 4 && !urgentCheckbox.checked && !slotsLeftToday) return 'No time slots are left today. Choose another day or mark it urgent.';
            return null;
        }

        function render() {
            steps.forEach((section) => section.classList.toggle('hidden', Number(section.dataset.step) !== currentStep));
            document.getElementById('wizard-step-label').textContent = `Step ${currentStep} of ${TOTAL_STEPS}`;

            document.querySelectorAll('[data-progress]').forEach((button) => {
                const step = Number(button.dataset.progress);
                const reached = step <= currentStep;
                button.querySelector('.progress-bar').classList.toggle('bg-blue-600', reached);
                button.querySelector('.progress-bar').classList.toggle('bg-gray-200', !reached);
                button.querySelector('.progress-bar').classList.toggle('dark:bg-slate-700', !reached);
                button.querySelector('.progress-name').classList.toggle('text-blue-600', step === currentStep);
                button.querySelector('.progress-name').classList.toggle('text-gray-400', step !== currentStep);
                button.disabled = step > furthestStep || step === currentStep;
            });

            const showChosen = currentStep > 1 && currentStep < 5 && !!categoryInput.value;
            chosenBar.classList.toggle('hidden', !showChosen);
            chosenBar.classList.toggle('flex', showChosen);

            backButton.classList.toggle('hidden', currentStep === 1);
            backButton.classList.toggle('inline-flex', currentStep !== 1);
            // Step 1 moves on by tapping a service, so its Next button only shows once one is chosen.
            const showNext = currentStep < TOTAL_STEPS && !(currentStep === 1 && !categoryInput.value);
            nextButton.classList.toggle('hidden', !showNext);
            nextButton.classList.toggle('flex', showNext);
            submitButton.classList.toggle('hidden', currentStep !== TOTAL_STEPS);
            submitButton.classList.toggle('flex', currentStep === TOTAL_STEPS);

            if (currentStep === TOTAL_STEPS) fillSummary();
            clearError();
        }

        function goTo(step, { push = true, focus = true } = {}) {
            // Never jump past a step that still needs an answer.
            for (let earlier = 1; earlier < step; earlier++) {
                const problem = problemWith(earlier);
                if (problem) { step = earlier; if (earlier === currentStep) { showError(problem); return; } break; }
            }

            currentStep = Math.min(Math.max(step, 1), TOTAL_STEPS);
            furthestStep = Math.max(furthestStep, currentStep);
            render();
            if (push) history.pushState({ wizardStep: currentStep }, '', `#step-${currentStep}`);
            window.scrollTo({ top: 0 });
            if (focus) steps[currentStep - 1].querySelector('h1')?.focus({ preventScroll: true });
            track('request_step', { step: currentStep, step_name: ['service', 'problem', 'address', 'time', 'confirm'][currentStep - 1] });
        }

        nextButton.addEventListener('click', () => {
            const problem = problemWith(currentStep);
            if (problem) { showError(problem); return; }
            goTo(currentStep + 1);
        });
        // Back uses the browser history, so the phone's own back button behaves the same way.
        backButton.addEventListener('click', () => { if (history.state?.wizardStep) history.back(); else goTo(currentStep - 1); });
        window.addEventListener('popstate', (event) => goTo(event.state?.wizardStep ?? 1, { push: false }));
        document.querySelectorAll('[data-goto]').forEach((button) => button.addEventListener('click', () => goTo(Number(button.dataset.goto))));
        document.querySelectorAll('[data-progress]').forEach((button) => button.addEventListener('click', () => goTo(Number(button.dataset.progress))));
        description.addEventListener('input', clearError);
        newAddress.addEventListener('input', clearError);

        form.addEventListener('submit', (event) => {
            for (let step = 1; step < TOTAL_STEPS; step++) {
                const problem = problemWith(step);
                if (problem) { event.preventDefault(); goTo(step); showError(problem); return; }
            }
            // A picked problem is enough on its own: use its name when no details were typed.
            if (description.value.trim().length < 3 && chosenServiceName) description.value = chosenServiceName;
            submitButton.disabled = true;
            document.getElementById('submit-request-label').textContent = 'Sending...';
            track('request_submitted');
        });

        // First screen: step 1, or step 2 when a service came with the link, or the step with a server error.
        history.replaceState({ wizardStep: 1 }, '', location.pathname + location.search);
        const startStep = Number(form.dataset.startStep) || 1;
        furthestStep = {{ $errorStep ? 5 : 1 }};
        render();
        if (startStep > 1) goTo(startStep, { focus: false });
        else track('request_step', { step: 1, step_name: 'service' });

        // Photo upload with preview and captions
        const photoPicker = document.getElementById('photo-picker');
        const addPhotosBtn = document.getElementById('add-photos-btn');
        const addPhotosLabel = document.getElementById('add-photos-label');
        const previewList = document.getElementById('photo-preview-list');
        const photoHelp = document.getElementById('photo-help');
        const maxPhotos = 5;
        const maxSize = 10 * 1024 * 1024;
        let selectedFiles = [];

        addPhotosBtn.addEventListener('click', () => photoPicker.click());

        photoPicker.addEventListener('change', () => {
            const newFiles = Array.from(photoPicker.files || []);
            if (!newFiles.length) return;

            for (const file of newFiles) {
                if (selectedFiles.length >= maxPhotos) {
                    showPhotoHelp(`Maximum ${maxPhotos} photos allowed.`, true);
                    break;
                }
                if (file.size > maxSize) {
                    showPhotoHelp(`${file.name} is larger than 10MB.`, true);
                    continue;
                }
                selectedFiles.push({ file, caption: '' });
            }

            photoPicker.value = '';
            renderPhotoPreviews();
        });

        function showPhotoHelp(msg, isError) {
            photoHelp.textContent = msg;
            photoHelp.classList.remove('hidden');
            if (isError) {
                photoHelp.classList.add('text-red-600', 'dark:text-red-400');
                photoHelp.classList.remove('text-gray-500', 'dark:text-slate-400');
            } else {
                photoHelp.classList.remove('text-red-600', 'dark:text-red-400');
                photoHelp.classList.add('text-gray-500', 'dark:text-slate-400');
            }
        }

        function renderPhotoPreviews() {
            previewList.innerHTML = '';
            document.querySelectorAll('input[name="photos[]"], input[name="captions[]"]').forEach(el => el.remove());

            if (selectedFiles.length === 0) {
                photoHelp.classList.add('hidden');
                addPhotosLabel.textContent = 'Add Photos';
                return;
            }

            addPhotosLabel.textContent = selectedFiles.length >= maxPhotos ? 'Max reached' : 'Add More';
            if (selectedFiles.length >= maxPhotos) addPhotosBtn.disabled = true;
            else addPhotosBtn.disabled = false;

            selectedFiles.forEach((item, index) => {
                const row = document.createElement('div');
                row.className = 'flex items-start gap-3 p-3 rounded-lg border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/50';

                const thumbUrl = URL.createObjectURL(item.file);
                row.innerHTML = `
                    <img src="${thumbUrl}" class="w-16 h-16 rounded-lg object-cover flex-shrink-0" alt="Preview">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">${item.file.name}</p>
                        <p class="text-xs text-gray-500 dark:text-slate-400">${(item.file.size / (1024 * 1024)).toFixed(1)} MB</p>
                        <input type="text" placeholder="Add a caption (optional)" value="${item.caption}"
                            class="mt-1.5 block w-full rounded-md border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            data-caption-index="${index}">
                    </div>
                    <button type="button" data-remove-index="${index}"
                        class="flex-shrink-0 p-1 text-gray-400 hover:text-red-500 dark:text-slate-500 dark:hover:text-red-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                `;

                row.querySelector(`[data-caption-index="${index}"]`).addEventListener('input', (e) => {
                    selectedFiles[index].caption = e.target.value;
                });

                row.querySelector(`[data-remove-index="${index}"]`).addEventListener('click', () => {
                    selectedFiles.splice(index, 1);
                    renderPhotoPreviews();
                });

                previewList.appendChild(row);
            });

            const dt = new DataTransfer();
            selectedFiles.forEach(item => dt.items.add(item.file));
            const hiddenFileInput = document.createElement('input');
            hiddenFileInput.type = 'file';
            hiddenFileInput.name = 'photos[]';
            hiddenFileInput.multiple = true;
            hiddenFileInput.files = dt.files;
            hiddenFileInput.className = 'hidden';
            previewList.appendChild(hiddenFileInput);

            selectedFiles.forEach((item, index) => {
                const captionInput = document.createElement('input');
                captionInput.type = 'hidden';
                captionInput.name = 'captions[]';
                captionInput.value = item.caption;
                captionInput.dataset.captionSync = index;
                previewList.appendChild(captionInput);
            });

            const totalMb = selectedFiles.reduce((sum, item) => sum + item.file.size, 0) / (1024 * 1024);
            showPhotoHelp(`${selectedFiles.length} photo(s) • ${totalMb.toFixed(1)} MB total`, false);
        }

        previewList.addEventListener('input', (e) => {
            if (e.target.dataset.captionIndex !== undefined) {
                const idx = parseInt(e.target.dataset.captionIndex);
                const syncInput = previewList.querySelector(`[data-caption-sync="${idx}"]`);
                if (syncInput) syncInput.value = e.target.value;
            }
        });
    </script>
</x-app-layout>
