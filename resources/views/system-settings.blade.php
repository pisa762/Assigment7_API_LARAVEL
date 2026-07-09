@extends('layouts.app')

@section('content')
    <style>
        @keyframes settings-rise {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes settings-pulse {
            0%, 100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.06);
            }
        }

        .settings-rise {
            animation: settings-rise 520ms ease-out both;
        }

        .settings-pulse {
            animation: settings-pulse 2.4s ease-in-out infinite;
        }
    </style>

    <section class="space-y-6">
        <div class="settings-rise flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <div class="flex items-center gap-2 text-label-md font-label-md uppercase tracking-widest text-primary">
                    <span class="material-symbols-outlined text-[18px]">settings</span>
                    Platform administration
                </div>
                <h2 class="mt-2 text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-surface">
                    System Settings
                </h2>
                <p class="mt-2 max-w-2xl text-body-md text-on-surface-variant">
                    Configure company profile, security policies, integrations, notification rules, and runtime controls.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button class="inline-flex h-10 items-center gap-2 rounded-lg border border-outline-variant bg-surface-container-lowest px-4 text-label-md font-label-md text-on-surface transition duration-200 hover:-translate-y-0.5 hover:bg-surface-container hover:shadow-md">
                    <span class="material-symbols-outlined text-[20px]">history</span>
                    Change Log
                </button>
                <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-label-md font-label-md text-on-primary transition duration-200 hover:-translate-y-0.5 hover:bg-on-primary-fixed-variant hover:shadow-lg">
                    <span class="material-symbols-outlined text-[20px]">save</span>
                    Save Changes
                </button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Security Score', 'value' => '94%', 'meta' => 'Strong posture', 'icon' => 'shield_lock', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]', 'delay' => '0ms'],
                ['label' => 'Connected Apps', 'value' => '18', 'meta' => '2 need renewal', 'icon' => 'hub', 'tone' => 'bg-secondary-container text-primary', 'delay' => '80ms'],
                ['label' => 'Policy Updates', 'value' => '6', 'meta' => 'Pending publish', 'icon' => 'policy', 'tone' => 'bg-tertiary-fixed text-tertiary', 'delay' => '160ms'],
                ['label' => 'System Alerts', 'value' => '3', 'meta' => '1 critical notice', 'icon' => 'notification_important', 'tone' => 'bg-error-container text-error', 'delay' => '240ms'],
            ] as $metric)
                <article class="settings-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1 transition duration-200 hover:-translate-y-1 hover:shadow-xl" style="animation-delay: {{ $metric['delay'] }}">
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

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.1fr)_minmax(420px,0.9fr)]">
            <section class="settings-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 280ms">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Company Profile</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Organization identity and operational defaults</p>
                    </div>
                    <span class="settings-pulse material-symbols-outlined rounded-lg bg-secondary-container p-2 text-primary">domain</span>
                </div>

                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <label class="block">
                        <span class="text-label-md font-label-md text-on-surface-variant">Company Name</span>
                        <input class="mt-2 h-10 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-body-md text-on-surface outline-none transition focus:ring-2 focus:ring-primary/20" type="text" value="Enterprise OS Group">
                    </label>
                    <label class="block">
                        <span class="text-label-md font-label-md text-on-surface-variant">Primary Region</span>
                        <select class="mt-2 h-10 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-body-md text-on-surface outline-none transition focus:ring-2 focus:ring-primary/20">
                            <option>Asia Pacific</option>
                            <option>North America</option>
                            <option>Europe</option>
                            <option>Global</option>
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-label-md font-label-md text-on-surface-variant">Default Currency</span>
                        <select class="mt-2 h-10 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-body-md text-on-surface outline-none transition focus:ring-2 focus:ring-primary/20">
                            <option>USD</option>
                            <option>THB</option>
                            <option>EUR</option>
                            <option>JPY</option>
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-label-md font-label-md text-on-surface-variant">Fiscal Year Start</span>
                        <select class="mt-2 h-10 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-body-md text-on-surface outline-none transition focus:ring-2 focus:ring-primary/20">
                            <option>January</option>
                            <option>April</option>
                            <option>July</option>
                            <option>October</option>
                        </select>
                    </label>
                </div>
            </section>

            <section class="settings-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 360ms">
                <h3 class="text-headline-md font-headline-md text-on-surface">Security Policies</h3>
                <p class="mt-1 text-body-md text-on-surface-variant">Authentication, session, and compliance controls</p>

                <div class="mt-5 space-y-3">
                    @foreach ([
                        ['title' => 'Require multi-factor authentication', 'meta' => 'Applies to all employees and contractors', 'enabled' => true, 'icon' => 'enhanced_encryption'],
                        ['title' => 'Auto-lock inactive sessions', 'meta' => 'Locks sessions after 15 minutes', 'enabled' => true, 'icon' => 'lock_clock'],
                        ['title' => 'Allow external sharing', 'meta' => 'Restricted to approved vendor domains', 'enabled' => false, 'icon' => 'ios_share'],
                        ['title' => 'Privileged access approval', 'meta' => 'Requires manager and security approval', 'enabled' => true, 'icon' => 'admin_panel_settings'],
                    ] as $policy)
                        <div class="flex items-center gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-4 transition duration-200 hover:-translate-y-0.5 hover:bg-surface-container-lowest hover:shadow-md">
                            <span class="material-symbols-outlined rounded-lg bg-surface-container-lowest p-2 text-primary">{{ $policy['icon'] }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-on-surface">{{ $policy['title'] }}</p>
                                <p class="mt-1 text-label-md text-on-surface-variant">{{ $policy['meta'] }}</p>
                            </div>
                            <button class="{{ $policy['enabled'] ? 'bg-primary' : 'bg-outline-variant' }} relative h-6 w-11 rounded-full transition duration-200">
                                <span class="{{ $policy['enabled'] ? 'translate-x-5' : 'translate-x-1' }} absolute top-1 h-4 w-4 rounded-full bg-white transition duration-200"></span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="settings-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1 lg:col-span-2" style="animation-delay: 440ms">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-headline-md font-headline-md text-on-surface">Integration Health</h3>
                        <p class="mt-1 text-body-md text-on-surface-variant">Connected systems, sync status, and credential expiry</p>
                    </div>
                    <button class="inline-flex h-9 items-center gap-2 rounded-lg border border-outline-variant px-3 text-label-md font-label-md text-on-surface transition hover:bg-surface-container">
                        <span class="material-symbols-outlined text-[18px]">add_link</span>
                        Add
                    </button>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[720px] text-left">
                        <thead>
                            <tr class="border-b border-outline-variant text-label-md font-label-md text-on-surface-variant">
                                <th class="py-3 pr-4">Integration</th>
                                <th class="py-3 pr-4">Owner</th>
                                <th class="py-3 pr-4">Last Sync</th>
                                <th class="py-3 pr-4">Credential</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant text-body-md">
                            @foreach ([
                                ['name' => 'Microsoft Entra ID', 'owner' => 'Security', 'sync' => '4 min ago', 'credential' => 'Valid 82 days', 'status' => 'Healthy', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]', 'icon' => 'verified_user'],
                                ['name' => 'SAP Finance', 'owner' => 'Finance Tech', 'sync' => '18 min ago', 'credential' => 'Valid 34 days', 'status' => 'Healthy', 'tone' => 'bg-[#d9f7e8] text-[#0f7a43]', 'icon' => 'account_balance'],
                                ['name' => 'ServiceNow', 'owner' => 'Operations', 'sync' => '1 hr ago', 'credential' => 'Valid 12 days', 'status' => 'Renew soon', 'tone' => 'bg-tertiary-fixed text-tertiary', 'icon' => 'support_agent'],
                                ['name' => 'Data Warehouse', 'owner' => 'Platform', 'sync' => 'Paused', 'credential' => 'Valid 91 days', 'status' => 'Paused', 'tone' => 'bg-error-container text-error', 'icon' => 'database'],
                            ] as $integration)
                                <tr class="transition hover:bg-surface-container-low">
                                    <td class="py-4 pr-4">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined rounded-lg bg-secondary-container p-2 text-primary">{{ $integration['icon'] }}</span>
                                            <span class="font-semibold text-on-surface">{{ $integration['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $integration['owner'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $integration['sync'] }}</td>
                                    <td class="py-4 pr-4 text-on-surface-variant">{{ $integration['credential'] }}</td>
                                    <td class="py-4">
                                        <span class="{{ $integration['tone'] }} rounded-full px-3 py-1 text-label-md font-label-md">{{ $integration['status'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="settings-rise rounded-lg border border-outline-variant bg-surface-container-lowest p-5 surface-elevation-1" style="animation-delay: 520ms">
                <h3 class="text-headline-md font-headline-md text-on-surface">Notification Rules</h3>
                <p class="mt-1 text-body-md text-on-surface-variant">Delivery channels by event type</p>

                <div class="mt-5 space-y-3">
                    @foreach ([
                        ['name' => 'Approval escalations', 'channel' => 'Email + In-app', 'icon' => 'approval_delegation'],
                        ['name' => 'Security alerts', 'channel' => 'SMS + Email', 'icon' => 'security'],
                        ['name' => 'System maintenance', 'channel' => 'In-app banner', 'icon' => 'construction'],
                        ['name' => 'Report delivery', 'channel' => 'Email digest', 'icon' => 'summarize'],
                    ] as $rule)
                        <div class="flex items-start gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-3 transition duration-200 hover:-translate-y-0.5 hover:bg-surface-container-lowest hover:shadow-md">
                            <span class="material-symbols-outlined rounded-lg bg-surface-container-lowest p-2 text-primary">{{ $rule['icon'] }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-on-surface">{{ $rule['name'] }}</p>
                                <p class="mt-1 text-label-md text-on-surface-variant">{{ $rule['channel'] }}</p>
                            </div>
                            <button class="rounded-lg p-2 text-on-surface-variant transition hover:bg-surface-container-high hover:text-on-surface">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </section>
@endsection
