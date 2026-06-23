<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Agency;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->with(['role', 'agency'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($request->filled('role_id'), fn ($query) => $query->where('role_id', $request->integer('role_id')))
            ->when($request->filled('agency_id'), fn ($query) => $query->where('agency_id', $request->integer('agency_id')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'roles' => Role::query()->orderBy('name')->get(),
            'agencies' => Agency::query()->orderBy('code')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('users.create', $this->formOptions($request->integer('agency_id') ?: null));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::query()->create($request->validated());

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user): View
    {
        $user->load(['role', 'agency']);

        $activityCounts = [
            'budget_items' => $user->createdBudgetItems()->count(),
            'approvals' => $user->budgetApprovals()->count(),
            'fund_releases' => $user->fundReleases()->count(),
            'obligations' => $user->obligations()->count(),
            'expenditures' => $user->expenditures()->count(),
        ];

        return view('users.show', compact('user', 'activityCounts'));
    }

    public function edit(User $user): View
    {
        return view('users.edit', array_merge(
            ['user' => $user],
            $this->formOptions($user->agency_id)
        ));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        if ($this->hasRelatedRecords($user)) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Cannot delete a user with existing budget or transaction records.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    private function formOptions(?int $selectedAgencyId = null): array
    {
        return [
            'roles' => Role::query()->orderBy('name')->get(),
            'agencies' => Agency::query()->orderBy('code')->get(),
            'selectedAgencyId' => $selectedAgencyId,
        ];
    }

    private function hasRelatedRecords(User $user): bool
    {
        return $user->createdBudgetItems()->exists()
            || $user->approvedBudgetItems()->exists()
            || $user->budgetApprovals()->exists()
            || $user->fundReleases()->exists()
            || $user->obligations()->exists()
            || $user->expenditures()->exists()
            || $user->attachments()->exists();
    }
}
