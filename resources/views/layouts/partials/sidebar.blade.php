@php
    $isActive = fn (string $prefix) => request()->is($prefix) || request()->is($prefix.'/*');
    $groupActive = function (array $prefixes) use ($isActive): bool {
        foreach ($prefixes as $prefix) {
            if ($isActive($prefix)) {
                return true;
            }
        }

        return false;
    };
    $authUser = auth()->user();
    $can = fn (string $module, string $action = 'view'): bool => (bool) $authUser?->allows($module, $action);
    $reviewingComplaints = $can('complaints')
        ? \App\Models\Complaint::query()->where('status', \App\Enums\ComplaintStatus::Reviewing)->count()
        : 0;
    $reviewingParticipations = $can('participations')
        ? \App\Models\Participation::query()->where('status', \App\Enums\ParticipationStatus::Reviewing)->count()
        : 0;
    $reviewingSuggestions = $can('suggestions')
        ? \App\Models\Suggestion::query()->where('status', \App\Enums\SuggestionStatus::Reviewing)->count()
        : 0;
@endphp

<div class="app-menu navbar-menu">
    <div class="navbar-brand-box">
        <a href="{{ route('dashboard') }}" class="sidebar-brand-link">
            <span class="sidebar-brand">
                <span class="sidebar-brand-line">{{ __('header.sidebar_brand_line1') }}</span>
                <span class="sidebar-brand-line is-emphasis">{{ __('header.sidebar_brand_line2') }}</span>
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
        <div class="vertical-menu-btn-wrapper header-item vertical-icon">
            <button type="button" class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger shadow hamburger-icon" id="topnav-hamburger-icon">
                <i class="bx bx-chevrons-right"></i>
                <i class="bx bx-chevrons-left"></i>
            </button>
        </div>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>

            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>{{ __('sidebar.menu') }}</span></li>

                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bx bx-home-alt"></i> <span>{{ __('sidebar.dashboard') }}</span>
                    </a>
                </li>

                {{-- مناطق --}}
                @if ($can('districts', 'view') || $can('districts', 'create'))
                <li class="nav-item">
                    <a href="#sidebarDistricts" class="nav-link menu-link {{ $isActive('districts') ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $isActive('districts') ? 'true' : 'false' }}"
                       aria-controls="sidebarDistricts">
                        <i class="bx bx-map-alt"></i> <span>{{ __('sidebar.districts') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $isActive('districts') ? 'show' : '' }}" id="sidebarDistricts">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('districts', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('districts.create') }}" class="nav-link {{ request()->routeIs('districts.create') ? 'active' : '' }}">{{ __('sidebar.districts_create') }}</a>
                            </li>
                            @endif
                            @if ($can('districts', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('districts.index') }}" class="nav-link {{ request()->routeIs('districts.index') ? 'active' : '' }}">{{ __('sidebar.districts_list') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if ($can('planning-areas', 'view'))
                <li class="nav-item">
                    <a href="{{ route('planning-areas.index') }}" class="nav-link menu-link {{ $isActive('planning-areas') ? 'active' : '' }}">
                        <i class="bx bx-map"></i> <span>{{ __('sidebar.planning_areas') }}</span>
                    </a>
                </li>
                @endif

                {{-- نرخ‌نامه‌ها: نرخ‌های محاسبه صفایی و جواز صنفی در اپ --}}
                @php $tariffsOpen = $groupActive(['tariff-settings', 'safaei-zones', 'jawaz-groups', 'jawaz-trades']); @endphp
                @if ($can('tariff-settings') || $can('safaei-zones') || $can('jawaz-groups') || $can('jawaz-trades'))
                <li class="nav-item">
                    <a href="#sidebarTariffs" class="nav-link menu-link {{ $tariffsOpen ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $tariffsOpen ? 'true' : 'false' }}"
                       aria-controls="sidebarTariffs">
                        <i class="bx bx-calculator"></i> <span>{{ __('sidebar.tariffs') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $tariffsOpen ? 'show' : '' }}" id="sidebarTariffs">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('tariff-settings'))
                            <li class="nav-item">
                                <a href="{{ route('tariff-settings.index') }}" class="nav-link {{ request()->routeIs('tariff-settings.*') ? 'active' : '' }}">{{ __('sidebar.tariff_settings') }}</a>
                            </li>
                            @endif
                            @if ($can('safaei-zones'))
                            <li class="nav-item">
                                <a href="{{ route('safaei-zones.index') }}" class="nav-link {{ request()->routeIs('safaei-zones.*') ? 'active' : '' }}">{{ __('sidebar.safaei_zones') }}</a>
                            </li>
                            @endif
                            @if ($can('jawaz-trades'))
                            <li class="nav-item">
                                <a href="{{ route('jawaz-trades.index') }}" class="nav-link {{ request()->routeIs('jawaz-trades.*') ? 'active' : '' }}">{{ __('sidebar.jawaz_trades') }}</a>
                            </li>
                            @endif
                            @if ($can('jawaz-groups'))
                            <li class="nav-item">
                                <a href="{{ route('jawaz-groups.index') }}" class="nav-link {{ request()->routeIs('jawaz-groups.*') ? 'active' : '' }}">{{ __('sidebar.jawaz_groups') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- خدمات شهری --}}
                @php $urbanOpen = $groupActive(['urban-services', 'urban-service-categories']); @endphp
                @if ($can('urban-services', 'view') || $can('urban-services', 'create') || $can('urban-service-categories', 'view') || $can('urban-service-categories', 'create'))
                <li class="nav-item">
                    <a href="#sidebarUrbanServices" class="nav-link menu-link {{ $urbanOpen ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $urbanOpen ? 'true' : 'false' }}"
                       aria-controls="sidebarUrbanServices">
                        <i class="bx bx-buildings"></i> <span>{{ __('sidebar.urban_services') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $urbanOpen ? 'show' : '' }}" id="sidebarUrbanServices">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('urban-services', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('urban-services.create') }}" class="nav-link {{ request()->routeIs('urban-services.create') ? 'active' : '' }}">{{ __('sidebar.services_create') }}</a>
                            </li>
                            @endif
                            @if ($can('urban-services', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('urban-services.index') }}" class="nav-link {{ request()->routeIs('urban-services.index') ? 'active' : '' }}">{{ __('sidebar.services_list') }}</a>
                            </li>
                            @endif
                            @if ($can('urban-service-categories', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('urban-service-categories.create') }}" class="nav-link {{ request()->routeIs('urban-service-categories.create') ? 'active' : '' }}">{{ __('sidebar.categories_create') }}</a>
                            </li>
                            @endif
                            @if ($can('urban-service-categories', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('urban-service-categories.index') }}" class="nav-link {{ request()->routeIs('urban-service-categories.index') ? 'active' : '' }}">{{ __('sidebar.categories') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- جاذبه‌های تاریخی --}}
                @php $historicalOpen = $groupActive(['historical-attractions', 'historical-attraction-categories']); @endphp
                @if ($can('historical-attractions', 'view') || $can('historical-attractions', 'create') || $can('historical-attraction-categories', 'view') || $can('historical-attraction-categories', 'create'))
                <li class="nav-item">
                    <a href="#sidebarHistorical" class="nav-link menu-link {{ $historicalOpen ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $historicalOpen ? 'true' : 'false' }}"
                       aria-controls="sidebarHistorical">
                        <i class="bx bx-history"></i> <span>{{ __('sidebar.historical') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $historicalOpen ? 'show' : '' }}" id="sidebarHistorical">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('historical-attractions', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('historical-attractions.create') }}" class="nav-link {{ request()->routeIs('historical-attractions.create') ? 'active' : '' }}">{{ __('sidebar.attractions_create') }}</a>
                            </li>
                            @endif
                            @if ($can('historical-attractions', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('historical-attractions.index') }}" class="nav-link {{ request()->routeIs('historical-attractions.index') ? 'active' : '' }}">{{ __('sidebar.attractions_list') }}</a>
                            </li>
                            @endif
                            @if ($can('historical-attraction-categories', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('historical-attraction-categories.create') }}" class="nav-link {{ request()->routeIs('historical-attraction-categories.create') ? 'active' : '' }}">{{ __('sidebar.categories_create') }}</a>
                            </li>
                            @endif
                            @if ($can('historical-attraction-categories', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('historical-attraction-categories.index') }}" class="nav-link {{ request()->routeIs('historical-attraction-categories.index') ? 'active' : '' }}">{{ __('sidebar.categories') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- علما --}}
                @if ($can('scholars', 'view') || $can('scholars', 'create'))
                <li class="nav-item">
                    <a href="#sidebarScholars" class="nav-link menu-link {{ $isActive('scholars') ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $isActive('scholars') ? 'true' : 'false' }}"
                       aria-controls="sidebarScholars">
                        <i class="bx bx-book-reader"></i> <span>{{ __('sidebar.scholars') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $isActive('scholars') ? 'show' : '' }}" id="sidebarScholars">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('scholars', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('scholars.create') }}" class="nav-link {{ request()->routeIs('scholars.create') ? 'active' : '' }}">{{ __('sidebar.scholars_create') }}</a>
                            </li>
                            @endif
                            @if ($can('scholars', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('scholars.index') }}" class="nav-link {{ request()->routeIs('scholars.index') ? 'active' : '' }}">{{ __('sidebar.scholars_list') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- اطلاعیه‌ها --}}
                @php $announcementsOpen = $groupActive(['announcements', 'announcement-categories']); @endphp
                @if ($can('announcements', 'view') || $can('announcements', 'create') || $can('announcement-categories', 'view') || $can('announcement-categories', 'create'))
                <li class="nav-item">
                    <a href="#sidebarAnnouncements" class="nav-link menu-link {{ $announcementsOpen ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $announcementsOpen ? 'true' : 'false' }}"
                       aria-controls="sidebarAnnouncements">
                        <i class="bx bx-news"></i> <span>{{ __('sidebar.announcements') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $announcementsOpen ? 'show' : '' }}" id="sidebarAnnouncements">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('announcements', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('announcements.create') }}" class="nav-link {{ request()->routeIs('announcements.create') ? 'active' : '' }}">{{ __('sidebar.announcements_create') }}</a>
                            </li>
                            @endif
                            @if ($can('announcements', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('announcements.index') }}" class="nav-link {{ request()->routeIs('announcements.index') ? 'active' : '' }}">{{ __('sidebar.announcements_list') }}</a>
                            </li>
                            @endif
                            @if ($can('announcement-categories', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('announcement-categories.create') }}" class="nav-link {{ request()->routeIs('announcement-categories.create') ? 'active' : '' }}">{{ __('sidebar.categories_create') }}</a>
                            </li>
                            @endif
                            @if ($can('announcement-categories', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('announcement-categories.index') }}" class="nav-link {{ request()->routeIs('announcement-categories.index') ? 'active' : '' }}">{{ __('sidebar.categories') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- پروژه‌ها --}}
                @php $projectsOpen = $groupActive(['projects', 'project-categories']); @endphp
                @if ($can('projects', 'view') || $can('projects', 'create') || $can('project-categories', 'view') || $can('project-categories', 'create'))
                <li class="nav-item">
                    <a href="#sidebarProjects" class="nav-link menu-link {{ $projectsOpen ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $projectsOpen ? 'true' : 'false' }}"
                       aria-controls="sidebarProjects">
                        <i class="bx bx-briefcase"></i> <span>{{ __('sidebar.projects') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $projectsOpen ? 'show' : '' }}" id="sidebarProjects">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('projects', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('projects.create') }}" class="nav-link {{ request()->routeIs('projects.create') ? 'active' : '' }}">{{ __('sidebar.projects_create') }}</a>
                            </li>
                            @endif
                            @if ($can('projects', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.index') ? 'active' : '' }}">{{ __('sidebar.projects_list') }}</a>
                            </li>
                            @endif
                            @if ($can('project-categories', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('project-categories.create') }}" class="nav-link {{ request()->routeIs('project-categories.create') ? 'active' : '' }}">{{ __('sidebar.categories_create') }}</a>
                            </li>
                            @endif
                            @if ($can('project-categories', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('project-categories.index') }}" class="nav-link {{ request()->routeIs('project-categories.index') ? 'active' : '' }}">{{ __('sidebar.categories') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- نقشه --}}
                @php $mapOpen = $groupActive(['map-locations', 'map-categories']); @endphp
                @if ($can('map-locations', 'view') || $can('map-locations', 'create') || $can('map-categories', 'view') || $can('map-categories', 'create'))
                <li class="nav-item">
                    <a href="#sidebarMapLocations" class="nav-link menu-link {{ $mapOpen ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $mapOpen ? 'true' : 'false' }}"
                       aria-controls="sidebarMapLocations">
                        <i class="bx bx-map"></i> <span>{{ __('sidebar.map') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $mapOpen ? 'show' : '' }}" id="sidebarMapLocations">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('map-locations', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('map-locations.create') }}" class="nav-link {{ request()->routeIs('map-locations.create') ? 'active' : '' }}">{{ __('sidebar.locations_create') }}</a>
                            </li>
                            @endif
                            @if ($can('map-locations', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('map-locations.index') }}" class="nav-link {{ request()->routeIs('map-locations.index') ? 'active' : '' }}">{{ __('sidebar.locations_list') }}</a>
                            </li>
                            @endif
                            @if ($can('map-categories', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('map-categories.create') }}" class="nav-link {{ request()->routeIs('map-categories.create') ? 'active' : '' }}">{{ __('sidebar.categories_create') }}</a>
                            </li>
                            @endif
                            @if ($can('map-categories', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('map-categories.index') }}" class="nav-link {{ request()->routeIs('map-categories.index') ? 'active' : '' }}">{{ __('sidebar.categories') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- اجاره --}}
                @php $rentalsOpen = $groupActive(['rentals', 'rental-categories']); @endphp
                @if ($can('rentals', 'view') || $can('rentals', 'create') || $can('rental-categories', 'view') || $can('rental-categories', 'create'))
                <li class="nav-item">
                    <a href="#sidebarRentals" class="nav-link menu-link {{ $rentalsOpen ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $rentalsOpen ? 'true' : 'false' }}"
                       aria-controls="sidebarRentals">
                        <i class="bx bx-store"></i> <span>{{ __('sidebar.rentals') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $rentalsOpen ? 'show' : '' }}" id="sidebarRentals">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('rentals', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('rentals.create') }}" class="nav-link {{ request()->routeIs('rentals.create') ? 'active' : '' }}">{{ __('sidebar.rentals_create') }}</a>
                            </li>
                            @endif
                            @if ($can('rentals', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('rentals.index') }}" class="nav-link {{ request()->routeIs('rentals.index') ? 'active' : '' }}">{{ __('sidebar.rentals_list') }}</a>
                            </li>
                            @endif
                            @if ($can('rental-categories', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('rental-categories.create') }}" class="nav-link {{ request()->routeIs('rental-categories.create') ? 'active' : '' }}">{{ __('sidebar.categories_create') }}</a>
                            </li>
                            @endif
                            @if ($can('rental-categories', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('rental-categories.index') }}" class="nav-link {{ request()->routeIs('rental-categories.index') ? 'active' : '' }}">{{ __('sidebar.categories') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if ($can('organization-charts', 'view') || $can('organization-charts', 'create'))
                <li class="nav-item">
                    <a href="#sidebarOrganizationCharts" class="nav-link menu-link {{ $isActive('organization-charts') ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $isActive('organization-charts') ? 'true' : 'false' }}"
                       aria-controls="sidebarOrganizationCharts">
                        <i class="bx bx-sitemap"></i> <span>{{ __('sidebar.organization_chart') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $isActive('organization-charts') ? 'show' : '' }}" id="sidebarOrganizationCharts">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('organization-charts', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('organization-charts.create') }}" class="nav-link {{ request()->routeIs('organization-charts.create') ? 'active' : '' }}">{{ __('sidebar.organization_chart_create') }}</a>
                            </li>
                            @endif
                            @if ($can('organization-charts', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('organization-charts.index') }}" class="nav-link {{ request()->routeIs('organization-charts.index') ? 'active' : '' }}">{{ __('sidebar.organization_chart_list') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if ($can('complaints'))
                <li class="nav-item">
                    <a href="{{ route('complaints.index') }}" class="nav-link menu-link {{ request()->routeIs('complaints.index') ? 'active' : '' }}">
                        <i class="bx bx-message-error"></i> <span>{{ __('sidebar.complaints') }}</span>
                        <span class="badge bg-info-subtle text-info ms-auto" title="{{ __('complaints.status_reviewing') }}">{{ $reviewingComplaints }}</span>
                    </a>
                </li>
                @endif

                @if ($can('participations'))
                <li class="nav-item">
                    <a href="{{ route('participations.index') }}" class="nav-link menu-link {{ request()->routeIs('participations.index') ? 'active' : '' }}">
                        <i class="bx bx-group"></i> <span>{{ __('sidebar.participations') }}</span>
                        <span class="badge bg-info-subtle text-info ms-auto" title="{{ __('participations.status_reviewing') }}">{{ $reviewingParticipations }}</span>
                    </a>
                </li>
                @endif

                @if ($can('suggestions'))
                <li class="nav-item">
                    <a href="{{ route('suggestions.index') }}" class="nav-link menu-link {{ request()->routeIs('suggestions.index') ? 'active' : '' }}">
                        <i class="bx bx-bulb"></i> <span>{{ __('sidebar.suggestions') }}</span>
                        <span class="badge bg-info-subtle text-info ms-auto" title="{{ __('suggestions.status_reviewing') }}">{{ $reviewingSuggestions }}</span>
                    </a>
                </li>
                @endif

                @if ($can('social-links', 'view') || $can('social-links', 'create'))
                <li class="nav-item">
                    <a href="#sidebarSocialLinks" class="nav-link menu-link {{ $isActive('social-links') ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $isActive('social-links') ? 'true' : 'false' }}"
                       aria-controls="sidebarSocialLinks">
                        <i class="bx bx-share-alt"></i> <span>{{ __('sidebar.social_links') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $isActive('social-links') ? 'show' : '' }}" id="sidebarSocialLinks">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('social-links', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('social-links.create') }}" class="nav-link {{ request()->routeIs('social-links.create') ? 'active' : '' }}">{{ __('sidebar.social_links_create') }}</a>
                            </li>
                            @endif
                            @if ($can('social-links', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('social-links.index') }}" class="nav-link {{ request()->routeIs('social-links.index') ? 'active' : '' }}">{{ __('sidebar.social_links_list') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if ($can('license-online-services', 'view') || $can('license-online-services', 'create'))
                <li class="nav-item">
                    <a href="#sidebarLicenseOnlineServices" class="nav-link menu-link {{ $isActive('license-online-services') ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $isActive('license-online-services') ? 'true' : 'false' }}"
                       aria-controls="sidebarLicenseOnlineServices">
                        <i class="bx bx-id-card"></i> <span>{{ __('sidebar.license_online_services') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $isActive('license-online-services') ? 'show' : '' }}" id="sidebarLicenseOnlineServices">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('license-online-services', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('license-online-services.create') }}" class="nav-link {{ request()->routeIs('license-online-services.create') ? 'active' : '' }}">{{ __('sidebar.license_online_services_create') }}</a>
                            </li>
                            @endif
                            @if ($can('license-online-services', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('license-online-services.index') }}" class="nav-link {{ request()->routeIs('license-online-services.index') ? 'active' : '' }}">{{ __('sidebar.license_online_services_list') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>

                @endif

                @if ($can('users', 'view') || $can('users', 'create') || $can('audit-logs') || $can('backups'))
                <li class="menu-title"><span>{{ __('sidebar.management') }}</span></li>
                @endif

                {{-- ثبت کاربران --}}
                @if ($can('users', 'view') || $can('users', 'create'))
                <li class="nav-item">
                    <a href="#sidebarUsers" class="nav-link menu-link {{ $isActive('users') ? '' : 'collapsed' }}"
                       data-bs-toggle="collapse" role="button"
                       aria-expanded="{{ $isActive('users') ? 'true' : 'false' }}"
                       aria-controls="sidebarUsers">
                        <i class="bx bx-user-circle"></i> <span>{{ __('sidebar.users') }}</span>
                    </a>
                    <div class="collapse menu-dropdown {{ $isActive('users') ? 'show' : '' }}" id="sidebarUsers">
                        <ul class="nav nav-sm flex-column">
                            @if ($can('users', 'create'))
                            <li class="nav-item">
                                <a href="{{ route('users.create') }}" class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}">{{ __('sidebar.users_create') }}</a>
                            </li>
                            @endif
                            @if ($can('users', 'view'))
                            <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}">{{ __('sidebar.users_list') }}</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if ($can('audit-logs'))
                <li class="nav-item">
                    <a href="{{ route('audit-logs.index') }}" class="nav-link menu-link {{ request()->routeIs('audit-logs.index') ? 'active' : '' }}">
                        <i class="bx bx-list-check"></i> <span>{{ __('audit.menu') }}</span>
                    </a>
                </li>
                @endif

                @if ($can('backups'))
                <li class="nav-item">
                    <a href="{{ route('backups.index') }}" class="nav-link menu-link {{ request()->routeIs('backups.*') ? 'active' : '' }}">
                        <i class="bx bx-data"></i> <span>{{ __('sidebar.backups') }}</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </div>

    <div class="dropdown sidebar-user mt-4">
        <button type="button" class="btn sidebar-user-button shadow-none w-100" id="sidebar-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="d-flex align-items-center overflow-hidden">
                <span class="text-start overflow-hidden flex-grow-1 sideba-user-content">
                    <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text text-truncate mb-0">
                        {{ $authUser?->name ?? __('header.user') }} {{ $authUser?->last_name }}
                    </span>
                    <span class="d-none d-xl-block ms-1 fs-sm user-name-sub-text">
                        {{ $authUser?->username ?? __('header.guest') }}
                    </span>
                </span>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <h6 class="dropdown-header">{{ __('header.welcome') }} {{ $authUser?->name ?? '' }}</h6>
            @include('layouts.partials.user-dropdown')
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->

<style>
    .app-menu .navbar-brand-box {
        height: auto;
        padding: 18px 16px 14px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .sidebar-brand-link {
        display: block;
        line-height: 1.4;
        text-decoration: none;
    }
    .sidebar-brand {
        display: block;
        text-align: center;
        white-space: normal;
    }
    .sidebar-brand-line {
        display: block;
        color: rgba(255, 255, 255, 0.82);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.7;
    }
    .sidebar-brand-line.is-emphasis {
        color: #fff;
        font-size: 13.5px;
        font-weight: 700;
        margin-top: 2px;
    }

    @media (min-width: 768px) {
        html[data-layout="vertical"][data-sidebar-size="sm"],
        html[data-layout="vertical"][data-sidebar-size="sm"] #layout-wrapper,
        html[data-layout="vertical"][data-sidebar-size="sm"] .main-content {
            min-height: 100vh !important;
        }
    }

    html[data-sidebar-size="sm"] .app-menu .navbar-brand-box {
        height: var(--tb-header-height);
        padding: 0;
        overflow: hidden;
    }

    html[data-sidebar-size="sm"] .sidebar-brand {
        display: none;
    }
</style>
