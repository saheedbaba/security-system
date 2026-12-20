<div class="w-64 bg-gray-900 text-white min-h-screen">

    <!-- Logo -->
    <div class="p-4 text-lg font-bold border-b border-gray-700">
        Marshal Security
    </div>

    <ul class="mt-6 space-y-1 text-sm">

        <!-- Dashboard -->
        <li>
            <a href="{{ route('dashboard') }}"
               class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}">
                Dashboard
            </a>
        </li>

        <!-- User Management -->
        @can('manage users')
        <li>
            <a href="{{ route('admin.users.index') }}"
               class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('admin.users.*') ? 'bg-gray-700' : '' }}">
                Users
            </a>
        </li>
        @endcan

        <!-- Guards -->
        @can('manage guards')
        <li>
            <a href="{{ route('admin.guards.index') }}"
               class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('admin.guards.*') ? 'bg-gray-700' : '' }}">
                Guards
            </a>
        </li>
        <li>
            <a href="{{ route('admin.fingerprint.identify.page') }}"
               class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('admin.fingerprint.*') ? 'bg-gray-700' : '' }}">
                Fingerprint Identification
            </a>
        </li>
        <li>
            <a href="{{ route('admin.fingerprint.records.page') }}"
               class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('admin.fingerprint.records.*') ? 'bg-gray-700' : '' }}">
                Fingerprint Records
            </a>
        </li>
        @endcan

        <!-- Vetting -->
        @can('manage vetting')
        <li>
            <a href="{{ route('admin.guards.vetting.index') }}" class="block px-4 py-2 hover:bg-gray-700">
                Vetting Dashboard
            </a>
        </li>
        @endcan

        <!-- Deployment -->
        @can('manage deployments')
        <li>
            <a href="{{ route('admin.guards.approval.dashboard') }}"
               class="block px-4 py-2 hover:bg-gray-700">
                Guard Approvals
            </a>
        </li>
        <li>
            <a href="{{ route('admin.guards.deployment') }}" class="block px-4 py-2 hover:bg-gray-700">
                Guard Deployment
            </a>
        </li>
        <li>
            <a href="{{ route('admin.guards.bulk.assignment.form') }}" class="block px-4 py-2 hover:bg-gray-700">
                Bulk Guard Deployments
            </a>
        </li>
        <li>
            <a href="{{ route('admin.guards.active') }}" class="block px-4 py-2 hover:bg-gray-700">
                Active Guards
            </a>
        </li>
        <li>
            <a href="{{ route('admin.guards.deployments') }}"
               class="block px-4 py-2 hover:bg-gray-700">
                Deployment
            </a>
        </li>
        <li>
            <a href="{{ route('admin.pending.resume') }}"
            class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('admin.pending.resume') ? 'bg-gray-700' : '' }}">
                Resume Monitoring
            </a>
        </li>
        <li>
            <a href="{{ route('admin.guards.cover.duties') }}"
               class="block px-4 py-2 hover:bg-gray-700">
                Cover Duty
            </a>
        </li>
        <li>
            <a href="{{ route('admin.deployments.completed') }}"
            class="block px-4 py-2 hover:bg-gray-700">
                Completed Deployments
            </a>
        </li>
        @endcan

        <!-- Clients -->
        @can('manage clients')
        <li>
            <a href="{{ route('admin.clients.index') }}"
               class="block px-4 py-2 hover:bg-gray-700">
                Clients
            </a>
        </li>
        <li>
            <a href="{{ route('admin.client-sites.index') }}" 
                class="block px-4 py-2 hover:bg-gray-700">
                Client Sites
            </a>
        </li>
        <li>
            <a href="{{ route('admin.surveys.index') }}"
               class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('admin.surveys.*') ? 'bg-gray-700' : '' }}">
                Surveys
            </a>
        </li>
        @endcan

        <!-- Reports -->
        @can('view reports')
        <li>
            <a href="{{--{{ route('admin.reports.index') }}--}}"
               class="block px-4 py-2 hover:bg-gray-700">
                Reports
            </a>
        </li>
        @endcan

        <!-- Divider -->
        <div class="border-t border-gray-700 my-4"></div>

        <!-- Access Control (IMPORTANT) -->
        @can('manage roles')
        <li class="px-4 text-gray-400 uppercase text-xs mt-2">
            Access Control
        </li>

        <li>
            <a href="{{ route('admin.roles.index') }}"
               class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('admin.roles.*') ? 'bg-gray-700' : '' }}">
                Roles
            </a>
        </li>

        <li>
            <a href="{{ route('admin.permissions.index') }}"
               class="block px-4 py-2 hover:bg-gray-700 {{ request()->routeIs('admin.permissions.*') ? 'bg-gray-700' : '' }}">
                Permissions
            </a>
        </li>
        @endcan

    </ul>

</div>