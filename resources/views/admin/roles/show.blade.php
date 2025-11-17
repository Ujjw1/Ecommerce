@extends('admin.layout')

@section('title', 'Role Details')

@section('content')
<div class="max-w-4xl">
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Role: {{ ucfirst($role->name) }}</h1>
                <p class="text-gray-600 mt-2">View role details and assigned permissions.</p>
            </div>
            <a href="{{ route('admin.roles.edit', $role) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Edit Role
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Role Information</h2>
            <dl class="space-y-3">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($role->name) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $role->created_at->format('M d, Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Users with this role</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $role->users->count() }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Total Permissions</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $role->permissions->count() }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Users with this Role</h2>
            @if($role->users->count() > 0)
                <div class="space-y-2">
                    @foreach($role->users->take(5) as $user)
                        <div class="flex items-center justify-between p-2 border border-gray-200 rounded">
                            <div class="flex items-center">
                                <div class="h-8 w-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    @if($role->users->count() > 5)
                        <p class="text-xs text-gray-500 text-center">And {{ $role->users->count() - 5 }} more users...</p>
                    @endif
                </div>
            @else
                <p class="text-sm text-gray-500">No users assigned to this role.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Assigned Permissions</h2>
        @if($role->permissions->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($role->permissions as $permission)
                    <div class="p-3 border border-gray-200 rounded-lg">
                        <span class="text-sm text-gray-900">{{ $permission->name }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-500">No permissions assigned to this role.</p>
        @endif
    </div>

    <div class="mt-6">
        <a href="{{ route('admin.roles.index') }}" class="text-blue-600 hover:text-blue-900">← Back to Roles</a>
    </div>
</div>
@endsection
