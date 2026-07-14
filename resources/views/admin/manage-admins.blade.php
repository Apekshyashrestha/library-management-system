@extends('layouts.app')

@section('content')
<div class="space-y-5">
    <div class="rounded-2xl border border-indigo-100 bg-indigo-50/60 px-5 py-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-black text-slate-900">Admin Management</h1>
                <p class="text-sm text-slate-600 mt-1">Create admins, reset passwords, and control account access.</p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white border border-indigo-200 px-3 py-1.5 text-xs font-bold text-indigo-700 shadow-sm">
                <i class="fa-solid fa-shield-halved"></i>
                Super Admin Only
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 2xl:grid-cols-[420px_1fr] gap-5">
        <form method="POST" action="{{ route('admin.manage-admins.store') }}"
              class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            @csrf

            <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
                <h2 class="font-black text-slate-900">Create Admin</h2>
                <p class="text-xs text-slate-500 mt-1">Use email as username and set a strong password.</p>
            </div>

            <div class="p-5 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Name</label>
                    <input name="name" value="{{ old('name') }}" required placeholder="Full name"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Email / Username</label>
                    <input type="email" name="username" value="{{ old('username') }}" required placeholder="admin@example.com"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Password</label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimum 6 characters"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Role</label>
                    <select name="role"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="admin">Admin</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>

                <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    Active account
                </label>

                <button class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-sm hover:bg-indigo-700">
                    Create Admin
                </button>
            </div>
        </form>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
                <h2 class="font-black text-slate-900">Admin Accounts</h2>
                <p class="text-xs text-slate-500 mt-1">{{ $admins->count() }} account(s) found.</p>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach($admins as $admin)
                    <div class="p-5">
                        <div class="grid grid-cols-1 xl:grid-cols-[260px_220px_1fr] gap-4 items-start">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-start gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-sm font-black shrink-0">
                                        {{ strtoupper(substr($admin->name ?: $admin->username, 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-black text-slate-900 truncate">{{ $admin->name ?: 'N/A' }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $admin->username }}</p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $admin->role === 'super_admin' ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-200 text-slate-700' }}">
                                                {{ $admin->role === 'super_admin' ? 'Super Admin' : 'Admin' }}
                                            </span>
                                            <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $admin->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                {{ $admin->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.manage-admins.status', $admin->id) }}"
                                  class="rounded-xl border border-slate-200 p-4 space-y-3">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Role</label>
                                    <select name="role"
                                        class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="admin" @selected($admin->role === 'admin')>Admin</option>
                                        <option value="super_admin" @selected($admin->role === 'super_admin')>Super Admin</option>
                                    </select>
                                </div>

                                <label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                                    <input type="checkbox" name="is_active" value="1" @checked($admin->is_active) class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    Active
                                </label>

                                <button class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                    Save Access
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.manage-admins.password', $admin->id) }}"
                                  class="rounded-xl border border-slate-200 p-4">
                                @csrf
                                @method('PUT')

                                <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Password Reset</label>
                                <div class="grid grid-cols-1 md:grid-cols-[1fr_1fr_auto] gap-2">
                                    <input type="password" name="password" minlength="6" required placeholder="New password"
                                        class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">
                                    <input type="password" name="password_confirmation" minlength="6" required placeholder="Confirm password"
                                        class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">
                                    <button class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800">
                                        Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
