<x-main-layout title="Log in">

    <main class="bg-white-blue min-h-screen px-4 pb-16 pt-10 text-primary">
        <div class="mx-auto w-[calc(100%_-_2.5em)] max-w-lg">
            <h1 id="register-title" class="text-center text-[1.5em] font-bold leading-[1.5]">
                {{ __('Create an account') }}
            </h1>

            <form method="POST" action="{{ route('register') }}" aria-labelledby="register-title"
                  class="mt-5 grid gap-4 rounded-[.625em] bg-water-navy p-5 text-white sm:mt-6 sm:p-7">
                @csrf

                @foreach ([
                    'name' => ['Name', 'text', 'name'],
                    'email' => ['Email', 'email', 'username'],
                    'password' => ['Password', 'password', 'new-password'],
                    'password_confirmation' => ['Confirm Password', 'password', 'new-password'],
                ] as $field => [$label, $type, $autocomplete])
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium text-water-cyan">
                            {{ __($label) }}
                        </label>

                        <input
                            id="{{ $field }}"
                            name="{{ $field }}"
                            type="{{ $type }}"
                            autocomplete="{{ $autocomplete }}"
                            class="mt-1.5 block min-h-11 w-full rounded-lg border-transparent bg-white px-3 py-2
                               text-base text-water-ink focus:border-water-cyan focus:ring-2 focus:ring-water-cyan
                               aria-[invalid=true]:border-red-300"
                            required
                            @if ($field === 'name') autofocus @endif
                            @if ($type !== 'password') value="{{ old($field) }}" @endif
                            @error($field) aria-invalid="true" aria-describedby="{{ $field }}-errors" @enderror
                        >

                        <x-input-error :messages="$errors->get($field)" id="{{ $field }}-errors"
                                       class="mt-1.5 !text-red-200"/>
                    </div>
                @endforeach

                <div
                    class="mt-1 flex flex-col gap-3 border-t border-water-divider pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <button type="submit"
                            class="min-h-11 w-full rounded-lg bg-water-cyan px-6 py-2 text-sm font-semibold text-water-ink
                           hover:bg-water-light focus-visible:outline focus-visible:outline-2
                           focus-visible:outline-offset-[3px] focus-visible:outline-water-cyan sm:w-auto">
                        {{ __('Register') }}
                    </button>

                    <p class="text-center text-sm text-water-light sm:text-left">
                        {{ __('Already registered?') }}
                        <a href="{{ route('login') }}"
                           class="font-semibold text-water-cyan underline underline-offset-4 hover:text-white
                               focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            {{ __('Log in') }}
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </main>

</x-main-layout>
