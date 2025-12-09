@extends('layouts.admin')
@section('content')
    @can('permission_create')
        <div class="card mb-3">
            <div class="card-body p-lg-4 p-3 d-flex justify-content-end">
                <div>
                    <a class="btn btn-theme" href="{{ route('admin.permissions.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.permission.title_singular') }}
                    </a>
                </div>
            </div>
        </div>
    @endcan
    <div class="card">
        <h5 class="card-header fw-bold">Permission List</h5>
        <div class="p-lg-4 p-3">
            <div class="card-datatable table-responsive pt-0 w-100">
                <table class="table datatable table-striped border-top">
                    <thead>
                        <tr>
                            <th>
                                {{ trans('cruds.permission.fields.id') }}
                            </th>
                            <th>
                                {{ trans('cruds.permission.fields.title') }}
                            </th>
                            <th>
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($permissions as $permission)
                            <tr data-entry-id="{{ $permission->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $permission->title ?? '' }}</td>
                                <td>
                                    @can('permission_show')
                                        <a class="me-2" href="{{ route('admin.permissions.show', $permission->id) }}"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-title="{{ trans('cruds.tooltip.view') }}"><i
                                                class="bx bx-show-alt me-1"></i></a>
                                    @endcan
                                    @can('permission_edit')
                                        <a class="me-2" href="{{ route('admin.permissions.edit', $permission->id) }}"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-title="{{ trans('cruds.tooltip.edit') }}"><i
                                                class="bx bx-edit-alt me-1"></i></a>
                                    @endcan
                                    @can('permission_delete')
                                        <form action="{{ route('admin.permissions.destroy', $permission->id) }}" method="POST"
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
                        @if ($permissions->count() == 0)
                            <tr>
                                <td colspan="3" class="text-center fst-italic">
                                    There is no data.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                <div class="mt-5">
                    {{ $permissions->appends(request()->input())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
