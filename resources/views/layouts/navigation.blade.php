@php
    $user = Auth::user();
    $navLinks = [['label' => 'Dashboard', 'href' => route('dashboard'), 'active' => request()->routeIs('dashboard')]];

    if ($user->isCandidate()) {
        $navLinks[] = ['label' => 'Jobs', 'href' => route('jobs.index'), 'active' => request()->is('jobs*')];
        $navLinks[] = ['label' => 'My applications', 'href' => url('/candidate/applications'), 'active' => request()->is('candidate/applications*')];
        $navLinks[] = ['label' => 'Timeline', 'href' => url('/candidate/timeline'), 'active' => request()->is('candidate/timeline*')];
        $navLinks[] = ['label' => 'Announcements', 'href' => route('candidate.announcements.index'), 'active' => request()->is('candidate/announcements*')];
        $navLinks[] = ['label' => 'My profile', 'href' => url('/candidate/profile'), 'active' => request()->is('candidate/profile*')];
    } elseif ($user->isRecruiter()) {
        $navLinks[] = ['label' => 'Job postings', 'href' => url('/recruiter/job-postings'), 'active' => request()->is('recruiter/job-postings*')];
        $navLinks[] = ['label' => 'Pending', 'href' => url('/recruiter/pending'), 'active' => request()->is('recruiter/pending*')];
        $navLinks[] = ['label' => 'Analytics', 'href' => url('/recruiter/analytics'), 'active' => request()->is('recruiter/analytics*')];
    } elseif ($user->isAdmin()) {
        $navLinks[] = ['label' => 'Companies', 'href' => url('/admin/companies'), 'active' => request()->is('admin/companies*')];
        $navLinks[] = ['label' => 'Users', 'href' => url('/admin/users'), 'active' => request()->is('admin/users*')];
        $navLinks[] = ['label' => 'Data requests', 'href' => url('/admin/data-requests'), 'active' => request()->is('admin/data-requests*')];
        $navLinks[] = ['label' => 'Support tickets', 'href' => url('/admin/support-tickets'), 'active' => request()->is('admin/support-tickets*')];
        $navLinks[] = ['label' => 'Audit log', 'href' => url('/admin/audit-log'), 'active' => request()->is('admin/audit-log*')];
    } elseif ($user->isPlacementOfficer()) {
        $navLinks[] = ['label' => 'Verification', 'href' => route('officer.verifications.index'), 'active' => request()->is('officer/verifications*')];
        $navLinks[] = ['label' => 'Announcements', 'href' => route('officer.announcements.index'), 'active' => request()->is('officer/announcements*')];
        $navLinks[] = ['label' => 'Reports', 'href' => route('officer.reports.index'), 'active' => request()->is('officer/reports*')];
    }
@endphp


<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-brand-700" />
                    </a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    @foreach ($navLinks as $link)
                        <x-nav-link :href="$link['href']" :active="$link['active']">
                            {{ $link['label'] }}
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-notification-bell />
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-600 bg-white hover:text-gray-900 focus:outline-none transition">
                            <div>{{ $user->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Account settings') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" aria-label="Toggle navigation menu" :aria-expanded="open.toString()" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @foreach ($navLinks as $link)
                <x-responsive-nav-link :href="$link['href']" :active="$link['active']">
                    {{ $link['label'] }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-900">{{ $user->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ $user->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Account settings') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>