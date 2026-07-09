@extends('layouts.app')

@section('content')
    <section class="space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="flex items-center gap-2 text-label-md font-label-md uppercase tracking-widest text-primary">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    Enterprise command center
                </div>
                <h2 class="mt-2 text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-surface">
                    Operations Dashboard
                </h2>
                <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">
                    Monitor system health, workflow throughput, financial exposure, and pending business approvals from one executive view.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex h-10 items-center gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest px-4 text-label-md font-label-md text-on-surface transition hover:bg-surface-container">
                    <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                    Q3 Snapshot
                </button>
                <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-label-md font-label-md text-on-primary transition hover:bg-on-primary-fixed-variant">
                    <span class="material-symbols-outlined text-[20px]">download</span>
                    Export Report
                </button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-label-md font-label-md text-on-surface-variant">Revenue Pipeline</p>
                        <p class="mt-3 text-[30px] font-bold leading-9 text-on-surface">$18.4M</p>
                    </div>
                    <span class="material-symbols-outlined rounded-lg bg-secondary-container p-2 text-primary">payments</span>
                </div>
                <div class="mt-4 flex items-center gap-2 text-label-md font-label-md text-[#0f7a43]">
                    <span class="material-symbols-outlined text-[18px]">trending_up</span>
                    12.8% above plan
                </div>
            </article>

            <article class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-label-md font-label-md text-on-surface-variant">Active Workflows</p>
                        <p class="mt-3 text-[30px] font-bold leading-9 text-on-surface">1,284</p>
                    </div>
                    <span class="material-symbols-outlined rounded-lg bg-tertiary-fixed p-2 text-tertiary">account_tree</span>
                </div>
                <div class="mt-4 flex items-center gap-2 text-label-md font-label-md text-tertiary">
                    <span class="material-symbols-outlined text-[18px]">schedule</span>
                    42 need attention
                </div>
            </article>

            <article class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-label-md font-label-md text-on-surface-variant">SLA Compliance</p>
                        <p class="mt-3 text-[30px] font-bold leading-9 text-on-surface">98.6%</p>
                    </div>
                    <span class="material-symbols-outlined rounded-lg bg-[#d9f7e8] p-2 text-[#0f7a43]">shield</span>
                </div>
                <div class="mt-4 flex items-center gap-2 text-label-md font-label-md text-[#0f7a43]">
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    Stable across regions
                </div>
            </article>

            <article class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-label-md font-label-md text-on-surface-variant">Risk Alerts</p>
                        <p class="mt-3 text-[30px] font-bold leading-9 text-on-surface">17</p>
                    </div>
                    <span class="material-symbols-outlined rounded-lg bg-error-container p-2 text-error">warning</span>
                </div>
                <div class="mt-4 flex items-center gap-2 text-label-md font-label-md text-error">
                    <span class="material-symbols-outlined text-[18px]">priority_high</span>
                    3 high priority
                </div>
            </article>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.35fr)_minmax(360px,0.65fr)]">
            <section class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Operational Throughput</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Completed transactions by business function</p>
                    </div>
                    <div class="inline-flex w-fit rounded-lg border border-outline-variant bg-surface-container-low p-1">
                        <button class="rounded-md bg-surface-container-lowest px-3 py-1.5 text-label-md font-label-md text-primary shadow-sm">Week</button>
                        <button class="rounded-md px-3 py-1.5 text-label-md font-label-md text-on-surface-variant">Month</button>
                        <button class="rounded-md px-3 py-1.5 text-label-md font-label-md text-on-surface-variant">Year</button>
                    </div>
                </div>

                <div class="mt-6 grid h-[310px] grid-cols-7 items-end gap-3 border-b border-l border-outline-variant pl-4">
                    @foreach ([
                        ['label' => 'Mon', 'value' => '64%', 'color' => 'bg-primary'],
                        ['label' => 'Tue', 'value' => '78%', 'color' => 'bg-primary'],
                        ['label' => 'Wed', 'value' => '52%', 'color' => 'bg-primary'],
                        ['label' => 'Thu', 'value' => '86%', 'color' => 'bg-primary'],
                        ['label' => 'Fri', 'value' => '71%', 'color' => 'bg-primary'],
                        ['label' => 'Sat', 'value' => '44%', 'color' => 'bg-secondary'],
                        ['label' => 'Sun', 'value' => '38%', 'color' => 'bg-secondary'],
                    ] as $bar)
                        <div class="flex h-full flex-col justify-end gap-2">
                            <div class="relative flex flex-1 items-end">
                                <div class="{{ $bar['color'] }} w-full rounded-t-lg" style="height: {{ $bar['value'] }}"></div>
                            </div>
                            <span class="pb-2 text-center text-label-md font-label-md text-on-surface-variant">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Service Health</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Core platform availability</p>
                    </div>
                    <span class="rounded-full bg-[#d9f7e8] px-3 py-1 text-label-md font-label-md text-[#0f7a43]">Live</span>
                </div>

                <div class="mt-6 space-y-4">
                    @foreach ([
                        ['name' => 'Identity Access', 'state' => 'Healthy', 'load' => '92%', 'color' => 'bg-[#0f7a43]'],
                        ['name' => 'Finance Ledger', 'state' => 'Healthy', 'load' => '88%', 'color' => 'bg-[#0f7a43]'],
                        ['name' => 'Procurement API', 'state' => 'Degraded', 'load' => '63%', 'color' => 'bg-tertiary'],
                        ['name' => 'Data Warehouse', 'state' => 'Healthy', 'load' => '81%', 'color' => 'bg-primary'],
                    ] as $service)
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <span class="text-body-md font-semibold text-on-surface">{{ $service['name'] }}</span>
                                <span class="text-label-md font-label-md text-on-surface-variant">{{ $service['state'] }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-surface-container-high">
                                <div class="{{ $service['color'] }} h-2 rounded-full" style="width: {{ $service['load'] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1 lg:col-span-2">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Executive Approvals</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Items waiting for decision</p>
                    </div>
                    <button class="inline-flex h-9 items-center gap-2 rounded-lg border border-outline-variant px-3 text-label-md font-label-md text-on-surface hover:bg-surface-container">
                        <span class="material-symbols-outlined text-[18px]">filter_list</span>
                        Filter
                    </button>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[680px] text-left">
                        <thead>
                            <tr class="border-b border-outline-variant text-label-md font-label-md text-on-surface-variant">
                                <th class="py-3 pr-4">Request</th>
                                <th class="py-3 pr-4">Owner</th>
                                <th class="py-3 pr-4">Value</th>
                                <th class="py-3 pr-4">Due</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant text-body-md">
                            @foreach ([
                                ['request' => 'Cloud contract renewal', 'owner' => 'Infrastructure', 'value' => '$428K', 'due' => 'Today', 'status' => 'Legal review', 'tone' => 'bg-tertiary-fixed text-tertiary'],
                                ['request' => 'APAC hiring allocation', 'owner' => 'People Ops', 'value' => '$1.2M', 'due' => 'Jul 05', 'status' => 'Finance ready', 'tone' => 'bg-secondary-container text-primary'],
                                ['request' => 'Vendor risk exception', 'owner' => 'Security', 'value' => '$86K', 'due' => 'Jul 08', 'status' => 'Risk review', 'tone' => 'bg-error-container text-error'],
                                ['request' => 'Warehouse automation', 'owner' => 'Operations', 'value' => '$690K', 'due' => 'Jul 11', 'status' => 'Board pack', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                            ] as $approval)
                                <tr>
                                    <td class="py-4 pr-4 font-semibold text-on-surface">{{ $approval['request'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $approval['owner'] }}</td>
                                    <td class="py-4 pr-4 font-semibold text-on-surface">{{ $approval['value'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $approval['due'] }}</td>
                                    <td class="py-4">
                                        <span class="{{ $approval['tone'] }} rounded-full px-3 py-1 text-label-md font-label-md">{{ $approval['status'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <h3 class="text-headline-md font-headline-md text-on-surface">Regional Workload</h3>
                <p class="mt-1 text-body-md text-on-surface-variant">Open cases by operating region</p>

                <div class="mt-5 space-y-4">
                    @foreach ([
                        ['region' => 'North America', 'count' => 412, 'width' => '84%'],
                        ['region' => 'Europe', 'count' => 296, 'width' => '61%'],
                        ['region' => 'Asia Pacific', 'count' => 338, 'width' => '72%'],
                        ['region' => 'Latin America', 'count' => 124, 'width' => '31%'],
                    ] as $region)
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-body-md font-semibold text-on-surface">{{ $region['region'] }}</span>
                                <span class="text-label-md font-label-md text-on-surface-variant">{{ $region['count'] }}</span>
                            </div>
                            <div class="mt-2 h-2 rounded-full bg-surface-container-high">
                                <div class="h-2 rounded-full bg-primary" style="width: {{ $region['width'] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </section>
@endsection


