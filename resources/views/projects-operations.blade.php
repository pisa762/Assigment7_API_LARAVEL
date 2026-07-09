@extends('layouts.app')

@section('content')
    <style>
        @keyframes ops-rise {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes ops-glow {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(0, 74, 198, 0.18);
            }

            50% {
                box-shadow: 0 0 0 8px rgba(0, 74, 198, 0);
            }
        }

        .ops-rise {
            animation: ops-rise 520ms ease-out both;
        }

        .ops-glow {
            animation: ops-glow 2.4s ease-in-out infinite;
        }
    </style>

    <section class="space-y-6">
        <div class="ops-rise flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <div class="flex items-center gap-2 text-label-md font-label-md uppercase tracking-widest text-primary">
                    <span class="material-symbols-outlined text-[18px]">workspaces</span>
                    Delivery command
                </div>
                <h2 class="mt-2 text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-surface">
                    Projects & Operations
                </h2>
                <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">
                    Coordinate strategic initiatives, resource capacity, delivery milestones, and operational incidents.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex h-10 items-center gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest px-4 text-label-md font-label-md text-on-surface transition duration-200 hover:-translate-y-0.5 hover:bg-surface-container hover:shadow-md">
                    <span class="material-symbols-outlined text-[20px]">view_kanban</span>
                    Board View
                </button>
                <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-label-md font-label-md text-on-primary transition duration-200 hover:-translate-y-0.5 hover:bg-on-primary-fixed-variant hover:shadow-lg">
                    <span class="material-symbols-outlined text-[20px]">add_circle</span>
                    New Project
                </button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Active Projects', 'value' => '32', 'meta' => '7 enterprise priority', 'icon' => 'folder_managed', 'tone' => 'bg-secondary-container text-primary', 'delay' => '0ms'],
                ['label' => 'On-Time Delivery', 'value' => '91%', 'meta' => '4% above target', 'icon' => 'event_available', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]', 'delay' => '80ms'],
                ['label' => 'Blocked Items', 'value' => '18', 'meta' => '6 need leadership', 'icon' => 'block', 'tone' => 'bg-error-container text-error', 'delay' => '160ms'],
                ['label' => 'Capacity Used', 'value' => '76%', 'meta' => 'Healthy allocation', 'icon' => 'speed', 'tone' => 'bg-tertiary-fixed text-tertiary', 'delay' => '240ms'],
            ] as $metric)
                <article class="ops-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1 transition duration-200 hover:-translate-y-1 hover:shadow-xl" style="animation-delay: {{ $metric['delay'] }}">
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

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.35fr)_minmax(360px,0.65fr)]">
            <section class="ops-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 280ms">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Project Portfolio</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">High-impact initiatives by phase, owner, and delivery confidence</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button class="rounded-lg bg-primary px-3 py-2 text-label-md font-label-md text-on-primary transition hover:-translate-y-0.5">All</button>
                        <button class="rounded-lg border border-outline-variant px-3 py-2 text-label-md font-label-md text-on-surface transition hover:bg-surface-container">At Risk</button>
                        <button class="rounded-lg border border-outline-variant px-3 py-2 text-label-md font-label-md text-on-surface transition hover:bg-surface-container">Critical</button>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 lg:grid-cols-3">
                    @foreach ([
                        ['phase' => 'Planning', 'count' => '8', 'items' => [
                            ['name' => 'Customer 360 rollout', 'owner' => 'Sales Ops', 'progress' => '38%', 'tone' => 'bg-secondary-container text-primary'],
                            ['name' => 'Vendor scorecard', 'owner' => 'Procurement', 'progress' => '52%', 'tone' => 'bg-tertiary-fixed text-tertiary'],
                        ]],
                        ['phase' => 'In Progress', 'count' => '17', 'items' => [
                            ['name' => 'ERP workflow migration', 'owner' => 'Platform', 'progress' => '71%', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                            ['name' => 'Regional warehouse sync', 'owner' => 'Operations', 'progress' => '64%', 'tone' => 'bg-secondary-container text-primary'],
                        ]],
                        ['phase' => 'At Risk', 'count' => '7', 'items' => [
                            ['name' => 'Payment gateway cutover', 'owner' => 'Finance Tech', 'progress' => '49%', 'tone' => 'bg-error-container text-error'],
                            ['name' => 'Legacy access cleanup', 'owner' => 'Security', 'progress' => '57%', 'tone' => 'bg-tertiary-fixed text-tertiary'],
                        ]],
                    ] as $column)
                        <div class="rounded-lg border border-outline-variant bg-surface-container-low p-3">
                            <div class="mb-3 flex items-center justify-between gap-3">
                                <h4 class="font-semibold text-on-surface">{{ $column['phase'] }}</h4>
                                <span class="rounded-full bg-surface-container-lowest px-2.5 py-1 text-label-md font-label-md text-on-surface-variant">{{ $column['count'] }}</span>
                            </div>
                            <div class="space-y-3">
                                @foreach ($column['items'] as $project)
                                    <article class="group rounded-lg border border-outline-variant bg-surface-container-lowest p-4 transition duration-200 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <h5 class="font-semibold text-on-surface">{{ $project['name'] }}</h5>
                                                <p class="mt-1 text-label-md text-on-surface-variant">{{ $project['owner'] }}</p>
                                            </div>
                                            <span class="{{ $project['tone'] }} material-symbols-outlined rounded-lg p-1.5 text-[20px] transition group-hover:scale-110">flag</span>
                                        </div>
                                        <div class="mt-4">
                                            <div class="mb-2 flex items-center justify-between gap-3">
                                                <span class="text-label-md font-label-md text-on-surface-variant">Progress</span>
                                                <span class="text-label-md font-label-md text-on-surface">{{ $project['progress'] }}</span>
                                            </div>
                                            <div class="h-2 rounded-full bg-surface-container-high">
                                                <div class="h-2 rounded-full bg-primary transition-all duration-700" style="width: {{ $project['progress'] }}"></div>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="space-y-6">
                <div class="ops-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 360ms">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-headline-md font-headline-md text-on-surface">Resource Capacity</h3>
                            <p class="mt-1 text-body-md text-on-surface-variant">Allocation by delivery function</p>
                        </div>
                        <span class="ops-glow material-symbols-outlined rounded-lg bg-secondary-container p-2 text-primary">groups_2</span>
                    </div>

                    <div class="mt-5 space-y-4">
                        @foreach ([
                            ['team' => 'Engineering', 'load' => '82%', 'status' => 'Balanced', 'color' => 'bg-primary'],
                            ['team' => 'Operations', 'load' => '74%', 'status' => 'Available', 'color' => 'bg-[#0f7a43]'],
                            ['team' => 'Security', 'load' => '91%', 'status' => 'Tight', 'color' => 'bg-tertiary'],
                            ['team' => 'Finance Tech', 'load' => '68%', 'status' => 'Available', 'color' => 'bg-secondary'],
                        ] as $team)
                            <div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-body-md font-semibold text-on-surface">{{ $team['team'] }}</span>
                                    <span class="text-label-md font-label-md text-on-surface-variant">{{ $team['status'] }}</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-surface-container-high">
                                    <div class="{{ $team['color'] }} h-2 rounded-full transition-all duration-700" style="width: {{ $team['load'] }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="ops-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 440ms">
                    <h3 class="text-headline-md font-headline-md text-on-surface">Operational Incidents</h3>
                    <p class="mt-1 text-body-md text-on-surface-variant">Open issues affecting delivery</p>

                    <div class="mt-5 space-y-3">
                        @foreach ([
                            ['title' => 'API latency in APAC', 'meta' => 'P2 • Platform • 42 min', 'icon' => 'network_check', 'tone' => 'bg-tertiary-fixed text-tertiary'],
                            ['title' => 'Invoice sync delay', 'meta' => 'P3 • Finance Tech • 2h', 'icon' => 'sync_problem', 'tone' => 'bg-secondary-container text-primary'],
                            ['title' => 'Privileged access review', 'meta' => 'P2 • Security • Today', 'icon' => 'admin_panel_settings', 'tone' => 'bg-error-container text-error'],
                        ] as $incident)
                            <div class="flex items-start gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-3 transition duration-200 hover:-translate-y-0.5 hover:bg-surface-container-lowest hover:shadow-md">
                                <span class="{{ $incident['tone'] }} material-symbols-outlined rounded-lg p-2">{{ $incident['icon'] }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-on-surface">{{ $incident['title'] }}</p>
                                    <p class="mt-1 text-label-md text-on-surface-variant">{{ $incident['meta'] }}</p>
                                </div>
                                <button class="rounded-lg p-2 text-on-surface-variant transition hover:bg-surface-container-high hover:text-on-surface">
                                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        <section class="ops-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 520ms">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-headline-md font-headline-md text-on-surface">Milestone Timeline</h3>
                    <p class="mt-1 text-body-md text-on-surface-variant">Upcoming delivery checkpoints across the operating portfolio</p>
                </div>
                <button class="inline-flex h-9 w-fit items-center gap-2 rounded-lg border border-outline-variant px-3 text-label-md font-label-md text-on-surface transition hover:bg-surface-container">
                    <span class="material-symbols-outlined text-[18px]">calendar_month</span>
                    Calendar
                </button>
            </div>

            <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['date' => 'Jul 05', 'title' => 'ERP phase gate', 'owner' => 'Platform', 'icon' => 'account_tree', 'tone' => 'bg-secondary-container text-primary'],
                    ['date' => 'Jul 09', 'title' => 'Warehouse pilot', 'owner' => 'Operations', 'icon' => 'warehouse', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                    ['date' => 'Jul 14', 'title' => 'Risk sign-off', 'owner' => 'Security', 'icon' => 'verified_user', 'tone' => 'bg-tertiary-fixed text-tertiary'],
                    ['date' => 'Jul 21', 'title' => 'Finance close demo', 'owner' => 'Finance Tech', 'icon' => 'payments', 'tone' => 'bg-error-container text-error'],
                ] as $milestone)
                    <article class="group rounded-lg border border-outline-variant bg-surface-container-low p-4 transition duration-200 hover:-translate-y-1 hover:bg-surface-container-lowest hover:shadow-lg">
                        <div class="flex items-start gap-3">
                            <span class="{{ $milestone['tone'] }} material-symbols-outlined rounded-lg p-2 transition group-hover:scale-110">{{ $milestone['icon'] }}</span>
                            <div>
                                <p class="text-label-md font-label-md text-on-surface-variant">{{ $milestone['date'] }}</p>
                                <h4 class="mt-1 font-semibold text-on-surface">{{ $milestone['title'] }}</h4>
                                <p class="mt-1 text-label-md text-on-surface-variant">{{ $milestone['owner'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </section>
@endsection
