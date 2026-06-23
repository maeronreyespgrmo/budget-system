<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAgencyRequest;
use App\Http\Requests\UpdateAgencyRequest;
use App\Models\Agency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AgencyController extends Controller
{
    public function index(Request $request): View
    {
        $agencies = Agency::query()
            ->with(['parent'])
            ->withCount(['users', 'budgetItems', 'children'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($builder) use ($search) {
                    $builder->where('code', 'like', '%'.$search.'%')
                        ->orWhere('name', 'like', '%'.$search.'%');
                });
            })
            ->when($request->filled('parent_id'), function ($query) use ($request) {
                if ($request->string('parent_id') === 'none') {
                    $query->whereNull('parent_id');
                } else {
                    $query->where('parent_id', $request->integer('parent_id'));
                }
            })
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('agencies.index', [
            'agencies' => $agencies,
            'parentAgencies' => Agency::query()->orderBy('code')->get(),
        ]);
    }

    public function create(): View
    {
        return view('agencies.create', $this->formOptions());
    }

    public function store(StoreAgencyRequest $request): RedirectResponse
    {
        Agency::query()->create($request->validated());

        return redirect()
            ->route('agencies.index')
            ->with('success', 'Agency created successfully.');
    }

    public function show(Agency $agency): View
    {
        $agency->load([
            'parent',
            'children' => fn ($query) => $query->orderBy('code'),
            'users.role',
        ]);
        $agency->loadCount(['users', 'budgetItems', 'children']);

        $recentBudgetItems = $agency->budgetItems()
            ->with(['fiscalYear', 'category'])
            ->latest()
            ->limit(8)
            ->get();

        return view('agencies.show', compact('agency', 'recentBudgetItems'));
    }

    public function edit(Agency $agency): View
    {
        return view('agencies.edit', array_merge(
            ['agency' => $agency],
            $this->formOptions($agency)
        ));
    }

    public function update(UpdateAgencyRequest $request, Agency $agency): RedirectResponse
    {
        $data = $request->validated();

        if (! empty($data['parent_id'])) {
            $this->ensureValidParent($agency, (int) $data['parent_id']);
        }

        $agency->update($data);

        return redirect()
            ->route('agencies.index')
            ->with('success', 'Agency updated successfully.');
    }

    public function destroy(Agency $agency): RedirectResponse
    {
        if ($agency->children()->exists()) {
            return redirect()
                ->route('agencies.index')
                ->with('error', 'Cannot delete an agency that has child offices.');
        }

        if ($agency->users()->exists()) {
            return redirect()
                ->route('agencies.index')
                ->with('error', 'Cannot delete an agency with assigned users.');
        }

        if ($agency->budgetItems()->exists()) {
            return redirect()
                ->route('agencies.index')
                ->with('error', 'Cannot delete an agency with budget items.');
        }

        $agency->delete();

        return redirect()
            ->route('agencies.index')
            ->with('success', 'Agency deleted successfully.');
    }

    private function formOptions(?Agency $exclude = null): array
    {
        $query = Agency::query()->orderBy('code');

        if ($exclude) {
            $invalidParentIds = $this->descendantIds($exclude);
            $invalidParentIds[] = $exclude->id;
            $query->whereNotIn('id', $invalidParentIds);
        }

        return [
            'parentAgencies' => $query->get(),
        ];
    }

    private function ensureValidParent(Agency $agency, int $parentId): void
    {
        if (in_array($parentId, $this->descendantIds($agency), true)) {
            throw ValidationException::withMessages([
                'parent_id' => 'An agency cannot be placed under one of its own sub-agencies.',
            ]);
        }
    }

    private function descendantIds(Agency $agency): array
    {
        $ids = [];
        $children = $agency->children()->get();

        foreach ($children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $this->descendantIds($child));
        }

        return $ids;
    }
}
