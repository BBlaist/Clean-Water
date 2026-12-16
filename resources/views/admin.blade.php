<x-main-layout title="Admin dashboard">
    <main class="min-h-screen bg-[#D4E1FF] px-4 pb-16 pt-8 text-water-ink sm:px-6 sm:pt-10 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-3xl font-bold leading-tight sm:text-4xl">Admin dashboard</h1>
                @include('profile.partials.back-to-account')
            </header>

            @if (session('admin_status'))
                <p role="status" class="mb-5 rounded-xl border-l-4 border-water-cyan bg-white px-5 py-4 font-semibold">
                    {{ session('admin_status') }}
                </p>
            @endif
            @if ($errors->hasAny(['role', 'confirm_delete']))
                <p role="alert" class="mb-5 rounded-xl bg-red-50 px-5 py-4 text-red-800">{{ $errors->first() }}</p>
            @endif

            <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.65fr)_minmax(21rem,1fr)]">
                <section id="users" aria-labelledby="users-title" class="min-w-0 overflow-hidden rounded-2xl bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-4 p-5 sm:p-6">
                        <h2 id="users-title" class="flex items-center gap-3 text-2xl font-bold">
                            Users
                            <span class="rounded-full bg-water-light px-3 py-1 text-base tabular-nums">{{ $users->total() }}</span>
                        </h2>
                        <form method="GET" action="{{ route('admin.index') }}" role="search"
                              class="flex w-full min-w-0 items-center gap-2 sm:w-auto">
                            <label for="user-search" class="sr-only">Search users by name or email</label>
                            <div class="flex min-w-0 flex-1 items-center rounded-xl border border-slate-300 focus-within:ring-2 focus-within:ring-water-ink">
                                <input id="user-search" name="q" value="{{ $search }}" type="search" maxlength="255"
                                       placeholder="Search name or email"
                                       class="min-h-11 w-full min-w-0 rounded-l-xl border-0 px-3 text-base placeholder:text-slate-500 focus:ring-0 sm:w-56">
                                <button type="submit" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl hover:bg-water-light" aria-label="Search users">
                                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                        <circle cx="10.5" cy="10.5" r="7"/><path d="m16 16 5 5"/>
                                    </svg>
                                </button>
                            </div>
                            @if ($search !== '')
                                <a class="p-2 font-semibold underline underline-offset-4" href="{{ route('admin.index') }}">Clear</a>
                            @endif
                        </form>
                    </div>

                    <div aria-hidden="true" class="hidden grid-cols-[minmax(0,1fr)_8.5rem_4rem] items-center gap-4 bg-[#f0f5ff] px-6 py-3 text-sm font-bold text-[#416171] sm:grid">
                        <span>Name and email</span><span>Role</span><span class="text-center">Delete</span>
                    </div>
                    <ul class="divide-y divide-slate-200">
                        @forelse ($users as $member)
                            @php
                                $isSelf = $member->is(auth()->user());
                                $roleLabel = $roles[$member->role] ?? ucfirst($member->role);
                                $roleColor = match ($member->role) {
                                    'admin' => 'bg-[#eae5ff] text-[#483887]',
                                    'support' => 'bg-[#d5f5f4] text-[#005d63]',
                                    default => 'bg-water-light text-water-ink',
                                };
                            @endphp
                            <li x-data="{}" class="grid min-w-0 grid-cols-[1fr_auto] items-center gap-x-4 gap-y-3 px-5 py-4 sm:grid-cols-[minmax(0,1fr)_8.5rem_4rem] sm:px-6">
                                <div class="col-span-2 flex min-w-0 items-center gap-3 sm:col-span-1">
                                    <span aria-hidden="true" class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-[#e6f6fa] font-bold text-[#075776]">
                                        {{ Str::upper(Str::substr($member->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0 [overflow-wrap:anywhere]">
                                        <h3 class="text-lg font-bold leading-snug">{{ $member->name }}
                                            @if ($isSelf)
                                                <span class="ml-1 text-sm font-medium text-[#526c80]">(you)</span>
                                            @endif
                                        </h3>
                                        <p class="text-base text-[#526c80]">{{ $member->email }}</p>
                                    </div>
                                </div>
                                @if ($isSelf)
                                    <span class="{{ $roleColor }} inline-flex min-h-11 items-center gap-2 justify-self-start rounded-xl px-4 font-semibold">
                                        {{ $roleLabel }}
                                    </span>
                                    <span class="hidden text-center text-slate-500 sm:block" aria-hidden="true">—</span>
                                @else
                                    <button type="button" aria-haspopup="dialog" aria-label="Change role for {{ $member->name }}, currently {{ $roleLabel }}"
                                            x-on:click="$refs.role.showModal()"
                                            class="{{ $roleColor }} inline-flex min-h-11 w-[8.5rem] items-center justify-between gap-2 rounded-xl px-4 font-semibold hover:ring-2 hover:ring-water-ink">
                                        {{ $roleLabel }}
                                        <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 8 5 5 5-5"/></svg>
                                    </button>
                                    <button type="button" aria-haspopup="dialog" aria-label="Delete account for {{ $member->name }}"
                                            x-on:click="$refs.remove.showModal()"
                                            class="inline-flex min-h-11 min-w-11 items-center justify-center gap-2 justify-self-center rounded-lg px-2 font-semibold text-red-700 hover:bg-red-50">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 6h18M9 6V3h6v3m-10 0 1 14a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1l1-14M10 10v7m4-7v7"/>
                                        </svg>
                                        <span class="sm:sr-only">Delete</span>
                                    </button>

                                    <dialog x-ref="role" aria-labelledby="role-title-{{ $member->id }}" x-on:close="$refs.role.querySelector('form').reset()"
                                            class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl p-6 text-water-ink shadow-xl backdrop:bg-water-navy/70">
                                        <h3 id="role-title-{{ $member->id }}" class="text-2xl font-bold">Change role</h3>
                                        <p class="mt-2 [overflow-wrap:anywhere]">{{ $member->name }} · {{ $member->email }}</p>
                                        <form method="POST" action="{{ route('admin.users.update', $member) }}" class="mt-5">
                                            @csrf
                                            @method('PATCH')
                                            <label class="block font-semibold" for="role-{{ $member->id }}">Account role</label>
                                            <select id="role-{{ $member->id }}" name="role" required class="mt-2 min-h-12 w-full rounded-lg border-slate-400">
                                                @foreach ($roles as $value => $label)
                                                    <option value="{{ $value }}" @selected($member->role === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <div class="mt-6 flex flex-wrap justify-end gap-3">
                                                <button type="button" x-on:click="$refs.role.close()" class="min-h-11 rounded-lg border border-slate-300 px-4 font-semibold hover:bg-water-light">Cancel</button>
                                                <button class="min-h-11 rounded-lg bg-water-cyan px-5 font-bold hover:bg-[#50d3e6]" type="submit">Save role</button>
                                            </div>
                                        </form>
                                    </dialog>

                                    <dialog x-ref="remove" aria-labelledby="delete-title-{{ $member->id }}"
                                            class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl p-6 text-water-ink shadow-xl backdrop:bg-water-navy/70">
                                        <h3 id="delete-title-{{ $member->id }}" class="text-2xl font-bold">Delete account?</h3>
                                        <p class="mt-3 font-semibold [overflow-wrap:anywhere]">{{ $member->name }} · {{ $member->email }}</p>
                                        <p class="mt-3 leading-relaxed">This permanently deletes the account, profile and receipts. Paid donations still count toward project totals without the donor’s name or email.</p>
                                        <form method="POST" action="{{ route('admin.users.destroy', $member) }}" class="mt-6 flex flex-wrap justify-end gap-3">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" autofocus x-on:click="$refs.remove.close()" class="min-h-11 rounded-lg border border-slate-300 px-4 font-semibold hover:bg-water-light">Cancel</button>
                                            <button type="submit" name="confirm_delete" value="1" class="min-h-11 rounded-lg bg-red-700 px-5 font-bold text-white hover:bg-red-800">Delete account</button>
                                        </form>
                                    </dialog>
                                @endif
                            </li>
                        @empty
                            <li class="p-6 text-center">No users found. <a href="{{ route('admin.index') }}" class="font-semibold underline">Show all users</a></li>
                        @endforelse
                    </ul>
                    @if ($users->hasPages() || $users->currentPage() > 1)
                        <nav aria-label="User pages" class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-4">
                            @if ($users->previousPageUrl())
                                <a class="rounded-lg border border-slate-300 p-3 font-semibold hover:bg-water-light" href="{{ $users->previousPageUrl() }}">Previous</a>
                            @endif
                            <span>Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</span>
                            @if ($users->nextPageUrl())
                                <a class="rounded-lg border border-slate-300 p-3 font-semibold hover:bg-water-light" href="{{ $users->nextPageUrl() }}">Next</a>
                            @endif
                        </nav>
                    @endif
                </section>

                <section aria-labelledby="projects-title" class="min-w-0 overflow-hidden rounded-2xl bg-water-navy text-white shadow-sm">
                    <div class="relative isolate overflow-hidden border-b border-water-divider p-6 sm:p-7">
                        <svg aria-hidden="true" class="pointer-events-none absolute bottom-0 right-0 -z-10 w-3/5 text-water-cyan" viewBox="0 0 300 145" fill="none" stroke="currentColor" stroke-width="2">
                            @for ($i = 0; $i < 9; $i++)
                                <path opacity="{{ 0.1 + $i * 0.04 }}" transform="translate(0 {{ $i * 10 }})" d="M0 148C83 147 97 23 190 44S262 7 315 0"/>
                            @endfor
                        </svg>
                        <h2 id="projects-title" class="text-2xl font-bold">Project donations</h2>
                        <p class="mt-5 text-base font-semibold text-water-cyan">Total donated</p>
                        <p class="mt-1 break-words text-4xl font-bold tabular-nums">€{{ number_format($totalCents / 100, 2, ',', '.') }}</p>
                    </div>
                    <ul class="divide-y divide-white/15 px-6 sm:px-7">
                        @forelse ($projects as $project)
                            <li class="flex items-center gap-4 py-5">
                                <img src="{{ asset($project->image_path ?: 'images/projects-banner.webp') }}" alt="" loading="lazy"
                                     class="h-14 w-14 shrink-0 rounded-xl object-cover">
                                <div class="min-w-0 flex-1">
                                    <h3 class="break-words text-lg font-bold leading-tight">{{ $project->name }}</h3>
                                    <div class="mt-1 flex flex-wrap items-baseline justify-between gap-x-2">
                                        <span class="text-sm text-water-light">{{ $project->paid_count }} {{ Str::plural('donation', $project->paid_count) }}</span>
                                        <span class="font-bold tabular-nums text-water-cyan">€{{ number_format(($project->total_cents ?? 0) / 100, 2, ',', '.') }}</span>
                                    </div>
                                    <div aria-hidden="true" class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/15">
                                        <div class="h-full rounded-full bg-water-cyan" style="width: {{ $totalCents > 0 ? round($project->total_cents * 100 / $totalCents, 2) : 0 }}%"></div>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="py-6 text-water-light">No projects have been added yet.</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        </div>
    </main>
</x-main-layout>
