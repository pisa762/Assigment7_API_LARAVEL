<aside
    class="fixed left-0 top-0 h-full z-40 hidden md:flex flex-col py-6 bg-surface-container-lowest dark:bg-inverse-surface w-[260px] border-r border-outline-variant">
    <div class="px-6 mb-10 flex items-center gap-3">
        <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-on-primary">
            <span class="material-symbols-outlined">rocket_launch</span>
        </div>
        <div>
            <h1 class="text-headline-md font-headline-md font-bold text-primary dark:text-inverse-primary">
                Enterprise OS</h1>
            <p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-semibold">Management Suite
            </p>
        </div>
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto custom-scrollbar px-2">
        <a class="{{ request()->routeIs('dashboard') ? 'bg-secondary-container dark:bg-secondary text-on-secondary-container dark:text-on-secondary before:absolute before:left-0 before:w-1 before:h-2/3 before:bg-primary before:rounded-full' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} flex items-center gap-3 rounded-lg px-4 py-3 relative transition"
            href="{{ route('dashboard') }}">
            <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
            <span class="font-label-md text-label-md">Overview</span>
        </a>

        <a class="{{ request()->routeIs('users-roles') ? 'bg-secondary-container dark:bg-secondary text-on-secondary-container dark:text-on-secondary before:absolute before:left-0 before:w-1 before:h-2/3 before:bg-primary before:rounded-full' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} flex items-center gap-3 rounded-lg px-4 py-3 relative transition"
            href="{{ route('users-roles') }}">
            <span class="material-symbols-outlined" data-icon="admin_panel_settings">admin_panel_settings</span>
            <span class="font-label-md text-label-md">Users & Roles</span>
        </a>

        <a class="{{ request()->routeIs('analytics-reports') ? 'bg-secondary-container dark:bg-secondary text-on-secondary-container dark:text-on-secondary before:absolute before:left-0 before:w-1 before:h-2/3 before:bg-primary before:rounded-full' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} flex items-center gap-3 rounded-lg px-4 py-3 relative transition"
            href="{{ route('analytics-reports') }}">
            <span class="material-symbols-outlined" data-icon="monitoring">monitoring</span>
            <span class="font-label-md text-label-md">Analytics</span>
        </a>

        <a class="{{ request()->routeIs('approvals') ? 'bg-secondary-container dark:bg-secondary text-on-secondary-container dark:text-on-secondary before:absolute before:left-0 before:w-1 before:h-2/3 before:bg-primary before:rounded-full' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} flex items-center gap-3 rounded-lg px-4 py-3 relative transition"
            href="{{ route('approvals') }}">
            <span class="material-symbols-outlined" data-icon="approval_delegation">approval_delegation</span>
            <span class="font-label-md text-label-md">Approvals</span>
        </a>

        <a class="{{ request()->routeIs('projects-operations') ? 'bg-secondary-container dark:bg-secondary text-on-secondary-container dark:text-on-secondary before:absolute before:left-0 before:w-1 before:h-2/3 before:bg-primary before:rounded-full' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} flex items-center gap-3 rounded-lg px-4 py-3 relative transition"
            href="{{ route('projects-operations') }}">
            <span class="material-symbols-outlined" data-icon="workspaces">workspaces</span>
            <span class="font-label-md text-label-md">Operations</span>
        </a>

        <a class="{{ request()->routeIs('system-settings') ? 'bg-secondary-container dark:bg-secondary text-on-secondary-container dark:text-on-secondary before:absolute before:left-0 before:w-1 before:h-2/3 before:bg-primary before:rounded-full' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} flex items-center gap-3 rounded-lg px-4 py-3 relative transition"
            href="{{ route('system-settings') }}">
            <span class="material-symbols-outlined" data-icon="settings">settings</span>
            <span class="font-label-md text-label-md">Settings</span>
        </a>

        <a class="{{ request()->routeIs('audit-logs') ? 'bg-secondary-container dark:bg-secondary text-on-secondary-container dark:text-on-secondary before:absolute before:left-0 before:w-1 before:h-2/3 before:bg-primary before:rounded-full' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }} flex items-center gap-3 rounded-lg px-4 py-3 relative transition"
            href="{{ route('audit-logs') }}">
            <span class="material-symbols-outlined" data-icon="manage_search">manage_search</span>
            <span class="font-label-md text-label-md">Audit Logs</span>
        </a>

    </nav>

</aside>
