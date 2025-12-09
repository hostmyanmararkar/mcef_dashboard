@extends('layouts.admin')
@section('content')
    @can('role_create')
        <div class="card mb-3">
            <div class="card-body p-lg-4 p-3 d-flex justify-content-end">
                <div>
                    <a class="btn btn-theme" href="{{ route('admin.roles.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.role.title_singular') }}
                    </a>
                </div>
            </div>
        </div>
    @endcan

    <div class="card">
        <h5 class="card-header fw-bold">Role List</h5>
        <div class="p-lg-4 p-3">
            <div class="card-datatable table-responsive pt-0">
                <table class="table datatable table-striped border-top w-100">
                    <thead>
                        <tr>
                            <th>
                                {{ trans('cruds.role.fields.id') }}
                            </th>
                            <th>
                                {{ trans('cruds.role.fields.title') }}
                            </th>
                            <th width="70%">
                                {{ trans('cruds.role.fields.permissions') }}
                            </th>
                            <th>
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($roles as $role)
                            <tr data-entry-id="{{ $role->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $role->title ?? '' }}</td>
                                <td width="70%">
                                    @foreach ($role->permissions as $key => $item)
                                        <span class="badge bg-primary mt-1 pb-2">{{ $item->title }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @can('role_show')
                                        <a class="me-2" href="{{ route('admin.roles.show', $role->id) }}"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-title="{{ trans('cruds.tooltip.view') }}"><i
                                                class="bx bx-show-alt me-1"></i></a>
                                    @endcan
                                    @can('role_edit')
                                        <a class="me-2" href="{{ route('admin.roles.edit', $role->id) }}"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-title="{{ trans('cruds.tooltip.edit') }}"><i
                                                class="bx bx-edit-alt me-1"></i></a>
                                    @endcan
                                    @can('role_delete')
                                        <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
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
                        @if ($roles->count() == 0)
                            <tr>
                                <td colspan="4" class="text-center fst-italic">
                                    There is no data.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                    <div class="mt-5">
                        {{ $roles->appends(request()->input())->links('pagination::bootstrap-5') }}
                    </div>
                </table>
            </div>
        </div>
    </div>
@endsection
