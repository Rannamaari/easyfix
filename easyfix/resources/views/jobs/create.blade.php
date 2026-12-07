<x-app-layout>
    @php
        $selectedCategoryId = old('service_category_id', $preselectedCategoryId ?? null);
        $defaultAddressId = $addresses->firstWhere('is_default', true)?->id ?? $addresses->first()?->id;
        $addressMode = old('address_mode', $addresses->isNotEmpty() ? 'saved' : 'new');
        $pickedAddressId = old('address_id', $defaultAddressId);
        $newLabel = old('new_address_label', 'home');
        $visitCharge = number_format((float) $bookingSettings->visit_charge_amount, 0);
        $urgentCharge = number_format((float) $bookingSettings->urgent_surcharge_amount, 0);
        $stepBadge = 'flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white';
        $input = 'block w-full rounded-xl border-gray-300 text-base shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white';
        $pill = 'cursor-pointer rounded-full border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition peer-checked:border-blue-600 peer-checked:bg-blue-600 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-blue-300 dark:border-slate-600 dark:text-slate-200';
    @endphp

    <div class="py-5 sm:py-10">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <div class="mb-5">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Request a Service</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-slate-300">Three quick answers and we will call you to confirm. Takes about a minute.</p>
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-200" role="alert">
                    <p class="font-semibold">Please check the following:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="request-form" action="{{ route('jobs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4" novalidate>
                @csrf
                <input type="hidden" name="service_category_id" id="service_category_id" value="{{ $selectedCategoryId }}">
                <input type="hidden" name="service_id" id="service_id" value="{{ old('service_id') }}">
                <input type="hidden" name="address_mode" id="address_mode" value="{{ $addressMode }}">
                <input type="hidden" name="address_id" id="address_id" value="{{ $pickedAddressId }}">

                {{-- 1. Service --}}
                <section id="step-service" class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 sm:p-6">
                    <h2 class="flex items-center gap-3 text-lg font-semibold text-gray-900 dark:text-white">
                        <span class="{{ $stepBadge }}">1</span> What do you need?
                    </h2>
                    <div class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-4 sm:gap-3">
                        @foreach($categories as $category)
                            <button type="button"
                                class="category-card relative flex flex-col items-center rounded-2xl border-2 border-transparent p-2 text-center transition hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 dark:hover:bg-slate-800"
                                data-category-id="{{ $category->id }}"
                                data-services='@json($category->services->map->only(['id', 'name'])->values())'
                                aria-pressed="false">
                                <span class="category-check absolute right-1 top-1 hidden h-5 w-5 items-center justify-center rounded-full bg-blue-600 text-white">
                                    <x-heroicon-s-check class="h-3.5 w-3.5" />
                                </span>
                                <x-service-icon :name="$category->illustrationName()" class="h-14 w-14 sm:h-16 sm:w-16" />
                                <span class="mt-1.5 text-xs font-semibold leading-tight text-gray-900 dark:text-white sm:text-sm">{{ $category->name }}</span>
                            </button>
                        @endforeach
                    </div>
                    <p id="category-error" class="mt-3 hidden text-sm font-medium text-red-600">Please choose a service.</p>

                    <div id="service-chips-wrap" class="mt-4 hidden border-t border-gray-100 pt-4 dark:border-slate-800">
                        <p class="text-sm text-gray-600 dark:text-slate-300">Which one fits best? <span class="text-gray-400">(optional)</span></p>
                        <div id="service-chips" class="mt-2 flex flex-wrap gap-2"></div>
                    </div>
                </section>

                {{-- 2. Problem --}}
                <section id="step-problem" class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 sm:p-6">
                    <h2 class="flex items-center gap-3 text-lg font-semibold text-gray-900 dark:text-white">
                        <span class="{{ $stepBadge }}">2</span> <label for="description">What is the problem?</label>
                    </h2>
                    <textarea name="description" id="description" rows="3" required minlength="5" maxlength="2000"
                        class="{{ $input }} mt-4"
                        placeholder="e.g. Bedroom AC is not cooling and water is dripping">{{ old('description') }}</textarea>
                    <p id="description-error" class="mt-2 hidden text-sm font-medium text-red-600">Please tell us what the problem is.</p>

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

                {{-- 3. Address --}}
                <section id="step-address" class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 sm:p-6">
                    <h2 class="flex items-center gap-3 text-lg font-semibold text-gray-900 dark:text-white">
                        <span class="{{ $stepBadge }}">3</span> Where should we come?
                    </h2>

                    @if($addresses->isNotEmpty())
                        <div class="mt-4 space-y-2">
                            @foreach($addresses as $address)
                                <label class="block">
                                    <input type="radio" name="address_pick" value="{{ $address->id }}" class="peer sr-only"
                                        {{ $addressMode === 'saved' && (string) $pickedAddressId === (string) $address->id ? 'checked' : '' }}>
                                    <span class="flex cursor-pointer items-start gap-3 rounded-xl border-2 border-gray-200 p-3 transition peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-300 dark:border-slate-700 dark:peer-checked:border-blue-500 dark:peer-checked:bg-blue-500/10">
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
                                <span class="flex cursor-pointer items-center gap-3 rounded-xl border-2 border-dashed border-gray-300 p-3 text-sm font-semibold text-gray-700 transition peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-300 dark:border-slate-600 dark:text-slate-200 dark:peer-checked:border-blue-500 dark:peer-checked:bg-blue-500/10">
                                    <x-heroicon-o-plus-circle class="h-5 w-5 flex-shrink-0 text-blue-600 dark:text-blue-400" />
                                    Use a different address
                                </span>
                            </label>
                        </div>
                    @endif

                    <div id="new-address-fields" class="{{ $addressMode === 'new' ? '' : 'hidden' }} mt-4 space-y-3">
                        <label for="new_address" class="sr-only">Address</label>
                        <textarea name="new_address" id="new_address" rows="2" maxlength="500"
                            class="{{ $input }}"
                            placeholder="House or building name, floor / apartment, road, island (Malé, Hulhumalé, Villingili)">{{ old('new_address') }}</textarea>
                        <p id="address-error" class="hidden text-sm font-medium text-red-600">Please enter the address for the visit.</p>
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

                {{-- 4. When --}}
                <section id="step-when" class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 sm:p-6">
                    <h2 class="flex items-center gap-3 text-lg font-semibold text-gray-900 dark:text-white">
                        <span class="{{ $stepBadge }}">4</span> When?
                    </h2>
                    <div id="when-pills" class="mt-4 flex flex-wrap gap-2">
                        @foreach(['asap' => 'As soon as possible', 'today' => 'Today', 'tomorrow' => 'Tomorrow', 'pick' => 'Pick a date'] as $value => $text)
                            <label>
                                <input type="radio" name="when_choice" value="{{ $value }}" class="peer sr-only" {{ old('when_choice', old('preferred_date') ? 'pick' : 'asap') === $value ? 'checked' : '' }}>
                                <span class="{{ $pill }} inline-block">{{ $text }}</span>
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
                    <p id="when-help" class="mt-3 text-sm text-gray-600 dark:text-slate-300">We will call you to agree the earliest time.</p>

                    <label class="mt-4 flex cursor-pointer items-start gap-3 rounded-xl border border-orange-200 bg-orange-50 p-3 dark:border-orange-500/30 dark:bg-orange-500/10">
                        <input type="checkbox" name="urgent_service" id="urgent_service" value="1" {{ old('urgent_service') ? 'checked' : '' }}
                            class="mt-0.5 h-5 w-5 rounded border-gray-300 text-orange-600 focus:ring-orange-500 dark:border-slate-600 dark:bg-slate-950">
                        <span class="text-sm">
                            <span class="font-semibold text-gray-900 dark:text-white">It is urgent (+MVR {{ $urgentCharge }})</span>
                            <span class="block text-gray-600 dark:text-slate-300">Priority visit. If we cannot come urgently, this fee is waived.</span>
                        </span>
                    </label>
                </section>

                {{-- Price note + submit --}}
                <div class="flex items-start gap-3 rounded-2xl border border-blue-200 bg-blue-50 p-4 text-sm text-gray-700 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-slate-200">
                    <x-heroicon-o-banknotes class="mt-0.5 h-5 w-5 flex-shrink-0 text-blue-600 dark:text-blue-300" />
                    <p>
                        A minimum <span class="font-semibold">MVR {{ $visitCharge }}</span> visit charge is paid before the technician comes.
                        Small fixes may be covered by it; extra work or parts are quoted first. Refundable if we cannot attend or resolve the issue.
                    </p>
                </div>

                <button type="submit" id="submit-request"
                    class="flex min-h-[3.5rem] w-full items-center justify-center gap-2 rounded-2xl bg-blue-600 px-6 text-base font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-300 disabled:opacity-60">
                    <x-heroicon-o-paper-airplane class="h-5 w-5" />
                    <span id="submit-request-label">Send Request</span>
                </button>
                <p class="text-center text-sm text-gray-500 dark:text-slate-400">
                    Prefer to talk? <a href="tel:+9609996210" class="font-semibold text-blue-600 dark:text-blue-400">Call 999 6210</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('request-form');

        // ----- 1. Service -----
        const categoryInput = document.getElementById('service_category_id');
        const serviceIdInput = document.getElementById('service_id');
        const serviceChips = document.getElementById('service-chips');
        const serviceChipsWrap = document.getElementById('service-chips-wrap');
        const categoryCards = Array.from(document.querySelectorAll('.category-card'));
        const categoryError = document.getElementById('category-error');
        const chipOn = ['bg-blue-600', 'text-white', 'border-blue-600'];

        function renderServices(services, keepSelected) {
            serviceChips.innerHTML = '';
            if (!keepSelected) serviceIdInput.value = '';
            serviceChipsWrap.classList.toggle('hidden', !services.length);

            services.forEach((service) => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'service-chip rounded-full border border-gray-300 px-3 py-1.5 text-sm text-gray-700 dark:border-slate-600 dark:text-slate-200';
                chip.textContent = service.name;
                if (String(serviceIdInput.value) === String(service.id)) chip.classList.add(...chipOn);
                chip.addEventListener('click', () => {
                    const alreadyOn = String(serviceIdInput.value) === String(service.id);
                    serviceChips.querySelectorAll('.service-chip').forEach((other) => other.classList.remove(...chipOn));
                    serviceIdInput.value = alreadyOn ? '' : service.id;
                    if (!alreadyOn) chip.classList.add(...chipOn);
                });
                serviceChips.appendChild(chip);
            });
        }

        function selectCategory(card, keepSelected) {
            categoryCards.forEach((other) => {
                other.classList.remove('border-blue-600', 'bg-blue-50', 'dark:bg-blue-500/10');
                other.classList.add('border-transparent');
                other.setAttribute('aria-pressed', 'false');
                other.querySelector('.category-check').classList.replace('flex', 'hidden');
            });
            card.classList.remove('border-transparent');
            card.classList.add('border-blue-600', 'bg-blue-50', 'dark:bg-blue-500/10');
            card.setAttribute('aria-pressed', 'true');
            card.querySelector('.category-check').classList.replace('hidden', 'flex');
            categoryInput.value = card.dataset.categoryId;
            categoryError.classList.add('hidden');
            renderServices(card.dataset.services ? JSON.parse(card.dataset.services) : [], keepSelected);
        }

        categoryCards.forEach((card) => card.addEventListener('click', () => {
            selectCategory(card, false);
            if (!document.getElementById('description').value) {
                document.getElementById('description').focus({ preventScroll: true });
            }
        }));

        if (categoryInput.value) {
            const chosen = categoryCards.find((card) => card.dataset.categoryId === String(categoryInput.value));
            if (chosen) selectCategory(chosen, true);
            else categoryInput.value = '';
        }

        // ----- 3. Address -----
        const addressMode = document.getElementById('address_mode');
        const addressId = document.getElementById('address_id');
        const newAddressFields = document.getElementById('new-address-fields');
        const newAddress = document.getElementById('new_address');
        const customLabelField = document.getElementById('new-address-custom-label-field');
        const addressPicks = Array.from(document.querySelectorAll('input[name="address_pick"]'));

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
            if (radio.value === 'new' && radio.checked) newAddress.focus();
        }));
        document.querySelectorAll('input[name="new_address_label"]').forEach((radio) => radio.addEventListener('change', syncAddress));
        syncAddress();

        // ----- 4. When -----
        const whenFields = document.getElementById('when-fields');
        const whenHelp = document.getElementById('when-help');
        const preferredDate = document.getElementById('preferred_date');
        const preferredSlot = document.getElementById('preferred_time_slot');
        const urgentCheckbox = document.getElementById('urgent_service');
        const whenRadios = Array.from(document.querySelectorAll('input[name="when_choice"]'));

        const toIso = (date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        const todayIso = toIso(new Date());
        const tomorrowDate = new Date(); tomorrowDate.setDate(tomorrowDate.getDate() + 1);
        const tomorrowIso = toIso(tomorrowDate);
        preferredDate.min = todayIso;

        function refreshSlots() {
            // Hide times that have already passed today (with one hour to spare).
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

            let help = 'We will call you to agree the earliest time.';
            if (urgent) {
                help = 'Marked urgent: we will call you straight away.';
            } else if (wantsDate) {
                const slotsLeft = refreshSlots();
                const day = preferredDate.value ? new Date(preferredDate.value + 'T12:00:00').getDay() : null;
                if (!slotsLeft) help = 'No time slots are left today. Choose tomorrow, or mark the request urgent.';
                else if (day === 5) help = 'We are closed on Fridays. We will call you to arrange the nearest working day.';
                else help = 'This is your preferred time. We will call to confirm it.';
            }
            whenHelp.textContent = help;
        }

        whenRadios.forEach((radio) => radio.addEventListener('change', syncWhen));
        preferredDate.addEventListener('change', () => {
            const pick = whenRadios.find((radio) => radio.value === 'pick');
            if (pick && preferredDate.value !== todayIso && preferredDate.value !== tomorrowIso) pick.checked = true;
            syncWhen();
        });
        urgentCheckbox.addEventListener('change', syncWhen);
        syncWhen();

        // Clear a warning as soon as the field is filled in.
        document.getElementById('description').addEventListener('input', () => document.getElementById('description-error').classList.add('hidden'));
        newAddress.addEventListener('input', () => document.getElementById('address-error').classList.add('hidden'));

        // ----- Submit: point to the first thing that is missing -----
        form.addEventListener('submit', (event) => {
            const description = document.getElementById('description');
            const checks = [
                [!categoryInput.value, categoryError, document.getElementById('step-service')],
                [description.value.trim().length < 5, document.getElementById('description-error'), document.getElementById('step-problem')],
                [addressMode.value === 'new' && newAddress.value.trim().length < 3, document.getElementById('address-error'), document.getElementById('step-address')],
            ];
            let firstProblem = null;
            checks.forEach(([failed, message, section]) => {
                message.classList.toggle('hidden', !failed);
                if (failed && !firstProblem) firstProblem = section;
            });

            if (firstProblem) {
                event.preventDefault();
                firstProblem.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            document.getElementById('submit-request').disabled = true;
            document.getElementById('submit-request-label').textContent = 'Sending...';
        });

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
