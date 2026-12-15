{{--
/* ----------------------------------------------------------------------------
 * Clientverse - Self-Hosted CRM
 *
 * @package     Clientverse
 * @author      A.Tselegidis <alextselegidis@gmail.com>
 * @copyright   Copyright (c) Alex Tselegidis
 * @license     https://opensource.org/licenses/GPL-3.0 - GPLv3
 * @link        https://clientverse.org
 * ---------------------------------------------------------------------------- */
--}}
@extends('layouts.main-layout')

@section('pageTitle')
    {{ __('contracts') }}
@endsection

@section('breadcrumbs')
    @include('shared.breadcrumb', ['breadcrumbs' => [
        ['label' => __('contracts')]
    ]])
@endsection

@section('navActions')
    <a href="{{ route('contracts.create') }}" class="nav-link">
        <i class="bi bi-plus-square me-2"></i>
        {{ __('create') }}
    </a>
@endsection

@section('content')
    <div class="card card-table border-0 shadow-sm">
        <div class="card-body">
            <!-- Search and Filters -->
            <div class="table-filters">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <form action="{{ route('contracts') }}" method="GET" class="row g-3 flex-grow-1">
                        <div class="col-md-3">
                            <div class="input-group">
                                <span class="input-group-text border-end-0">
                                    <i class="bi bi-search text-muted"></i>
                                </span>
                                <input type="text" id="q" name="q" class="form-control border-start-0"
                                       value="{{ $q }}"
                                       placeholder="{{ __('search') }}...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <select name="type" class="form-select" onchange="this.form.submit()">
                                <option value="">{{ __('type') }}: {{ __('all') }}</option>
                                @foreach(\App\Models\Contract::types() as $key => $label)
                                    <option value="{{ $key }}" {{ $type == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="">{{ __('status') }}: {{ __('all') }}</option>
                                @foreach(\App\Models\Contract::statuses() as $key => $label)
                                    <option value="{{ $key }}" {{ $status == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="ends" class="form-select" onchange="this.form.submit()">
                                <option value="">{{ __('ends') }}: {{ __('all') }}</option>
                                <option value="soon" {{ $ends === 'soon' ? 'selected' : '' }}>{{ __('ends') }}: {{ __('ending_soon') }}</option>
                                <option value="ended" {{ $ends === 'ended' ? 'selected' : '' }}>{{ __('ended') }}</option>
                            </select>
                        </div>
                    </form>
                    @include('shared.bulk-actions', ['tableId' => 'contracts', 'route' => route('contracts.bulk-destroy')])
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover table-light-header align-middle mb-0" id="contracts-table">
                    <thead>
                    <tr>
                        <th class="ps-3" style="width: 40px;">
                            <input type="checkbox" class="form-check-input bulk-select-all" data-table="contracts">
                        </th>
                        <th class="w-100 w-md-auto">
                            <a href="{{ route('contracts', ['sort' => 'title', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc', 'q' => $q, 'type' => $type, 'status' => $status]) }}" class="text-decoration-none">
                                {{ __('title') }}
                                @if(request('sort') === 'title')
                                    <i class="bi bi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                @endif
                            </a>
                        </th>
                        <th class="d-none d-md-table-cell">
                            <a href="{{ route('contracts', ['sort' => 'customer', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc', 'q' => $q, 'type' => $type, 'status' => $status]) }}" class="text-decoration-none">
                                {{ __('customer') }}
                                @if(request('sort') === 'customer')
                                    <i class="bi bi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                @endif
                            </a>
                        </th>
                        <th class="d-none d-lg-table-cell">
                            <a href="{{ route('contracts', ['sort' => 'type', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc', 'q' => $q, 'type' => $type, 'status' => $status]) }}" class="text-decoration-none">
                                {{ __('type') }}
                                @if(request('sort') === 'type')
                                    <i class="bi bi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ route('contracts', ['sort' => 'status', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc', 'q' => $q, 'type' => $type, 'status' => $status]) }}" class="text-decoration-none">
                                {{ __('status') }}
                                @if(request('sort') === 'status')
                                    <i class="bi bi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                @endif
                            </a>
                        </th>
                        <th class="d-none d-lg-table-cell">
                            <a href="{{ route('contracts', ['sort' => 'value', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc', 'q' => $q, 'type' => $type, 'status' => $status]) }}" class="text-decoration-none">
                                {{ __('value') }}
                                @if(request('sort') === 'value')
                                    <i class="bi bi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                @endif
                            </a>
                        </th>
                        <th class="d-none d-xl-table-cell">
                            <a href="{{ route('contracts', ['sort' => 'start_date', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc', 'q' => $q, 'type' => $type, 'status' => $status]) }}" class="text-decoration-none">
                                {{ __('dates') }}
                                @if(request('sort') === 'start_date')
                                    <i class="bi bi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                @endif
                            </a>
                        </th>
                        @include('shared.timestamp-headers', ['tier' => 'xxl'])
                        <th class="pe-3 text-end" style="width: 100px;"></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($contracts as $contract)
                        <tr>
                            <td class="ps-3" onclick="event.stopPropagation();">
                                <input type="checkbox" class="form-check-input bulk-select-item" data-table="contracts" value="{{ $contract->id }}">
                            </td>
                            <td>
                                <a href="{{ route('contracts.show', $contract->id) }}" class="fw-medium text-body text-decoration-none">{{ $contract->title }}</a>
                            </td>
                            <td class="d-none d-md-table-cell">
                                @if($contract->customer)
                                    <a href="{{ route('customers.show', $contract->customer_id) }}" onclick="event.stopPropagation()">
                                        {{ $contract->customer->name }}
                                    </a>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <span class="badge bg-{{ $contract->type == 'recurring' ? 'info' : 'secondary' }}">
                                    {{ __($contract->type) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $statusColors = ['draft' => 'secondary', 'sent' => 'info', 'active' => 'success', 'expired' => 'warning', 'cancelled' => 'danger'];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$contract->status] ?? 'secondary' }}">
                                    {{ __($contract->status) }}
                                </span>
                            </td>
                            <td class="d-none d-lg-table-cell text-nowrap">
                                @if($contract->value)
                                    {{ format_currency($contract->value, $contract->customer?->currency) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="d-none d-xl-table-cell text-nowrap">
                                {{ $contract->start_date?->format('M d, Y') ?? '-' }}
                                @if($contract->end_date)
                                    → {{ $contract->end_date->format('M d, Y') }}
                                @endif
                            </td>
                            @include('shared.timestamp-cells', ['record' => $contract, 'tier' => 'xxl'])
                            <td class="pe-3 text-end">
                                <div class="dropdown" onclick="event.stopPropagation();">
                                    <button class="btn btn-sm btn-icon" type="button" data-bs-toggle="dropdown"
                                            aria-label="{{ __('actions') }}" title="{{ __('actions') }}">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a href="{{ route('contracts.edit', $contract->id) }}" class="dropdown-item">
                                                <i class="bi bi-pencil me-2"></i>{{ __('edit') }}
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('contracts.destroy', $contract->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('{{ __('delete_record_prompt') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bi bi-trash me-2"></i>{{ __('delete') }}
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if($contracts->isEmpty())
                        <tr>
                            <td colspan="10" class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                {{ __('no_records_found') }}
                            </td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @include('shared.pagination', ['paginator' => $contracts])
        </div>
    </div>

    @include('shared.bulk-actions-script')
@endsection
