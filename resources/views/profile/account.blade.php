<x-main-layout title="Account">

    <main class="min-h-screen bg-[#D4E1FF] px-4 pb-16 pt-8 text-primary sm:px-6 sm:pt-10 lg:px-8">
        <h1 class="text-center text-3xl font-bold leading-tight sm:text-4xl">Account</h1>

        <section class="mx-auto mt-8 w-full max-w-6xl sm:mt-10"
                 aria-labelledby="donations-title">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 id="donations-title" class="text-xl font-semibold leading-snug sm:text-2xl">
                    Donations
                </h2>
                <a href="{{ route('profile.receipts') }}"
                   class="inline-flex min-h-12 shrink-0 items-center justify-center rounded-lg border border-water-ink
                           px-5 py-2 text-center text-base font-semibold leading-tight
                           hover:bg-[#d3def3] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                    View receipts
                </a>
            </div>

            <div class="rounded-xl bg-water-navy p-5 text-white sm:p-8">
                <h3 class="text-xl font-semibold leading-tight sm:text-3xl">Support a project</h3>
                <p class="mt-3 text-base leading-relaxed sm:text-lg">Choose a one-time or monthly donation. Complete your receipt details in Profile settings to access your receipts.</p>
                <button type="button" data-donate
                        class="mt-5 inline-flex min-h-12 items-center justify-center rounded-lg bg-water-cyan
                           cursor-pointer px-5 py-2 text-base font-semibold leading-tight text-water-ink
                           hover:bg-water-light focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                    Donate Now
                </button>
            </div>
        </section>

        @php($accountUser = auth()->user())

        <section class="mx-auto mt-8 w-full max-w-6xl sm:mt-10"
                 aria-labelledby="profile-title">
            <h2 id="profile-title" class="mb-4 text-xl font-semibold leading-snug sm:text-2xl">
                Profile
            </h2>

            <div class="rounded-xl bg-water-navy p-5 text-white sm:p-8">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-[minmax(0,1fr)_minmax(0,1.75fr)_auto]">
                    <div class="min-w-0">
                        <dt class="text-sm font-semibold text-water-cyan sm:text-base">Name</dt>
                        <dd class="break-words text-base leading-relaxed sm:text-lg">{{ $accountUser->name }}</dd>
                    </div>

                    <div class="min-w-0">
                        <dt class="text-sm font-semibold text-water-cyan sm:text-base">Email</dt>
                        <dd class="break-words text-base leading-relaxed sm:text-lg">{{ $accountUser->email }}</dd>
                    </div>

                    @if ($accountUser->created_at)
                        <div class="min-w-0">
                            <dt class="text-sm font-semibold text-water-cyan sm:text-base">Member since</dt>
                            <dd class="text-base leading-relaxed sm:text-lg">
                                <time datetime="{{ $accountUser->created_at->toDateString() }}">
                                    {{ $accountUser->created_at->format('j M Y') }}
                                </time>
                            </dd>
                        </div>
                    @endif
                </dl>

                <div
                    class="mt-5 flex flex-col items-start gap-4 border-t border-water-divider pt-4 sm:flex-row sm:justify-between">
                    <div>
                        <a href="{{ route('profile.settings') }}"
                           class="inline-flex min-h-11 items-center text-base font-semibold text-water-light sm:text-lg
                                  underline underline-offset-[.25em] hover:text-water-cyan
                                  focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            Profile settings
                        </a>
                        <p class="text-base leading-relaxed text-water-light sm:text-lg">
                            Update your name, email, and receipt details, or change your password.
                        </p>

                        @can('access-customer-support')
                            <a href="{{ route('customer-support.index') }}"
                               class="mt-2 inline-flex min-h-11 items-center text-base font-semibold text-water-light sm:text-lg
                                      underline underline-offset-[.25em] hover:text-water-cyan
                                      focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                                Customer support
                            </a>
                        @elsecan('access-admin')
                            <a href="{{ route('admin.index') }}"
                               class="mt-2 inline-flex min-h-11 items-center text-base font-semibold text-water-light sm:text-lg
                                      underline underline-offset-[.25em] hover:text-water-cyan
                                      focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                                Admin Dashboard
                            </a>
                        @endcan
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit"
                                class="inline-flex min-h-12 items-center justify-center rounded-lg border-2 border-black
                                       bg-red-600 px-5 py-2 text-base font-semibold text-black
                                       focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px]">
                            Log out
                        </button>
                    </form>
                </div>

                @if (session('status') === 'profile-updated')
                    <p class="mt-4 text-base" role="status">Profile saved.</p>
                @elseif (session('status') === 'receipt-details-updated')
                    <p class="mt-4 text-base" role="status">Receipt details saved.</p>
                @endif
            </div>
        </section>
    </main>

</x-main-layout>
