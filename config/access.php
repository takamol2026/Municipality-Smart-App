<?php

return [
    'super_admin_slug' => 'super-admin',

    /*
    | Route suffix after "{module}." mapped to a CRUD action.
    | A known module with an unmapped suffix is denied.
    */
    'route_actions' => [
        'index' => 'view',
        'image' => 'view',
        'download' => 'view',
        'attachment' => 'view',
        'files.download' => 'view',
        'media.download' => 'view',
        'create' => 'create',
        'store' => 'create',
        'upload' => 'create',
        'edit' => 'update',
        'update' => 'update',
        'approve' => 'update',
        'approve.store' => 'update',
        'approve.cancel' => 'update',
        'restore' => 'update',
        'restore.prepare' => 'update',
        'restore.confirm' => 'update',
        'restore.store' => 'update',
        'destroy' => 'delete',
        'files.destroy' => 'delete',
        'media.destroy' => 'delete',
    ],

    'modules' => [
        'districts' => ['label' => 'access.pages.districts', 'actions' => ['view', 'create', 'update', 'delete']],
        'urban-services' => ['label' => 'access.pages.urban-services', 'actions' => ['view', 'create', 'update', 'delete']],
        'urban-service-categories' => ['label' => 'access.pages.urban-service-categories', 'actions' => ['view', 'create', 'update', 'delete']],
        'historical-attractions' => ['label' => 'access.pages.historical-attractions', 'actions' => ['view', 'create', 'update', 'delete']],
        'historical-attraction-categories' => ['label' => 'access.pages.historical-attraction-categories', 'actions' => ['view', 'create', 'update', 'delete']],
        'scholars' => ['label' => 'access.pages.scholars', 'actions' => ['view', 'create', 'update', 'delete']],
        'announcements' => ['label' => 'access.pages.announcements', 'actions' => ['view', 'create', 'update', 'delete']],
        'announcement-categories' => ['label' => 'access.pages.announcement-categories', 'actions' => ['view', 'create', 'update', 'delete']],
        'projects' => ['label' => 'access.pages.projects', 'actions' => ['view', 'create', 'update', 'delete']],
        'project-categories' => ['label' => 'access.pages.project-categories', 'actions' => ['view', 'create', 'update', 'delete']],
        'map-locations' => ['label' => 'access.pages.map-locations', 'actions' => ['view', 'create', 'update', 'delete']],
        'map-categories' => ['label' => 'access.pages.map-categories', 'actions' => ['view', 'create', 'update', 'delete']],
        'rentals' => ['label' => 'access.pages.rentals', 'actions' => ['view', 'create', 'update', 'delete']],
        'rental-categories' => ['label' => 'access.pages.rental-categories', 'actions' => ['view', 'create', 'update', 'delete']],
        'safaei' => ['label' => 'access.pages.safaei', 'actions' => ['view', 'create', 'update', 'delete']],
        'safaei-categories' => ['label' => 'access.pages.safaei-categories', 'actions' => ['view', 'create', 'update', 'delete']],
        'organization-charts' => ['label' => 'access.pages.organization-charts', 'actions' => ['view', 'create', 'update', 'delete']],
        'complaints' => ['label' => 'access.pages.complaints', 'actions' => ['view', 'update']],
        'participations' => ['label' => 'access.pages.participations', 'actions' => ['view', 'update']],
        'suggestions' => ['label' => 'access.pages.suggestions', 'actions' => ['view', 'update']],
        'social-links' => ['label' => 'access.pages.social-links', 'actions' => ['view', 'create', 'update', 'delete']],
        'license-online-services' => ['label' => 'access.pages.license-online-services', 'actions' => ['view', 'create', 'update', 'delete']],
        'users' => ['label' => 'access.pages.users', 'actions' => ['view', 'create', 'update', 'delete']],
        'audit-logs' => ['label' => 'access.pages.audit-logs', 'actions' => ['view']],
        'backups' => ['label' => 'access.pages.backups', 'actions' => ['view', 'create', 'update', 'delete']],
    ],
];
