@extends('layouts.admin')
@section('content')
    @can('user_create')
        <div class="card mb-3">
            <div class="card-body p-lg-4 p-3 d-flex justify-content-end">
                <div>
                    <a class="btn btn-theme" href="{{ route('admin.users.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.user.title_singular') }}
                    </a>
                </div>
            </div>
        </div>
    @endcan
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">User List</h5>
                <button class="btn btn-primary btn-sm" id="filterBtn"><i class="bx bx-filter"></i></button>
            </div>
            <div class="filterForm mt-3 {{ request()->has('search') ? '' : 'd-none' }}">
                <form action="{{ route('admin.users.index') }}" method="get" id="searchForm">
                    <div class="col-12 d-flex align-items-center justify-content-start mb-3">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-primary btn-sm me-3" type="submit" id="filter">Filter</button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-danger btn-sm border-0">
                                <i class="bx bx-reset"></i>
                            </a>
                        </div>
                    </div>
                    <div class="row d-flex justify-content-start align-items-center">
                        <div class="col-lg-2 col-md-3">
                            <div class="form-group">
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                    placeholder="Search">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="p-lg-4 p-3">
            <div class="card-datatable table-responsive w-100 pt-0">
                <table class="datatable table table-striped border-top">
                    <thead>
                        <tr>
                            <th>
                                {{ trans('cruds.user.fields.id') }}
                            </th>
                            <th>
                                {{ trans('cruds.user.fields.name') }}
                            </th>
                            <th>
                                {{ trans('cruds.user.fields.email') }}
                            </th>
                            {{-- <th>
                                {{ trans('cruds.user.fields.email_verified_at') }}
                            </th> --}}
                            <th>
                                {{ trans('cruds.user.fields.roles') }}
                            </th>
                            <th>
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($users as $user)
                            <tr data-entry-id="{{ $user->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name ?? '' }}</td>
                                <td>{{ $user->email ?? '' }}</td>
                                {{-- <td>{{ $user->email_verified_at ?? '' }}</td> --}}
                                <td>
                                    @foreach ($user->roles as $key => $item)
                                        <a class="me-2" href="{{ route('admin.roles.edit', $item->id) }}"><span
                                                class="badge bg-primary">{{ $item->title }}</span></a>
                                    @endforeach
                                </td>
                                <td>
                                    @can('user_show')
                                        <a class="me-2" href="{{ route('admin.users.show', $user->id) }}"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-title="{{ trans('cruds.tooltip.view') }}"><i
                                                class="bx bx-show-alt me-1"></i></a>
                                    @endcan
                                    @can('user_edit')
                                        <a class="me-2" href="{{ route('admin.users.edit', $user->id) }}"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-title="{{ trans('cruds.tooltip.edit') }}"><i
                                                class="bx bx-edit-alt me-1"></i></a>
                                    @endcan
                                    @can('user_delete')
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                            class="delete-form d-inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs p-0" data-bs-toggle="tooltip"
                                                data-bs-placement="top" data-bs-title="{{ trans('cruds.tooltip.delete') }}">
                                                <i class="bx bx-trash me-1 icon-color"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                        @if ($users->count() == 0)
                            <tr>
                                <td colspan="5" class="text-center fst-italic">
                                    There is no data.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                <div class="mt-5">
                    {{ $users->appends(request()->input())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
