<?php

return [
    // Navegación
    'welcome' => 'Bienvenido',
    'home' => 'Inicio',
    'about' => 'Sobre nosotros',
    'contact' => 'Contacto',
    'blog' => 'Blog',
    'pages' => 'Páginas',
    'privacy' => 'Política de privacidad',
    'cookies' => 'Política de cookies',

    // Autenticación
    'login' => 'Iniciar sesión',
    'register' => 'Registrarse',
    'logout' => 'Cerrar sesión',
    'profile' => 'Perfil',

    // Acciones
    'settings' => 'Configuración',
    'search' => 'Buscar',
    'read_more' => 'Leer más',
    'back' => 'Volver',
    'save' => 'Guardar',
    'cancel' => 'Cancelar',
    'delete' => 'Eliminar',
    'edit' => 'Editar',
    'create' => 'Crear',
    'update' => 'Actualizar',

    // Estados
    'published' => 'Publicado',
    'draft' => 'Borrador',
    'featured' => 'Destacado',
    'active' => 'Activo',
    'inactive' => 'Inactivo',

    // General
    'all_rights_reserved' => 'Todos los derechos reservados',
    'language' => 'Idioma',
    'no_results' => 'No se encontraron resultados',
    'video_embed' => 'Reproductor de vídeo embebido',

    // Contacto
    'contact_success' => 'Mensaje enviado correctamente. Nos pondremos en contacto contigo pronto.',
    'contact_error' => 'Hubo un error al enviar el mensaje. Inténtalo de nuevo.',

    // ============================================================
    // Home — Hero
    // ============================================================
    'home_hero_badge' => 'Laravel 13 · Filament 5 · Tailwind 4 · Vue 3',
    'home_hero_title' => 'Skeleton Laravel Project',
    'home_hero_description' => 'Plantilla base lista para producción. Incluye autenticación completa, panel admin Filament, API REST con Sanctum, traducciones, SEO, Docker y todo lo necesario para arrancar tu próximo proyecto en minutos.',
    'home_hero_btn_docs' => 'Documentación en el Blog',
    'home_hero_btn_admin' => 'Panel Admin',
    'home_hero_btn_api' => 'API Docs',

    // Home — Quick Start
    'home_quickstart_title' => 'Inicio rápido',

    // Home — Features
    'home_features_title' => 'Todo lo que necesitas, ya implementado',
    'home_features_description' => 'No empieces desde cero. Este skeleton cubre las funcionalidades más comunes de cualquier proyecto Laravel profesional.',

    'home_feat_auth_title' => 'Autenticación completa',
    'home_feat_auth_desc' => 'Login, registro, verificación de email y recuperación de contraseña — tanto para web como para API REST con Sanctum.',

    'home_feat_filament_title' => 'Panel Admin Filament 5',
    'home_feat_filament_desc' => 'Dos paneles separados: /admin para administradores y /panel para usuarios. CRUD completo de todos los modelos.',

    'home_feat_api_title' => 'API REST documentada',
    'home_feat_api_desc' => 'API versionada en /api/v1 con autenticación Sanctum. Documentación auto-generada con Scribe en /docs.',

    'home_feat_i18n_title' => 'Bilingüe ES / EN',
    'home_feat_i18n_desc' => 'Español e inglés en toda la interfaz. Modelos con campos traducibles vía spatie/laravel-translatable. Selector de idioma en el frontend.',

    'home_feat_seo_title' => 'SEO completo',
    'home_feat_seo_desc' => 'Meta tags, Open Graph, Twitter Cards, JSON-LD, hreflang, canonical y sitemap XML generado automáticamente con spatie/laravel-sitemap.',

    'home_feat_content_title' => 'Posts, Pages y Categorías',
    'home_feat_content_desc' => 'Sistema de contenido completo con estados (draft/published), campos SEO, imágenes, categorías y campos traducibles. Todo gestionable desde Filament.',

    'home_feat_settings_title' => 'Settings dinámicos',
    'home_feat_settings_desc' => 'Configuración del sitio gestionable desde el panel: título, descripción, redes sociales, contacto y SEO. Accesibles en cualquier parte con setting(\'key\').',

    'home_feat_docker_title' => 'Docker incluido',
    'home_feat_docker_desc' => 'Dockerización completa lista para usar: PHP 8.5, Nginx, PostgreSQL. Entorno de desarrollo y producción configurados en docker-compose.yml.',

    'home_feat_tests_title' => 'Tests incluidos',
    'home_feat_tests_desc' => 'Feature tests para autenticación web y API, acceso a paneles, formulario de contacto y tests unitarios de servicios clave con PHPUnit.',

    // Home — Stack
    'home_stack_title' => 'Stack tecnológico',

    // Home — Paneles
    'home_panels_title' => 'Paneles incluidos',
    'home_panels_description' => 'Accede a los paneles con las credenciales de los seeders en desarrollo',
    'home_panel_admin_title' => 'Panel Admin',
    'home_panel_admin_desc' => 'Gestión completa del sistema',
    'home_panel_user_title' => 'Panel Usuario',
    'home_panel_user_desc' => 'Perfil y tokens API propios',
    'home_panel_api_title' => 'API Docs',
    'home_panel_api_desc' => 'Documentación auto-generada',

    // Home — Blog
    'home_blog_subtitle' => 'Blog & Documentación',

    // Carrusel (slide-carousel)
    'slide_prev' => 'Diapositiva anterior',
    'slide_next' => 'Diapositiva siguiente',
    'slide_go_to' => 'Ir a la diapositiva :n',

    // Paginación
    'pagination' => 'Paginación',

    // Panel de usuario — Widget de bienvenida
    'welcome_greeting' => '¡Hola, :name!',
    'active_tokens_count' => 'Tienes :count token(s) API activos.',

    // Páginas legales — Textos por defecto
    'privacy_default_text' => 'El contenido de la política de privacidad se gestiona desde el panel de administración (Secciones → zona "privacy").',
    'cookies_default_text' => 'El contenido de la política de cookies se gestiona desde el panel de administración (Secciones → zona "cookies").',

    // Contacto — Formulario
    'contact_name' => 'Nombre',
    'contact_email' => 'Correo electrónico',
    'contact_subject' => 'Asunto',
    'contact_message' => 'Mensaje',
    'contact_privacy_accept' => 'Acepto la',
    'contact_privacy_link' => 'política de privacidad',
    'contact_send' => 'Enviar mensaje',

    // Validaciones — Contacto
    'validation_name_required' => 'El nombre es obligatorio.',
    'validation_name_max' => 'El nombre no puede superar 255 caracteres.',
    'validation_email_required' => 'El correo electrónico es obligatorio.',
    'validation_email_email' => 'El correo electrónico no es válido.',
    'validation_subject_required' => 'El asunto es obligatorio.',
    'validation_message_required' => 'El mensaje es obligatorio.',
    'validation_message_max' => 'El mensaje no puede superar 5.000 caracteres.',
    'validation_privacy_required' => 'Debes aceptar la política de privacidad.',
    'validation_privacy_accepted' => 'Debes aceptar la política de privacidad.',
    'validation_recaptcha_required' => 'La verificación de seguridad es obligatoria. Recarga la página e inténtalo de nuevo.',
    'validation_recaptcha_failed' => 'No se ha podido verificar que no eres un robot. Inténtalo de nuevo.',

    // Panel usuario — Tokens API
    'api_tokens_description' => 'Los tokens de API te permiten conectar aplicaciones externas con tu cuenta de forma segura. Cada token actúa como una "contraseña temporal" que puedes revocar en cualquier momento sin afectar a tu contraseña principal.',
    'api_tokens_create_title' => 'Crear nuevo token',
    'api_tokens_placeholder' => 'Nombre del token (ej: Mi aplicación)',
    'api_tokens_created_msg' => 'Token generado — cópialo ahora, no se mostrará de nuevo:',
    'api_tokens_copy' => 'Copiar',
    'api_tokens_copied' => '¡Copiado!',
    'api_tokens_list_title' => 'Tokens activos',
    'api_tokens_col_name' => 'Nombre',
    'api_tokens_col_created' => 'Creado',
    'api_tokens_col_last_used' => 'Último uso',
    'api_tokens_col_expires' => 'Expira',
    'api_tokens_col_actions' => 'Acciones',
    'api_tokens_empty' => 'No tienes tokens de API creados.',
    'api_tokens_delete_confirm' => '¿Seguro que quieres eliminar este token?',
    'api_tokens_never' => 'Nunca',
    'api_tokens_no_expiry' => 'Sin expiración',
    'api_tokens_created_notify' => 'Token creado correctamente.',
    'api_tokens_deleted_notify' => 'Token eliminado correctamente.',
    'api_tokens_col_abilities' => 'Alcances',
    'tokens_count' => ':count token|:count tokens',
    'validation_token_name_required' => 'El nombre del token es obligatorio.',
    'validation_token_name_max' => 'El nombre no puede superar los 255 caracteres.',

    // Panel usuario — Perfil
    'profile_email_helper' => 'Si necesitas modificar tu email, contacta con el administrador.',
    'profile_password_helper' => 'Déjalo en blanco si no deseas cambiarla. Al cambiar tu contraseña se revocarán tus tokens de API activos.',
    'profile_updated' => 'Perfil actualizado correctamente.',

    // Navegación, Accesibilidad y Footer adicionales
    'terms' => 'Términos y condiciones',
    'footer_links' => 'Enlaces',
    'footer_social' => 'Redes sociales',
    'skip_to_content' => 'Saltar al contenido principal',
    'nav_primary' => 'Navegación principal',
    'menu_open' => 'Abrir menú de navegación',
    'menu_close' => 'Cerrar menú de navegación',
    'close' => 'Cerrar',
    'language_switcher' => 'Selector de idioma',
    'carousel_label' => 'Carrusel destacado',
    'slide_pause' => 'Pausar carrusel',
    'slide_play' => 'Reproducir carrusel',
    'slide_announce' => 'Diapositiva :current de :total',

    // Errores HTTP
    'error_404_title' => 'Página no encontrada',
    'error_500_title' => 'Error interno del servidor',
    'back_home' => 'Volver al inicio',

    // Seguridad / Estado de cuenta / Tokens
    'account_deactivated' => 'Tu cuenta ha sido desactivada. Contacta con el administrador.',
    'api_tokens_limit_reached' => 'Has alcanzado el límite máximo de :max tokens activos.',
    'api_token_limit_reached' => 'Has alcanzado el límite máximo de :max tokens activos.',
    'password_reset_link_sent_if_exists' => 'Si el correo electrónico existe en nuestro sistema, recibirás un enlace para restablecer tu contraseña.',

    // SEO de páginas estáticas y blog
    'about_seo_description' => 'Conoce más sobre nuestra plataforma, arquitectura y equipo.',
    'privacy_seo_description' => 'Consulta nuestra política de privacidad y protección de datos.',
    'cookies_seo_description' => 'Información sobre el uso de cookies en nuestra plataforma.',
    'contact_seo_description' => 'Ponte en contacto con nuestro equipo a través del formulario oficial.',
    'blog_seo_description' => 'Artículos, guías técnicas y novedades de nuestra plataforma.',
    'page_number' => 'Página :page',

    // Validaciones adicionales (Contacto y API)
    'validation_email_max' => 'El correo electrónico no puede superar los 255 caracteres.',
    'validation_subject_max' => 'El asunto no puede superar los 255 caracteres.',
    'validation_email_unique' => 'Este correo electrónico ya está registrado.',
    'validation_password_required' => 'La contraseña es obligatoria.',
    'validation_password_min' => 'La contraseña no cumple con la longitud mínima requerida.',
    'validation_password_confirmed' => 'La confirmación de la contraseña no coincide.',
    'validation_token_required' => 'El token de restablecimiento es obligatorio.',

    // Respuestas API v1
    'api_registered' => 'Usuario registrado correctamente.',
    'api_logged_in' => 'Sesión iniciada correctamente.',
    'api_logged_out' => 'Sesión cerrada correctamente.',
    'api_token_created' => 'Token de API creado correctamente.',
    'api_token_not_found' => 'Token de API no encontrado.',
    'api_token_deleted' => 'Token de API eliminado correctamente.',
    'api_validation_error' => 'Los datos enviados no son válidos.',
    'api_unauthenticated' => 'Autenticación requerida.',
    'api_forbidden' => 'No tienes permisos para realizar esta acción.',
    'api_not_found' => 'Recurso no encontrado.',
    'api_method_not_allowed' => 'Método HTTP no permitido.',
    'api_too_many_requests' => 'Demasiadas peticiones. Inténtalo de nuevo más tarde.',

    // Emails
    'welcome_subject' => 'Bienvenido a nuestra plataforma',
    'mail_welcome_subject' => 'Bienvenido a :site',
    'mail_welcome_greeting' => '¡Bienvenido, :name!',
    'mail_welcome_thanks' => 'Gracias por registrarte en :site.',
    'mail_welcome_body' => 'Tu cuenta ha sido creada correctamente. Puedes acceder al panel de usuario desde nuestra web.',
    'mail_contact_subject' => 'Nuevo mensaje de contacto: :subject',
    'mail_contact_heading' => 'Nuevo mensaje de contacto',
];
