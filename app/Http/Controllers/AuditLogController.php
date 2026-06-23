<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $auditLogs = AuditLog::query()
            ->with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($builder) use ($search) {
                    $builder->where('action', 'like', '%'.$search.'%')
                        ->orWhere('table_name', 'like', '%'.$search.'%')
                        ->orWhere('record_id', 'like', '%'.$search.'%')
                        ->orWhereHas('user', fn ($q) => $q->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when($request->filled('action'), fn ($query) => $query->where('action', $request->string('action')))
            ->when($request->filled('table_name'), fn ($query) => $query->where('table_name', $request->string('table_name')))
            ->when($request->filled('user_id'), fn ($query) => $query->where('user_id', $request->integer('user_id')))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->string('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->string('date_to')))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('audit-logs.index', [
            'auditLogs' => $auditLogs,
            'users' => User::query()->orderBy('name')->get(),
            'actions' => ['created', 'updated', 'deleted', 'login', 'logout'],
            'tables' => collect([
                'agencies',
                'users',
                'budget_items',
                'budget_approvals',
                'fund_releases',
                'obligations',
                'expenditures',
            ])->merge(
                AuditLog::query()->distinct()->orderBy('table_name')->pluck('table_name')
            )->unique()->sort()->values(),
        ]);
    }

    public function show(AuditLog $auditLog): View
    {
        $auditLog->load('user');

        return view('audit-logs.show', compact('auditLog'));
    }
}
