<x-main-layout title="Profile settings">

    @php
        $panelClass = 'rounded-[.625em] bg-water-navy p-5 text-white sm:p-6';
        $headingClass = 'border-b border-water-divider pb-3 text-xl font-semibold';
        $labelClass = 'block text-sm font-medium text-water-cyan';
        $inputClass = 'mt-1.5 block w-full min-w-0 rounded-lg border-slate-300 bg-white px-3 py-2 text-base text-water-ink focus:border-water-cyan focus:ring-2 focus:ring-water-cyan aria-[invalid=true]:border-red-400';
        $buttonClass = 'inline-flex min-h-11 items-center justify-center rounded-lg bg-water-cyan px-4 py-2 text-sm font-semibold text-water-ink hover:bg-water-light focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-water-cyan';
        $errorClass = 'mt-1 text-sm text-red-200';
    @endphp

    <main class="bg-[#D4E1FF] min-h-screen px-4 pb-16 pt-10 text-primary">
        <div class="mx-auto grid w-full max-w-[35.25em] gap-5">
            <header class="grid grid-cols-[auto_1fr] items-center gap-3 sm:grid-cols-[1fr_auto_1fr]">
                @include('profile.partials.back-to-account')
                <h1 class="col-span-full row-start-2 text-center text-[1.5em] font-bold leading-[1.5] sm:col-span-1 sm:col-start-2 sm:row-start-1">Profile settings</h1>

                <form method="POST" action="{{ route('logout') }}" class="justify-self-end">
                    @csrf
                    <button type="submit"
                            class="inline-flex min-h-11 items-center rounded-lg border border-water-ink px-4 py-2 text-sm font-semibold hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                        Log out
                    </button>
                </form>
            </header>

            <section class="{{ $panelClass }}" aria-labelledby="profile-information-title">
                <h2 id="profile-information-title" class="{{ $headingClass }}">Profile information</h2>

                @if (session('status') === 'profile-updated')
                    <p class="mt-3 text-sm text-water-light" role="status">Profile saved.</p>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                    @csrf
                    @method('PATCH')

                    @foreach (['name' => 'Name', 'email' => 'Email'] as $field => $label)
                        <div>
                            <label for="{{ $field }}" class="{{ $labelClass }}">{{ $label }}</label>
                            <input
                                id="{{ $field }}"
                                name="{{ $field }}"
                                type="{{ $field === 'email' ? 'email' : 'text' }}"
                                value="{{ old($field, $user->{$field}) }}"
                                autocomplete="{{ $field }}"
                                class="{{ $inputClass }}"
                                required
                                @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror
                            >
                            @error($field)
                            <p id="{{ $field }}-error" class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="col-span-full">
                        <button type="submit" class="{{ $buttonClass }}">Save profile</button>
                    </div>
                </form>
            </section>

            <section id="receipt-details" tabindex="-1" class="{{ $panelClass }} scroll-mt-5" aria-labelledby="receipt-details-title">
                <h2 id="receipt-details-title" class="{{ $headingClass }}">Receipt details</h2>

                <p class="mt-3 text-sm leading-relaxed text-water-light">
                    All five fields are required to view and download your receipts.
                </p>

                @if (session('status') === 'receipt-details-updated')
                    <p class="mt-3 text-sm text-water-light" role="status">Receipt details saved.</p>
                @endif

                <form method="POST" action="{{ route('profile.receipt-details.update') }}"
                      class="mt-4 grid gap-4 sm:grid-cols-6">
                    @csrf
                    @method('PATCH')
                    @if (request('from') === 'receipts')
                        <input type="hidden" name="return_to_receipts" value="1">
                    @endif

                    @foreach ([
                        'full_legal_name' => ['Full legal name', 'name', 'sm:col-span-3'],
                        'street_address' => ['Street address', 'street-address', 'sm:col-span-3'],
                        'postal_code' => ['Postal code', 'postal-code', 'sm:col-span-2'],
                        'city' => ['City', 'address-level2', 'sm:col-span-2'],
                        'country_code' => ['Country code (e.g. NL)', 'country', 'sm:col-span-2'],
                    ] as $field => [$label, $autocomplete, $columnClass])
                        <div class="{{ $columnClass }}">
                            <label for="receipt-{{ $field }}" class="{{ $labelClass }}">{{ $label }}</label>
                            <input
                                id="receipt-{{ $field }}"
                                name="{{ $field }}"
                                value="{{ old($field, $user->receiptDetails?->{$field}) }}"
                                autocomplete="{{ $autocomplete }}"
                                maxlength="{{ $field === 'country_code' ? 2 : 255 }}"
                                class="{{ $inputClass }}"
                                required
                                @error($field, 'receiptDetails') aria-invalid="true"
                                aria-describedby="receipt-{{ $field }}-error" @enderror
                            >
                            @error($field, 'receiptDetails')
                            <p id="receipt-{{ $field }}-error" class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="col-span-full">
                        <button type="submit" class="{{ $buttonClass }}">Save receipt details</button>
                    </div>
                </form>
            </section>

            <section class="{{ $panelClass }}" aria-labelledby="change-password-title">
                <h2 id="change-password-title" class="{{ $headingClass }}">Change password</h2>

                @if (session('status') === 'password-updated')
                    <p class="mt-3 text-sm text-water-light" role="status">Password updated.</p>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="mt-4 grid gap-4 md:grid-cols-3">
                    @csrf
                    @method('PUT')

                    @foreach ([
                        'current_password' => 'Current password',
                        'password' => 'New password',
                        'password_confirmation' => 'Confirm new password',
                    ] as $field => $label)
                        <div>
                            <label for="update-{{ $field }}" class="{{ $labelClass }}">{{ $label }}</label>
                            <input
                                id="update-{{ $field }}"
                                name="{{ $field }}"
                                type="password"
                                autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}"
                                class="{{ $inputClass }}"
                                required
                                @error($field, 'updatePassword') aria-invalid="true"
                                aria-describedby="update-{{ $field }}-error" @enderror
                            >
                            @error($field, 'updatePassword')
                            <p id="update-{{ $field }}-error" class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="col-span-full">
                        <button type="submit" class="{{ $buttonClass }}">Update password</button>
                    </div>
                </form>
            </section>

            <details class="rounded-[.625em] border border-water-divider/25 bg-white/70 p-5 sm:p-6"
                     @if ($errors->userDeletion->any()) open @endif>
                <summary
                    class="cursor-pointer rounded text-base font-semibold text-red-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                    Delete account
                </summary>

                <p class="mt-3 text-sm">Deleting your account removes your profile and receipts. Paid donations still count toward project totals without your name or email.</p>

                <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 grid max-w-sm gap-4">
                    @csrf
                    @method('DELETE')

                    <div>
                        <label for="delete-password" class="block text-sm font-medium">Current password</label>
                        <input
                            id="delete-password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            class="{{ $inputClass }}"
                            required
                            @error('password', 'userDeletion') aria-invalid="true"
                            aria-describedby="delete-password-error" @enderror
                        >
                        @error('password', 'userDeletion')
                        <p id="delete-password-error" class="mt-1 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <button type="submit"
                                class="inline-flex min-h-11 items-center rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-red-800">
                            Permanently delete account
                        </button>
                    </div>
                </form>
            </details>
        </div>
    </main>

</x-main-layout>
