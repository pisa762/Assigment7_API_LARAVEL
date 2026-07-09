@extends('layouts.app')

@section('content')
    <section class="space-y-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <div class="flex items-center gap-2 text-label-md font-label-md uppercase tracking-widest text-primary">
                    <span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
                    Identity governance
                </div>
                <h2 class="mt-2 text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-surface">
                    Users & Roles
                </h2>
                <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">
                    Manage workforce access, role assignments, department ownership, and privileged permission reviews.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex h-10 items-center gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest px-4 text-label-md font-label-md text-on-surface transition hover:bg-surface-container">
                    <span class="material-symbols-outlined text-[20px]">upload_file</span>
                    Import CSV
                </button>
                <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-label-md font-label-md text-on-primary transition hover:bg-on-primary-fixed-variant">
                    <span class="material-symbols-outlined text-[20px]">person_add</span>
                    Add User
                </button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Total Users', 'value' => '2,418', 'meta' => '184 joined this quarter', 'icon' => 'groups', 'tone' => 'bg-secondary-container text-primary'],
                ['label' => 'Active Roles', 'value' => '36', 'meta' => '8 privileged roles', 'icon' => 'badge', 'tone' => 'bg-tertiary-fixed text-tertiary'],
                ['label' => 'MFA Coverage', 'value' => '96.2%', 'meta' => '92 users pending setup', 'icon' => 'security', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                ['label' => 'Access Reviews', 'value' => '14', 'meta' => '5 due this week', 'icon' => 'fact_check', 'tone' => 'bg-error-container text-error'],
            ] as $metric)
                <article class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-label-md font-label-md text-on-surface-variant">{{ $metric['label'] }}</p>
                            <p class="mt-3 text-[30px] font-bold leading-9 text-on-surface">{{ $metric['value'] }}</p>
                        </div>
                        <span class="{{ $metric['tone'] }} material-symbols-outlined rounded-lg p-2">{{ $metric['icon'] }}</span>
                    </div>
                    <p class="mt-4 text-label-md font-label-md text-on-surface-variant">{{ $metric['meta'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.25fr)_minmax(360px,0.75fr)]">
            <section class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">User Directory</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Active employees, contractors, and service accounts</p>
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
                            <input class="h-10 w-full min-w-[220px] rounded-lg border border-outline-variant bg-surface-container-lowest pl-10 pr-3 text-body-md outline-none focus:ring-2 focus:ring-primary/20" placeholder="Search users" type="text">
                        </div>
                        <button class="inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-outline-variant px-3 text-label-md font-label-md text-on-surface hover:bg-surface-container">
                            <span class="material-symbols-outlined text-[18px]">tune</span>
                            Filters
                        </button>
                    </div>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left">
                        <thead>
                            <tr class="border-b border-outline-variant text-label-md font-label-md text-on-surface-variant">
                                <th class="py-3 pr-4">User</th>
                                <th class="py-3 pr-4">Role</th>
                                <th class="py-3 pr-4">Department</th>
                                <th class="py-3 pr-4">MFA</th>
                                <th class="py-3 pr-4">Last Active</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant text-body-md">
                            @foreach ([
                                ['name' => 'Maya Chen', 'email' => 'maya.chen@enterprise.test', 'initials' => 'MC', 'role' => 'Finance Admin', 'dept' => 'Finance', 'mfa' => 'Enabled', 'last' => '12 min ago', 'status' => 'Active', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                                ['name' => 'Owen Brooks', 'email' => 'owen.brooks@enterprise.test', 'initials' => 'OB', 'role' => 'Operations Lead', 'dept' => 'Operations', 'mfa' => 'Enabled', 'last' => '38 min ago', 'status' => 'Active', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                                ['name' => 'Priya Nair', 'email' => 'priya.nair@enterprise.test', 'initials' => 'PN', 'role' => 'Security Analyst', 'dept' => 'Security', 'mfa' => 'Enabled', 'last' => '1 hr ago', 'status' => 'Active', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                                ['name' => 'Jon Bell', 'email' => 'jon.bell@vendor.test', 'initials' => 'JB', 'role' => 'Vendor Viewer', 'dept' => 'Procurement', 'mfa' => 'Pending', 'last' => '2 days ago', 'status' => 'Review', 'tone' => 'bg-tertiary-fixed text-tertiary'],
                                ['name' => 'Service API', 'email' => 'svc-api@enterprise.test', 'initials' => 'SA', 'role' => 'Integration Bot', 'dept' => 'Platform', 'mfa' => 'Exempt', 'last' => 'Live', 'status' => 'System', 'tone' => 'bg-secondary-container text-primary'],
                            ] as $user)
                                <tr>
                                    <td class="py-4 pr-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-fixed text-label-md font-bold text-on-primary-fixed">
                                                {{ $user['initials'] }}
                                            </div>
                                            <div>
                                                <p class="font-semibold text-on-surface">{{ $user['name'] }}</p>
                                                <p class="text-label-md text-on-surface-variant">{{ $user['email'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 pr-4 font-semibold text-on-surface">{{ $user['role'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $user['dept'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $user['mfa'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $user['last'] }}</td>
                                    <td class="py-4">
                                        <span class="{{ $user['tone'] }} rounded-full px-3 py-1 text-label-md font-label-md">{{ $user['status'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="space-y-6">
                <div class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-headline-md font-headline-md text-on-surface">Role Coverage</h3>
                            <p class="mt-1 text-body-md text-on-surface-variant">Assignment volume by access tier</p>
                        </div>
                        <span class="material-symbols-outlined rounded-lg bg-secondary-container p-2 text-primary">donut_large</span>
                    </div>

                    <div class="mt-5 space-y-4">
                        @foreach ([
                            ['role' => 'Standard User', 'count' => '1,582', 'width' => '88%', 'color' => 'bg-primary'],
                            ['role' => 'Manager', 'count' => '426', 'width' => '56%', 'color' => 'bg-secondary'],
                            ['role' => 'Administrator', 'count' => '73', 'width' => '24%', 'color' => 'bg-tertiary'],
                            ['role' => 'External Partner', 'count' => '337', 'width' => '42%', 'color' => 'bg-[#0f7a43]'],
                        ] as $role)
                            <div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-body-md font-semibold text-on-surface">{{ $role['role'] }}</span>
                                    <span class="text-label-md font-label-md text-on-surface-variant">{{ $role['count'] }}</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-surface-container-high">
                                    <div class="{{ $role['color'] }} h-2 rounded-full" style="width: {{ $role['width'] }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                    <h3 class="text-headline-md font-headline-md text-on-surface">Permission Review Queue</h3>
                    <p class="mt-1 text-body-md text-on-surface-variant">High-sensitivity access requiring action</p>

                    <div class="mt-5 space-y-3">
                        @foreach ([
                            ['title' => 'Payroll export permission', 'owner' => 'Finance Admins', 'due' => 'Due today', 'icon' => 'payments'],
                            ['title' => 'Production deploy access', 'owner' => 'Platform Admins', 'due' => 'Due Jul 04', 'icon' => 'terminal'],
                            ['title' => 'Vendor data room access', 'owner' => 'Procurement', 'due' => 'Due Jul 08', 'icon' => 'folder_shared'],
                        ] as $review)
                            <div class="flex items-start gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-3">
                                <span class="material-symbols-outlined rounded-lg bg-surface-container-lowest p-2 text-primary">{{ $review['icon'] }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-on-surface">{{ $review['title'] }}</p>
                                    <p class="mt-1 text-label-md text-on-surface-variant">{{ $review['owner'] }} • {{ $review['due'] }}</p>
                                </div>
                                <button class="rounded-lg p-2 text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface">
                                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </section>
@endsection
