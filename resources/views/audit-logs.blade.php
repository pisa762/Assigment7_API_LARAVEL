@extends('layouts.app')

@section('content')
    <style>
        @keyframes audit-rise {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes audit-scan {
            0% {
                transform: translateX(-120%);
            }

            100% {
                transform: translateX(120%);
            }
        }

        .audit-rise {
            animation: audit-rise 520ms ease-out both;
        }

        .audit-scan {
            overflow: hidden;
            position: relative;
        }

        .audit-scan::after {
            animation: audit-scan 2.8s ease-in-out infinite;
            background: linear-gradient(90deg, transparent, rgba(0, 74, 198, 0.12), transparent);
            content: "";
            inset: 0;
            position: absolute;
        }
    </style>

    <section class="space-y-6">
        <div class="audit-rise flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <div class="flex items-center gap-2 text-label-md font-label-md uppercase tracking-widest text-primary">
                    <span class="material-symbols-outlined text-[18px]">manage_search</span>
                    Compliance evidence
                </div>
                <h2 class="mt-2 text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-surface">
                    Audit Logs
                </h2>
                <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">
                    Review privileged activity, authentication events, configuration changes, and security anomalies.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex h-10 items-center gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest px-4 text-label-md font-label-md text-on-surface transition duration-200 hover:-translate-y-0.5 hover:bg-surface-container hover:shadow-md">
                    <span class="material-symbols-outlined text-[20px]">date_range</span>
                    Last 24 Hours
                </button>
                <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-label-md font-label-md text-on-primary transition duration-200 hover:-translate-y-0.5 hover:bg-on-primary-fixed-variant hover:shadow-lg">
                    <span class="material-symbols-outlined text-[20px]">download</span>
                    Export Logs
                </button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Events Captured', 'value' => '18,492', 'meta' => 'Across 42 systems', 'icon' => 'receipt_long', 'tone' => 'bg-secondary-container text-primary', 'delay' => '0ms'],
                ['label' => 'Privileged Actions', 'value' => '284', 'meta' => '19 require review', 'icon' => 'admin_panel_settings', 'tone' => 'bg-tertiary-fixed text-tertiary', 'delay' => '80ms'],
                ['label' => 'Failed Logins', 'value' => '73', 'meta' => '12 from new locations', 'icon' => 'password', 'tone' => 'bg-error-container text-error', 'delay' => '160ms'],
                ['label' => 'Compliance State', 'value' => '99.8%', 'meta' => 'Evidence complete', 'icon' => 'verified', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]', 'delay' => '240ms'],
            ] as $metric)
                <article class="audit-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1 transition duration-200 hover:-translate-y-1 hover:shadow-xl" style="animation-delay: {{ $metric['delay'] }}">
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
            <section class="audit-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 280ms">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Event Stream</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Searchable activity records with source, actor, and outcome</p>
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
                            <input class="h-10 w-full min-w-[230px] rounded-lg border border-outline-variant bg-surface-container-lowest pl-10 pr-3 text-body-md outline-none transition focus:ring-2 focus:ring-primary/20" placeholder="Search audit logs" type="text">
                        </div>
                        <button class="inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-outline-variant px-3 text-label-md font-label-md text-on-surface transition hover:bg-surface-container">
                            <span class="material-symbols-outlined text-[18px]">filter_list</span>
                            Filters
                        </button>
                    </div>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[860px] text-left">
                        <thead>
                            <tr class="border-b border-outline-variant text-label-md font-label-md text-on-surface-variant">
                                <th class="py-3 pr-4">Event</th>
                                <th class="py-3 pr-4">Actor</th>
                                <th class="py-3 pr-4">Source</th>
                                <th class="py-3 pr-4">Time</th>
                                <th class="py-3 pr-4">IP Address</th>
                                <th class="py-3">Outcome</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant text-body-md">
                            @foreach ([
                                ['event' => 'Role permission updated', 'actor' => 'Alex Sterling', 'source' => 'Users & Roles', 'time' => '2 min ago', 'ip' => '203.0.113.42', 'status' => 'Reviewed', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]', 'icon' => 'admin_panel_settings'],
                                ['event' => 'Failed MFA challenge', 'actor' => 'Jon Bell', 'source' => 'Identity Access', 'time' => '11 min ago', 'ip' => '198.51.100.18', 'status' => 'Blocked', 'tone' => 'bg-error-container text-error', 'icon' => 'gpp_bad'],
                                ['event' => 'API token rotated', 'actor' => 'Service API', 'source' => 'Integrations', 'time' => '24 min ago', 'ip' => '10.12.8.21', 'status' => 'Success', 'tone' => 'bg-secondary-container text-primary', 'icon' => 'key'],
                                ['event' => 'Report export generated', 'actor' => 'Maya Chen', 'source' => 'Analytics', 'time' => '38 min ago', 'ip' => '203.0.113.77', 'status' => 'Success', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]', 'icon' => 'download'],
                                ['event' => 'Security policy changed', 'actor' => 'Priya Nair', 'source' => 'Settings', 'time' => '1 hr ago', 'ip' => '192.0.2.66', 'status' => 'Review', 'tone' => 'bg-tertiary-fixed text-tertiary', 'icon' => 'policy'],
                            ] as $log)
                                <tr class="transition hover:bg-surface-container-low">
                                    <td class="py-4 pr-4">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined rounded-lg bg-surface-container-high p-2 text-primary">{{ $log['icon'] }}</span>
                                            <span class="font-semibold text-on-surface">{{ $log['event'] }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $log['actor'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $log['source'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $log['time'] }}</td>
                                    <td class="py-4 pr-4 font-mono text-[12px] text-on-surface-variant">{{ $log['ip'] }}</td>
                                    <td class="py-4">
                                        <span class="{{ $log['tone'] }} rounded-full px-3 py-1 text-label-md font-label-md">{{ $log['status'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="space-y-6">
                <div class="audit-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 360ms">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-headline-md font-headline-md text-on-surface">Anomaly Signals</h3>
                            <p class="mt-1 text-body-md text-on-surface-variant">Risk patterns detected today</p>
                        </div>
                        <span class="relative flex h-3 w-3">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-error opacity-50"></span>
                            <span class="relative inline-flex h-3 w-3 rounded-full bg-error"></span>
                        </span>
                    </div>

                    <div class="mt-5 space-y-3">
                        @foreach ([
                            ['name' => 'New country login attempt', 'meta' => 'Blocked by conditional access', 'icon' => 'travel_explore', 'tone' => 'bg-error-container text-error'],
                            ['name' => 'Unusual export volume', 'meta' => 'Finance reports above baseline', 'icon' => 'query_stats', 'tone' => 'bg-tertiary-fixed text-tertiary'],
                            ['name' => 'Token used after rotation', 'meta' => 'Legacy integration warning', 'icon' => 'vpn_key_alert', 'tone' => 'bg-secondary-container text-primary'],
                        ] as $signal)
                            <div class="audit-scan flex items-start gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-3 transition duration-200 hover:-translate-y-0.5 hover:bg-surface-container-lowest hover:shadow-md">
                                <span class="{{ $signal['tone'] }} material-symbols-outlined rounded-lg p-2">{{ $signal['icon'] }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-on-surface">{{ $signal['name'] }}</p>
                                    <p class="mt-1 text-label-md text-on-surface-variant">{{ $signal['meta'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="audit-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 440ms">
                    <h3 class="text-headline-md font-headline-md text-on-surface">Retention Coverage</h3>
                    <p class="mt-1 text-body-md text-on-surface-variant">Log storage by policy class</p>

                    <div class="mt-5 space-y-4">
                        @foreach ([
                            ['name' => 'Identity events', 'value' => '100%', 'detail' => '365 days', 'color' => 'bg-primary'],
                            ['name' => 'Admin actions', 'value' => '100%', 'detail' => '7 years', 'color' => 'bg-[#0f7a43]'],
                            ['name' => 'API activity', 'value' => '96%', 'detail' => '180 days', 'color' => 'bg-tertiary'],
                            ['name' => 'Report exports', 'value' => '98%', 'detail' => '365 days', 'color' => 'bg-secondary'],
                        ] as $coverage)
                            <div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-body-md font-semibold text-on-surface">{{ $coverage['name'] }}</span>
                                    <span class="text-label-md font-label-md text-on-surface-variant">{{ $coverage['detail'] }}</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-surface-container-high">
                                    <div class="{{ $coverage['color'] }} h-2 rounded-full transition-all duration-700" style="width: {{ $coverage['value'] }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        <section class="audit-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 520ms">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-headline-md font-headline-md text-on-surface">Investigation Timeline</h3>
                    <p class="mt-1 text-body-md text-on-surface-variant">Recent security review actions and evidence checkpoints</p>
                </div>
                <button class="inline-flex h-9 w-fit items-center gap-2 rounded-lg border border-outline-variant px-3 text-label-md font-label-md text-on-surface transition hover:bg-surface-container">
                    <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                    Case Center
                </button>
            </div>

            <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['time' => '09:12', 'title' => 'MFA failure grouped', 'owner' => 'Identity', 'icon' => 'rule_folder', 'tone' => 'bg-error-container text-error'],
                    ['time' => '09:28', 'title' => 'Risk score recalculated', 'owner' => 'Security', 'icon' => 'analytics', 'tone' => 'bg-tertiary-fixed text-tertiary'],
                    ['time' => '10:04', 'title' => 'Owner assigned', 'owner' => 'Priya Nair', 'icon' => 'assignment_ind', 'tone' => 'bg-secondary-container text-primary'],
                    ['time' => '10:41', 'title' => 'Evidence exported', 'owner' => 'Compliance', 'icon' => 'ios_share', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                ] as $item)
                    <article class="group rounded-lg border border-outline-variant bg-surface-container-low p-4 transition duration-200 hover:-translate-y-1 hover:bg-surface-container-lowest hover:shadow-lg">
                        <div class="flex items-start gap-3">
                            <span class="{{ $item['tone'] }} material-symbols-outlined rounded-lg p-2 transition group-hover:scale-110">{{ $item['icon'] }}</span>
                            <div>
                                <p class="text-label-md font-label-md text-on-surface-variant">{{ $item['time'] }}</p>
                                <h4 class="mt-1 font-semibold text-on-surface">{{ $item['title'] }}</h4>
                                <p class="mt-1 text-label-md text-on-surface-variant">{{ $item['owner'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </section>
@endsection
