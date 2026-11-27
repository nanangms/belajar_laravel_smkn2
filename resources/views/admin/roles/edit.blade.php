@extends('admin.layouts.master')
@section('title', 'Edit Role')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1>Edit Role</h1>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="card card-warning">
                    <form action="{{ route('roles.update', $role) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Nama Role</label>
                                <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $role->name) }}" required maxlength="255">
                            </div>
                            <div class="form-group">
                                <label>Permission</label>
                                @forelse ($permissions as $permission)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="permissions[]"
                                            id="permission-{{ $permission->id }}" value="{{ $permission->name }}"
                                            @checked(in_array($permission->name, old('permissions', $selectedPermissions), true))>
                                        <label class="form-check-label" for="permission-{{ $permission->id }}">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-muted">Belum ada permission.</p>
                                @endforelse
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
