<section class="grid grid-cols-1 gap-4 p-4 pt-16 sm:gap-7 sm:p-8 sm:pt-16">
    <div id="donation-flow"
         class="flex w-full max-w-48 items-center justify-self-center gap-3 text-sm font-semibold sm:absolute sm:left-1/2 sm:top-6 sm:-translate-x-1/2">
        <h2 id="donation-flow-donate" class="active">1. Donate</h2>
        <span class="h-px flex-1 bg-water-light" aria-hidden="true"></span>
        <h2 id="donation-flow-payment">2. Payment</h2>
    </div>

    <header class="grid grid-cols-1 gap-2">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-water-cyan">Make a difference</p>
        <h1 id="donation-title" class="font-poppins text-2xl font-semibold leading-tight text-water-ink sm:text-3xl">
            Choose your donation
        </h1>
        <p class="text-sm leading-relaxed text-water-ink/70">
            Your support helps remove plastic and protect our oceans.
        </p>
    </header>

    @if ($errors->has('donation-*'))
        <div role="alert" class="rounded-xl bg-red-50 p-4 text-sm text-red-800">
            @foreach ($errors->get('donation-*') as $messages)
                <p>{{ $messages[0] }}</p>
            @endforeach
        </div>
    @endif

    <form class="grid grid-cols-1 gap-6">
        <input type="hidden" name="donation-name" id="donation-name">
        <input type="hidden" name="donation-email" id="donation-email">
        <input type="hidden" name="donation-method" id="donation-method">

        <fieldset class="grid grid-cols-1 gap-2">
            <legend class="text-sm font-semibold text-water-ink">How often would you like to give?</legend>
            <div id="donation-type" class="flex rounded-xl bg-water-light p-1">
                <button type="button" id="donation-type-once" class="donation-toggle active">One-time</button>
                @auth
                    <button type="button" id="donation-type-monthly" class="donation-toggle">Monthly</button>
                @else
                    <a href="{{ route('login') }}" class="donation-toggle text-center">Sign in for monthly</a>
                @endauth
            </div>
        </fieldset>

        <fieldset class="grid min-w-0 grid-cols-1 gap-3">
            <legend class="text-sm font-semibold text-water-ink">Choose an amount</legend>
            <div id="donation-amount-set" class="grid grid-cols-3 gap-2 sm:gap-3">
                <button type="button" id="donation-amount-set-button0" class="donation-choice">
                    <p class="text-xl font-bold">€5</p>
                    <p class="text-xs">Estimated {{ number_format(\App\Models\Donation::bottlesFor(500)) }} bottles</p>
                </button>
                <button type="button" id="donation-amount-set-button1" class="donation-choice">
                    <p class="text-xl font-bold">€10</p>
                    <p class="text-xs">Estimated {{ number_format(\App\Models\Donation::bottlesFor(1000)) }} bottles</p>
                </button>
                <button type="button" id="donation-amount-set-button2" class="donation-choice">
                    <p class="text-xl font-bold">€25</p>
                    <p class="text-xs">Estimated {{ number_format(\App\Models\Donation::bottlesFor(2500)) }} bottles</p>
                </button>
            </div>

            <label for="donation-amount-self" class="text-sm font-medium text-water-ink">Or enter another amount</label>
            <div class="relative">
                <span
                    class="pointer-events-none absolute inset-y-0 left-4 flex items-center font-semibold text-water-ink/60">€</span>
                <input type="number"
                       min="1"
                       max="{{ \App\Models\Donation::MAX_AMOUNT_EUROS }}"
                       step="0.01"
                       inputmode="decimal"
                       name="donation-amount"
                       id="donation-amount-self"
                       placeholder="Other amount"
                       aria-describedby="donation-amount-help"
                       data-bottles-per-euro="{{ \App\Models\Donation::BOTTLES_PER_EURO }}"
                       class="donation-input pl-9">
            </div>
            <p id="donation-amount-help" class="text-xs text-water-ink/60">
                Maximum donation: €{{ \App\Models\Donation::MAX_AMOUNT_EUROS }}.
            </p>
        </fieldset>

        <div class="grid grid-cols-1 gap-2">
            <label for="donation-project" class="text-sm font-semibold text-water-ink">Choose a project</label>
            <div id="donation-impact" class="grid grid-cols-1 gap-3 rounded-2xl border border-water-light bg-water-light/40 p-2 sm:p-4">
                <div>
                    <p class="font-semibold text-water-ink">Your donation creates real impact</p>
                    <p id="donation-impact-message"
                       class="mt-1 text-sm leading-relaxed text-water-ink/70"
                       aria-live="polite">
                        Select an amount to see its potential impact.
                    </p>
                </div>
                <select required name="donation-project" id="donation-project" class="donation-input">
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <button type="submit" id="donation-donate-button" class="donation-submit">
            Continue to payment
            <span aria-hidden="true">&rarr;</span>
        </button>
        <p class="-mt-4 text-center text-xs text-water-ink/60">Secure checkout · Every contribution matters</p>
    </form>
</section>
