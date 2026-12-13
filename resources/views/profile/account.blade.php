<x-main-layout title="Account">

    <main class="bg-white-blue min-h-screen px-4 pb-16 pt-10 text-primary">
        <h1 class="text-center text-[1.5em] font-bold leading-[1.5]">Account</h1>

        <section class="mx-auto mt-[1.625em] w-full max-w-[50em]"
                 aria-labelledby="subscriptions-title">
            <div class="mb-[.625em] flex min-h-[1.875em] items-center justify-between gap-4">
                <h2 id="subscriptions-title" class="text-[1.125em] font-semibold leading-[1.4]">
                    Subscription donations
                </h2>
                <a href="{{ route('profile.receipts') }}"
                   class="inline-flex min-h-[2.65em] min-w-[9.6em] shrink-0 items-center justify-center rounded-[.85em]
                           border border-water-ink px-[1.25em] py-[.3em] text-center text-[.6875em] font-semibold leading-tight
                           hover:bg-[#d3def3] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                    View receipts
                </a>
            </div>

            <div class="min-h-[9.875em] rounded-[.625em] bg-water-navy px-[1.5em] pt-[1.625em] pb-[1.375em] text-white">
                <h3 class="text-[1.3125em] font-semibold leading-[1.467]">No active subscription donations</h3>
                <p class="mt-[.65em] text-[.8125em] leading-[1.5]">Start a monthly donation to see it here.</p>
                <button type="button" disabled
                        class="mt-[1.7em] inline-flex min-h-[2.82em] items-center justify-center rounded-[.85em]
                           border border-transparent bg-water-cyan px-[1.125em] py-[.3em] text-[.6875em] font-semibold leading-tight text-water-ink">
                    View donation plans
                </button>
            </div>
        </section>

        @php($accountUser = auth()->user())

        <section class="mx-auto mt-[1.625em] w-full max-w-[50em]"
                 aria-labelledby="profile-title">
            <h2 id="profile-title" class="mb-[.625em] text-[1.125em] font-semibold leading-[1.4]">
                Profile
            </h2>

            <div class="rounded-[.625em] bg-water-navy px-[1.5em] py-[1.25em] text-white">
                <dl class="grid gap-4 sm:grid-cols-[1fr_1.75fr_auto]">
                    <div class="min-w-0">
                        <dt class="text-[.6875em] font-medium text-water-cyan">Name</dt>
                        <dd class="break-words text-[.875em]">{{ $accountUser->name }}</dd>
                    </div>

                    <div class="min-w-0">
                        <dt class="text-[.6875em] font-medium text-water-cyan">Email</dt>
                        <dd class="break-words text-[.875em]">{{ $accountUser->email }}</dd>
                    </div>

                    @if ($accountUser->created_at)
                        <div class="min-w-0">
                            <dt class="text-[.6875em] font-medium text-water-cyan">Member since</dt>
                            <dd class="text-[.875em]">
                                <time datetime="{{ $accountUser->created_at->toDateString() }}">
                                    {{ $accountUser->created_at->format('j M Y') }}
                                </time>
                            </dd>
                        </div>
                    @endif
                </dl>

                <div
                    class="mt-[.75em] flex flex-col items-start gap-3 border-t border-water-divider pt-[.5em] sm:flex-row sm:justify-between">
                    <div>
                        <a href="{{ route('profile.settings') }}"
                           class="inline-flex min-h-9 items-center text-[.75em] font-semibold text-water-light
                                  underline underline-offset-[.25em] hover:text-water-cyan
                                  focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            Profile settings
                        </a>
                        <p class="text-[.75em] leading-[1.5] text-water-light text-opacity-70">
                            Update your name, email, and receipt details, or change your password.
                        </p>

                        @can('access-customer-support')
                            <a href="{{ route('customer-support.index') }}"
                               class="mt-2 inline-flex min-h-9 items-center text-[.75em] font-semibold text-water-light
                                      underline underline-offset-[.25em] hover:text-water-cyan
                                      focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                                Customer support
                            </a>
                        @elsecan('access-admin')
                            <a href="{{ route('admin.index') }}"
                               class="mt-2 inline-flex min-h-9 items-center text-[.75em] font-semibold text-water-light
                                      underline underline-offset-[.25em] hover:text-water-cyan
                                      focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                                Admin
                            </a>
                        @endcan
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit"
                                class="inline-flex min-h-11 items-center justify-center rounded-[.85em]
                                       bg-red-600 border-black border-2 border-solid px-[1.25em] py-[.3em] text-[.75em] font-semibold
                                       hover:bg-red-700 hover:text-gray-900 text-gray-800
                                       focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            Log out
                        </button>
                    </form>
                </div>

                @if (session('status') === 'profile-updated')
                    <p class="mt-[.75em] text-[.8125em]" role="status">Profile saved.</p>
                @elseif (session('status') === 'receipt-details-updated')
                    <p class="mt-[.75em] text-[.8125em]" role="status">Receipt details saved.</p>
                @endif
            </div>
        </section>
    </main>

</x-main-layout>
