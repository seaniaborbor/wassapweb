<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================
// PUBLIC ROUTES - No authentication required
// ============================================

// Home
$routes->get('/', 'Public\Home::index');

// Pages
$routes->get('/about', 'Public\About::index');
$routes->get('/team', 'Public\Team::index');
$routes->get('/gallery', 'Public\Gallery::index');
$routes->get('/news', 'Public\News::index');
$routes->get('/news/(:segment)', 'Public\News::show/$1');
$routes->get('/events', 'Public\Events::index');
$routes->get('/events/(:segment)', 'Public\Events::show/$1');
$routes->get('/contact', 'Public\Contact::index');
$routes->post('/contact/send', 'Public\Contact::send');
$routes->get('/membership', 'Public\Membership::index');
$routes->post('/membership/register', 'Public\Membership::register');
$routes->get('/donate', 'Public\Donate::index');
$routes->post('/donate/submit', 'Public\Donate::submit');
$routes->get('/documents', 'Public\Documents::index');
$routes->get('/documents/download/(:num)', 'Public\Documents::download/$1');
$routes->get('/faq', 'Public\Faq::index');
$routes->get('/privacy-policy', 'Public\Pages::privacy');
$routes->get('/terms-conditions', 'Public\Pages::terms');

// Newsletter
$routes->post('/newsletter/subscribe', 'Public\Newsletter::subscribe');
$routes->get('/newsletter/unsubscribe/(:any)', 'Public\Newsletter::unsubscribe/$1');

// Sitemap & Robots
$routes->get('/sitemap.xml', 'Public\Seo::sitemap');
$routes->get('/robots.txt', 'Public\Seo::robots');

// ============================================
// AUTHENTICATION ROUTES - Public access
// ============================================

// Login
$routes->get('/login', 'Auth\Login::index');
$routes->post('/login/authenticate', 'Auth\Login::authenticate');
$routes->get('/logout', 'Auth\Login::logout');

// Password Reset
$routes->get('/forgot-password', 'Auth\ForgotPassword::index');
$routes->post('/forgot-password/send', 'Auth\ForgotPassword::sendResetLink');
$routes->get('/reset-password/(:any)', 'Auth\ForgotPassword::reset/$1');
$routes->post('/reset-password/update', 'Auth\ForgotPassword::updatePassword');

// ============================================
// REGISTRATION - DISABLED (Admin only)
// ============================================
// $routes->get('/register', 'Auth\Register::index');
// $routes->post('/register/create', 'Auth\Register::create');

// ============================================
// ADMIN ROUTES - Protected by auth filter
// ============================================

