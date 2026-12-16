<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Models\UserReceiptDetail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function account(Request $request): View
    {
        $user = $request->user();
        $subscriptions = $user->activeMonthlySubscriptions()
            ->with(['donation' => fn (HasMany $payments) => $payments
                ->whereBelongsTo($user)->whereNotNull('paid_at')
                ->with('project:id,name,image_path')->latest('paid_at')->latest('id')->limit(1)])
            ->latest('id')->get();

        return view('profile.account', [
            'subscriptions' => $subscriptions,
            'hasReceiptDetails' => $user->receiptDetails?->isComplete() ?? false,
        ]);
    }

    public function cancelSubscription(Request $request, int $subscription): RedirectResponse
    {
        $request->validate(['confirm_cancel' => ['accepted']]);

        $cancelled = $request->user()->activeMonthlySubscriptions()
            ->whereKey($subscription)->update(['cancelled_at' => now()]);

        abort_unless($cancelled, 404);

        return redirect()->route('profile.edit')->with('status', 'subscription-cancelled');
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user()->load('receiptDetails'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        DB::transaction(function () use ($request) {
            $id = $request->user()->id;
            $users = User::query()->where('role', 'admin')->orWhere('id', $id)
                ->orderBy('id')->lockForUpdate()->get();
            $user = $users->findOrFail($id);

            if ($user->role === 'admin' && $users->count() === 1) {
                throw ValidationException::withMessages([
                    'password' => 'Assign another admin before deleting your account.',
                ])->errorBag('userDeletion');
            }

            $user->deleteAccount();
        });

        Auth::logoutCurrentDevice();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function updateReceiptDetails(Request $request): RedirectResponse
    {
        $details = $request->validateWithBag('receiptDetails', UserReceiptDetail::RULES);
        $details['country_code'] = strtoupper($details['country_code']);
        $user = $request->user();

        DB::transaction(function () use ($user, $details): void {
            $saved = $user->receiptDetails()->updateOrCreate([], $details);

            // A blank address marks a pending receipt. Keep completed receipts unchanged.
            DB::table('receipts')
                ->where('user_id', $user->id)
                ->where('donor_address', '')
                ->update($saved->donorSnapshot());
        });

        return redirect()->route($request->boolean('return_to_receipts') ? 'profile.receipts' : 'profile.edit')
            ->with('status', 'receipt-details-updated');
    }
}
