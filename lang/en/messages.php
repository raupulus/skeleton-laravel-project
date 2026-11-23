<?php

return [
    // Navigation
    'welcome' => 'Welcome',
    'home' => 'Home',
    'about' => 'About us',
    'contact' => 'Contact',
    'blog' => 'Blog',
    'pages' => 'Pages',
    'privacy' => 'Privacy policy',
    'cookies' => 'Cookies policy',

    // Authentication
    'login' => 'Login',
    'register' => 'Register',
    'logout' => 'Logout',
    'profile' => 'Profile',

    // Actions
    'settings' => 'Settings',
    'search' => 'Search',
    'read_more' => 'Read more',
    'back' => 'Back',
    'save' => 'Save',
    'cancel' => 'Cancel',
    'delete' => 'Delete',
    'edit' => 'Edit',
    'create' => 'Create',
    'update' => 'Update',

    // Status
    'published' => 'Published',
    'draft' => 'Draft',
    'featured' => 'Featured',
    'active' => 'Active',
    'inactive' => 'Inactive',

    // General
    'all_rights_reserved' => 'All rights reserved',
    'language' => 'Language',
    'no_results' => 'No results found',
    'video_embed' => 'Embedded video player',

    // Contact
    'contact_success' => 'Message sent successfully. We will get back to you soon.',
    'contact_error' => 'There was an error sending the message. Please try again.',

    // ============================================================
    // Home — Hero
    // ============================================================
    'home_hero_badge' => 'Laravel 13 · Filament 5 · Tailwind 4 · Vue 3',
    'home_hero_title' => 'Skeleton Laravel Project',
    'home_hero_description' => 'Production-ready base template. Includes full authentication, Filament admin panel, REST API with Sanctum, translations, SEO, Docker and everything you need to start your next project in minutes.',
    'home_hero_btn_docs' => 'Documentation on Blog',
    'home_hero_btn_admin' => 'Admin Panel',
    'home_hero_btn_api' => 'API Docs',

    // Home — Quick Start
    'home_quickstart_title' => 'Quick start',

    // Home — Features
    'home_features_title' => 'Everything you need, already implemented',
    'home_features_description' => 'Don\'t start from scratch. This skeleton covers the most common features of any professional Laravel project.',

    'home_feat_auth_title' => 'Full authentication',
    'home_feat_auth_desc' => 'Login, registration, email verification and password recovery — for both web and REST API with Sanctum.',

    'home_feat_filament_title' => 'Filament 5 Admin Panel',
    'home_feat_filament_desc' => 'Two separate panels: /admin for administrators and /panel for users. Full CRUD for all models.',

    'home_feat_api_title' => 'Documented REST API',
    'home_feat_api_desc' => 'Versioned API at /api/v1 with Sanctum authentication. Auto-generated documentation with Scribe at /docs.',

    'home_feat_i18n_title' => 'Bilingual ES / EN',
    'home_feat_i18n_desc' => 'Spanish and English across the entire interface. Models with translatable fields via spatie/laravel-translatable. Language selector on the frontend.',

    'home_feat_seo_title' => 'Complete SEO',
    'home_feat_seo_desc' => 'Meta tags, Open Graph, Twitter Cards, JSON-LD, hreflang, canonical and XML sitemap auto-generated with spatie/laravel-sitemap.',

    'home_feat_content_title' => 'Posts, Pages & Categories',
    'home_feat_content_desc' => 'Complete content system with statuses (draft/published), SEO fields, images, categories and translatable fields. All manageable from Filament.',

    'home_feat_settings_title' => 'Dynamic settings',
    'home_feat_settings_desc' => 'Site configuration manageable from the panel: title, description, social media, contact and SEO. Accessible anywhere with setting(\'key\').',

    'home_feat_docker_title' => 'Docker included',
    'home_feat_docker_desc' => 'Full Docker setup ready to use: PHP 8.5, Nginx, PostgreSQL. Development and production environments configured in docker-compose.yml.',

    'home_feat_tests_title' => 'Tests included',
    'home_feat_tests_desc' => 'Feature tests for web and API authentication, panel access, contact form and unit tests for key services with PHPUnit.',

    // Home — Stack
    'home_stack_title' => 'Technology stack',

    // Home — Panels
    'home_panels_title' => 'Included panels',
    'home_panels_description' => 'Access the panels with seeder credentials in development',
    'home_panel_admin_title' => 'Admin Panel',
    'home_panel_admin_desc' => 'Full system management',
    'home_panel_user_title' => 'User Panel',
    'home_panel_user_desc' => 'Profile and own API tokens',
    'home_panel_api_title' => 'API Docs',
    'home_panel_api_desc' => 'Auto-generated documentation',

    // Home — Blog
    'home_blog_subtitle' => 'Blog & Documentation',

    // Carousel (slide-carousel)
    'slide_prev' => 'Previous slide',
    'slide_next' => 'Next slide',
    'slide_go_to' => 'Go to slide :n',

    // Pagination
    'pagination' => 'Pagination',

    // User panel — Welcome widget
    'welcome_greeting' => 'Hello, :name!',
    'active_tokens_count' => 'You have :count active API token(s).',
    'site_description_default' => 'Professional base template for Laravel 13 projects with Filament 5, Sanctum-authenticated REST API, multi-language support, technical SEO, and Docker.',

    // Legal pages — Default texts
    'privacy_default_text' => 'Privacy policy content is managed from the admin panel (Sections → zone "privacy").',
    'cookies_default_text' => 'Cookies policy content is managed from the admin panel (Sections → zone "cookies").',

    // Contact — Form
    'contact_name' => 'Name',
    'contact_email' => 'Email',
    'contact_subject' => 'Subject',
    'contact_message' => 'Message',
    'contact_privacy_accept' => 'I accept the',
    'contact_privacy_link' => 'privacy policy',
    'contact_send' => 'Send message',

    // Validations — Contact
    'validation_name_required' => 'Name is required.',
    'validation_name_max' => 'Name cannot exceed 255 characters.',
    'validation_email_required' => 'Email is required.',
    'validation_email_email' => 'Email is not valid.',
    'validation_subject_required' => 'Subject is required.',
    'validation_message_required' => 'Message is required.',
    'validation_message_max' => 'Message cannot exceed 5,000 characters.',
    'validation_privacy_required' => 'You must accept the privacy policy.',
    'validation_privacy_accepted' => 'You must accept the privacy policy.',
    'validation_recaptcha_required' => 'Security verification is required. Reload the page and try again.',
    'validation_recaptcha_failed' => 'We could not verify that you are not a robot. Please try again.',

    // User panel — API Tokens
    'api_tokens_description' => 'API tokens allow you to securely connect external applications to your account. Each token acts as a "temporary password" that you can revoke at any time without affecting your main password.',
    'api_tokens_create_title' => 'Create new token',
    'api_tokens_placeholder' => 'Token name (e.g. My application)',
    'api_tokens_created_msg' => 'Token generated — copy it now, it won\'t be shown again:',
    'api_tokens_copy' => 'Copy',
    'api_tokens_copied' => 'Copied!',
    'api_tokens_list_title' => 'Active tokens',
    'api_tokens_col_name' => 'Name',
    'api_tokens_col_created' => 'Created',
    'api_tokens_col_last_used' => 'Last used',
    'api_tokens_col_expires' => 'Expires',
    'api_tokens_col_actions' => 'Actions',
    'api_tokens_empty' => 'You don\'t have any API tokens created.',
    'api_tokens_delete_confirm' => 'Are you sure you want to delete this token?',
    'api_tokens_never' => 'Never',
    'api_tokens_no_expiry' => 'No expiry',
    'api_tokens_created_notify' => 'Token created successfully.',
    'api_tokens_deleted_notify' => 'Token deleted successfully.',
    'api_tokens_col_abilities' => 'Abilities',
    'tokens_count' => ':count token|:count tokens',
    'validation_token_name_required' => 'Token name is required.',
    'validation_token_name_max' => 'Name cannot exceed 255 characters.',

    // User panel — Profile
    'profile_email_helper' => 'If you need to change your email, please contact the administrator.',
    'profile_password_helper' => 'Leave blank if you don\'t want to change it. Changing your password revokes all active API tokens.',
    'profile_updated' => 'Profile updated successfully.',

    // Navigation, Accessibility & Footer additions
    'terms' => 'Terms & conditions',
    'footer_links' => 'Links',
    'footer_pages' => 'Featured pages',
    'footer_social' => 'Social media',
    'skip_to_content' => 'Skip to main content',
    'nav_primary' => 'Primary navigation',
    'admin_panel' => 'Admin Panel',
    'breadcrumb' => 'Breadcrumb',
    'back_to_blog' => 'Back to blog',
    'opens_in_new_tab' => 'opens in a new tab',
    'menu_open' => 'Open navigation menu',
    'menu_close' => 'Close navigation menu',
    'close' => 'Close',
    'language_switcher' => 'Language selector',
    'carousel_label' => 'Featured carousel',
    'slide_pause' => 'Pause carousel',
    'slide_play' => 'Play carousel',
    'slide_announce' => 'Slide :current of :total',

    // Blog — Filters & Search
    'blog_search_label' => 'Search articles',
    'blog_search_placeholder' => 'Search by title or content...',
    'blog_all_categories' => 'All',
    'blog_clear_filters' => 'Clear filters',
    'submitting' => 'Submitting...',

    // GDPR & additional legal pages
    'terms_default_text' => 'Terms and conditions content is managed from the admin panel (Pages → "terms" or Sections → "terms" zone).',
    'terms_seo_description' => 'Read the legal terms and conditions for using the platform.',
    'gdpr_register_notice' => 'Data controller: :site. Purpose: manage your account and access to the user panel. Legal basis: explicit consent and service performance. Rights: access, rectification and erasure by contacting :email.',
    'gdpr_contact_notice' => 'Data controller: :site. Purpose: respond to your inquiry. Legal basis: explicit consent when submitting the form. Rights: access, rectification and erasure by contacting :email.',

    // Auth SEO titles & descriptions
    'auth_login_title' => 'Log in',
    'auth_login_description' => 'Sign in to access your account and user panel.',
    'auth_register_title' => 'Create account',
    'auth_register_description' => 'Register to access the user panel and manage your API tokens.',
    'auth_forgot_title' => 'Forgot password',
    'auth_forgot_description' => 'Request an email link to reset your password.',
    'auth_reset_title' => 'Reset password',
    'auth_reset_description' => 'Set a new password for your account.',
    'auth_confirm_title' => 'Confirm password',
    'auth_confirm_description' => 'Confirm your current password to continue to this secure area.',
    'auth_verify_title' => 'Verify email address',
    'auth_verify_description' => 'Verify your email address to activate your account.',

    // HTTP Errors
    'error_403_title' => 'Access denied',
    'error_404_title' => 'Page not found',
    'error_419_title' => 'Page expired',
    'error_429_title' => 'Too many requests',
    'error_500_title' => 'Internal server error',
    'error_503_title' => 'Service temporarily unavailable',
    'back_home' => 'Back to home',

    // Security / Account status / Tokens
    'account_deactivated' => 'Your account has been deactivated. Please contact the administrator.',
    'api_tokens_limit_reached' => 'You have reached the maximum limit of :max active tokens.',
    'api_token_limit_reached' => 'You have reached the maximum limit of :max active tokens.',
    'password_reset_link_sent_if_exists' => 'If the email address exists in our system, you will receive a password reset link.',

    // Static pages & blog SEO
    'about_seo_description' => 'Learn more about our platform, architecture and team.',
    'privacy_seo_description' => 'Read our privacy and data protection policy.',
    'cookies_seo_description' => 'Information about how cookies are used on our platform.',
    'contact_seo_description' => 'Get in touch with our team through the official contact form.',
    'blog_seo_description' => 'Articles, technical guides and news from our platform.',
    'page_number' => 'Page :page',

    // Additional validations (Contact & API)
    'validation_email_max' => 'The email address may not be greater than 255 characters.',
    'validation_subject_max' => 'The subject may not be greater than 255 characters.',
    'validation_email_unique' => 'This email address is already registered.',
    'validation_password_required' => 'The password is required.',
    'validation_password_min' => 'The password does not meet the minimum required length.',
    'validation_password_confirmed' => 'The password confirmation does not match.',
    'validation_token_required' => 'The reset token is required.',

    // API v1 responses
    'api_registered' => 'User registered successfully.',
    'api_logged_in' => 'Logged in successfully.',
    'api_logged_out' => 'Logged out successfully.',
    'api_token_created' => 'API token created successfully.',
    'api_token_not_found' => 'API token not found.',
    'api_token_deleted' => 'API token deleted successfully.',
    'api_validation_error' => 'The given data was invalid.',
    'api_unauthenticated' => 'Unauthenticated.',
    'api_forbidden' => 'You are not authorized to perform this action.',
    'api_not_found' => 'Resource not found.',
    'api_method_not_allowed' => 'HTTP method not allowed.',
    'api_too_many_requests' => 'Too many requests. Please try again later.',
    'api_content_created' => 'Content entry created successfully.',
    'api_content_updated' => 'Content entry updated successfully.',
    'api_content_conflict' => 'An entry with that slug already exists in the target collection.',
    'api_content_collection_not_found' => 'The requested collection is not registered in this instance.',
    'api_media_uploaded' => 'Media file uploaded successfully.',
    'api_media_reused' => 'Media file reused by SHA-256 match.',
    'api_media_updated' => 'File metadata updated successfully.',
    'api_media_replaced' => 'Image replaced successfully keeping its identifier.',
    'api_media_invalid' => 'The uploaded file does not have an allowed safe format.',
    'gallery' => 'Gallery',
    'tags' => 'Tags',
    'validation_file_not_found' => 'The referenced file does not exist.',
    'validation_file_forbidden' => 'You do not have permission to link this private file.',
    'validation_file_must_be_image' => 'The referenced file must be a valid image.',
    'validation_file_missing_on_disk' => 'The referenced file is not available on disk.',
    'file_deleted' => 'File deleted successfully.',

    // Emails
    'welcome_subject' => 'Welcome to our platform',
    'mail_welcome_subject' => 'Welcome to :site',
    'mail_welcome_greeting' => 'Welcome, :name!',
    'mail_welcome_thanks' => 'Thank you for registering at :site.',
    'mail_welcome_body' => 'Your account has been created successfully. You can access the user panel from our website.',
    'mail_contact_subject' => 'New contact message: :subject',
    'mail_contact_heading' => 'New contact message',
];
