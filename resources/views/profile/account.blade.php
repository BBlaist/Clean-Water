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

            @if (session('status') === 'subscription-cancelled')
                <p role="status" class="mb-4 rounded-lg border-l-4 border-water-cyan bg-white p-4 font-semibold">
                    Monthly donation cancelled. Your past donations and receipts are unchanged.
                </p>
            @endif
            @error('confirm_cancel')
                <p role="alert" class="mb-4 rounded-lg bg-white p-4 text-red-800">Please confirm the cancellation.</p>
            @enderror

            <div class="rounded-xl bg-water-navy p-5 text-white sm:p-8">
                @if ($subscriptions->isEmpty())
                    <h3 class="text-xl font-semibold leading-tight sm:text-3xl">Support a project</h3>
                    <p class="mt-3 text-base leading-relaxed sm:text-lg">You have no active monthly donations. Choose a one-time or monthly donation.</p>
                @else
                    <h3 class="text-xl font-semibold leading-tight sm:text-3xl">
                        {{ $subscriptions->count() === 1 ? 'Monthly donation' : 'Monthly donations' }}
                    </h3>
                    <ul class="mt-4 divide-y divide-water-divider border-y border-water-divider">
                        @foreach ($subscriptions as $subscription)
                            @php
                                $payment = $subscription->donation->first();
                                $projectName = $payment->project?->name ?? 'Former project';
                                $amount = '€'.number_format($payment->amount_cents / 100, 2, ',', '.');
                            @endphp
                            <li x-data="{}" class="flex flex-col items-start gap-4 py-5 md:flex-row md:items-center md:justify-between">
                                <div class="flex min-w-0 items-center gap-4">
                                    <img src="{{ asset($payment->project?->image_path ?: 'images/projects-banner.webp') }}"
                                         class="h-16 w-16 shrink-0 rounded-xl object-cover sm:h-20 sm:w-20" alt="">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                                            <h4 class="text-lg font-semibold [overflow-wrap:anywhere] sm:text-xl">{{ $projectName }}</h4>
                                            <span class="inline-flex items-center gap-2 rounded-full bg-[#d2f7ec] px-3 py-1 text-sm font-bold text-[#075545]">
                                                <span aria-hidden="true" class="h-2 w-2 rounded-full bg-[#08765d]"></span>Active
                                            </span>
                                        </div>
                                        <p class="mt-1 text-base sm:text-lg"><strong class="text-water-cyan">{{ $amount }}</strong> per month</p>
                                    </div>
                                </div>

                                <button type="button" aria-haspopup="dialog" x-on:click="$refs.cancel.showModal()"
                                        aria-label="Cancel monthly donation of {{ $amount }} to {{ $projectName }}"
                                        class="min-h-12 shrink-0 cursor-pointer rounded-lg border border-white px-5 py-2 font-semibold hover:bg-white hover:text-water-ink focus-visible:outline focus-visible:outline-offset-4">
                                    Cancel monthly donation
                                </button>
                                <dialog x-ref="cancel" aria-labelledby="cancel-title-{{ $subscription->id }}"
                                        class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl bg-white p-6 text-water-ink shadow-xl backdrop:bg-water-navy/70">
                                    <h3 id="cancel-title-{{ $subscription->id }}" class="text-2xl font-bold">Cancel monthly donation?</h3>
                                    <p class="mt-3 leading-relaxed [overflow-wrap:anywhere]">
                                        This will stop your monthly donation of <strong>{{ $amount }}</strong> to <strong>{{ $projectName }}</strong>.
                                        Your past donations and receipts will stay in your account.
                                    </p>
                                    <form method="POST" action="{{ route('profile.subscriptions.cancel', $subscription) }}"
                                          class="mt-6 flex flex-wrap justify-end gap-3">
                                        @csrf
                                        @method('PATCH')
                                        <button type="button" autofocus x-on:click="$refs.cancel.close()"
                                                class="min-h-12 rounded-lg border border-water-ink px-4 font-semibold hover:bg-water-light">
                                            Keep donating
                                        </button>
                                        <button type="submit" name="confirm_cancel" value="1"
                                                class="min-h-12 rounded-lg bg-red-700 px-4 font-semibold text-white hover:bg-red-800">
                                            Confirm cancellation
                                        </button>
                                    </form>
                                </dialog>
                            </li>
                        @endforeach
                    </ul>
                @endif
                @unless ($hasReceiptDetails)
                    <p class="mt-3 text-base leading-relaxed sm:text-lg">
                        Complete your <a href="{{ route('profile.settings') }}#receipt-details" class="font-semibold underline underline-offset-4 hover:text-water-cyan">receipt details</a> in Profile settings to access your receipts.
                    </p>
                @endunless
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