$routes->group('admin', ['filter' => 'auth'], function($routes) {
    
    // ============================================
    // DASHBOARD
    // ============================================
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('dashboard/stats', 'Admin\Dashboard::getStats');
    $routes->get('dashboard/recent', 'Admin\Dashboard::getRecentActivity');
    
    // ============================================
    // PROFILE
    // ============================================
    $routes->group('profile', function($routes) {
        $routes->get('/', 'Admin\Profile::index');
        $routes->post('update', 'Admin\Profile::update');
        $routes->post('update-password', 'Admin\Profile::updatePassword');
    });
    
    // ============================================
    // SETTINGS
    // ============================================
    $routes->group('settings', ['filter' => 'permission:settings.view'], function($routes) {
        $routes->get('/', 'Admin\Settings::index');
        $routes->post('update', 'Admin\Settings::update', ['filter' => 'permission:settings.edit']);
        $routes->post('reset', 'Admin\Settings::reset', ['filter' => 'permission:settings.edit']);
        $routes->post('upload', 'Admin\Settings::upload', ['filter' => 'permission:settings.edit']);
        $routes->post('testEmail', 'Admin\Settings::testEmail', ['filter' => 'permission:settings.edit']);
    });
    
    // ============================================
    // USERS MANAGEMENT
    // ============================================
    $routes->group('users', ['filter' => 'permission:users.view'], function($routes) {
        $routes->get('/', 'Admin\Users::index');
        $routes->get('create', 'Admin\Users::create', ['filter' => 'permission:users.create']);
        $routes->post('store', 'Admin\Users::store', ['filter' => 'permission:users.create']);
        $routes->get('edit/(:num)', 'Admin\Users::edit/$1', ['filter' => 'permission:users.edit']);
        $routes->post('update/(:num)', 'Admin\Users::update/$1', ['filter' => 'permission:users.edit']);
        $routes->post('delete/(:num)', 'Admin\Users::delete/$1', ['filter' => 'permission:users.delete']);
        $routes->post('toggleStatus/(:num)', 'Admin\Users::toggleStatus/$1', ['filter' => 'permission:users.edit']);
    });
    
    // ============================================
    // ROLES & PERMISSIONS
    // ============================================
    $routes->group('roles', ['filter' => 'permission:roles.view'], function($routes) {
        $routes->get('/', 'Admin\Roles::index');
        $routes->get('create', 'Admin\Roles::create', ['filter' => 'permission:roles.create']);
        $routes->post('store', 'Admin\Roles::store', ['filter' => 'permission:roles.create']);
        $routes->get('edit/(:num)', 'Admin\Roles::edit/$1', ['filter' => 'permission:roles.edit']);
        $routes->post('update/(:num)', 'Admin\Roles::update/$1', ['filter' => 'permission:roles.edit']);
        $routes->post('delete/(:num)', 'Admin\Roles::delete/$1', ['filter' => 'permission:roles.delete']);
        $routes->get('permissions/(:num)', 'Admin\Roles::getPermissions/$1');
    });
    
    // ============================================
    // BLOG MANAGEMENT
    // ============================================
    $routes->group('posts', ['filter' => 'permission:posts.view'], function($routes) {
        $routes->get('/', 'Admin\Posts::index');
        $routes->get('create', 'Admin\Posts::create', ['filter' => 'permission:posts.create']);
        $routes->post('store', 'Admin\Posts::store', ['filter' => 'permission:posts.create']);
        $routes->get('edit/(:num)', 'Admin\Posts::edit/$1', ['filter' => 'permission:posts.edit']);
        $routes->put('update/(:num)', 'Admin\Posts::update/$1', ['filter' => 'permission:posts.edit']);
        $routes->post('delete/(:num)', 'Admin\Posts::delete/$1', ['filter' => 'permission:posts.delete']);
        $routes->post('removeImage/(:num)', 'Admin\Posts::removeImage/$1', ['filter' => 'permission:posts.edit']);
    });
    
    // ============================================
    // CATEGORIES
    // ============================================
    $routes->group('categories', ['filter' => 'permission:categories.view'], function($routes) {
        $routes->get('/', 'Admin\Categories::index');
        $routes->get('create', 'Admin\Categories::create', ['filter' => 'permission:categories.create']);
        $routes->post('store', 'Admin\Categories::store', ['filter' => 'permission:categories.create']);
        $routes->get('edit/(:num)', 'Admin\Categories::edit/$1', ['filter' => 'permission:categories.edit']);
        $routes->put('update/(:num)', 'Admin\Categories::update/$1', ['filter' => 'permission:categories.edit']);
        $routes->post('delete/(:num)', 'Admin\Categories::delete/$1', ['filter' => 'permission:categories.delete']);
        $routes->get('options', 'Admin\Categories::getOptions');
        $routes->post('toggleStatus/(:num)', 'Admin\Categories::toggleStatus/$1', ['filter' => 'permission:categories.edit']);
        $routes->get('export', 'Admin\Categories::export', ['filter' => 'permission:categories.view']);
        $routes->get('stats', 'Admin\Categories::getStats', ['filter' => 'permission:categories.view']);
    });
    
    // ============================================
    // TAGS
    // ============================================
    $routes->group('tags', ['filter' => 'permission:tags.view'], function($routes) {
        $routes->get('/', 'Admin\Tags::index');
        $routes->get('create', 'Admin\Tags::create', ['filter' => 'permission:tags.create']);
        $routes->post('store', 'Admin\Tags::store', ['filter' => 'permission:tags.create']);
        $routes->get('edit/(:num)', 'Admin\Tags::edit/$1', ['filter' => 'permission:tags.edit']);
        $routes->put('update/(:num)', 'Admin\Tags::update/$1', ['filter' => 'permission:tags.edit']);
        $routes->post('delete/(:num)', 'Admin\Tags::delete/$1', ['filter' => 'permission:tags.delete']);
        $routes->get('search', 'Admin\Tags::search');
        $routes->post('toggleStatus/(:num)', 'Admin\Tags::toggleStatus/$1', ['filter' => 'permission:tags.edit']);
    });
    
    // ============================================
    // TEAM MANAGEMENT
    // ============================================
    $routes->group('team', ['filter' => 'permission:team.view'], function($routes) {
        $routes->get('/', 'Admin\Team::index');
        $routes->get('create', 'Admin\Team::create', ['filter' => 'permission:team.create']);
        $routes->post('store', 'Admin\Team::store', ['filter' => 'permission:team.create']);
        $routes->get('edit/(:num)', 'Admin\Team::edit/$1', ['filter' => 'permission:team.edit']);
        $routes->put('update/(:num)', 'Admin\Team::update/$1', ['filter' => 'permission:team.edit']);
        $routes->post('delete/(:num)', 'Admin\Team::delete/$1', ['filter' => 'permission:team.delete']);
        $routes->post('toggleStatus/(:num)', 'Admin\Team::toggleStatus/$1', ['filter' => 'permission:team.edit']);
        $routes->post('updateOrder', 'Admin\Team::updateOrder', ['filter' => 'permission:team.edit']);
        $routes->post('removePhoto/(:num)', 'Admin\Team::removePhoto/$1', ['filter' => 'permission:team.edit']);
    });
    
    // ============================================
    // GALLERY MANAGEMENT
    // ============================================
    $routes->group('gallery', ['filter' => 'permission:gallery.view'], function($routes) {
        $routes->get('/', 'Admin\Gallery::index');
        $routes->get('create', 'Admin\Gallery::create', ['filter' => 'permission:gallery.create']);
        $routes->post('store', 'Admin\Gallery::store', ['filter' => 'permission:gallery.create']);
        $routes->get('edit/(:num)', 'Admin\Gallery::edit/$1', ['filter' => 'permission:gallery.edit']);
        $routes->put('update/(:num)', 'Admin\Gallery::update/$1', ['filter' => 'permission:gallery.edit']);
        $routes->post('delete/(:num)', 'Admin\Gallery::delete/$1', ['filter' => 'permission:gallery.delete']);
        $routes->post('toggleStatus/(:num)', 'Admin\Gallery::toggleStatus/$1', ['filter' => 'permission:gallery.edit']);
        $routes->post('updateOrder', 'Admin\Gallery::updateOrder', ['filter' => 'permission:gallery.edit']);
        $routes->post('removeImage/(:num)', 'Admin\Gallery::removeImage/$1', ['filter' => 'permission:gallery.edit']);
        $routes->get('bulk-upload', 'Admin\Gallery::bulkUpload', ['filter' => 'permission:gallery.create']);
        $routes->post('process-bulk-upload', 'Admin\Gallery::processBulkUpload', ['filter' => 'permission:gallery.create']);
        $routes->get('categories', 'Admin\Gallery::getCategories');
    });
    
    // ============================================
    // CAROUSEL MANAGEMENT
    // ============================================
    $routes->group('carousel', ['filter' => 'permission:carousel.view'], function($routes) {
        $routes->get('/', 'Admin\Carousel::index');
        $routes->get('create', 'Admin\Carousel::create', ['filter' => 'permission:carousel.create']);
        $routes->post('store', 'Admin\Carousel::store', ['filter' => 'permission:carousel.create']);
        $routes->get('edit/(:num)', 'Admin\Carousel::edit/$1', ['filter' => 'permission:carousel.edit']);
        $routes->put('update/(:num)', 'Admin\Carousel::update/$1', ['filter' => 'permission:carousel.edit']);
        $routes->post('delete/(:num)', 'Admin\Carousel::delete/$1', ['filter' => 'permission:carousel.delete']);
        $routes->post('toggleStatus/(:num)', 'Admin\Carousel::toggleStatus/$1', ['filter' => 'permission:carousel.edit']);
        $routes->post('updateOrder', 'Admin\Carousel::updateOrder', ['filter' => 'permission:carousel.edit']);
        $routes->post('removeImage/(:num)', 'Admin\Carousel::removeImage/$1', ['filter' => 'permission:carousel.edit']);
        $routes->get('preview', 'Admin\Carousel::preview', ['filter' => 'permission:carousel.view']);
    });
    
    // ============================================
    // MEMBERS MANAGEMENT
    // ============================================
    $routes->group('members', ['filter' => 'permission:members.view'], function($routes) {
        $routes->get('/', 'Admin\Members::index');
        $routes->get('create', 'Admin\Members::create', ['filter' => 'permission:members.create']);
        $routes->post('store', 'Admin\Members::store', ['filter' => 'permission:members.create']);
        $routes->get('edit/(:num)', 'Admin\Members::edit/$1', ['filter' => 'permission:members.edit']);
        $routes->put('update/(:num)', 'Admin\Members::update/$1', ['filter' => 'permission:members.edit']);
        $routes->post('delete/(:num)', 'Admin\Members::delete/$1', ['filter' => 'permission:members.delete']);
        $routes->get('view/(:num)', 'Admin\Members::view/$1', ['filter' => 'permission:members.view']);
        $routes->post('toggleStatus/(:num)', 'Admin\Members::toggleStatus/$1', ['filter' => 'permission:members.edit']);
        $routes->post('bulkStatusUpdate', 'Admin\Members::bulkStatusUpdate', ['filter' => 'permission:members.edit']);
        $routes->post('bulkDelete', 'Admin\Members::bulkDelete', ['filter' => 'permission:members.delete']);
        $routes->get('export', 'Admin\Members::export', ['filter' => 'permission:members.view']);
        $routes->get('send-email/(:num)', 'Admin\Members::sendEmail/$1', ['filter' => 'permission:members.edit']);
        $routes->post('removePhoto/(:num)', 'Admin\Members::removePhoto/$1', ['filter' => 'permission:members.edit']);
        $routes->get('stats', 'Admin\Members::getStats', ['filter' => 'permission:members.view']);
    });
    
    // ============================================
    // DONATIONS MANAGEMENT
    // ============================================
    $routes->group('donations', ['filter' => 'permission:donations.view'], function($routes) {
        $routes->get('/', 'Admin\Donations::index');
        $routes->get('create', 'Admin\Donations::create', ['filter' => 'permission:donations.create']);
        $routes->post('store', 'Admin\Donations::store', ['filter' => 'permission:donations.create']);
        $routes->get('edit/(:num)', 'Admin\Donations::edit/$1', ['filter' => 'permission:donations.edit']);
        $routes->put('update/(:num)', 'Admin\Donations::update/$1', ['filter' => 'permission:donations.edit']);
        $routes->post('delete/(:num)', 'Admin\Donations::delete/$1', ['filter' => 'permission:donations.delete']);
        $routes->get('view/(:num)', 'Admin\Donations::view/$1', ['filter' => 'permission:donations.view']);
        $routes->post('verify/(:num)', 'Admin\Donations::verify/$1', ['filter' => 'permission:donations.edit']);
        $routes->post('reject/(:num)', 'Admin\Donations::reject/$1', ['filter' => 'permission:donations.edit']);
        $routes->get('export', 'Admin\Donations::export', ['filter' => 'permission:donations.view']);
        $routes->get('stats', 'Admin\Donations::getStats', ['filter' => 'permission:donations.view']);
        $routes->post('send-receipt/(:num)', 'Admin\Donations::sendReceipt/$1', ['filter' => 'permission:donations.edit']);
    });
    
    // ============================================
    // NEWSLETTERS
    // ============================================
    $routes->group('newsletters', ['filter' => 'permission:newsletters.view'], function($routes) {
        $routes->get('/', 'Admin\Newsletters::index');
        $routes->get('create', 'Admin\Newsletters::create', ['filter' => 'permission:newsletters.create']);
        $routes->post('store', 'Admin\Newsletters::store', ['filter' => 'permission:newsletters.create']);
        $routes->get('edit/(:num)', 'Admin\Newsletters::edit/$1', ['filter' => 'permission:newsletters.edit']);
        $routes->post('update/(:num)', 'Admin\Newsletters::update/$1', ['filter' => 'permission:newsletters.edit']);
        $routes->post('delete/(:num)', 'Admin\Newsletters::delete/$1', ['filter' => 'permission:newsletters.delete']);
        $routes->post('toggleStatus/(:num)', 'Admin\Newsletters::toggleStatus/$1', ['filter' => 'permission:newsletters.edit']);
        $routes->get('export', 'Admin\Newsletters::export', ['filter' => 'permission:newsletters.view']);
        $routes->get('import', 'Admin\Newsletters::import', ['filter' => 'permission:newsletters.create']);
        $routes->post('process-import', 'Admin\Newsletters::processImport', ['filter' => 'permission:newsletters.create']);
        $routes->get('send', 'Admin\Newsletters::send', ['filter' => 'permission:newsletters.create']);
        $routes->post('sendBulk', 'Admin\Newsletters::sendBulk', ['filter' => 'permission:newsletters.create']);
        $routes->get('preview', 'Admin\Newsletters::preview', ['filter' => 'permission:newsletters.create']);
        $routes->get('stats', 'Admin\Newsletters::getStats', ['filter' => 'permission:newsletters.view']);
    });
    
    // ============================================
    // CONTACT MESSAGES
    // ============================================
    $routes->group('contacts', ['filter' => 'permission:contacts.view'], function($routes) {
        $routes->get('/', 'Admin\Contacts::index');
        $routes->get('view/(:num)', 'Admin\Contacts::view/$1', ['filter' => 'permission:contacts.view']);
        $routes->get('reply/(:num)', 'Admin\Contacts::reply/$1', ['filter' => 'permission:contacts.edit']);
        $routes->post('reply/(:num)', 'Admin\Contacts::reply/$1', ['filter' => 'permission:contacts.edit']);
        $routes->post('delete/(:num)', 'Admin\Contacts::delete/$1', ['filter' => 'permission:contacts.delete']);
        $routes->post('bulk-delete', 'Admin\Contacts::bulkDelete', ['filter' => 'permission:contacts.delete']);
        $routes->post('markRead/(:num)', 'Admin\Contacts::markRead/$1', ['filter' => 'permission:contacts.edit']);
        $routes->post('markUnread/(:num)', 'Admin\Contacts::markUnread/$1', ['filter' => 'permission:contacts.edit']);
        $routes->post('toggleStatus/(:num)', 'Admin\Contacts::toggleStatus/$1', ['filter' => 'permission:contacts.edit']);
        $routes->get('export', 'Admin\Contacts::export', ['filter' => 'permission:contacts.view']);
        $routes->post('autoReply/(:num)', 'Admin\Contacts::autoReply/$1', ['filter' => 'permission:contacts.edit']);
        $routes->get('stats', 'Admin\Contacts::getStats', ['filter' => 'permission:contacts.view']);
    });
    
    // ============================================
    // DOCUMENTS
    // ============================================
    $routes->group('documents', ['filter' => 'permission:documents.view'], function($routes) {
        $routes->get('/', 'Admin\Documents::index');
        $routes->get('create', 'Admin\Documents::create', ['filter' => 'permission:documents.create']);
        $routes->post('store', 'Admin\Documents::store', ['filter' => 'permission:documents.create']);
        $routes->get('edit/(:num)', 'Admin\Documents::edit/$1', ['filter' => 'permission:documents.edit']);
        $routes->post('update/(:num)', 'Admin\Documents::update/$1', ['filter' => 'permission:documents.edit']);
        $routes->post('delete/(:num)', 'Admin\Documents::delete/$1', ['filter' => 'permission:documents.delete']);
        $routes->get('view/(:num)', 'Admin\Documents::view/$1', ['filter' => 'permission:documents.view']);
        $routes->get('download/(:num)', 'Admin\Documents::download/$1', ['filter' => 'permission:documents.view']);
        $routes->post('toggleStatus/(:num)', 'Admin\Documents::toggleStatus/$1', ['filter' => 'permission:documents.edit']);
        $routes->post('bulk-delete', 'Admin\Documents::bulkDelete', ['filter' => 'permission:documents.delete']);
        $routes->get('export', 'Admin\Documents::export', ['filter' => 'permission:documents.view']);
        $routes->get('stats', 'Admin\Documents::getStats', ['filter' => 'permission:documents.view']);
    });
    
    // ============================================
    // FAQS
    // ============================================
    $routes->group('faqs', ['filter' => 'permission:faqs.view'], function($routes) {
        $routes->get('/', 'Admin\Faqs::index');
        $routes->get('create', 'Admin\Faqs::create', ['filter' => 'permission:faqs.create']);
        $routes->post('store', 'Admin\Faqs::store', ['filter' => 'permission:faqs.create']);
        $routes->get('edit/(:num)', 'Admin\Faqs::edit/$1', ['filter' => 'permission:faqs.edit']);
        $routes->post('update/(:num)', 'Admin\Faqs::update/$1', ['filter' => 'permission:faqs.edit']);
        $routes->post('delete/(:num)', 'Admin\Faqs::delete/$1', ['filter' => 'permission:faqs.delete']);
        $routes->post('toggleStatus/(:num)', 'Admin\Faqs::toggleStatus/$1', ['filter' => 'permission:faqs.edit']);
        $routes->post('updateOrder', 'Admin\Faqs::updateOrder', ['filter' => 'permission:faqs.edit']);
        $routes->get('export', 'Admin\Faqs::export', ['filter' => 'permission:faqs.view']);
        $routes->post('bulk-delete', 'Admin\Faqs::bulkDelete', ['filter' => 'permission:faqs.delete']);
        $routes->get('stats', 'Admin\Faqs::getStats', ['filter' => 'permission:faqs.view']);
        $routes->get('preview', 'Admin\Faqs::preview', ['filter' => 'permission:faqs.view']);
    });
    
    // ============================================
    // EVENTS
    // ============================================
    $routes->group('events', ['filter' => 'permission:events.view'], function($routes) {
        $routes->get('/', 'Admin\Events::index');
        $routes->get('create', 'Admin\Events::create', ['filter' => 'permission:events.create']);
        $routes->post('store', 'Admin\Events::store', ['filter' => 'permission:events.create']);
        $routes->get('edit/(:num)', 'Admin\Events::edit/$1', ['filter' => 'permission:events.edit']);
        $routes->post('update/(:num)', 'Admin\Events::update/$1', ['filter' => 'permission:events.edit']);
        $routes->post('delete/(:num)', 'Admin\Events::delete/$1', ['filter' => 'permission:events.delete']);
        $routes->get('view/(:num)', 'Admin\Events::view/$1', ['filter' => 'permission:events.view']);
        $routes->post('toggleStatus/(:num)', 'Admin\Events::toggleStatus/$1', ['filter' => 'permission:events.edit']);
        $routes->get('export', 'Admin\Events::export', ['filter' => 'permission:events.view']);
        $routes->post('removeImage/(:num)', 'Admin\Events::removeImage/$1', ['filter' => 'permission:events.edit']);
    });
    
    // ============================================
    // SEO MANAGEMENT
    // ============================================
    $routes->group('seo', ['filter' => 'permission:seo.view'], function($routes) {
        $routes->get('/', 'Admin\Seo::index');
        $routes->get('create', 'Admin\Seo::create', ['filter' => 'permission:seo.create']);
        $routes->post('store', 'Admin\Seo::store', ['filter' => 'permission:seo.create']);
        $routes->get('edit/(:num)', 'Admin\Seo::edit/$1', ['filter' => 'permission:seo.edit']);
        $routes->post('update/(:num)', 'Admin\Seo::update/$1', ['filter' => 'permission:seo.edit']);
        $routes->post('delete/(:num)', 'Admin\Seo::delete/$1', ['filter' => 'permission:seo.delete']);
        $routes->post('toggleStatus/(:num)', 'Admin\Seo::toggleStatus/$1', ['filter' => 'permission:seo.edit']);
        $routes->get('export', 'Admin\Seo::export', ['filter' => 'permission:seo.view']);
        $routes->post('generate-sitemap', 'Admin\Seo::generateSitemap', ['filter' => 'permission:seo.edit']);
        $routes->post('generate-robots', 'Admin\Seo::generateRobots', ['filter' => 'permission:seo.edit']);
        $routes->get('analysis', 'Admin\Seo::analysis', ['filter' => 'permission:seo.view']);
    });
    
    // ============================================
    // AUDIT LOGS
    // ============================================
    $routes->group('audit', ['filter' => 'permission:audit.view'], function($routes) {
        $routes->get('/', 'Admin\Audit::index');
        $routes->get('view/(:num)', 'Admin\Audit::view/$1', ['filter' => 'permission:audit.view']);
        $routes->post('clear', 'Admin\Audit::clear', ['filter' => 'permission:audit.delete']);
        $routes->get('export', 'Admin\Audit::export', ['filter' => 'permission:audit.view']);
        $routes->get('stats', 'Admin\Audit::getStats', ['filter' => 'permission:audit.view']);
        $routes->get('recent', 'Admin\Audit::getRecent', ['filter' => 'permission:audit.view']);
    });
    
    // ============================================
    // ANALYTICS
    // ============================================
    $routes->group('analytics', ['filter' => 'permission:analytics.view'], function($routes) {
        $routes->get('/', 'Admin\Analytics::index');
        $routes->get('real-time', 'Admin\Analytics::getRealTime');
        $routes->get('data', 'Admin\Analytics::getData');
        $routes->get('export', 'Admin\Analytics::export');
        $routes->post('clear', 'Admin\Analytics::clear', ['filter' => 'permission:analytics.delete']);
    });
    
    // ============================================
    // THEME CUSTOMIZATION
    // ============================================
    $routes->group('theme', ['filter' => 'permission:theme.view'], function($routes) {
        $routes->get('/', 'Admin\Theme::index');
        $routes->get('settings', 'Admin\Theme::settings', ['filter' => 'permission:theme.edit']);
        $routes->post('update', 'Admin\Theme::update', ['filter' => 'permission:theme.edit']);
        $routes->post('reset', 'Admin\Theme::reset', ['filter' => 'permission:theme.edit']);
        $routes->get('activate/(:any)', 'Admin\Theme::activate/$1', ['filter' => 'permission:theme.edit']);
        $routes->get('install/(:any)', 'Admin\Theme::install/$1', ['filter' => 'permission:theme.edit']);
        $routes->get('uninstall/(:any)', 'Admin\Theme::uninstall/$1', ['filter' => 'permission:theme.edit']);
        $routes->get('preview/(:any)', 'Admin\Theme::preview/$1', ['filter' => 'permission:theme.view']);
    });
    
    // ============================================
    // BACKUP MANAGER
    // ============================================
    $routes->group('backup', ['filter' => 'permission:backup.view'], function($routes) {
        $routes->get('/', 'Admin\Backup::index');
        $routes->post('create-database', 'Admin\Backup::createDatabase', ['filter' => 'permission:backup.create']);
        $routes->post('create-full', 'Admin\Backup::createFull', ['filter' => 'permission:backup.create']);
        $routes->get('download/(:num)', 'Admin\Backup::download/$1', ['filter' => 'permission:backup.view']);
        $routes->post('delete/(:num)', 'Admin\Backup::delete/$1', ['filter' => 'permission:backup.delete']);
        $routes->post('clean', 'Admin\Backup::clean', ['filter' => 'permission:backup.delete']);
        $routes->post('restore/(:num)', 'Admin\Backup::restore/$1', ['filter' => 'permission:backup.create']);
    });
});

// ============================================
// 404 HANDLER
// ============================================
$routes->set404Override(function() {
    $data = [
        'title' => 'Page Not Found',
        'meta_description' => 'The page you are looking for does not exist.',
    ];
    return view('errors/html/error_404', $data);
});