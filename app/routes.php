<?php
/* ---- Public website ---- */
route('GET', '/', 'page_home');
route('GET', '/about', 'page_about');
route('GET', '/team', 'page_team');
route('GET', '/team/{slug}', 'page_team_show');
route('GET', '/services', 'page_services');
route('GET', '/service/{slug}', 'page_service_show');
route('GET', '/packages', 'page_packages');
route('GET', '/portfolio', 'page_portfolio');
route('GET', '/project/{slug}', 'page_project_show');
route('GET', '/blog', 'page_blog');
route('GET', '/blog/{slug}', 'page_post_show');
route('GET', '/contact', 'page_contact');
route('POST', '/contact', 'contact_submit');
route('GET', '/page/{slug}', 'page_static');
route('GET', '/sitemap.xml', 'page_sitemap');
route('GET', '/robots.txt', 'page_robots');

route('GET', '/login', 'auth_login_form');
route('POST', '/login', 'auth_login');
route('GET', '/register', 'auth_register_form');
route('POST', '/register', 'auth_register');
route('POST', '/logout', 'auth_logout');
route('GET', '/account', 'account_show');
route('POST', '/account', 'account_update');
route('POST', '/account/password', 'account_password');

/* ---- Admin panel (lives under the secret path from config.php) ---- */
aroute('GET', '/login', 'admin_login_form');
aroute('POST', '/login', 'admin_login');
aroute('POST', '/logout', 'admin_logout');
aroute('GET', '/', 'admin_dashboard');
aroute('GET', '/settings/{group}', 'admin_settings_form');
aroute('POST', '/settings/{group}', 'admin_settings_save');
aroute('GET', '/e/{entity}', 'admin_list');
aroute('GET', '/e/{entity}/new', 'admin_form');
aroute('POST', '/e/{entity}/new', 'admin_save');
aroute('GET', '/e/{entity}/{id}', 'admin_form');
aroute('POST', '/e/{entity}/{id}', 'admin_save');
aroute('POST', '/e/{entity}/{id}/delete', 'admin_delete');
aroute('POST', '/e/{entity}/{id}/toggle', 'admin_toggle');
aroute('GET', '/messages', 'admin_messages');
aroute('GET', '/messages/{id}', 'admin_message_show');
aroute('POST', '/messages/{id}/delete', 'admin_message_delete');
aroute('GET', '/users', 'admin_users');
aroute('POST', '/users/{id}/toggle', 'admin_user_toggle');
aroute('POST', '/users/{id}/delete', 'admin_user_delete');
aroute('GET', '/media', 'admin_media');
aroute('POST', '/media', 'admin_media_upload');
aroute('POST', '/media/{id}/delete', 'admin_media_delete');
aroute('POST', '/upload', 'admin_editor_upload');
aroute('GET', '/account', 'admin_account');
aroute('POST', '/account', 'admin_account_save');
