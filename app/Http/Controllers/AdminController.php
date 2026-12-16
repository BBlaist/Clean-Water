<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    private const ROLES = [
        'donor' => 'Donor',
        'support' => 'Support',
        'admin' => 'Admin',
    ];

    public function index(Request $request): View|RedirectResponse
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $users = User::query()
            ->select(['id', 'name', 'email', 'role'])
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%")->orWhereLike('email', "%{$search}%");
            }))
            ->orderBy('name')->orderBy('id')
            ->paginate(10)->appends(['q' => $search])->fragment('users');

        if ($users->currentPage() > $users->lastPage()) {
            return redirect()->to($users->url($users->lastPage()))->with('admin_status', session('admin_status'));
        }

        $paid = fn ($query) => $query->whereNotNull('paid_at');
        $projects = Project::query()
            ->select(['id', 'name', 'image_path'])
            ->withSum(['donation as total_cents' => $paid], 'amount_cents')
            ->withCount(['donation as paid_count' => $paid])
            ->orderByDesc('total_cents')->orderBy('name')->get();

        return view('admin', [
            'users' => $users,
            'search' => $search,
            'roles' => self::ROLES,
            'projects' => $projects,
            'totalCents' => $projects->sum('total_cents'),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 403);
        $data = $request->validate(['role' => ['required', 'string', Rule::in(array_keys(self::ROLES))]]);

        DB::transaction(function () use ($request, $user, $data) {
            $target = $this->lockTarget($request->user(), $user);
            $target->role = $data['role'];
            $target->save();
        });

        return back()->with('admin_status', $user->name.' now has the '.self::ROLES[$data['role']].' role.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 403);
        $request->validate(['confirm_delete' => ['accepted']]);

        DB::transaction(function () use ($request, $user) {
            $this->lockTarget($request->user(), $user)->deleteAccount();
        });

        return back()->with('admin_status', 'Account deleted for '.$user->name.'.');
    }

    private function lockTarget(User $actor, User $target): User
    {
        // Recheck the actor under lock in case two admins try to remove each other.
        $users = User::query()->whereKey([$actor->id, $target->id])
            ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

        abort_unless($users->get($actor->id)?->can('access-admin'), 403);

        return $users->get($target->id) ?? abort(404);
    }
}
