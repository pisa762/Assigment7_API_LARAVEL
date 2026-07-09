@extends('layouts.app')

@section('content')
    <style>
        @keyframes approval-rise {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes approval-sweep {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .approval-rise {
            animation: approval-rise 520ms ease-out both;
        }

        .approval-sweep::after {
            animation: approval-sweep 2.8s ease-in-out infinite;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.45), transparent);
            content: "";
            inset: 0;
            position: absolute;
        }
    </style>

    <section class="space-y-6">
        <div class="approval-rise flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <div class="flex items-center gap-2 text-label-md font-label-md uppercase tracking-widest text-primary">
                    <span class="material-symbols-outlined text-[18px]">approval_delegation</span>
                    Workflow control
                </div>
                <h2 class="mt-2 text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-surface">
                    Approvals Workflow
                </h2>
                <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">
                    Review high-value requests, route decisions, monitor approval stages, and keep executive actions moving.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex h-10 items-center gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest px-4 text-label-md font-label-md text-on-surface transition duration-200 hover:-translate-y-0.5 hover:bg-surface-container hover:shadow-md">
                    <span class="material-symbols-outlined text-[20px]">rule</span>
                    Approval Rules
                </button>
                <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-label-md font-label-md text-on-primary transition duration-200 hover:-translate-y-0.5 hover:bg-on-primary-fixed-variant hover:shadow-lg">
                    <span class="material-symbols-outlined text-[20px]">add_task</span>
                    New Request
                </button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Pending Approval', 'value' => '47', 'meta' => '12 due today', 'icon' => 'pending_actions', 'tone' => 'bg-tertiary-fixed text-tertiary', 'delay' => '0ms'],
                ['label' => 'Approved Today', 'value' => '138', 'meta' => '18% faster than avg', 'icon' => 'task_alt', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]', 'delay' => '80ms'],
                ['label' => 'Escalations', 'value' => '9', 'meta' => '3 executive review', 'icon' => 'priority_high', 'tone' => 'bg-error-container text-error', 'delay' => '160ms'],
                ['label' => 'Cycle Time', 'value' => '4.2h', 'meta' => '1.1h improvement', 'icon' => 'timer', 'tone' => 'bg-secondary-container text-primary', 'delay' => '240ms'],
            ] as $metric)
                <article class="approval-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1 transition duration-200 hover:-translate-y-1 hover:shadow-xl" style="animation-delay: {{ $metric['delay'] }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-label-md font-label-md text-on-surface-variant">{{ $metric['label'] }}</p>
                            <p class="mt-3 text-[30px] font-bold leading-9 text-on-surface">{{ $metric['value'] }}</p>
                        </div>
                        <span class="{{ $metric['tone'] }} material-symbols-outlined rounded-lg p-2 transition duration-200 group-hover:scale-105">{{ $metric['icon'] }}</span>
                    </div>
                    <p class="mt-4 text-label-md font-label-md text-on-surface-variant">{{ $metric['meta'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.25fr)_minmax(360px,0.75fr)]">
            <section class="approval-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 280ms">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Approval Queue</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Requests awaiting action by priority and SLA</p>
                    </div>
                    <div class="inline-flex w-fit rounded-lg border border-outline-variant bg-surface-container-low p-1">
                        <button class="rounded-md bg-surface-container-lowest px-3 py-1.5 text-label-md font-label-md text-primary shadow-sm transition hover:-translate-y-0.5">All</button>
                        <button class="rounded-md px-3 py-1.5 text-label-md font-label-md text-on-surface-variant transition hover:bg-surface-container-lowest">High</button>
                        <button class="rounded-md px-3 py-1.5 text-label-md font-label-md text-on-surface-variant transition hover:bg-surface-container-lowest">Mine</button>
                    </div>
                </div>

                <div class="mt-5 space-y-3">
                    @foreach ([
                        ['title' => 'Cloud infrastructure contract', 'owner' => 'Infrastructure', 'amount' => '$428K', 'stage' => 'Legal review', 'sla' => '2h left', 'icon' => 'cloud_sync', 'tone' => 'bg-error-container text-error', 'bar' => '88%'],
                        ['title' => 'APAC headcount expansion', 'owner' => 'People Ops', 'amount' => '$1.2M', 'stage' => 'Finance ready', 'sla' => 'Due today', 'icon' => 'groups', 'tone' => 'bg-tertiary-fixed text-tertiary', 'bar' => '72%'],
                        ['title' => 'Warehouse automation purchase', 'owner' => 'Operations', 'amount' => '$690K', 'stage' => 'Board pack', 'sla' => 'Jul 11', 'icon' => 'precision_manufacturing', 'tone' => 'bg-secondary-container text-primary', 'bar' => '54%'],
                        ['title' => 'Security exception renewal', 'owner' => 'Security', 'amount' => '$86K', 'stage' => 'Risk review', 'sla' => 'Tomorrow', 'icon' => 'shield_lock', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]', 'bar' => '41%'],
                    ] as $request)
                        <article class="group rounded-lg border border-outline-variant bg-surface-container-low p-4 transition duration-200 hover:-translate-y-1 hover:border-primary/40 hover:bg-surface-container-lowest hover:shadow-lg">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                <div class="flex min-w-0 items-start gap-3">
                                    <span class="{{ $request['tone'] }} material-symbols-outlined rounded-lg p-2 transition duration-200 group-hover:scale-110">{{ $request['icon'] }}</span>
                                    <div class="min-w-0">
                                        <h4 class="font-semibold text-on-surface">{{ $request['title'] }}</h4>
                                        <p class="mt-1 text-label-md text-on-surface-variant">{{ $request['owner'] }} • {{ $request['amount'] }}</p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="{{ $request['tone'] }} rounded-full px-3 py-1 text-label-md font-label-md">{{ $request['stage'] }}</span>
                                    <span class="rounded-full bg-surface-container-high px-3 py-1 text-label-md font-label-md text-on-surface-variant">{{ $request['sla'] }}</span>
                                    <button class="inline-flex h-9 items-center gap-1 rounded-lg bg-primary px-3 text-label-md font-label-md text-on-primary transition duration-200 hover:bg-on-primary-fixed-variant">
                                        <span class="material-symbols-outlined text-[18px]">check</span>
                                        Approve
                                    </button>
                                    <button class="inline-flex h-9 items-center gap-1 rounded-lg border border-outline-variant px-3 text-label-md font-label-md text-on-surface transition duration-200 hover:bg-surface-container">
                                        <span class="material-symbols-outlined text-[18px]">close</span>
                                        Reject
                                    </button>
                                </div>
                            </div>

                            <div class="mt-4 h-2 overflow-hidden rounded-full bg-surface-container-high">
                                <div class="approval-sweep relative h-2 overflow-hidden rounded-full bg-primary" style="width: {{ $request['bar'] }}"></div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="space-y-6">
                <div class="approval-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 360ms">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-headline-md font-headline-md text-on-surface">Live Routing</h3>
                            <p class="mt-1 text-body-md text-on-surface-variant">Current approval flow state</p>
                        </div>
                        <span class="relative flex h-3 w-3">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#0f7a43] opacity-60"></span>
                            <span class="relative inline-flex h-3 w-3 rounded-full bg-[#0f7a43]"></span>
                        </span>
                    </div>

                    <div class="mt-6 space-y-5">
                        @foreach ([
                            ['step' => 'Requester', 'detail' => 'Submitted with business case', 'state' => 'Complete', 'icon' => 'edit_document', 'done' => true],
                            ['step' => 'Department Lead', 'detail' => 'Budget and ownership confirmed', 'state' => 'Complete', 'icon' => 'supervisor_account', 'done' => true],
                            ['step' => 'Finance', 'detail' => 'Forecast impact in review', 'state' => 'In progress', 'icon' => 'account_balance', 'done' => false],
                            ['step' => 'Executive', 'detail' => 'Final authorization pending', 'state' => 'Waiting', 'icon' => 'workspace_premium', 'done' => false],
                        ] as $step)
                            <div class="relative flex gap-3">
                                <div class="flex flex-col items-center">
                                    <span class="{{ $step['done'] ? 'bg-[#d9f7e8] text-[#0f7a43]' : 'bg-secondary-container text-primary' }} material-symbols-outlined rounded-full p-2">{{ $step['icon'] }}</span>
                                    @if (!$loop->last)
                                        <span class="mt-2 h-8 w-[2px] rounded-full bg-outline-variant"></span>
                                    @endif
                                </div>
                                <div class="min-w-0 pb-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-semibold text-on-surface">{{ $step['step'] }}</p>
                                        <span class="{{ $step['done'] ? 'bg-[#d9f7e8] text-[#0f7a43]' : 'bg-secondary-container text-primary' }} rounded-full px-2 py-0.5 text-[11px] font-semibold">{{ $step['state'] }}</span>
                                    </div>
                                    <p class="mt-1 text-label-md text-on-surface-variant">{{ $step['detail'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="approval-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 440ms">
                    <h3 class="text-headline-md font-headline-md text-on-surface">Decision Velocity</h3>
                    <p class="mt-1 text-body-md text-on-surface-variant">Average action time by team</p>

                    <div class="mt-5 space-y-4">
                        @foreach ([
                            ['team' => 'Finance', 'time' => '3.1h', 'width' => '78%', 'color' => 'bg-primary'],
                            ['team' => 'Legal', 'time' => '5.4h', 'width' => '58%', 'color' => 'bg-tertiary'],
                            ['team' => 'Security', 'time' => '2.6h', 'width' => '86%', 'color' => 'bg-[#0f7a43]'],
                        ] as $team)
                            <div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-body-md font-semibold text-on-surface">{{ $team['team'] }}</span>
                                    <span class="text-label-md font-label-md text-on-surface-variant">{{ $team['time'] }}</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-surface-container-high">
                                    <div class="{{ $team['color'] }} h-2 rounded-full transition-all duration-700" style="width: {{ $team['width'] }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </section>
@endsection
