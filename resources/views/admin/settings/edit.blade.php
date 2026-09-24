<x-app-layout>
    <x-slot name="header">
        <x-page-header
            :title="__('School Settings')"
            :subtitle="__('Manage your school profile, branding, and contact details')"
        />
    </x-slot>

    <div class="px-4 pb-12 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        <div class="sms-glass-card overflow-hidden">
            <!-- Header banner -->
            <div class="border-b border-slate-200/80 bg-slate-50/60 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-600 ring-1 ring-teal-600/10">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.333A48.357 48.357 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.583V21" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 font-display">
                            {{ __('School Information') }}
                        </h2>
                        <p class="text-xs text-slate-500">
                            {{ __("Update your school's basic information and branding.") }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                @if (session('status') === 'settings-updated')
                    <div class="mb-6 flex items-center gap-2.5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm font-medium text-emerald-800">
                        <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>{{ __('Settings saved.') }}</span>
                    </div>
                @endif

                <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('put')

                    <!-- School Name -->
                    <div>
                        <x-input-label for="name" :value="__('School Name')" class="font-semibold text-slate-700 text-xs uppercase tracking-wider" />
                        <x-text-input
                            id="name"
                            name="name"
                            type="text"
                            class="sms-input mt-1.5"
                            :value="old('name', $settings->name)"
                            required
                            autofocus
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <!-- Logo Upload with Interactive Preview -->
                    <div x-data="{
                        photoName: null,
                        photoPreview: null
                    }">
                        <x-input-label for="logo" :value="__('Logo')" class="font-semibold text-slate-700 text-xs uppercase tracking-wider" />

                        <div class="mt-2 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                            <!-- Current / Preview Logo Box -->
                            <div class="relative flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 p-1.5 overflow-hidden shadow-xs">
                                <template x-if="photoPreview">
                                    <span class="block h-full w-full rounded-xl bg-cover bg-center bg-no-repeat"
                                          :style="'background-image: url(\'' + photoPreview + '\');'">
                                    </span>
                                </template>

                                <template x-if="!photoPreview">
                                    <div>
                                        @if ($settings->logo)
                                            <img
                                                src="{{ $settings->logo_url ?? Storage::url($settings->logo) }}"
                                                alt="{{ __('Current logo') }}"
                                                class="h-full w-full rounded-xl object-contain"
                                            >
                                        @else
                                            <div class="flex flex-col items-center justify-center text-slate-400">
                                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                </template>
                            </div>

                            <!-- File input -->
                            <div class="flex-1">
                                <input
                                    id="logo"
                                    name="logo"
                                    type="file"
                                    accept="image/*"
                                    class="block w-full text-xs text-slate-500 file:me-4 file:rounded-xl file:border-0 file:bg-teal-50 file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-teal-700 hover:file:bg-teal-100 transition cursor-pointer"
                                    x-ref="photo"
                                    @change="
                                        photoName = $refs.photo.files[0].name;
                                        const reader = new FileReader();
                                        reader.onload = (e) => {
                                            photoPreview = e.target.result;
                                        };
                                        reader.readAsDataURL($refs.photo.files[0]);
                                    "
                                />
                                <p class="mt-1 text-[11px] text-slate-400">
                                    {{ __('Recommended: Square PNG, JPG or SVG. Files are stored to public storage.') }}
                                </p>
                                <x-input-error class="mt-2" :messages="$errors->get('logo')" />
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div>
                        <x-input-label for="address" :value="__('Address')" class="font-semibold text-slate-700 text-xs uppercase tracking-wider" />
                        <x-text-input
                            id="address"
                            name="address"
                            type="text"
                            class="sms-input mt-1.5"
                            :value="old('address', $settings->address)"
                            placeholder="e.g. 123 Main Road, Dhaka"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('address')" />
                    </div>

                    <!-- Contact Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Phone -->
                        <div>
                            <x-input-label for="phone" :value="__('Phone')" class="font-semibold text-slate-700 text-xs uppercase tracking-wider" />
                            <x-text-input
                                id="phone"
                                name="phone"
                                type="text"
                                class="sms-input mt-1.5"
                                :value="old('phone', $settings->phone)"
                                placeholder="+880123456789"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        </div>

                        <!-- Email -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" class="font-semibold text-slate-700 text-xs uppercase tracking-wider" />
                            <x-text-input
                                id="email"
                                name="email"
                                type="email"
                                class="sms-input mt-1.5"
                                :value="old('email', $settings->email)"
                                placeholder="info@school.edu"
                            />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                        <button type="submit" class="sms-btn-primary">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            <span>{{ __('Save') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
