<x-app-layout>
    <x-slot name="header">
        <h1>Account</h1>
    </x-slot>

    <section>
        <h2>Profile information</h2>

        @if (session('status') === 'profile-updated')
            <p role="status">Profile saved.</p>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <p>
                <label for="name">Name</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
                @error('name')
                <span>{{ $message }}</span>
                @enderror
            </p>

            <p>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                @error('email')
                <span>{{ $message }}</span>
                @enderror
            </p>

            <button type="submit">Save profile</button>
        </form>
    </section>

    <section>
        <h2>Receipt details</h2>

        @if (session('status') === 'receipt-details-updated')
            <p role="status">Receipt details saved.</p>
        @endif

        <form method="POST" action="{{ route('profile.receipt-details.update') }}">
            @csrf
            @method('PATCH')

            @foreach ([
                'full_legal_name' => 'Full legal name',
                'street_address' => 'Street address',
                'postal_code' => 'Postal code',
                'city' => 'City',
                'country_code' => 'Two-letter country code (e.g. NL)',
            ] as $field => $label)
                <p>
                    <label for="receipt-{{ $field }}">{{ $label }}</label>
                    <input
                        id="receipt-{{ $field }}"
                        name="{{ $field }}"
                        value="{{ old($field, $user->receiptDetails?->{$field}) }}"
                        maxlength="{{ $field === 'country_code' ? 2 : 255 }}"
                        required
                    >
                    @error($field, 'receiptDetails')
                    <span>{{ $message }}</span>
                    @enderror
                </p>
            @endforeach

            <button type="submit">Save receipt details</button>
        </form>
    </section>

    <section>
        <h2>Change password</h2>

        @if (session('status') === 'password-updated')
            <p role="status">Password updated.</p>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            @foreach ([
                'current_password' => 'Current password',
                'password' => 'New password',
                'password_confirmation' => 'Confirm new password',
            ] as $field => $label)
                <p>
                    <label for="update-{{ $field }}">{{ $label }}</label>
                    <input
                        id="update-{{ $field }}"
                        name="{{ $field }}"
                        type="password"
                        autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}"
                        required
                    >
                    @error($field, 'updatePassword')
                    <span>{{ $message }}</span>
                    @enderror
                </p>
            @endforeach

            <button type="submit">Update password</button>
        </form>
    </section>

    <details @if ($errors->userDeletion->any()) open @endif>
        <summary>Delete account</summary>
        <p>Enter your password to permanently delete your account.</p>

        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')

            <label for="delete-password">Current password</label>
            <input id="delete-password" name="password" type="password" autocomplete="current-password" required>

            @error('password', 'userDeletion')
            <p>{{ $message }}</p>
            @enderror

            <button type="submit">Permanently delete account</button>
        </form>
    </details>
</x-app-layout>
