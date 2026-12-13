<x-main-layout title="Log in">

    <main class="bg-white-blue min-h-screen px-4 pb-16 pt-10 text-primary">
        <div class="mx-auto w-full max-w-lg">
            <h1 id="login-title" class="text-center text-[1.5em] font-bold leading-[1.5]">
                {{ __('Log in') }}
            </h1>

            <form method="POST" action="{{ route('login') }}" aria-labelledby="login-title"
                  class="mt-5 grid gap-4 rounded-[.625em] bg-water-navy p-5 text-white sm:mt-6 sm:p-7">
                @csrf

                <x-auth-session-status :status="session('status')" class="!text-water-light" role="status"/>

                @foreach ([
                    'email' => ['Email', 'email', 'username'],
                    'password' => ['Password', 'password', 'current-password'],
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
                            @if ($field === 'email') value="{{ old('email') }}" autofocus @endif
                            @error($field) aria-invalid="true" aria-describedby="{{ $field }}-errors" @enderror
                        >

                        <x-input-error :messages="$errors->get($field)" id="{{ $field }}-errors"
                                       class="mt-1.5 !text-red-200"/>
                    </div>
                @endforeach

                <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
                    <label for="remember_me"
                           class="inline-flex min-h-9 cursor-pointer items-center gap-2 text-sm text-water-light">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="h-4 w-4 rounded border-water-light text-water-cyan focus:ring-water-cyan
                                      focus:ring-offset-water-navy">
                        {{ __('Remember me') }}
                    </label>

                    @if (\Illuminate\Support\Facades\Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="inline-flex min-h-9 items-center text-sm font-semibold text-water-cyan underline underline-offset-4
                                  hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <div
                    class="mt-1 flex flex-col gap-3 border-t border-water-divider pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <button type="submit"
                            class="min-h-11 w-full rounded-lg bg-water-cyan px-6 py-2 text-sm font-semibold text-water-ink
                                   hover:bg-water-light focus-visible:outline focus-visible:outline-2
                                   focus-visible:outline-offset-[3px] focus-visible:outline-water-cyan sm:w-auto">
                        {{ __('Log in') }}
                    </button>

                    <p class="text-center text-sm text-water-light sm:text-left">
                        {{ __('Need an account?') }}
                        <a href="{{ route('register') }}"
                           class="font-semibold text-water-cyan underline underline-offset-4 hover:text-white
                                  focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            {{ __('Register') }}
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </main>

</x-main-layout>
