@php
    $authUser = auth()->user();
    $can = fn (string $module, string $action = 'view'): bool => (bool) $authUser?->allows($module, $action);
    $headerLatest = collect();

    if ($can('complaints')) {
        $headerLatest = $headerLatest->concat(\App\Models\Complaint::query()->latest('id')->limit(3)->get()->map(fn ($item) => [
            'title' => $item->title,
            'type' => __('sidebar.complaints'),
            'status' => $item->status?->label(),
            'url' => route('complaints.index', ['name' => $item->title]),
            'icon' => 'bx bx-message-error',
            'at' => $item->created_at,
        ]));
    }

    if ($can('participations')) {
        $headerLatest = $headerLatest->concat(\App\Models\Participation::query()->latest('id')->limit(3)->get()->map(fn ($item) => [
            'title' => $item->title,
            'type' => __('sidebar.participations'),
            'status' => $item->status?->label(),
            'url' => route('participations.index', ['name' => $item->title]),
            'icon' => 'bx bx-group',
            'at' => $item->created_at,
        ]));
    }

    if ($can('suggestions')) {
        $headerLatest = $headerLatest->concat(\App\Models\Suggestion::query()->latest('id')->limit(3)->get()->map(fn ($item) => [
            'title' => $item->title,
            'type' => __('sidebar.suggestions'),
            'status' => $item->status?->label(),
            'url' => route('suggestions.index', ['name' => $item->title]),
            'icon' => 'bx bx-bulb',
            'at' => $item->created_at,
        ]));
    }

    $headerLatest = $headerLatest
        ->sortByDesc(fn ($item) => $item['at']?->getTimestamp() ?? 0)
        ->take(3)
        ->values();
@endphp

<div class="vertical-overlay"></div>
<div class="topbar-wrapper shadow">
    <header id="page-topbar">
        <div class="layout-width">
            <div class="navbar-header">
                <div class="d-flex">
                    <div class="navbar-brand-box horizontal-logo">
                        <a href="{{ route('dashboard') }}" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="{{ asset('assets/assets/images/municipality_logo.jpg') }}" alt="{{ __('header.org_title') }}" height="36">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('assets/assets/images/municipality_logo.jpg') }}" alt="{{ __('header.org_title') }}" height="44">
                            </span>
                        </a>

                        <a href="{{ route('dashboard') }}" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="{{ asset('assets/assets/images/municipality_logo.jpg') }}" alt="{{ __('header.org_title') }}" height="36">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('assets/assets/images/municipality_logo.jpg') }}" alt="{{ __('header.org_title') }}" height="44">
                            </span>
                        </a>
                    </div>

                    <div class="header-item flex-shrink-0 me-3 vertical-btn-wrapper">
                        <button type="button" class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger border hamburger-icon" id="topnav-hamburger-icon">
                            <i class="bx bx-chevrons-right arrow-right"></i>
                            <i class="bx bx-chevrons-left arrow-left"></i>
                        </button>
                    </div>

                    <div class="header-item d-flex align-items-center me-3">
                        <span class="header-org-title">{{ __('header.org_title') }}</span>
                    </div>

                    <h4 class="mb-sm-0 header-item page-title lh-base">@yield('page-title', __('dashboard.title'))</h4>
                </div>

                <div class="d-flex align-items-center">
                    <div class="dropdown d-none d-md-flex topbar-head-dropdown header-item">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-search fs-3xl"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-search-dropdown">
                            <form class="p-3">
                                <div class="form-group m-0">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="{{ __('header.search_placeholder') }}" aria-label="{{ __('header.search') }}">
                                        <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="ms-1 header-item d-none d-sm-flex">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" data-toggle="fullscreen">
                            <i class="bx bx-fullscreen fs-3xl"></i>
                        </button>
                    </div>

                    <div class="dropdown topbar-head-dropdown ms-1 header-item">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="{{ __('header.language') }}">
                            <i class="bx bx-globe align-middle fs-3xl"></i>
                        </button>
                        <div class="dropdown-menu p-2 dropdown-menu-end">
                            @foreach (config('locales.supported') as $code => $locale)
                                <a href="{{ route('locale.update', $code) }}" class="dropdown-item {{ app()->getLocale() === $code ? 'active' : '' }}">
                                    {{ $locale['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="dropdown topbar-head-dropdown ms-1 header-item">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle mode-layout" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-sun align-middle fs-3xl"></i>
                        </button>
                        <div class="dropdown-menu p-2 dropdown-menu-end" id="light-dark-mode">
                            <a href="#!" class="dropdown-item" data-mode="light"><i class="bx bx-sun align-middle me-2"></i> {{ __('header.theme_light') }}</a>
                            <a href="#!" class="dropdown-item" data-mode="dark"><i class="bx bx-moon align-middle me-2"></i> {{ __('header.theme_dark') }}</a>
                            <a href="#!" class="dropdown-item" data-mode="auto"><i class="bx bx-desktop align-middle me-2"></i> {{ __('header.theme_auto') }}</a>
                        </div>
                    </div>

                    <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">
                        <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false" aria-label="{{ __('header.notifications') }}">
                            <i class="bx bx-bell fs-3xl"></i>
                            @if ($headerLatest->isNotEmpty())
                                <span class="position-absolute topbar-badge fs-3xs translate-middle badge rounded-pill bg-danger">{{ $headerLatest->count() }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-notifications-dropdown">
                            <div class="dropdown-head rounded-top">
                                <div class="p-3">
                                    <h6 class="mb-0 fs-lg fw-semibold">
                                        {{ __('header.notifications') }}
                                        <span class="badge bg-danger-subtle text-danger fs-sm">{{ $headerLatest->count() }}</span>
                                    </h6>
                                </div>
                            </div>
                            <div class="py-2">
                                @forelse ($headerLatest as $item)
                                    <a href="{{ $item['url'] }}" class="text-reset notification-item d-block dropdown-item border-dashed border-bottom">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar-xs flex-shrink-0 me-3">
                                                <span class="avatar-title bg-info-subtle text-info rounded-circle">
                                                    <i class="{{ $item['icon'] }}"></i>
                                                </span>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="mb-1 fw-medium text-truncate">{{ $item['title'] }}</p>
                                                <p class="mb-0 fs-xs text-muted">
                                                    {{ $item['type'] }}
                                                    @if ($item['status'])
                                                        · {{ $item['status'] }}
                                                    @endif
                                                    · {{ jalali_date($item['at']) }}
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-muted text-center mb-0 py-3">{{ __('header.no_notifications') }}</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="dropdown ms-sm-3 header-item topbar-user">
                        <button type="button" class="btn shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="d-flex align-items-center">
                                <img class="rounded-circle header-profile-user" src="{{ asset('assets/assets/images/users/32/avatar-1.jpg') }}" alt="Header Avatar">
                                <span class="text-start ms-xl-2">
                                    <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">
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
                </div>
            </div>
        </div>
    </header>
</div>

<style>
    .header-org-title {
        font-weight: 700;
        font-size: 15px;
        line-height: 1.4;
        color: var(--tb-header-item-color);
        white-space: nowrap;
    }
</style>
