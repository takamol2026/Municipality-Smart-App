<?php

use App\Http\Controllers\AnnouncementCategoryController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\HistoricalAttractionCategoryController;
use App\Http\Controllers\HistoricalAttractionController;
use App\Http\Controllers\JawazGroupController;
use App\Http\Controllers\JawazTradeController;
use App\Http\Controllers\LicenseOnlineServiceController;
use App\Http\Controllers\MapCategoryController;
use App\Http\Controllers\OrganizationChartController;
use App\Http\Controllers\MapLocationController;
use App\Http\Controllers\ParticipationController;
use App\Http\Controllers\PlanningAreaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectCategoryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SafaeiZoneController;
use App\Http\Controllers\RentalCategoryController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\SafaeiCategoryController;
use App\Http\Controllers\SafaeiController;
use App\Http\Controllers\ScholarController;
use App\Http\Controllers\SocialLinkController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\TariffSettingController;
use App\Http\Controllers\ThemePreferenceController;
use App\Http\Controllers\UrbanServiceCategoryController;
use App\Http\Controllers\UrbanServiceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::put('theme-preference', [ThemePreferenceController::class, 'update'])->name('theme.update');
    Route::delete('theme-preference', [ThemePreferenceController::class, 'destroy'])->name('theme.reset');
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

    Route::get('backups/restore-approval', [BackupController::class, 'approveForm'])->name('backups.approve');
    Route::post('backups/restore-approval', [BackupController::class, 'approve'])->name('backups.approve.store');
    Route::delete('backups/restore-approval', [BackupController::class, 'cancelApproval'])->name('backups.approve.cancel');
    Route::get('backups', [BackupController::class, 'index'])->name('backups.index');
    Route::post('backups', [BackupController::class, 'store'])->name('backups.store');
    Route::post('backups/upload', [BackupController::class, 'upload'])->name('backups.upload');
    Route::get('backups/{backup}/download', [BackupController::class, 'download'])->where('backup', '[\w\-.]+\.zip')->name('backups.download');
    Route::delete('backups/{backup}', [BackupController::class, 'destroy'])->where('backup', '[\w\-.]+\.zip')->name('backups.destroy');
    Route::get('backups/{backup}/restore', [BackupController::class, 'restoreForm'])->where('backup', '[\w\-.]+\.zip')->name('backups.restore');
    Route::post('backups/{backup}/restore', [BackupController::class, 'restorePrepare'])->where('backup', '[\w\-.]+\.zip')->name('backups.restore.prepare');
    Route::get('backups/{backup}/restore/confirm', [BackupController::class, 'restoreConfirmForm'])->where('backup', '[\w\-.]+\.zip')->name('backups.restore.confirm');
    Route::post('backups/{backup}/restore/confirm', [BackupController::class, 'restore'])->where('backup', '[\w\-.]+\.zip')->name('backups.restore.store');

    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('districts', [DistrictController::class, 'index'])->name('districts.index');
    Route::get('districts/create', [DistrictController::class, 'create'])->name('districts.create');
    Route::post('districts', [DistrictController::class, 'store'])->name('districts.store');
    Route::get('districts/{district}/image', [DistrictController::class, 'downloadImage'])->name('districts.image');
    Route::get('districts/{district}/files/{file}', [DistrictController::class, 'downloadFile'])->name('districts.files.download');
    Route::delete('districts/{district}/files/{file}', [DistrictController::class, 'destroyFile'])->name('districts.files.destroy');
    Route::get('districts/{district}/edit', [DistrictController::class, 'edit'])->name('districts.edit');
    Route::put('districts/{district}', [DistrictController::class, 'update'])->name('districts.update');
    Route::delete('districts/{district}', [DistrictController::class, 'destroy'])->name('districts.destroy');

    Route::get('planning-areas', [PlanningAreaController::class, 'index'])->name('planning-areas.index');
    Route::get('planning-areas/{district}', [PlanningAreaController::class, 'show'])->name('planning-areas.show');
    Route::post('planning-areas/{district}/passages', [PlanningAreaController::class, 'storePassage'])->name('planning-areas.passages.store');
    Route::put('planning-areas/{district}/passages/{passage}', [PlanningAreaController::class, 'updatePassage'])->name('planning-areas.passages.update');
    Route::delete('planning-areas/{district}/passages/{passage}', [PlanningAreaController::class, 'destroyPassage'])->name('planning-areas.passages.destroy');
    Route::post('planning-areas/{district}/photos', [PlanningAreaController::class, 'storePhoto'])->name('planning-areas.photos.store');
    Route::get('planning-areas/{district}/photos/{photo}/image', [PlanningAreaController::class, 'image'])->name('planning-areas.photos.image');
    Route::delete('planning-areas/{district}/photos/{photo}', [PlanningAreaController::class, 'destroyPhoto'])->name('planning-areas.photos.destroy');

    // Tariffs of the mobile app's calculators (safaei, trade licence) — نرخ‌نامه‌ها
    Route::get('tariff-settings', [TariffSettingController::class, 'index'])->name('tariff-settings.index');
    Route::put('tariff-settings', [TariffSettingController::class, 'update'])->name('tariff-settings.update');

    Route::get('safaei-zones', [SafaeiZoneController::class, 'index'])->name('safaei-zones.index');
    Route::get('safaei-zones/create', [SafaeiZoneController::class, 'create'])->name('safaei-zones.create');
    Route::post('safaei-zones', [SafaeiZoneController::class, 'store'])->name('safaei-zones.store');
    Route::get('safaei-zones/{safaeiZone}/edit', [SafaeiZoneController::class, 'edit'])->name('safaei-zones.edit');
    Route::put('safaei-zones/{safaeiZone}', [SafaeiZoneController::class, 'update'])->name('safaei-zones.update');
    Route::delete('safaei-zones/{safaeiZone}', [SafaeiZoneController::class, 'destroy'])->name('safaei-zones.destroy');

    Route::get('jawaz-groups', [JawazGroupController::class, 'index'])->name('jawaz-groups.index');
    Route::get('jawaz-groups/create', [JawazGroupController::class, 'create'])->name('jawaz-groups.create');
    Route::post('jawaz-groups', [JawazGroupController::class, 'store'])->name('jawaz-groups.store');
    Route::get('jawaz-groups/{jawazGroup}/edit', [JawazGroupController::class, 'edit'])->name('jawaz-groups.edit');
    Route::put('jawaz-groups/{jawazGroup}', [JawazGroupController::class, 'update'])->name('jawaz-groups.update');
    Route::delete('jawaz-groups/{jawazGroup}', [JawazGroupController::class, 'destroy'])->name('jawaz-groups.destroy');

    Route::get('jawaz-trades', [JawazTradeController::class, 'index'])->name('jawaz-trades.index');
    Route::get('jawaz-trades/create', [JawazTradeController::class, 'create'])->name('jawaz-trades.create');
    Route::post('jawaz-trades', [JawazTradeController::class, 'store'])->name('jawaz-trades.store');
    Route::get('jawaz-trades/{jawazTrade}/edit', [JawazTradeController::class, 'edit'])->name('jawaz-trades.edit');
    Route::put('jawaz-trades/{jawazTrade}', [JawazTradeController::class, 'update'])->name('jawaz-trades.update');
    Route::delete('jawaz-trades/{jawazTrade}', [JawazTradeController::class, 'destroy'])->name('jawaz-trades.destroy');

    Route::get('urban-service-categories', [UrbanServiceCategoryController::class, 'index'])->name('urban-service-categories.index');
    Route::get('urban-service-categories/create', [UrbanServiceCategoryController::class, 'create'])->name('urban-service-categories.create');
    Route::post('urban-service-categories', [UrbanServiceCategoryController::class, 'store'])->name('urban-service-categories.store');
    Route::get('urban-service-categories/{urbanServiceCategory}/edit', [UrbanServiceCategoryController::class, 'edit'])->name('urban-service-categories.edit');
    Route::put('urban-service-categories/{urbanServiceCategory}', [UrbanServiceCategoryController::class, 'update'])->name('urban-service-categories.update');
    Route::delete('urban-service-categories/{urbanServiceCategory}', [UrbanServiceCategoryController::class, 'destroy'])->name('urban-service-categories.destroy');

    Route::get('urban-services', [UrbanServiceController::class, 'index'])->name('urban-services.index');
    Route::get('urban-services/create', [UrbanServiceController::class, 'create'])->name('urban-services.create');
    Route::post('urban-services', [UrbanServiceController::class, 'store'])->name('urban-services.store');
    Route::get('urban-services/{urbanService}/edit', [UrbanServiceController::class, 'edit'])->name('urban-services.edit');
    Route::put('urban-services/{urbanService}', [UrbanServiceController::class, 'update'])->name('urban-services.update');
    Route::delete('urban-services/{urbanService}', [UrbanServiceController::class, 'destroy'])->name('urban-services.destroy');

    Route::get('historical-attraction-categories', [HistoricalAttractionCategoryController::class, 'index'])->name('historical-attraction-categories.index');
    Route::get('historical-attraction-categories/create', [HistoricalAttractionCategoryController::class, 'create'])->name('historical-attraction-categories.create');
    Route::post('historical-attraction-categories', [HistoricalAttractionCategoryController::class, 'store'])->name('historical-attraction-categories.store');
    Route::get('historical-attraction-categories/{historicalAttractionCategory}/image', [HistoricalAttractionCategoryController::class, 'downloadImage'])->name('historical-attraction-categories.image');
    Route::get('historical-attraction-categories/{historicalAttractionCategory}/edit', [HistoricalAttractionCategoryController::class, 'edit'])->name('historical-attraction-categories.edit');
    Route::put('historical-attraction-categories/{historicalAttractionCategory}', [HistoricalAttractionCategoryController::class, 'update'])->name('historical-attraction-categories.update');
    Route::delete('historical-attraction-categories/{historicalAttractionCategory}', [HistoricalAttractionCategoryController::class, 'destroy'])->name('historical-attraction-categories.destroy');

    Route::get('historical-attractions', [HistoricalAttractionController::class, 'index'])->name('historical-attractions.index');
    Route::get('historical-attractions/create', [HistoricalAttractionController::class, 'create'])->name('historical-attractions.create');
    Route::post('historical-attractions', [HistoricalAttractionController::class, 'store'])->name('historical-attractions.store');
    Route::get('historical-attractions/{historicalAttraction}/image', [HistoricalAttractionController::class, 'downloadImage'])->name('historical-attractions.image');
    Route::get('historical-attractions/{historicalAttraction}/edit', [HistoricalAttractionController::class, 'edit'])->name('historical-attractions.edit');
    Route::put('historical-attractions/{historicalAttraction}', [HistoricalAttractionController::class, 'update'])->name('historical-attractions.update');
    Route::delete('historical-attractions/{historicalAttraction}', [HistoricalAttractionController::class, 'destroy'])->name('historical-attractions.destroy');

    Route::get('announcement-categories', [AnnouncementCategoryController::class, 'index'])->name('announcement-categories.index');
    Route::get('announcement-categories/create', [AnnouncementCategoryController::class, 'create'])->name('announcement-categories.create');
    Route::post('announcement-categories', [AnnouncementCategoryController::class, 'store'])->name('announcement-categories.store');
    Route::get('announcement-categories/{announcementCategory}/edit', [AnnouncementCategoryController::class, 'edit'])->name('announcement-categories.edit');
    Route::put('announcement-categories/{announcementCategory}', [AnnouncementCategoryController::class, 'update'])->name('announcement-categories.update');
    Route::delete('announcement-categories/{announcementCategory}', [AnnouncementCategoryController::class, 'destroy'])->name('announcement-categories.destroy');

    Route::get('announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('announcements/{announcement}/image', [AnnouncementController::class, 'downloadImage'])->name('announcements.image');
    Route::get('announcements/{announcement}/attachment', [AnnouncementController::class, 'downloadAttachment'])->name('announcements.attachment');
    Route::get('announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('project-categories', [ProjectCategoryController::class, 'index'])->name('project-categories.index');
    Route::get('project-categories/create', [ProjectCategoryController::class, 'create'])->name('project-categories.create');
    Route::post('project-categories', [ProjectCategoryController::class, 'store'])->name('project-categories.store');
    Route::get('project-categories/{projectCategory}/image', [ProjectCategoryController::class, 'downloadImage'])->name('project-categories.image');
    Route::get('project-categories/{projectCategory}/edit', [ProjectCategoryController::class, 'edit'])->name('project-categories.edit');
    Route::put('project-categories/{projectCategory}', [ProjectCategoryController::class, 'update'])->name('project-categories.update');
    Route::delete('project-categories/{projectCategory}', [ProjectCategoryController::class, 'destroy'])->name('project-categories.destroy');

    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('projects/{project}/image', [ProjectController::class, 'downloadImage'])->name('projects.image');
    Route::get('projects/{project}/media/{projectMedia}', [ProjectController::class, 'downloadMedia'])->name('projects.media.download');
    Route::delete('projects/{project}/media/{projectMedia}', [ProjectController::class, 'destroyMedia'])->name('projects.media.destroy');
    Route::get('projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    Route::get('map-categories', [MapCategoryController::class, 'index'])->name('map-categories.index');
    Route::get('map-categories/create', [MapCategoryController::class, 'create'])->name('map-categories.create');
    Route::post('map-categories', [MapCategoryController::class, 'store'])->name('map-categories.store');
    Route::get('map-categories/{mapCategory}/image', [MapCategoryController::class, 'downloadImage'])->name('map-categories.image');
    Route::get('map-categories/{mapCategory}/edit', [MapCategoryController::class, 'edit'])->name('map-categories.edit');
    Route::put('map-categories/{mapCategory}', [MapCategoryController::class, 'update'])->name('map-categories.update');
    Route::delete('map-categories/{mapCategory}', [MapCategoryController::class, 'destroy'])->name('map-categories.destroy');

    Route::get('map-locations', [MapLocationController::class, 'index'])->name('map-locations.index');
    Route::get('map-locations/create', [MapLocationController::class, 'create'])->name('map-locations.create');
    Route::post('map-locations', [MapLocationController::class, 'store'])->name('map-locations.store');
    Route::get('map-locations/{mapLocation}/image', [MapLocationController::class, 'downloadImage'])->name('map-locations.image');
    Route::get('map-locations/{mapLocation}/media/{mapMedia}', [MapLocationController::class, 'downloadMedia'])->name('map-locations.media.download');
    Route::delete('map-locations/{mapLocation}/media/{mapMedia}', [MapLocationController::class, 'destroyMedia'])->name('map-locations.media.destroy');
    Route::get('map-locations/{mapLocation}/edit', [MapLocationController::class, 'edit'])->name('map-locations.edit');
    Route::put('map-locations/{mapLocation}', [MapLocationController::class, 'update'])->name('map-locations.update');
    Route::delete('map-locations/{mapLocation}', [MapLocationController::class, 'destroy'])->name('map-locations.destroy');

    Route::get('rental-categories', [RentalCategoryController::class, 'index'])->name('rental-categories.index');
    Route::get('rental-categories/create', [RentalCategoryController::class, 'create'])->name('rental-categories.create');
    Route::post('rental-categories', [RentalCategoryController::class, 'store'])->name('rental-categories.store');
    Route::get('rental-categories/{rentalCategory}/image', [RentalCategoryController::class, 'downloadImage'])->name('rental-categories.image');
    Route::get('rental-categories/{rentalCategory}/edit', [RentalCategoryController::class, 'edit'])->name('rental-categories.edit');
    Route::put('rental-categories/{rentalCategory}', [RentalCategoryController::class, 'update'])->name('rental-categories.update');
    Route::delete('rental-categories/{rentalCategory}', [RentalCategoryController::class, 'destroy'])->name('rental-categories.destroy');

    Route::get('rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::get('rentals/create', [RentalController::class, 'create'])->name('rentals.create');
    Route::post('rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('rentals/{rental}/image', [RentalController::class, 'downloadImage'])->name('rentals.image');
    Route::get('rentals/{rental}/edit', [RentalController::class, 'edit'])->name('rentals.edit');
    Route::put('rentals/{rental}', [RentalController::class, 'update'])->name('rentals.update');
    Route::delete('rentals/{rental}', [RentalController::class, 'destroy'])->name('rentals.destroy');

    Route::get('safaei-categories', [SafaeiCategoryController::class, 'index'])->name('safaei-categories.index');
    Route::get('safaei-categories/create', [SafaeiCategoryController::class, 'create'])->name('safaei-categories.create');
    Route::post('safaei-categories', [SafaeiCategoryController::class, 'store'])->name('safaei-categories.store');
    Route::get('safaei-categories/{safaeiCategory}/edit', [SafaeiCategoryController::class, 'edit'])->name('safaei-categories.edit');
    Route::put('safaei-categories/{safaeiCategory}', [SafaeiCategoryController::class, 'update'])->name('safaei-categories.update');
    Route::delete('safaei-categories/{safaeiCategory}', [SafaeiCategoryController::class, 'destroy'])->name('safaei-categories.destroy');

    Route::get('safaei', [SafaeiController::class, 'index'])->name('safaei.index');
    Route::get('safaei/create', [SafaeiController::class, 'create'])->name('safaei.create');
    Route::post('safaei', [SafaeiController::class, 'store'])->name('safaei.store');
    Route::get('safaei/{safaei}/download', [SafaeiController::class, 'download'])->name('safaei.download');
    Route::get('safaei/{safaei}/edit', [SafaeiController::class, 'edit'])->name('safaei.edit');
    Route::put('safaei/{safaei}', [SafaeiController::class, 'update'])->name('safaei.update');
    Route::delete('safaei/{safaei}', [SafaeiController::class, 'destroy'])->name('safaei.destroy');

    Route::get('complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('complaints/{complaint}/image', [ComplaintController::class, 'downloadImage'])->name('complaints.image');
    Route::put('complaints/{complaint}', [ComplaintController::class, 'update'])->name('complaints.update');

    Route::get('participations', [ParticipationController::class, 'index'])->name('participations.index');
    Route::get('participations/{participation}/image', [ParticipationController::class, 'downloadImage'])->name('participations.image');
    Route::put('participations/{participation}', [ParticipationController::class, 'update'])->name('participations.update');

    Route::get('suggestions', [SuggestionController::class, 'index'])->name('suggestions.index');
    Route::get('suggestions/{suggestion}/image', [SuggestionController::class, 'downloadImage'])->name('suggestions.image');
    Route::put('suggestions/{suggestion}', [SuggestionController::class, 'update'])->name('suggestions.update');

    Route::get('organization-charts', [OrganizationChartController::class, 'index'])->name('organization-charts.index');
    Route::get('organization-charts/create', [OrganizationChartController::class, 'create'])->name('organization-charts.create');
    Route::post('organization-charts', [OrganizationChartController::class, 'store'])->name('organization-charts.store');
    Route::get('organization-charts/{organizationChart}/image', [OrganizationChartController::class, 'downloadImage'])->name('organization-charts.image');
    Route::get('organization-charts/{organizationChart}/edit', [OrganizationChartController::class, 'edit'])->name('organization-charts.edit');
    Route::put('organization-charts/{organizationChart}', [OrganizationChartController::class, 'update'])->name('organization-charts.update');
    Route::delete('organization-charts/{organizationChart}', [OrganizationChartController::class, 'destroy'])->name('organization-charts.destroy');

    Route::get('social-links', [SocialLinkController::class, 'index'])->name('social-links.index');
    Route::get('social-links/create', [SocialLinkController::class, 'create'])->name('social-links.create');
    Route::post('social-links', [SocialLinkController::class, 'store'])->name('social-links.store');
    Route::get('social-links/{socialLink}/edit', [SocialLinkController::class, 'edit'])->name('social-links.edit');
    Route::put('social-links/{socialLink}', [SocialLinkController::class, 'update'])->name('social-links.update');
    Route::delete('social-links/{socialLink}', [SocialLinkController::class, 'destroy'])->name('social-links.destroy');

    Route::get('license-online-services', [LicenseOnlineServiceController::class, 'index'])->name('license-online-services.index');
    Route::get('license-online-services/create', [LicenseOnlineServiceController::class, 'create'])->name('license-online-services.create');
    Route::post('license-online-services', [LicenseOnlineServiceController::class, 'store'])->name('license-online-services.store');
    Route::get('license-online-services/{licenseOnlineService}/image', [LicenseOnlineServiceController::class, 'downloadImage'])->name('license-online-services.image');
    Route::get('license-online-services/{licenseOnlineService}/files/{file}', [LicenseOnlineServiceController::class, 'downloadFile'])->name('license-online-services.files.download');
    Route::delete('license-online-services/{licenseOnlineService}/files/{file}', [LicenseOnlineServiceController::class, 'destroyFile'])->name('license-online-services.files.destroy');
    Route::get('license-online-services/{licenseOnlineService}/edit', [LicenseOnlineServiceController::class, 'edit'])->name('license-online-services.edit');
    Route::put('license-online-services/{licenseOnlineService}', [LicenseOnlineServiceController::class, 'update'])->name('license-online-services.update');
    Route::delete('license-online-services/{licenseOnlineService}', [LicenseOnlineServiceController::class, 'destroy'])->name('license-online-services.destroy');

    Route::get('scholars', [ScholarController::class, 'index'])->name('scholars.index');
    Route::get('scholars/create', [ScholarController::class, 'create'])->name('scholars.create');
    Route::post('scholars', [ScholarController::class, 'store'])->name('scholars.store');
    Route::get('scholars/{scholar}/image', [ScholarController::class, 'downloadImage'])->name('scholars.image');
    Route::get('scholars/{scholar}/edit', [ScholarController::class, 'edit'])->name('scholars.edit');
    Route::put('scholars/{scholar}', [ScholarController::class, 'update'])->name('scholars.update');
    Route::delete('scholars/{scholar}', [ScholarController::class, 'destroy'])->name('scholars.destroy');
});
