@extends('layouts.app')

@section('content')
    <section class="space-y-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <div class="flex items-center gap-2 text-label-md font-label-md uppercase tracking-widest text-primary">
                    <span class="material-symbols-outlined text-[18px]">monitoring</span>
                    Business intelligence
                </div>
                <h2 class="mt-2 text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-surface">
                    Analytics & Reports
                </h2>
                <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">
                    Track enterprise performance, compare operating trends, schedule reports, and export decision-ready data.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex h-10 items-center gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest px-4 text-label-md font-label-md text-on-surface transition hover:bg-surface-container">
                    <span class="material-symbols-outlined text-[20px]">date_range</span>
                    Last 30 Days
                </button>
                <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-label-md font-label-md text-on-primary transition hover:bg-on-primary-fixed-variant">
                    <span class="material-symbols-outlined text-[20px]">add_chart</span>
                    Create Report
                </button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Gross Revenue', 'value' => '$42.8M', 'meta' => '+9.4% vs previous period', 'icon' => 'query_stats', 'tone' => 'bg-secondary-container text-primary'],
                ['label' => 'Operating Margin', 'value' => '31.6%', 'meta' => '+2.1 points improved', 'icon' => 'show_chart', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                ['label' => 'Open Reports', 'value' => '128', 'meta' => '24 scheduled this week', 'icon' => 'summarize', 'tone' => 'bg-tertiary-fixed text-tertiary'],
                ['label' => 'Data Quality', 'value' => '99.1%', 'meta' => '6 validation warnings', 'icon' => 'database', 'tone' => 'bg-error-container text-error'],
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

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.35fr)_minmax(360px,0.65fr)]">
            <section class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Performance Trend</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Revenue, cost, and net performance by month</p>
                    </div>
                    <div class="inline-flex w-fit rounded-lg border border-outline-variant bg-surface-container-low p-1">
                        <button class="rounded-md bg-surface-container-lowest px-3 py-1.5 text-label-md font-label-md text-primary shadow-sm">Revenue</button>
                        <button class="rounded-md px-3 py-1.5 text-label-md font-label-md text-on-surface-variant">Cost</button>
                        <button class="rounded-md px-3 py-1.5 text-label-md font-label-md text-on-surface-variant">Net</button>
                    </div>
                </div>

                <div class="mt-6 grid h-[320px] grid-cols-6 items-end gap-4 border-b border-l border-outline-variant pl-4">
                    @foreach ([
                        ['label' => 'Jan', 'revenue' => '56%', 'cost' => '38%'],
                        ['label' => 'Feb', 'revenue' => '64%', 'cost' => '42%'],
                        ['label' => 'Mar', 'revenue' => '72%', 'cost' => '46%'],
                        ['label' => 'Apr', 'revenue' => '68%', 'cost' => '44%'],
                        ['label' => 'May', 'revenue' => '83%', 'cost' => '51%'],
                        ['label' => 'Jun', 'revenue' => '91%', 'cost' => '57%'],
                    ] as $month)
                        <div class="flex h-full flex-col justify-end gap-2">
                            <div class="flex flex-1 items-end justify-center gap-2">
                                <div class="w-full max-w-[38px] rounded-t-lg bg-primary" style="height: {{ $month['revenue'] }}"></div>
                                <div class="w-full max-w-[38px] rounded-t-lg bg-tertiary" style="height: {{ $month['cost'] }}"></div>
                            </div>
                            <span class="pb-2 text-center text-label-md font-label-md text-on-surface-variant">{{ $month['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex flex-wrap gap-4 text-label-md font-label-md text-on-surface-variant">
                    <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-primary"></span>Revenue</span>
                    <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-tertiary"></span>Cost</span>
                </div>
            </section>

            <section class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Report Builder</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Generate a focused report pack</p>
                    </div>
                    <span class="material-symbols-outlined rounded-lg bg-secondary-container p-2 text-primary">dashboard_customize</span>
                </div>

                <div class="mt-5 space-y-4">
                    <label class="block">
                        <span class="text-label-md font-label-md text-on-surface-variant">Report Type</span>
                        <select class="mt-2 h-10 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-body-md text-on-surface outline-none focus:ring-2 focus:ring-primary/20">
                            <option>Executive Summary</option>
                            <option>Financial Performance</option>
                            <option>Operations Scorecard</option>
                            <option>Risk & Compliance</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="text-label-md font-label-md text-on-surface-variant">Business Unit</span>
                        <select class="mt-2 h-10 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-body-md text-on-surface outline-none focus:ring-2 focus:ring-primary/20">
                            <option>All Business Units</option>
                            <option>Finance</option>
                            <option>Operations</option>
                            <option>Security</option>
                        </select>
                    </label>

                    <div>
                        <span class="text-label-md font-label-md text-on-surface-variant">Format</span>
                        <div class="mt-2 grid grid-cols-3 gap-2">
                            <button class="rounded-lg bg-primary px-3 py-2 text-label-md font-label-md text-on-primary">PDF</button>
                            <button class="rounded-lg border border-outline-variant px-3 py-2 text-label-md font-label-md text-on-surface hover:bg-surface-container">XLSX</button>
                            <button class="rounded-lg border border-outline-variant px-3 py-2 text-label-md font-label-md text-on-surface hover:bg-surface-container">CSV</button>
                        </div>
                    </div>

                    <button class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 text-label-md font-label-md text-on-primary transition hover:bg-on-primary-fixed-variant">
                        <span class="material-symbols-outlined text-[20px]">play_arrow</span>
                        Generate Report
                    </button>
                </div>
            </section>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1 lg:col-span-2">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Scheduled Reports</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Recurring report jobs and delivery owners</p>
                    </div>
                    <button class="inline-flex h-9 items-center gap-2 rounded-lg border border-outline-variant px-3 text-label-md font-label-md text-on-surface hover:bg-surface-container">
                        <span class="material-symbols-outlined text-[18px]">schedule</span>
                        Schedule
                    </button>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[720px] text-left">
                        <thead>
                            <tr class="border-b border-outline-variant text-label-md font-label-md text-on-surface-variant">
                                <th class="py-3 pr-4">Report</th>
                                <th class="py-3 pr-4">Owner</th>
                                <th class="py-3 pr-4">Frequency</th>
                                <th class="py-3 pr-4">Next Run</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant text-body-md">
                            @foreach ([
                                ['report' => 'Board Performance Pack', 'owner' => 'Executive Office', 'freq' => 'Monthly', 'next' => 'Jul 05, 08:00', 'status' => 'Ready', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                                ['report' => 'Finance Close Summary', 'owner' => 'Finance', 'freq' => 'Weekly', 'next' => 'Jul 03, 18:00', 'status' => 'Queued', 'tone' => 'bg-secondary-container text-primary'],
                                ['report' => 'SLA Compliance Digest', 'owner' => 'Operations', 'freq' => 'Daily', 'next' => 'Tomorrow, 06:00', 'status' => 'Ready', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]'],
                                ['report' => 'Risk Exception Review', 'owner' => 'Security', 'freq' => 'Weekly', 'next' => 'Jul 07, 09:00', 'status' => 'Needs data', 'tone' => 'bg-error-container text-error'],
                            ] as $scheduled)
                                <tr>
                                    <td class="py-4 pr-4 font-semibold text-on-surface">{{ $scheduled['report'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $scheduled['owner'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $scheduled['freq'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $scheduled['next'] }}</td>
                                    <td class="py-4">
                                        <span class="{{ $scheduled['tone'] }} rounded-full px-3 py-1 text-label-md font-label-md">{{ $scheduled['status'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1">
                <h3 class="text-headline-md font-headline-md text-on-surface">Recent Exports</h3>
                <p class="mt-1 text-body-md text-on-surface-variant">Latest completed downloads</p>

                <div class="mt-5 space-y-3">
                    @foreach ([
                        ['name' => 'Q3 Executive Summary.pdf', 'meta' => 'Downloaded by Alex Sterling', 'icon' => 'picture_as_pdf'],
                        ['name' => 'SLA Detail.xlsx', 'meta' => 'Shared with Operations', 'icon' => 'table_chart'],
                        ['name' => 'Access Review.csv', 'meta' => 'Generated by Security', 'icon' => 'csv'],
                        ['name' => 'Revenue Forecast.pdf', 'meta' => 'Downloaded by Finance', 'icon' => 'picture_as_pdf'],
                    ] as $export)
                        <div class="flex items-start gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-3">
                            <span class="material-symbols-outlined rounded-lg bg-surface-container-lowest p-2 text-primary">{{ $export['icon'] }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-on-surface">{{ $export['name'] }}</p>
                                <p class="mt-1 text-label-md text-on-surface-variant">{{ $export['meta'] }}</p>
                            </div>
                            <button class="rounded-lg p-2 text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface">
                                <span class="material-symbols-outlined text-[20px]">download</span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </section>
@endsection
