<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Documentación API — Skeleton Laravel Project</title>

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost:8000";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.11.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-autenticacion" class="tocify-header">
                <li class="tocify-item level-1" data-unique="autenticacion">
                    <a href="#autenticacion">Autenticación</a>
                </li>
                                    <ul id="tocify-subheader-autenticacion" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-v1-auth-register">
                                <a href="#autenticacion-POSTapi-v1-auth-register">Registra un nuevo usuario en la plataforma y devuelve su token de acceso.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-v1-auth-login">
                                <a href="#autenticacion-POSTapi-v1-auth-login">Autentica al usuario con sus credenciales y devuelve un token de sesión.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-v1-auth-forgot-password">
                                <a href="#autenticacion-POSTapi-v1-auth-forgot-password">Envía un enlace de restablecimiento de contraseña al email especificado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-v1-auth-reset-password">
                                <a href="#autenticacion-POSTapi-v1-auth-reset-password">Restablece la contraseña del usuario usando el token de restablecimiento.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-POSTapi-v1-auth-logout">
                                <a href="#autenticacion-POSTapi-v1-auth-logout">Revoca el token de acceso actual del usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="autenticacion-GETapi-v1-auth-user">
                                <a href="#autenticacion-GETapi-v1-auth-user">Devuelve los datos del usuario autenticado actualmente.</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-categorias" class="tocify-header">
                <li class="tocify-item level-1" data-unique="categorias">
                    <a href="#categorias">Categorías</a>
                </li>
                                    <ul id="tocify-subheader-categorias" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="categorias-GETapi-v1-categories">
                                <a href="#categorias-GETapi-v1-categories">Devuelve un listado paginado, acotado y cacheado de categorías activas ordenadas.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="categorias-GETapi-v1-categories--slug-">
                                <a href="#categorias-GETapi-v1-categories--slug-">Devuelve el detalle de una categoría específica identificada por su slug.</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-etiquetas" class="tocify-header">
                <li class="tocify-item level-1" data-unique="etiquetas">
                    <a href="#etiquetas">Etiquetas</a>
                </li>
                                    <ul id="tocify-subheader-etiquetas" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="etiquetas-GETapi-v1-tags">
                                <a href="#etiquetas-GETapi-v1-tags">Devuelve un listado paginado y cacheado de etiquetas activas ordenadas por nombre/slug.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="etiquetas-GETapi-v1-tags--slug-">
                                <a href="#etiquetas-GETapi-v1-tags--slug-">Devuelve el detalle de una etiqueta activa identificada por su slug.</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-ingesta-de-contenidos" class="tocify-header">
                <li class="tocify-item level-1" data-unique="ingesta-de-contenidos">
                    <a href="#ingesta-de-contenidos">Ingesta de Contenidos</a>
                </li>
                                    <ul id="tocify-subheader-ingesta-de-contenidos" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-GETapi-v1-content-collections">
                                <a href="#ingesta-de-contenidos-GETapi-v1-content-collections">Lista las colecciones habilitadas en la instancia actual junto con sus alias e idiomas.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-POSTapi-v1-content-media">
                                <a href="#ingesta-de-contenidos-POSTapi-v1-content-media">Sube una imagen o documento seguro, lo optimiza a WebP sin metadatos EXIF/GPS,
genera sus miniaturas y devuelve el identificador `file_id` y URLs listas para enlazar.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-GETapi-v1-content-media--file_id-">
                                <a href="#ingesta-de-contenidos-GETapi-v1-content-media--file_id-">Consulta los metadatos, dimensiones y miniaturas de un archivo multimedia autorizado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-PATCHapi-v1-content-media--file_id-">
                                <a href="#ingesta-de-contenidos-PATCHapi-v1-content-media--file_id-">Actualiza los textos accesibles (`alt` y `title`) de un archivo sin modificar el binario en disco.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-POSTapi-v1-content-media--file_id--replace">
                                <a href="#ingesta-de-contenidos-POSTapi-v1-content-media--file_id--replace">Sustituye los píxeles de una imagen existente manteniendo exactamente su mismo `file_id`
y regenerando sus miniaturas in-place sin romper los enlaces del Markdown ya publicado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-DELETEapi-v1-content-media--file_id-">
                                <a href="#ingesta-de-contenidos-DELETEapi-v1-content-media--file_id-">Elimina un registro multimedia autorizado junto con sus miniaturas y ficheros físicos en disco.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-GETapi-v1-content--collection-">
                                <a href="#ingesta-de-contenidos-GETapi-v1-content--collection-">Lista de forma paginada las entradas de la colección indicada (incluyendo borradores e inactivas)
para sincronización incremental desde clientes externos.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-GETapi-v1-content--collection---slug-">
                                <a href="#ingesta-de-contenidos-GETapi-v1-content--collection---slug-">Consulta una entrada por colección y slug (incluyendo borradores e inactivas)
para comprobar su estado antes de decidir POST frente a PUT/PATCH.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-POSTapi-v1-content--collection-">
                                <a href="#ingesta-de-contenidos-POSTapi-v1-content--collection-">Crea una nueva entrada en la colección indicada validando el contrato estándar.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-PUTapi-v1-content--collection---slug-">
                                <a href="#ingesta-de-contenidos-PUTapi-v1-content--collection---slug-">Actualiza una entrada existente (PUT reemplazo completo del idioma indicado o PATCH parcial).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-PATCHapi-v1-content--collection---slug-">
                                <a href="#ingesta-de-contenidos-PATCHapi-v1-content--collection---slug-">Actualiza una entrada existente (PUT reemplazo completo del idioma indicado o PATCH parcial).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="ingesta-de-contenidos-DELETEapi-v1-content--collection---slug-">
                                <a href="#ingesta-de-contenidos-DELETEapi-v1-content--collection---slug-">Elimina lógicamente (SoftDeletes) la entrada indicada.</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-posts" class="tocify-header">
                <li class="tocify-item level-1" data-unique="posts">
                    <a href="#posts">Posts</a>
                </li>
                                    <ul id="tocify-subheader-posts" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="posts-GETapi-v1-posts">
                                <a href="#posts-GETapi-v1-posts">Devuelve un listado paginado de posts publicados y activos.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="posts-GETapi-v1-posts--slug-">
                                <a href="#posts-GETapi-v1-posts--slug-">Devuelve el detalle de un post específico identificado por su slug.</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-paginas" class="tocify-header">
                <li class="tocify-item level-1" data-unique="paginas">
                    <a href="#paginas">Páginas</a>
                </li>
                                    <ul id="tocify-subheader-paginas" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="paginas-GETapi-v1-pages">
                                <a href="#paginas-GETapi-v1-pages">Devuelve un listado paginado de páginas publicadas y activas.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="paginas-GETapi-v1-pages--slug-">
                                <a href="#paginas-GETapi-v1-pages--slug-">Devuelve el detalle de una página específica identificada por su slug.</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-tokens-de-api" class="tocify-header">
                <li class="tocify-item level-1" data-unique="tokens-de-api">
                    <a href="#tokens-de-api">Tokens de API</a>
                </li>
                                    <ul id="tocify-subheader-tokens-de-api" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="tokens-de-api-GETapi-v1-user-tokens">
                                <a href="#tokens-de-api-GETapi-v1-user-tokens">Lista todos los tokens de API del usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="tokens-de-api-POSTapi-v1-user-tokens">
                                <a href="#tokens-de-api-POSTapi-v1-user-tokens">Crea un nuevo token de API con alcances acotados para el usuario autenticado.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="tokens-de-api-DELETEapi-v1-user-tokens--tokenId-">
                                <a href="#tokens-de-api-DELETEapi-v1-user-tokens--tokenId-">Elimina un token de API específico del usuario autenticado.</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Última actualización: 07/12/2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<p>Documentación oficial de la API REST v1 autenticada mediante Laravel Sanctum.</p>
<aside>
    <strong>Base URL</strong>: <code>http://localhost:8000</code>
</aside>
<pre><code>Esta documentación reúne toda la referencia de endpoints, esquemas y ejemplos necesarios para integrar nuestra API REST v1.

&lt;aside&gt;Al desplazarte verás ejemplos de petición y respuesta en diferentes lenguajes en el panel lateral (o integrados en el contenido en pantallas móviles).
Puedes alternar entre los ejemplos disponibles con las pestañas superiores.&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>To authenticate requests, include an <strong><code>Authorization</code></strong> header with the value <strong><code>"Bearer {YOUR_AUTH_KEY}"</code></strong>.</p>
<p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
<p>Puedes obtener un token de acceso iniciando sesión en la API o creando un token personal desde el panel de usuario.</p>

        <h1 id="autenticacion">Autenticación</h1>

    

                                <h2 id="autenticacion-POSTapi-v1-auth-register">Registra un nuevo usuario en la plataforma y devuelve su token de acceso.</h2>

<p>
</p>

<p>Envía un email de bienvenida tras el registro exitoso.</p>

<span id="example-requests-POSTapi-v1-auth-register">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/register" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"Laura García\",
    \"email\": \"laura@example.com\",
    \"password\": \"Str0ng!Pass2026\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/register"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "Laura García",
    "email": "laura@example.com",
    "password": "Str0ng!Pass2026"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-register">
            <blockquote>
            <p>Example response (201, Registro completado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Usuario registrado correctamente.&quot;,
    &quot;data&quot;: {
        &quot;user&quot;: {
            &quot;id&quot;: 1,
            &quot;name&quot;: &quot;Usuario Ejemplo&quot;,
            &quot;email&quot;: &quot;usuario@example.com&quot;,
            &quot;email_verified_at&quot;: null,
            &quot;avatar&quot;: null,
            &quot;avatar_url&quot;: null,
            &quot;created_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;
        },
        &quot;token&quot;: &quot;1|ejemploTokenSanctumSintetico&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Error de validación):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Los datos proporcionados no son v&aacute;lidos.&quot;,
    &quot;errors&quot;: {
        &quot;email&quot;: [
            &quot;El campo email ya ha sido registrado.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-auth-register" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-register"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-register"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-register" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-register">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-register" data-method="POST"
      data-path="api/v1/auth/register"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-register', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-register"
                    onclick="tryItOut('POSTapi-v1-auth-register');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-register"
                    onclick="cancelTryOut('POSTapi-v1-auth-register');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-register"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/register</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-register"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-register"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v1-auth-register"
               value="Laura García"
               data-component="body">
    <br>
<p>Nombre completo o visible del usuario (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres. Example: <code>Laura García</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-auth-register"
               value="laura@example.com"
               data-component="body">
    <br>
<p>Correo electrónico único normalizado en minúsculas. El campo value debe ser una dirección de correo electrónico válida. El campo value no debe tener más de 255 caracteres. Example: <code>laura@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-v1-auth-register"
               value="Str0ng!Pass2026"
               data-component="body">
    <br>
<p>Contraseña segura (mín. 8 caracteres, máx. 128). El campo value no debe tener más de 128 caracteres. Example: <code>Str0ng!Pass2026</code></p>
        </div>
        </form>

                    <h2 id="autenticacion-POSTapi-v1-auth-login">Autentica al usuario con sus credenciales y devuelve un token de sesión.</h2>

<p>
</p>

<p>Evita revelar si la cuenta existe o está desactivada devolviendo el mismo error genérico.</p>

<span id="example-requests-POSTapi-v1-auth-login">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"usuario@example.com\",
    \"password\": \"Secret!Pass2026\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "usuario@example.com",
    "password": "Secret!Pass2026"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-login">
            <blockquote>
            <p>Example response (200, Sesión iniciada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Sesi&oacute;n iniciada correctamente.&quot;,
    &quot;data&quot;: {
        &quot;user&quot;: {
            &quot;id&quot;: 1,
            &quot;name&quot;: &quot;Usuario Ejemplo&quot;,
            &quot;email&quot;: &quot;usuario@example.com&quot;,
            &quot;email_verified_at&quot;: &quot;2026-01-15T10:05:00.000000Z&quot;,
            &quot;avatar&quot;: null,
            &quot;avatar_url&quot;: null,
            &quot;created_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;
        },
        &quot;token&quot;: &quot;2|ejemploTokenSanctumSintetico&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Credenciales inválidas):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Estas credenciales no coinciden con nuestros registros.&quot;,
    &quot;errors&quot;: {
        &quot;email&quot;: [
            &quot;Estas credenciales no coinciden con nuestros registros.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-auth-login" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-login"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-login" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-login">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-login" data-method="POST"
      data-path="api/v1/auth/login"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-login', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-login"
                    onclick="tryItOut('POSTapi-v1-auth-login');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-login"
                    onclick="cancelTryOut('POSTapi-v1-auth-login');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-login"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/login</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-auth-login"
               value="usuario@example.com"
               data-component="body">
    <br>
<p>Correo electrónico de la cuenta registrada. El campo value debe ser una dirección de correo electrónico válida. El campo value no debe tener más de 255 caracteres. Example: <code>usuario@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-v1-auth-login"
               value="Secret!Pass2026"
               data-component="body">
    <br>
<p>Contraseña actual de acceso. El campo value no debe tener más de 128 caracteres. Example: <code>Secret!Pass2026</code></p>
        </div>
        </form>

                    <h2 id="autenticacion-POSTapi-v1-auth-forgot-password">Envía un enlace de restablecimiento de contraseña al email especificado.</h2>

<p>
</p>

<p>Devuelve siempre una respuesta genérica 200 para evitar enumeración de usuarios (OWASP).</p>

<span id="example-requests-POSTapi-v1-auth-forgot-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/forgot-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"usuario@example.com\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/forgot-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "usuario@example.com"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-forgot-password">
            <blockquote>
            <p>Example response (200, Enlace enviado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Te hemos enviado por correo electr&oacute;nico el enlace para restablecer tu contrase&ntilde;a.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-auth-forgot-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-forgot-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-forgot-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-forgot-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-forgot-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-forgot-password" data-method="POST"
      data-path="api/v1/auth/forgot-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-forgot-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-forgot-password"
                    onclick="tryItOut('POSTapi-v1-auth-forgot-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-forgot-password"
                    onclick="cancelTryOut('POSTapi-v1-auth-forgot-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-forgot-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/forgot-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-forgot-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-forgot-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-auth-forgot-password"
               value="usuario@example.com"
               data-component="body">
    <br>
<p>Correo electrónico para recibir el enlace de restablecimiento. El campo value debe ser una dirección de correo electrónico válida. El campo value no debe tener más de 255 caracteres. Example: <code>usuario@example.com</code></p>
        </div>
        </form>

                    <h2 id="autenticacion-POSTapi-v1-auth-reset-password">Restablece la contraseña del usuario usando el token de restablecimiento.</h2>

<p>
</p>



<span id="example-requests-POSTapi-v1-auth-reset-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/reset-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"token\": \"reset-token-ejemplo-64chars\",
    \"email\": \"usuario@example.com\",
    \"password\": \"NewStr0ng!Pass2026\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/reset-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "token": "reset-token-ejemplo-64chars",
    "email": "usuario@example.com",
    "password": "NewStr0ng!Pass2026"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-reset-password">
            <blockquote>
            <p>Example response (200, Contraseña restablecida):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Tu contrase&ntilde;a ha sido restablecida.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Token inválido o expirado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;El token de restablecimiento de contrase&ntilde;a no es v&aacute;lido.&quot;,
    &quot;errors&quot;: {
        &quot;email&quot;: [
            &quot;El token de restablecimiento de contrase&ntilde;a no es v&aacute;lido.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-auth-reset-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-reset-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-reset-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-reset-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-reset-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-reset-password" data-method="POST"
      data-path="api/v1/auth/reset-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-reset-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-reset-password"
                    onclick="tryItOut('POSTapi-v1-auth-reset-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-reset-password"
                    onclick="cancelTryOut('POSTapi-v1-auth-reset-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-reset-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/reset-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="token"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="reset-token-ejemplo-64chars"
               data-component="body">
    <br>
<p>Token de recuperación enviado al correo electrónico del usuario. Example: <code>reset-token-ejemplo-64chars</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="usuario@example.com"
               data-component="body">
    <br>
<p>Correo electrónico de la cuenta a restablecer. El campo value debe ser una dirección de correo electrónico válida. El campo value no debe tener más de 255 caracteres. Example: <code>usuario@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-v1-auth-reset-password"
               value="NewStr0ng!Pass2026"
               data-component="body">
    <br>
<p>Nueva contraseña segura. El campo value no debe tener más de 128 caracteres. Example: <code>NewStr0ng!Pass2026</code></p>
        </div>
        </form>

                    <h2 id="autenticacion-POSTapi-v1-auth-logout">Revoca el token de acceso actual del usuario autenticado.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-auth-logout">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/auth/logout" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/logout"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-logout">
            <blockquote>
            <p>Example response (200, Sesión cerrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Sesi&oacute;n cerrada correctamente.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-auth-logout" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-logout"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-logout"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-logout" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-logout">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-logout" data-method="POST"
      data-path="api/v1/auth/logout"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-logout', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-logout"
                    onclick="tryItOut('POSTapi-v1-auth-logout');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-logout"
                    onclick="cancelTryOut('POSTapi-v1-auth-logout');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-logout"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/logout</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-auth-logout"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="autenticacion-GETapi-v1-auth-user">Devuelve los datos del usuario autenticado actualmente.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-auth-user">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/auth/user" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/auth/user"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-auth-user">
            <blockquote>
            <p>Example response (200, Perfil del usuario):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;Usuario Ejemplo&quot;,
        &quot;email&quot;: &quot;usuario@example.com&quot;,
        &quot;email_verified_at&quot;: &quot;2026-01-15T10:05:00.000000Z&quot;,
        &quot;avatar&quot;: null,
        &quot;avatar_url&quot;: null,
        &quot;created_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-auth-user" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-auth-user"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-auth-user"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-auth-user" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-auth-user">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-auth-user" data-method="GET"
      data-path="api/v1/auth/user"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-auth-user', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-auth-user"
                    onclick="tryItOut('GETapi-v1-auth-user');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-auth-user"
                    onclick="cancelTryOut('GETapi-v1-auth-user');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-auth-user"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/auth/user</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-auth-user"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-auth-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-auth-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="categorias">Categorías</h1>

    

                                <h2 id="categorias-GETapi-v1-categories">Devuelve un listado paginado, acotado y cacheado de categorías activas ordenadas.</h2>

<p>
</p>



<span id="example-requests-GETapi-v1-categories">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/categories?page=1&amp;per_page=50" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/categories"
);

const params = {
    "page": "1",
    "per_page": "50",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-categories">
            <blockquote>
            <p>Example response (200, Listado paginado de categorías):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;slug&quot;: &quot;tecnologia&quot;,
            &quot;name&quot;: &quot;Tecnolog&iacute;a&quot;,
            &quot;description&quot;: &quot;Art&iacute;culos sobre desarrollo y tecnolog&iacute;a.&quot;,
            &quot;image&quot;: &quot;categories/tecnologia.webp&quot;,
            &quot;image_url&quot;: &quot;http://localhost:8000/storage/categories/tecnologia.webp&quot;,
            &quot;order&quot;: 1
        }
    ],
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;per_page&quot;: 50,
        &quot;total&quot;: 1,
        &quot;last_page&quot;: 1
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-categories" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-categories"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-categories"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-categories" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-categories">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-categories" data-method="GET"
      data-path="api/v1/categories"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-categories', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-categories"
                    onclick="tryItOut('GETapi-v1-categories');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-categories"
                    onclick="cancelTryOut('GETapi-v1-categories');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-categories"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/categories</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-categories"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-categories"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v1-categories"
               value="1"
               data-component="query">
    <br>
<p>Número de página. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-categories"
               value="50"
               data-component="query">
    <br>
<p>Elementos por página (entre 1 y 100). Example: <code>50</code></p>
            </div>
                </form>

                    <h2 id="categorias-GETapi-v1-categories--slug-">Devuelve el detalle de una categoría específica identificada por su slug.</h2>

<p>
</p>

<p>Devuelve 404 si la categoría no existe o no está activa.</p>

<span id="example-requests-GETapi-v1-categories--slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/categories/tecnologia" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/categories/tecnologia"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-categories--slug-">
            <blockquote>
            <p>Example response (200, Detalle de categoría):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;slug&quot;: &quot;tecnologia&quot;,
        &quot;name&quot;: &quot;Tecnolog&iacute;a&quot;,
        &quot;description&quot;: &quot;Art&iacute;culos sobre desarrollo y tecnolog&iacute;a.&quot;,
        &quot;image&quot;: &quot;categories/tecnologia.webp&quot;,
        &quot;image_url&quot;: &quot;http://localhost:8000/storage/categories/tecnologia.webp&quot;,
        &quot;order&quot;: 1
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Categoría no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-categories--slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-categories--slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-categories--slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-categories--slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-categories--slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-categories--slug-" data-method="GET"
      data-path="api/v1/categories/{slug}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-categories--slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-categories--slug-"
                    onclick="tryItOut('GETapi-v1-categories--slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-categories--slug-"
                    onclick="cancelTryOut('GETapi-v1-categories--slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-categories--slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/categories/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-categories--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-categories--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-v1-categories--slug-"
               value="tecnologia"
               data-component="url">
    <br>
<p>Slug único de la categoría. Example: <code>tecnologia</code></p>
            </div>
                    </form>

                <h1 id="etiquetas">Etiquetas</h1>

    

                                <h2 id="etiquetas-GETapi-v1-tags">Devuelve un listado paginado y cacheado de etiquetas activas ordenadas por nombre/slug.</h2>

<p>
</p>



<span id="example-requests-GETapi-v1-tags">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/tags?page=1&amp;per_page=50" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/tags"
);

const params = {
    "page": "1",
    "per_page": "50",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-tags">
            <blockquote>
            <p>Example response (200, Listado paginado de etiquetas):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;slug&quot;: &quot;laravel&quot;,
            &quot;name&quot;: &quot;Laravel&quot;,
            &quot;description&quot;: &quot;Ecosistema Laravel.&quot;
        }
    ],
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;per_page&quot;: 50,
        &quot;total&quot;: 1,
        &quot;last_page&quot;: 1
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-tags" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-tags"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-tags"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-tags" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-tags">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-tags" data-method="GET"
      data-path="api/v1/tags"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-tags', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-tags"
                    onclick="tryItOut('GETapi-v1-tags');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-tags"
                    onclick="cancelTryOut('GETapi-v1-tags');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-tags"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/tags</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-tags"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-tags"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v1-tags"
               value="1"
               data-component="query">
    <br>
<p>Número de página. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-tags"
               value="50"
               data-component="query">
    <br>
<p>Elementos por página (entre 1 y 100). Example: <code>50</code></p>
            </div>
                </form>

                    <h2 id="etiquetas-GETapi-v1-tags--slug-">Devuelve el detalle de una etiqueta activa identificada por su slug.</h2>

<p>
</p>



<span id="example-requests-GETapi-v1-tags--slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/tags/laravel" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/tags/laravel"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-tags--slug-">
            <blockquote>
            <p>Example response (200, Detalle de etiqueta):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;slug&quot;: &quot;laravel&quot;,
        &quot;name&quot;: &quot;Laravel&quot;,
        &quot;description&quot;: &quot;Ecosistema Laravel.&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Etiqueta no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-tags--slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-tags--slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-tags--slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-tags--slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-tags--slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-tags--slug-" data-method="GET"
      data-path="api/v1/tags/{slug}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-tags--slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-tags--slug-"
                    onclick="tryItOut('GETapi-v1-tags--slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-tags--slug-"
                    onclick="cancelTryOut('GETapi-v1-tags--slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-tags--slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/tags/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-tags--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-tags--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-v1-tags--slug-"
               value="laravel"
               data-component="url">
    <br>
<p>Slug único de la etiqueta. Example: <code>laravel</code></p>
            </div>
                    </form>

                <h1 id="ingesta-de-contenidos">Ingesta de Contenidos</h1>

    

                                <h2 id="ingesta-de-contenidos-GETapi-v1-content-collections">Lista las colecciones habilitadas en la instancia actual junto con sus alias e idiomas.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-content-collections">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/content/collections" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/collections"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-content-collections">
            <blockquote>
            <p>Example response (200, Colecciones habilitadas):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: [
        {
            &quot;key&quot;: &quot;blog&quot;,
            &quot;label&quot;: &quot;Blog / Posts&quot;,
            &quot;aliases&quot;: [
                &quot;posts&quot;
            ],
            &quot;content_format&quot;: &quot;markdown&quot;,
            &quot;supports_translations&quot;: true,
            &quot;available_locales&quot;: [
                &quot;es&quot;,
                &quot;en&quot;
            ]
        },
        {
            &quot;key&quot;: &quot;pages&quot;,
            &quot;label&quot;: &quot;P&aacute;ginas est&aacute;ticas/din&aacute;micas&quot;,
            &quot;aliases&quot;: [],
            &quot;content_format&quot;: &quot;markdown&quot;,
            &quot;supports_translations&quot;: true,
            &quot;available_locales&quot;: [
                &quot;es&quot;,
                &quot;en&quot;
            ]
        }
    ],
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-content-collections" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-content-collections"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-content-collections"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-content-collections" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-content-collections">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-content-collections" data-method="GET"
      data-path="api/v1/content/collections"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-content-collections', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-content-collections"
                    onclick="tryItOut('GETapi-v1-content-collections');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-content-collections"
                    onclick="cancelTryOut('GETapi-v1-content-collections');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-content-collections"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/content/collections</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-content-collections"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-content-collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-content-collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="ingesta-de-contenidos-POSTapi-v1-content-media">Sube una imagen o documento seguro, lo optimiza a WebP sin metadatos EXIF/GPS,
genera sus miniaturas y devuelve el identificador `file_id` y URLs listas para enlazar.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-content-media">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/content/media" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --form "module=content"\
    --form "alt=Portada del artículo"\
    --form "title=Portada principal"\
    --form "is_private="\
    --form "deduplicate="\
    --form "file=@/private/var/folders/h0/93l65ybj2y31_x9b5bl78hvh0000gn/T/phptic090fflpf1551X0Uf" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/media"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
};

const body = new FormData();
body.append('module', 'content');
body.append('alt', 'Portada del artículo');
body.append('title', 'Portada principal');
body.append('is_private', '');
body.append('deduplicate', '');
body.append('file', document.querySelector('input[name="file"]').files[0]);

fetch(url, {
    method: "POST",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-content-media">
            <blockquote>
            <p>Example response (200, Archivo duplicado reutilizado por SHA-256 (deduplicate=true)):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Archivo multimedia reutilizado por coincidencia SHA-256.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 42,
        &quot;module&quot;: &quot;content&quot;,
        &quot;name&quot;: &quot;01jdemoulidwebp.webp&quot;,
        &quot;original_name&quot;: &quot;portada.png&quot;,
        &quot;mime_type&quot;: &quot;image/webp&quot;,
        &quot;is_image&quot;: true,
        &quot;extension&quot;: &quot;webp&quot;,
        &quot;size&quot;: 48210,
        &quot;width&quot;: 1280,
        &quot;height&quot;: 720,
        &quot;alt&quot;: &quot;Portada del art&iacute;culo&quot;,
        &quot;title&quot;: &quot;Portada principal&quot;,
        &quot;is_private&quot;: false,
        &quot;url&quot;: &quot;http://localhost/file/get/content/42/01jdemoulidwebp.webp&quot;,
        &quot;download_url&quot;: &quot;http://localhost/file/download/content/42/01jdemoulidwebp.webp&quot;,
        &quot;thumbnails&quot;: {
            &quot;micro&quot;: &quot;http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp&quot;,
            &quot;small&quot;: &quot;http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp&quot;,
            &quot;medium&quot;: &quot;http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp&quot;,
            &quot;normal&quot;: &quot;http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp&quot;,
            &quot;large&quot;: &quot;http://localhost/file/thumbnail/get/content/5/01jdemoulidwebp.webp&quot;
        },
        &quot;created_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (201, Archivo multimedia procesado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Archivo multimedia subido correctamente.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 42,
        &quot;module&quot;: &quot;content&quot;,
        &quot;name&quot;: &quot;01jdemoulidwebp.webp&quot;,
        &quot;original_name&quot;: &quot;portada.png&quot;,
        &quot;mime_type&quot;: &quot;image/webp&quot;,
        &quot;is_image&quot;: true,
        &quot;extension&quot;: &quot;webp&quot;,
        &quot;size&quot;: 48210,
        &quot;width&quot;: 1280,
        &quot;height&quot;: 720,
        &quot;alt&quot;: &quot;Portada del art&iacute;culo&quot;,
        &quot;title&quot;: &quot;Portada principal&quot;,
        &quot;is_private&quot;: false,
        &quot;url&quot;: &quot;http://localhost/file/get/content/42/01jdemoulidwebp.webp&quot;,
        &quot;download_url&quot;: &quot;http://localhost/file/download/content/42/01jdemoulidwebp.webp&quot;,
        &quot;thumbnails&quot;: {
            &quot;micro&quot;: &quot;http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp&quot;,
            &quot;small&quot;: &quot;http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp&quot;,
            &quot;medium&quot;: &quot;http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp&quot;,
            &quot;normal&quot;: &quot;http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp&quot;,
            &quot;large&quot;: &quot;http://localhost/file/thumbnail/get/content/5/01jdemoulidwebp.webp&quot;
        },
        &quot;created_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Archivo inválido o no permitido):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;El archivo enviado no tiene un formato seguro permitido.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-content-media" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-content-media"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-content-media"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-content-media" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-content-media">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-content-media" data-method="POST"
      data-path="api/v1/content/media"
      data-authed="1"
      data-hasfiles="1"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-content-media', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-content-media"
                    onclick="tryItOut('POSTapi-v1-content-media');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-content-media"
                    onclick="cancelTryOut('POSTapi-v1-content-media');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-content-media"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/content/media</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-content-media"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-content-media"
               value="multipart/form-data"
               data-component="header">
    <br>
<p>Example: <code>multipart/form-data</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-content-media"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>file</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="file" style="display: none"
                              name="file"                data-endpoint="POSTapi-v1-content-media"
               value=""
               data-component="body">
    <br>
<p>Imagen o PDF válido (máx 20 MB, sin SVG). Example: <code>/private/var/folders/h0/93l65ybj2y31_x9b5bl78hvh0000gn/T/phptic090fflpf1551X0Uf</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>module</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="module"                data-endpoint="POSTapi-v1-content-media"
               value="content"
               data-component="body">
    <br>
<p>Módulo funcional destino (por defecto content). Example: <code>content</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alt</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alt"                data-endpoint="POSTapi-v1-content-media"
               value="Portada del artículo"
               data-component="body">
    <br>
<p>Texto alternativo accesible de la imagen. Example: <code>Portada del artículo</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-v1-content-media"
               value="Portada principal"
               data-component="body">
    <br>
<p>Título descriptivo del archivo. Example: <code>Portada principal</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_private</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-content-media" style="display: none">
            <input type="radio" name="is_private"
                   value="true"
                   data-endpoint="POSTapi-v1-content-media"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-content-media" style="display: none">
            <input type="radio" name="is_private"
                   value="false"
                   data-endpoint="POSTapi-v1-content-media"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Indica si el archivo debe restringirse a propietarios/admins. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>deduplicate</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-content-media" style="display: none">
            <input type="radio" name="deduplicate"
                   value="true"
                   data-endpoint="POSTapi-v1-content-media"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-content-media" style="display: none">
            <input type="radio" name="deduplicate"
                   value="false"
                   data-endpoint="POSTapi-v1-content-media"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Si es true, reutiliza un archivo existente con igual SHA-256 en el mismo módulo y privacidad (devuelve 200). Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-GETapi-v1-content-media--file_id-">Consulta los metadatos, dimensiones y miniaturas de un archivo multimedia autorizado.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-content-media--file_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/content/media/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/media/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-content-media--file_id-">
            <blockquote>
            <p>Example response (200, Detalle del archivo):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 42,
        &quot;module&quot;: &quot;content&quot;,
        &quot;name&quot;: &quot;01jdemoulidwebp.webp&quot;,
        &quot;original_name&quot;: &quot;portada.png&quot;,
        &quot;mime_type&quot;: &quot;image/webp&quot;,
        &quot;is_image&quot;: true,
        &quot;extension&quot;: &quot;webp&quot;,
        &quot;size&quot;: 48210,
        &quot;width&quot;: 1280,
        &quot;height&quot;: 720,
        &quot;alt&quot;: &quot;Portada del art&iacute;culo&quot;,
        &quot;title&quot;: &quot;Portada principal&quot;,
        &quot;is_private&quot;: false,
        &quot;url&quot;: &quot;http://localhost/file/get/content/42/01jdemoulidwebp.webp&quot;,
        &quot;download_url&quot;: &quot;http://localhost/file/download/content/42/01jdemoulidwebp.webp&quot;,
        &quot;thumbnails&quot;: {
            &quot;micro&quot;: &quot;http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp&quot;,
            &quot;small&quot;: &quot;http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp&quot;,
            &quot;medium&quot;: &quot;http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp&quot;,
            &quot;normal&quot;: &quot;http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp&quot;,
            &quot;large&quot;: &quot;http://localhost/file/thumbnail/get/content/5/01jdemoulidwebp.webp&quot;
        },
        &quot;created_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Archivo privado sin permisos):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No tienes permisos para realizar esta acci&oacute;n.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-content-media--file_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-content-media--file_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-content-media--file_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-content-media--file_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-content-media--file_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-content-media--file_id-" data-method="GET"
      data-path="api/v1/content/media/{file_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-content-media--file_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-content-media--file_id-"
                    onclick="tryItOut('GETapi-v1-content-media--file_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-content-media--file_id-"
                    onclick="cancelTryOut('GETapi-v1-content-media--file_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-content-media--file_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/content/media/{file_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-content-media--file_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file_id"                data-endpoint="GETapi-v1-content-media--file_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the file. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file"                data-endpoint="GETapi-v1-content-media--file_id-"
               value="42"
               data-component="url">
    <br>
<p>Identificador del archivo en <code>files</code>. Example: <code>42</code></p>
            </div>
                    </form>

                    <h2 id="ingesta-de-contenidos-PATCHapi-v1-content-media--file_id-">Actualiza los textos accesibles (`alt` y `title`) de un archivo sin modificar el binario en disco.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-v1-content-media--file_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost:8000/api/v1/content/media/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"alt\": \"Esquema de antena exterior actualizado\",
    \"title\": \"Antena exterior 868 MHz\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/media/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "alt": "Esquema de antena exterior actualizado",
    "title": "Antena exterior 868 MHz"
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-v1-content-media--file_id-">
            <blockquote>
            <p>Example response (200, Metadatos actualizados):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Metadatos del archivo actualizados correctamente.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 42,
        &quot;module&quot;: &quot;content&quot;,
        &quot;name&quot;: &quot;01jdemoulidwebp.webp&quot;,
        &quot;original_name&quot;: &quot;portada.png&quot;,
        &quot;mime_type&quot;: &quot;image/webp&quot;,
        &quot;is_image&quot;: true,
        &quot;extension&quot;: &quot;webp&quot;,
        &quot;size&quot;: 48210,
        &quot;width&quot;: 1280,
        &quot;height&quot;: 720,
        &quot;alt&quot;: &quot;Nuevo texto alternativo&quot;,
        &quot;title&quot;: &quot;Nuevo t&iacute;tulo&quot;,
        &quot;is_private&quot;: false,
        &quot;url&quot;: &quot;http://localhost/file/get/content/42/01jdemoulidwebp.webp&quot;,
        &quot;download_url&quot;: &quot;http://localhost/file/download/content/42/01jdemoulidwebp.webp&quot;,
        &quot;thumbnails&quot;: {
            &quot;micro&quot;: &quot;http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp&quot;,
            &quot;small&quot;: &quot;http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp&quot;,
            &quot;medium&quot;: &quot;http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp&quot;,
            &quot;normal&quot;: &quot;http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp&quot;,
            &quot;large&quot;: &quot;http://localhost/file/thumbnail/get/content/5/01jdemoulidwebp.webp&quot;
        },
        &quot;created_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos sobre el archivo):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No tienes permisos para realizar esta acci&oacute;n.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-v1-content-media--file_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-v1-content-media--file_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-v1-content-media--file_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-v1-content-media--file_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-v1-content-media--file_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-v1-content-media--file_id-" data-method="PATCH"
      data-path="api/v1/content/media/{file_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-v1-content-media--file_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-v1-content-media--file_id-"
                    onclick="tryItOut('PATCHapi-v1-content-media--file_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-v1-content-media--file_id-"
                    onclick="cancelTryOut('PATCHapi-v1-content-media--file_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-v1-content-media--file_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/content/media/{file_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-v1-content-media--file_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-v1-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-v1-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file_id"                data-endpoint="PATCHapi-v1-content-media--file_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the file. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file"                data-endpoint="PATCHapi-v1-content-media--file_id-"
               value="42"
               data-component="url">
    <br>
<p>Identificador del archivo en <code>files</code>. Example: <code>42</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alt</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alt"                data-endpoint="PATCHapi-v1-content-media--file_id-"
               value="Esquema de antena exterior actualizado"
               data-component="body">
    <br>
<p>Nuevo texto alternativo accesible del archivo (máx. 255 caracteres; enviar <code>null</code> para limpiar). El campo value no debe tener más de 255 caracteres. Example: <code>Esquema de antena exterior actualizado</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PATCHapi-v1-content-media--file_id-"
               value="Antena exterior 868 MHz"
               data-component="body">
    <br>
<p>Nuevo título descriptivo del archivo (máx. 255 caracteres; enviar <code>null</code> para limpiar). El campo value no debe tener más de 255 caracteres. Example: <code>Antena exterior 868 MHz</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-POSTapi-v1-content-media--file_id--replace">Sustituye los píxeles de una imagen existente manteniendo exactamente su mismo `file_id`
y regenerando sus miniaturas in-place sin romper los enlaces del Markdown ya publicado.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-content-media--file_id--replace">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/content/media/1/replace" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --form "file=@/private/var/folders/h0/93l65ybj2y31_x9b5bl78hvh0000gn/T/phpc0238or74g2heftH2eJ" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/media/1/replace"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
};

const body = new FormData();
body.append('file', document.querySelector('input[name="file"]').files[0]);

fetch(url, {
    method: "POST",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-content-media--file_id--replace">
            <blockquote>
            <p>Example response (200, Imagen reemplazada in-place):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Imagen reemplazada correctamente manteniendo su identificador.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 42,
        &quot;module&quot;: &quot;content&quot;,
        &quot;name&quot;: &quot;01jdemoulidwebp.webp&quot;,
        &quot;original_name&quot;: &quot;portada-v2.png&quot;,
        &quot;mime_type&quot;: &quot;image/webp&quot;,
        &quot;is_image&quot;: true,
        &quot;extension&quot;: &quot;webp&quot;,
        &quot;size&quot;: 51200,
        &quot;width&quot;: 1600,
        &quot;height&quot;: 900,
        &quot;alt&quot;: &quot;Portada del art&iacute;culo&quot;,
        &quot;title&quot;: &quot;Portada principal&quot;,
        &quot;is_private&quot;: false,
        &quot;url&quot;: &quot;http://localhost/file/get/content/42/01jdemoulidwebp.webp&quot;,
        &quot;download_url&quot;: &quot;http://localhost/file/download/content/42/01jdemoulidwebp.webp&quot;,
        &quot;thumbnails&quot;: {
            &quot;micro&quot;: &quot;http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp&quot;,
            &quot;small&quot;: &quot;http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp&quot;,
            &quot;medium&quot;: &quot;http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp&quot;,
            &quot;normal&quot;: &quot;http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp&quot;,
            &quot;large&quot;: &quot;http://localhost/file/thumbnail/get/content/5/01jdemoulidwebp.webp&quot;
        },
        &quot;created_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos sobre el archivo):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No tienes permisos para realizar esta acci&oacute;n.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Archivo destino no es imagen reemplazable (p. ej. PDF o GIF) o reemplazo inválido):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;El archivo enviado no tiene un formato seguro permitido.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-content-media--file_id--replace" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-content-media--file_id--replace"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-content-media--file_id--replace"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-content-media--file_id--replace" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-content-media--file_id--replace">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-content-media--file_id--replace" data-method="POST"
      data-path="api/v1/content/media/{file_id}/replace"
      data-authed="1"
      data-hasfiles="1"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-content-media--file_id--replace', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-content-media--file_id--replace"
                    onclick="tryItOut('POSTapi-v1-content-media--file_id--replace');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-content-media--file_id--replace"
                    onclick="cancelTryOut('POSTapi-v1-content-media--file_id--replace');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-content-media--file_id--replace"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/content/media/{file_id}/replace</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-content-media--file_id--replace"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-content-media--file_id--replace"
               value="multipart/form-data"
               data-component="header">
    <br>
<p>Example: <code>multipart/form-data</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-content-media--file_id--replace"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file_id"                data-endpoint="POSTapi-v1-content-media--file_id--replace"
               value="1"
               data-component="url">
    <br>
<p>The ID of the file. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file"                data-endpoint="POSTapi-v1-content-media--file_id--replace"
               value="42"
               data-component="url">
    <br>
<p>Identificador de la imagen a reemplazar. Example: <code>42</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>file</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="file" style="display: none"
                              name="file"                data-endpoint="POSTapi-v1-content-media--file_id--replace"
               value=""
               data-component="body">
    <br>
<p>Nueva imagen válida (JPG, PNG, WebP, BMP, HEIC/AVIF). Example: <code>/private/var/folders/h0/93l65ybj2y31_x9b5bl78hvh0000gn/T/phpc0238or74g2heftH2eJ</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-DELETEapi-v1-content-media--file_id-">Elimina un registro multimedia autorizado junto con sus miniaturas y ficheros físicos en disco.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-content-media--file_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/content/media/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/media/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-content-media--file_id-">
            <blockquote>
            <p>Example response (204, Archivo eliminado):</p>
        </blockquote>
                <pre>
<code>Empty response</code>
 </pre>
            <blockquote>
            <p>Example response (403, Sin permisos sobre el archivo):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;No tienes permisos para realizar esta acci&oacute;n.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-content-media--file_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-content-media--file_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-content-media--file_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-content-media--file_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-content-media--file_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-content-media--file_id-" data-method="DELETE"
      data-path="api/v1/content/media/{file_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-content-media--file_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-content-media--file_id-"
                    onclick="tryItOut('DELETEapi-v1-content-media--file_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-content-media--file_id-"
                    onclick="cancelTryOut('DELETEapi-v1-content-media--file_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-content-media--file_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/content/media/{file_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-content-media--file_id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-content-media--file_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file_id"                data-endpoint="DELETEapi-v1-content-media--file_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the file. Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>file</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="file"                data-endpoint="DELETEapi-v1-content-media--file_id-"
               value="42"
               data-component="url">
    <br>
<p>Identificador del archivo a eliminar. Example: <code>42</code></p>
            </div>
                    </form>

                    <h2 id="ingesta-de-contenidos-GETapi-v1-content--collection-">Lista de forma paginada las entradas de la colección indicada (incluyendo borradores e inactivas)
para sincronización incremental desde clientes externos.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-content--collection-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/content/blog?per_page=25&amp;status=draft&amp;locale=es&amp;updated_since=2026-11-01T00%3A00%3A00Z&amp;q=lora" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"per_page\": 1,
    \"status\": \"draft\",
    \"locale\": \"sr_BA\",
    \"updated_since\": \"2026-12-07T09:41:34\",
    \"q\": \"n\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/blog"
);

const params = {
    "per_page": "25",
    "status": "draft",
    "locale": "es",
    "updated_since": "2026-11-01T00:00:00Z",
    "q": "lora",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "per_page": 1,
    "status": "draft",
    "locale": "sr_BA",
    "updated_since": "2026-12-07T09:41:34",
    "q": "n"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-content--collection-">
            <blockquote>
            <p>Example response (200, Listado paginado para sincronización):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: [
        {
            &quot;collection&quot;: &quot;blog&quot;,
            &quot;id&quot;: 1,
            &quot;slug&quot;: &quot;guia-ejemplo-markdown&quot;,
            &quot;type&quot;: &quot;guide-novice&quot;,
            &quot;locale&quot;: &quot;es&quot;,
            &quot;available_locales&quot;: [
                &quot;es&quot;,
                &quot;en&quot;
            ],
            &quot;title&quot;: &quot;Gu&iacute;a de ejemplo&quot;,
            &quot;status&quot;: &quot;draft&quot;,
            &quot;is_active&quot;: true,
            &quot;featured&quot;: false,
            &quot;public_url&quot;: &quot;http://localhost/blog/guia-ejemplo-markdown&quot;,
            &quot;published_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;
        }
    ],
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;per_page&quot;: 25,
        &quot;total&quot;: 1,
        &quot;last_page&quot;: 1
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Colección no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;La colecci&oacute;n solicitada no est&aacute; registrada en esta instancia.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-content--collection-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-content--collection-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-content--collection-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-content--collection-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-content--collection-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-content--collection-" data-method="GET"
      data-path="api/v1/content/{collection}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-content--collection-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-content--collection-"
                    onclick="tryItOut('GETapi-v1-content--collection-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-content--collection-"
                    onclick="cancelTryOut('GETapi-v1-content--collection-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-content--collection-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/content/{collection}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-content--collection-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-content--collection-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-content--collection-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="GETapi-v1-content--collection-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino (p. ej. blog, posts, pages). Example: <code>blog</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-content--collection-"
               value="25"
               data-component="query">
    <br>
<p>Elementos por página (1 a 100, por defecto 25). Example: <code>25</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="GETapi-v1-content--collection-"
               value="draft"
               data-component="query">
    <br>
<p>Filtrar por estado (<code>draft</code> o <code>published</code>). Example: <code>draft</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-content--collection-"
               value="es"
               data-component="query">
    <br>
<p>Idioma para <code>title</code> y filtro de búsqueda (<code>es</code> o <code>en</code>). Example: <code>es</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>updated_since</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="updated_since"                data-endpoint="GETapi-v1-content--collection-"
               value="2026-11-01T00:00:00Z"
               data-component="query">
    <br>
<p>Fecha ISO 8601 mínima de <code>updated_at</code> para sincronización incremental. Example: <code>2026-11-01T00:00:00Z</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>q</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="q"                data-endpoint="GETapi-v1-content--collection-"
               value="lora"
               data-component="query">
    <br>
<p>Búsqueda parcial por slug o título en el idioma activo. Example: <code>lora</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-content--collection-"
               value="1"
               data-component="body">
    <br>
<p>El campo value debe ser al menos 1. El campo value no debe ser mayor que 100. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="GETapi-v1-content--collection-"
               value="draft"
               data-component="body">
    <br>
<p>Example: <code>draft</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>draft</code></li> <li><code>published</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-content--collection-"
               value="sr_BA"
               data-component="body">
    <br>
<p>Example: <code>sr_BA</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>updated_since</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="updated_since"                data-endpoint="GETapi-v1-content--collection-"
               value="2026-12-07T09:41:34"
               data-component="body">
    <br>
<p>El campo value debe ser una fecha válida. Example: <code>2026-12-07T09:41:34</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>q</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="q"                data-endpoint="GETapi-v1-content--collection-"
               value="n"
               data-component="body">
    <br>
<p>El campo value no debe tener más de 120 caracteres. Example: <code>n</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-GETapi-v1-content--collection---slug-">Consulta una entrada por colección y slug (incluyendo borradores e inactivas)
para comprobar su estado antes de decidir POST frente a PUT/PATCH.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-content--collection---slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/content/blog/guia-ejemplo-markdown?locale=es" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"locale\": \"sr_BA\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/blog/guia-ejemplo-markdown"
);

const params = {
    "locale": "es",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "locale": "sr_BA"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-content--collection---slug-">
            <blockquote>
            <p>Example response (200, Detalle de entrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: {
        &quot;collection&quot;: &quot;blog&quot;,
        &quot;id&quot;: 1,
        &quot;slug&quot;: &quot;guia-ejemplo-markdown&quot;,
        &quot;type&quot;: &quot;guide-novice&quot;,
        &quot;locale&quot;: &quot;es&quot;,
        &quot;available_locales&quot;: [
            &quot;es&quot;
        ],
        &quot;title&quot;: &quot;Gu&iacute;a de ejemplo&quot;,
        &quot;description&quot;: &quot;Resumen breve de ejemplo.&quot;,
        &quot;content&quot;: &quot;## Introducci&oacute;n\n\nContenido en **Markdown**.&quot;,
        &quot;status&quot;: &quot;draft&quot;,
        &quot;is_active&quot;: true,
        &quot;featured&quot;: false,
        &quot;public_url&quot;: &quot;http://localhost/blog/guia-ejemplo-markdown&quot;,
        &quot;youtube_url&quot;: &quot;https://www.youtube.com/watch?v=dQw4w9WgXcQ&quot;,
        &quot;youtube_embed_url&quot;: &quot;https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ&quot;,
        &quot;cover&quot;: null,
        &quot;gallery&quot;: [],
        &quot;inline_files&quot;: [],
        &quot;categories&quot;: [],
        &quot;tags&quot;: [],
        &quot;seo&quot;: {
            &quot;title&quot;: &quot;Gu&iacute;a de ejemplo&quot;,
            &quot;description&quot;: &quot;Resumen breve de ejemplo.&quot;,
            &quot;keywords&quot;: &quot;markdown, api&quot;
        },
        &quot;published_at&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Colección o entrada no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Parámetro locale inválido):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Los datos proporcionados no son v&aacute;lidos.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null,
    &quot;errors&quot;: {
        &quot;locale&quot;: [
            &quot;El campo locale seleccionado no es v&aacute;lido.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-content--collection---slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-content--collection---slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-content--collection---slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-content--collection---slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-content--collection---slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-content--collection---slug-" data-method="GET"
      data-path="api/v1/content/{collection}/{slug}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-content--collection---slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-content--collection---slug-"
                    onclick="tryItOut('GETapi-v1-content--collection---slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-content--collection---slug-"
                    onclick="cancelTryOut('GETapi-v1-content--collection---slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-content--collection---slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/content/{collection}/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-content--collection---slug-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="GETapi-v1-content--collection---slug-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino (p. ej. blog, posts, pages). Example: <code>blog</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-v1-content--collection---slug-"
               value="guia-ejemplo-markdown"
               data-component="url">
    <br>
<p>Slug único de la entrada. Example: <code>guia-ejemplo-markdown</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-content--collection---slug-"
               value="es"
               data-component="query">
    <br>
<p>Idioma a devolver en los campos traducibles. Example: <code>es</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-content--collection---slug-"
               value="sr_BA"
               data-component="body">
    <br>
<p>Example: <code>sr_BA</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-POSTapi-v1-content--collection-">Crea una nueva entrada en la colección indicada validando el contrato estándar.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Devuelve 409 Conflict si el slug ya existe en esa colección.</p>

<span id="example-requests-POSTapi-v1-content--collection-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/content/blog" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"locale\": \"es\",
    \"slug\": \"guia-antenas-lora\",
    \"title\": \"Guía práctica de antenas LoRa\",
    \"type\": \"guide-novice\",
    \"status\": \"draft\",
    \"is_active\": true,
    \"featured\": false,
    \"description\": \"Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.\",
    \"content\": \"## Introducción\\n\\nContenido en **Markdown** nativo.\",
    \"category\": \"antenas\",
    \"subcategory\": \"radiofrecuencia\",
    \"categories\": [
        \"lora\"
    ],
    \"tag\": \"lora\",
    \"tags\": [
        \"dbi\"
    ],
    \"cover_file_id\": 41,
    \"inline_file_ids\": [
        42
    ],
    \"gallery\": [
        {
            \"file_id\": 43,
            \"alt\": \"Vista lateral de la instalación\",
            \"caption\": \"Mástil en azotea despejada\",
            \"position\": 0
        }
    ],
    \"youtube_url\": \"https:\\/\\/www.youtube.com\\/watch?v=dQw4w9WgXcQ\",
    \"seo\": {
        \"title\": \"Guía de antenas LoRa | Skeleton\",
        \"description\": \"Cómo elegir antenas y calcular ganancia en redes LoRa.\",
        \"keywords\": \"lora, antenas, dbi\"
    },
    \"published_at\": \"2026-11-23T10:00:00+01:00\",
    \"updated_at\": \"2026-11-23T10:00:00+01:00\",
    \"related_files\": [
        \"media\\/shared\\/esquema.webp\"
    ],
    \"extra\": [],
    \"created_at\": \"2026-11-20T09:00:00+01:00\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/blog"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "locale": "es",
    "slug": "guia-antenas-lora",
    "title": "Guía práctica de antenas LoRa",
    "type": "guide-novice",
    "status": "draft",
    "is_active": true,
    "featured": false,
    "description": "Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.",
    "content": "## Introducción\n\nContenido en **Markdown** nativo.",
    "category": "antenas",
    "subcategory": "radiofrecuencia",
    "categories": [
        "lora"
    ],
    "tag": "lora",
    "tags": [
        "dbi"
    ],
    "cover_file_id": 41,
    "inline_file_ids": [
        42
    ],
    "gallery": [
        {
            "file_id": 43,
            "alt": "Vista lateral de la instalación",
            "caption": "Mástil en azotea despejada",
            "position": 0
        }
    ],
    "youtube_url": "https:\/\/www.youtube.com\/watch?v=dQw4w9WgXcQ",
    "seo": {
        "title": "Guía de antenas LoRa | Skeleton",
        "description": "Cómo elegir antenas y calcular ganancia en redes LoRa.",
        "keywords": "lora, antenas, dbi"
    },
    "published_at": "2026-11-23T10:00:00+01:00",
    "updated_at": "2026-11-23T10:00:00+01:00",
    "related_files": [
        "media\/shared\/esquema.webp"
    ],
    "extra": [],
    "created_at": "2026-11-20T09:00:00+01:00"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-content--collection-">
            <blockquote>
            <p>Example response (201, Entrada creada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Entrada creada correctamente.&quot;,
    &quot;data&quot;: {
        &quot;collection&quot;: &quot;blog&quot;,
        &quot;id&quot;: 1,
        &quot;slug&quot;: &quot;guia-ejemplo-markdown&quot;,
        &quot;type&quot;: &quot;guide-novice&quot;,
        &quot;locale&quot;: &quot;es&quot;,
        &quot;available_locales&quot;: [
            &quot;es&quot;
        ],
        &quot;title&quot;: &quot;Gu&iacute;a de ejemplo&quot;,
        &quot;description&quot;: &quot;Resumen breve de ejemplo.&quot;,
        &quot;content&quot;: &quot;## Introducci&oacute;n\n\nContenido en **Markdown**.&quot;,
        &quot;status&quot;: &quot;draft&quot;,
        &quot;is_active&quot;: true,
        &quot;featured&quot;: false,
        &quot;public_url&quot;: &quot;http://localhost/blog/guia-ejemplo-markdown&quot;,
        &quot;youtube_url&quot;: &quot;https://www.youtube.com/watch?v=dQw4w9WgXcQ&quot;,
        &quot;youtube_embed_url&quot;: &quot;https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ&quot;,
        &quot;cover&quot;: null,
        &quot;gallery&quot;: [],
        &quot;inline_files&quot;: [],
        &quot;categories&quot;: [],
        &quot;tags&quot;: [],
        &quot;seo&quot;: {
            &quot;title&quot;: &quot;Gu&iacute;a de ejemplo&quot;,
            &quot;description&quot;: &quot;Resumen breve de ejemplo.&quot;,
            &quot;keywords&quot;: &quot;markdown, api&quot;
        },
        &quot;published_at&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (409, Slug duplicado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Ya existe una entrada con ese slug en la colecci&oacute;n indicada.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-content--collection-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-content--collection-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-content--collection-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-content--collection-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-content--collection-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-content--collection-" data-method="POST"
      data-path="api/v1/content/{collection}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-content--collection-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-content--collection-"
                    onclick="tryItOut('POSTapi-v1-content--collection-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-content--collection-"
                    onclick="cancelTryOut('POSTapi-v1-content--collection-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-content--collection-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/content/{collection}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-content--collection-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-content--collection-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-content--collection-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="POSTapi-v1-content--collection-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino (p. ej. blog, posts, pages). Example: <code>blog</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="POSTapi-v1-content--collection-"
               value="es"
               data-component="body">
    <br>
<p>Idioma objetivo de la traducción enviada (<code>es</code> o <code>en</code>). Por defecto <code>es</code>; nunca sobrescribe otros idiomas ya almacenados. Example: <code>es</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>es</code></li> <li><code>en</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="POSTapi-v1-content--collection-"
               value="guia-antenas-lora"
               data-component="body">
    <br>
<p>Identificador URL amigable único en kebab-case (obligatorio en POST). Must match the regex /^[a-z0-9]+(?:-[a-z0-9]+)*$/. El campo value no debe tener más de 255 caracteres. Example: <code>guia-antenas-lora</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-v1-content--collection-"
               value="Guía práctica de antenas LoRa"
               data-component="body">
    <br>
<p>Título de la entrada en el idioma indicado (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres. Example: <code>Guía práctica de antenas LoRa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="POSTapi-v1-content--collection-"
               value="guide-novice"
               data-component="body">
    <br>
<p>Subtipo o formato editorial opcional (máx. 64 caracteres, p. ej. <code>guide-novice</code>, <code>tech-news</code>). El campo value no debe tener más de 64 caracteres. Example: <code>guide-novice</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="POSTapi-v1-content--collection-"
               value="draft"
               data-component="body">
    <br>
<p>Estado de publicación (<code>draft</code> o <code>published</code>). Por defecto <code>draft</code>. Example: <code>draft</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>draft</code></li> <li><code>published</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-content--collection-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-v1-content--collection-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-content--collection-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-v1-content--collection-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Indica si la entrada está habilitada para mostrarse cuando su estado sea <code>published</code>. Por defecto <code>true</code>. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>featured</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-content--collection-" style="display: none">
            <input type="radio" name="featured"
                   value="true"
                   data-endpoint="POSTapi-v1-content--collection-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-content--collection-" style="display: none">
            <input type="radio" name="featured"
                   value="false"
                   data-endpoint="POSTapi-v1-content--collection-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Marca si la entrada es destacada en listados. Por defecto <code>false</code>. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-v1-content--collection-"
               value="Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM."
               data-component="body">
    <br>
<p>Resumen corto / extracto editorial y fallback para meta description (máx. 1000 caracteres). El campo value no debe tener más de 1000 caracteres. Example: <code>Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="POSTapi-v1-content--collection-"
               value="## Introducción

Contenido en **Markdown** nativo."
               data-component="body">
    <br>
<p>Cuerpo principal en Markdown puro (se almacena nativo y se sanea al renderizar). Example: `## Introducción</p>
<p>Contenido en <strong>Markdown</strong> nativo.`</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="POSTapi-v1-content--collection-"
               value="antenas"
               data-component="body">
    <br>
<p>Nombre o slug de la categoría principal (<code>is_primary = true</code>, <code>position = 0</code>). El campo value no debe tener más de 100 caracteres. Example: <code>antenas</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>subcategory</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="subcategory"                data-endpoint="POSTapi-v1-content--collection-"
               value="radiofrecuencia"
               data-component="body">
    <br>
<p>Nombre o slug de la subcategoría secundaria (<code>position = 1</code>); si se crea nueva hereda <code>category</code> como padre (nunca reparenta categorías ya existentes). El campo value no debe tener más de 100 caracteres. Example: <code>radiofrecuencia</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>categories</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="categories[0]"                data-endpoint="POSTapi-v1-content--collection-"
               data-component="body">
        <input type="text" style="display: none"
               name="categories[1]"                data-endpoint="POSTapi-v1-content--collection-"
               data-component="body">
    <br>
<p>Nombre o slug de cada categoría adicional (máx. 100 caracteres). El campo value no debe tener más de 100 caracteres.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tag</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tag"                data-endpoint="POSTapi-v1-content--collection-"
               value="lora"
               data-component="body">
    <br>
<p>Nombre o slug de la etiqueta principal (<code>is_primary = true</code>, <code>position = 0</code>). El campo value no debe tener más de 100 caracteres. Example: <code>lora</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tags[0]"                data-endpoint="POSTapi-v1-content--collection-"
               data-component="body">
        <input type="text" style="display: none"
               name="tags[1]"                data-endpoint="POSTapi-v1-content--collection-"
               data-component="body">
    <br>
<p>Nombre o slug de cada etiqueta adicional (máx. 100 caracteres). El campo value no debe tener más de 100 caracteres.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cover_file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="cover_file_id"                data-endpoint="POSTapi-v1-content--collection-"
               value="41"
               data-component="body">
    <br>
<p>ID de un archivo de imagen subido previamente vía <code>POST /api/v1/content/media</code> (<code>role = cover</code>). Example: <code>41</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>inline_file_ids</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="inline_file_ids[0]"                data-endpoint="POSTapi-v1-content--collection-"
               data-component="body">
        <input type="number" style="display: none"
               name="inline_file_ids[1]"                data-endpoint="POSTapi-v1-content--collection-"
               data-component="body">
    <br>
<p>ID numérico de un registro <code>File</code> existente en disco y autorizado para el actor.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>gallery</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Imágenes adicionales ordenadas para la galería (<code>role = gallery</code>, máx. 30 elementos). El campo value no debe tener más de 30 elementos.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.file_id"                data-endpoint="POSTapi-v1-content--collection-"
               value="43"
               data-component="body">
    <br>
<p>ID de un registro <code>File</code> de tipo imagen válido en BD y disco. Example: <code>43</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>alt</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="gallery.0.alt"                data-endpoint="POSTapi-v1-content--collection-"
               value="Vista lateral de la instalación"
               data-component="body">
    <br>
<p>Texto alternativo accesible para esa imagen de galería (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres. Example: <code>Vista lateral de la instalación</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>caption</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="gallery.0.caption"                data-endpoint="POSTapi-v1-content--collection-"
               value="Mástil en azotea despejada"
               data-component="body">
    <br>
<p>Pie de foto opcional en la galería (máx. 500 caracteres). El campo value no debe tener más de 500 caracteres. Example: <code>Mástil en azotea despejada</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.position"                data-endpoint="POSTapi-v1-content--collection-"
               value="0"
               data-component="body">
    <br>
<p>Posición de ordenación en la galería (<code>0</code> a <code>1000</code>). El campo value debe ser al menos 0. El campo value no debe ser mayor que 1000. Example: <code>0</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>youtube_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="youtube_url"                data-endpoint="POSTapi-v1-content--collection-"
               value="https://www.youtube.com/watch?v=dQw4w9WgXcQ"
               data-component="body">
    <br>
<p>URL opcional de un vídeo de YouTube asociado a la entrada (<code>youtube.com/watch?v=...</code>, <code>youtu.be/...</code>, <code>embed/</code> o <code>shorts/</code>). Se expone también normalizada como <code>youtube_embed_url</code>. Must match the regex #^https?://(?:www.|m.)?(?:youtube.com/(?:watch\?(?:.<em>&amp;)?v=|embed/|shorts/)|youtu.be/|youtube-nocookie.com/embed/)([A-Za-z0-9_-]{6,20})(?:[?&amp;][^\s]</em>)?$#i. El campo value no debe tener más de 255 caracteres. Example: <code>https://www.youtube.com/watch?v=dQw4w9WgXcQ</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>seo</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Metadatos SEO explícitos para el <code>locale</code> indicado (con fallback automático a <code>title</code>, <code>description</code> y <code>tag/tags</code>).</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.title"                data-endpoint="POSTapi-v1-content--collection-"
               value="Guía de antenas LoRa | Skeleton"
               data-component="body">
    <br>
<p>Título SEO personalizado (máx. 160 caracteres). El campo value no debe tener más de 160 caracteres. Example: <code>Guía de antenas LoRa | Skeleton</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.description"                data-endpoint="POSTapi-v1-content--collection-"
               value="Cómo elegir antenas y calcular ganancia en redes LoRa."
               data-component="body">
    <br>
<p>Meta descripción SEO personalizada (máx. 320 caracteres). El campo value no debe tener más de 320 caracteres. Example: <code>Cómo elegir antenas y calcular ganancia en redes LoRa.</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>keywords</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.keywords"                data-endpoint="POSTapi-v1-content--collection-"
               value="lora, antenas, dbi"
               data-component="body">
    <br>
<p>Palabras clave SEO separadas por comas (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres. Example: <code>lora, antenas, dbi</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>published_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="published_at"                data-endpoint="POSTapi-v1-content--collection-"
               value="2026-11-23T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de publicación en formato ISO 8601 (opcional). El campo value debe ser una fecha válida. Example: <code>2026-11-23T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>updated_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="updated_at"                data-endpoint="POSTapi-v1-content--collection-"
               value="2026-11-23T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de última edición en el sistema emisor en formato ISO 8601 (opcional). El campo value debe ser una fecha válida. Example: <code>2026-11-23T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>related_files</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="related_files[0]"                data-endpoint="POSTapi-v1-content--collection-"
               data-component="body">
        <input type="text" style="display: none"
               name="related_files[1]"                data-endpoint="POSTapi-v1-content--collection-"
               data-component="body">
    <br>
<p>Identificador o ruta relativa declarativa (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>extra</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="extra"                data-endpoint="POSTapi-v1-content--collection-"
               value=""
               data-component="body">
    <br>
<p>Objeto extensible específico de colección para proyectos derivados (en el skeleton base se valida como array opcional).</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>created_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="created_at"                data-endpoint="POSTapi-v1-content--collection-"
               value="2026-11-20T09:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha original de creación en el sistema emisor en formato ISO 8601 (opcional, solo en POST). El campo value debe ser una fecha válida. Example: <code>2026-11-20T09:00:00+01:00</code></p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-PUTapi-v1-content--collection---slug-">Actualiza una entrada existente (PUT reemplazo completo del idioma indicado o PATCH parcial).</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-content--collection---slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/v1/content/blog/guia-ejemplo-markdown" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"locale\": \"es\",
    \"slug\": \"guia-antenas-lora\",
    \"title\": \"Guía práctica de antenas LoRa\",
    \"type\": \"guide-novice\",
    \"status\": \"draft\",
    \"is_active\": true,
    \"featured\": false,
    \"description\": \"Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.\",
    \"content\": \"## Introducción\\n\\nContenido en **Markdown** nativo.\",
    \"category\": \"antenas\",
    \"subcategory\": \"radiofrecuencia\",
    \"categories\": [
        \"lora\"
    ],
    \"tag\": \"lora\",
    \"tags\": [
        \"dbi\"
    ],
    \"cover_file_id\": 41,
    \"inline_file_ids\": [
        42
    ],
    \"gallery\": [
        {
            \"file_id\": 43,
            \"alt\": \"Vista lateral de la instalación\",
            \"caption\": \"Mástil en azotea despejada\",
            \"position\": 0
        }
    ],
    \"youtube_url\": \"https:\\/\\/www.youtube.com\\/watch?v=dQw4w9WgXcQ\",
    \"seo\": {
        \"title\": \"Guía de antenas LoRa | Skeleton\",
        \"description\": \"Cómo elegir antenas y calcular ganancia en redes LoRa.\",
        \"keywords\": \"lora, antenas, dbi\"
    },
    \"published_at\": \"2026-11-23T10:00:00+01:00\",
    \"updated_at\": \"2026-11-23T10:00:00+01:00\",
    \"related_files\": [
        \"media\\/shared\\/esquema.webp\"
    ],
    \"extra\": []
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/blog/guia-ejemplo-markdown"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "locale": "es",
    "slug": "guia-antenas-lora",
    "title": "Guía práctica de antenas LoRa",
    "type": "guide-novice",
    "status": "draft",
    "is_active": true,
    "featured": false,
    "description": "Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.",
    "content": "## Introducción\n\nContenido en **Markdown** nativo.",
    "category": "antenas",
    "subcategory": "radiofrecuencia",
    "categories": [
        "lora"
    ],
    "tag": "lora",
    "tags": [
        "dbi"
    ],
    "cover_file_id": 41,
    "inline_file_ids": [
        42
    ],
    "gallery": [
        {
            "file_id": 43,
            "alt": "Vista lateral de la instalación",
            "caption": "Mástil en azotea despejada",
            "position": 0
        }
    ],
    "youtube_url": "https:\/\/www.youtube.com\/watch?v=dQw4w9WgXcQ",
    "seo": {
        "title": "Guía de antenas LoRa | Skeleton",
        "description": "Cómo elegir antenas y calcular ganancia en redes LoRa.",
        "keywords": "lora, antenas, dbi"
    },
    "published_at": "2026-11-23T10:00:00+01:00",
    "updated_at": "2026-11-23T10:00:00+01:00",
    "related_files": [
        "media\/shared\/esquema.webp"
    ],
    "extra": []
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-content--collection---slug-">
            <blockquote>
            <p>Example response (200, Entrada actualizada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Entrada actualizada correctamente.&quot;,
    &quot;data&quot;: {
        &quot;collection&quot;: &quot;blog&quot;,
        &quot;id&quot;: 1,
        &quot;slug&quot;: &quot;guia-ejemplo-markdown&quot;,
        &quot;type&quot;: &quot;guide-novice&quot;,
        &quot;locale&quot;: &quot;en&quot;,
        &quot;available_locales&quot;: [
            &quot;es&quot;,
            &quot;en&quot;
        ],
        &quot;title&quot;: &quot;Sample guide&quot;,
        &quot;description&quot;: &quot;Short summary.&quot;,
        &quot;content&quot;: &quot;## Introduction\n\nContent in **Markdown**.&quot;,
        &quot;status&quot;: &quot;published&quot;,
        &quot;is_active&quot;: true,
        &quot;featured&quot;: false,
        &quot;public_url&quot;: &quot;http://localhost/blog/guia-ejemplo-markdown&quot;,
        &quot;youtube_url&quot;: &quot;https://www.youtube.com/watch?v=dQw4w9WgXcQ&quot;,
        &quot;youtube_embed_url&quot;: &quot;https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ&quot;,
        &quot;cover&quot;: null,
        &quot;gallery&quot;: [],
        &quot;inline_files&quot;: [],
        &quot;categories&quot;: [],
        &quot;tags&quot;: [],
        &quot;seo&quot;: {
            &quot;title&quot;: &quot;Sample guide&quot;,
            &quot;description&quot;: &quot;Short summary.&quot;,
            &quot;keywords&quot;: &quot;markdown, api&quot;
        },
        &quot;published_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;,
        &quot;created_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-23T12:05:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Entrada no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-content--collection---slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-content--collection---slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-content--collection---slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-content--collection---slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-content--collection---slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-content--collection---slug-" data-method="PUT"
      data-path="api/v1/content/{collection}/{slug}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-content--collection---slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-content--collection---slug-"
                    onclick="tryItOut('PUTapi-v1-content--collection---slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-content--collection---slug-"
                    onclick="cancelTryOut('PUTapi-v1-content--collection---slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-content--collection---slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/content/{collection}/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-content--collection---slug-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino. Example: <code>blog</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="guia-ejemplo-markdown"
               data-component="url">
    <br>
<p>Slug de la entrada existente. Example: <code>guia-ejemplo-markdown</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="es"
               data-component="body">
    <br>
<p>Idioma objetivo de la traducción enviada (<code>es</code> o <code>en</code>). Por defecto <code>es</code>; nunca sobrescribe otros idiomas ya almacenados. Example: <code>es</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>es</code></li> <li><code>en</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="guia-antenas-lora"
               data-component="body">
    <br>
<p>Slug URL opcional; por defecto se conserva el identificador de la ruta. Must match the regex /^[a-z0-9]+(?:-[a-z0-9]+)*$/. El campo value no debe tener más de 255 caracteres. Example: <code>guia-antenas-lora</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="Guía práctica de antenas LoRa"
               data-component="body">
    <br>
<p>Título de la entrada en el idioma indicado (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres. Example: <code>Guía práctica de antenas LoRa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="guide-novice"
               data-component="body">
    <br>
<p>Subtipo o formato editorial opcional (máx. 64 caracteres, p. ej. <code>guide-novice</code>, <code>tech-news</code>). El campo value no debe tener más de 64 caracteres. Example: <code>guide-novice</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="draft"
               data-component="body">
    <br>
<p>Estado de publicación (<code>draft</code> o <code>published</code>). Por defecto <code>draft</code>. Example: <code>draft</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>draft</code></li> <li><code>published</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-content--collection---slug-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-v1-content--collection---slug-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-content--collection---slug-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-v1-content--collection---slug-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Indica si la entrada está habilitada para mostrarse cuando su estado sea <code>published</code>. Por defecto <code>true</code>. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>featured</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-content--collection---slug-" style="display: none">
            <input type="radio" name="featured"
                   value="true"
                   data-endpoint="PUTapi-v1-content--collection---slug-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-content--collection---slug-" style="display: none">
            <input type="radio" name="featured"
                   value="false"
                   data-endpoint="PUTapi-v1-content--collection---slug-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Marca si la entrada es destacada en listados. Por defecto <code>false</code>. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM."
               data-component="body">
    <br>
<p>Resumen corto / extracto editorial y fallback para meta description (máx. 1000 caracteres). El campo value no debe tener más de 1000 caracteres. Example: <code>Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="## Introducción

Contenido en **Markdown** nativo."
               data-component="body">
    <br>
<p>Cuerpo principal en Markdown puro (se almacena nativo y se sanea al renderizar). Example: `## Introducción</p>
<p>Contenido en <strong>Markdown</strong> nativo.`</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="antenas"
               data-component="body">
    <br>
<p>Nombre o slug de la categoría principal (<code>is_primary = true</code>, <code>position = 0</code>). El campo value no debe tener más de 100 caracteres. Example: <code>antenas</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>subcategory</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="subcategory"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="radiofrecuencia"
               data-component="body">
    <br>
<p>Nombre o slug de la subcategoría secundaria (<code>position = 1</code>); si se crea nueva hereda <code>category</code> como padre (nunca reparenta categorías ya existentes). El campo value no debe tener más de 100 caracteres. Example: <code>radiofrecuencia</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>categories</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="categories[0]"                data-endpoint="PUTapi-v1-content--collection---slug-"
               data-component="body">
        <input type="text" style="display: none"
               name="categories[1]"                data-endpoint="PUTapi-v1-content--collection---slug-"
               data-component="body">
    <br>
<p>Nombre o slug de cada categoría adicional (máx. 100 caracteres). El campo value no debe tener más de 100 caracteres.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tag</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tag"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="lora"
               data-component="body">
    <br>
<p>Nombre o slug de la etiqueta principal (<code>is_primary = true</code>, <code>position = 0</code>). El campo value no debe tener más de 100 caracteres. Example: <code>lora</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tags[0]"                data-endpoint="PUTapi-v1-content--collection---slug-"
               data-component="body">
        <input type="text" style="display: none"
               name="tags[1]"                data-endpoint="PUTapi-v1-content--collection---slug-"
               data-component="body">
    <br>
<p>Nombre o slug de cada etiqueta adicional (máx. 100 caracteres). El campo value no debe tener más de 100 caracteres.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cover_file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="cover_file_id"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="41"
               data-component="body">
    <br>
<p>ID de un archivo de imagen subido previamente vía <code>POST /api/v1/content/media</code> (<code>role = cover</code>). Example: <code>41</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>inline_file_ids</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="inline_file_ids[0]"                data-endpoint="PUTapi-v1-content--collection---slug-"
               data-component="body">
        <input type="number" style="display: none"
               name="inline_file_ids[1]"                data-endpoint="PUTapi-v1-content--collection---slug-"
               data-component="body">
    <br>
<p>ID numérico de un registro <code>File</code> existente en disco y autorizado para el actor.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>gallery</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Imágenes adicionales ordenadas para la galería (<code>role = gallery</code>, máx. 30 elementos). El campo value no debe tener más de 30 elementos.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.file_id"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="43"
               data-component="body">
    <br>
<p>ID de un registro <code>File</code> de tipo imagen válido en BD y disco. Example: <code>43</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>alt</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="gallery.0.alt"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="Vista lateral de la instalación"
               data-component="body">
    <br>
<p>Texto alternativo accesible para esa imagen de galería (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres. Example: <code>Vista lateral de la instalación</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>caption</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="gallery.0.caption"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="Mástil en azotea despejada"
               data-component="body">
    <br>
<p>Pie de foto opcional en la galería (máx. 500 caracteres). El campo value no debe tener más de 500 caracteres. Example: <code>Mástil en azotea despejada</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.position"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="0"
               data-component="body">
    <br>
<p>Posición de ordenación en la galería (<code>0</code> a <code>1000</code>). El campo value debe ser al menos 0. El campo value no debe ser mayor que 1000. Example: <code>0</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>youtube_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="youtube_url"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="https://www.youtube.com/watch?v=dQw4w9WgXcQ"
               data-component="body">
    <br>
<p>URL opcional de un vídeo de YouTube asociado a la entrada (<code>youtube.com/watch?v=...</code>, <code>youtu.be/...</code>, <code>embed/</code> o <code>shorts/</code>). Se expone también normalizada como <code>youtube_embed_url</code>. Must match the regex #^https?://(?:www.|m.)?(?:youtube.com/(?:watch\?(?:.<em>&amp;)?v=|embed/|shorts/)|youtu.be/|youtube-nocookie.com/embed/)([A-Za-z0-9_-]{6,20})(?:[?&amp;][^\s]</em>)?$#i. El campo value no debe tener más de 255 caracteres. Example: <code>https://www.youtube.com/watch?v=dQw4w9WgXcQ</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>seo</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Metadatos SEO explícitos para el <code>locale</code> indicado (con fallback automático a <code>title</code>, <code>description</code> y <code>tag/tags</code>).</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.title"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="Guía de antenas LoRa | Skeleton"
               data-component="body">
    <br>
<p>Título SEO personalizado (máx. 160 caracteres). El campo value no debe tener más de 160 caracteres. Example: <code>Guía de antenas LoRa | Skeleton</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.description"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="Cómo elegir antenas y calcular ganancia en redes LoRa."
               data-component="body">
    <br>
<p>Meta descripción SEO personalizada (máx. 320 caracteres). El campo value no debe tener más de 320 caracteres. Example: <code>Cómo elegir antenas y calcular ganancia en redes LoRa.</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>keywords</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.keywords"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="lora, antenas, dbi"
               data-component="body">
    <br>
<p>Palabras clave SEO separadas por comas (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres. Example: <code>lora, antenas, dbi</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>published_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="published_at"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="2026-11-23T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de publicación en formato ISO 8601 (opcional). El campo value debe ser una fecha válida. Example: <code>2026-11-23T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>updated_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="updated_at"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value="2026-11-23T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de última edición en el sistema emisor en formato ISO 8601 (opcional). El campo value debe ser una fecha válida. Example: <code>2026-11-23T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>related_files</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="related_files[0]"                data-endpoint="PUTapi-v1-content--collection---slug-"
               data-component="body">
        <input type="text" style="display: none"
               name="related_files[1]"                data-endpoint="PUTapi-v1-content--collection---slug-"
               data-component="body">
    <br>
<p>Identificador o ruta relativa declarativa (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>extra</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="extra"                data-endpoint="PUTapi-v1-content--collection---slug-"
               value=""
               data-component="body">
    <br>
<p>Objeto extensible específico de colección para proyectos derivados (en el skeleton base se valida como array opcional).</p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-PATCHapi-v1-content--collection---slug-">Actualiza una entrada existente (PUT reemplazo completo del idioma indicado o PATCH parcial).</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-v1-content--collection---slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost:8000/api/v1/content/blog/guia-ejemplo-markdown" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"locale\": \"es\",
    \"slug\": \"guia-antenas-lora\",
    \"title\": \"Guía práctica de antenas LoRa\",
    \"type\": \"guide-novice\",
    \"status\": \"draft\",
    \"is_active\": true,
    \"featured\": false,
    \"description\": \"Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.\",
    \"content\": \"## Introducción\\n\\nContenido en **Markdown** nativo.\",
    \"category\": \"antenas\",
    \"subcategory\": \"radiofrecuencia\",
    \"categories\": [
        \"lora\"
    ],
    \"tag\": \"lora\",
    \"tags\": [
        \"dbi\"
    ],
    \"cover_file_id\": 41,
    \"inline_file_ids\": [
        42
    ],
    \"gallery\": [
        {
            \"file_id\": 43,
            \"alt\": \"Vista lateral de la instalación\",
            \"caption\": \"Mástil en azotea despejada\",
            \"position\": 0
        }
    ],
    \"youtube_url\": \"https:\\/\\/www.youtube.com\\/watch?v=dQw4w9WgXcQ\",
    \"seo\": {
        \"title\": \"Guía de antenas LoRa | Skeleton\",
        \"description\": \"Cómo elegir antenas y calcular ganancia en redes LoRa.\",
        \"keywords\": \"lora, antenas, dbi\"
    },
    \"published_at\": \"2026-11-23T10:00:00+01:00\",
    \"updated_at\": \"2026-11-23T10:00:00+01:00\",
    \"related_files\": [
        \"media\\/shared\\/esquema.webp\"
    ],
    \"extra\": []
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/blog/guia-ejemplo-markdown"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "locale": "es",
    "slug": "guia-antenas-lora",
    "title": "Guía práctica de antenas LoRa",
    "type": "guide-novice",
    "status": "draft",
    "is_active": true,
    "featured": false,
    "description": "Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.",
    "content": "## Introducción\n\nContenido en **Markdown** nativo.",
    "category": "antenas",
    "subcategory": "radiofrecuencia",
    "categories": [
        "lora"
    ],
    "tag": "lora",
    "tags": [
        "dbi"
    ],
    "cover_file_id": 41,
    "inline_file_ids": [
        42
    ],
    "gallery": [
        {
            "file_id": 43,
            "alt": "Vista lateral de la instalación",
            "caption": "Mástil en azotea despejada",
            "position": 0
        }
    ],
    "youtube_url": "https:\/\/www.youtube.com\/watch?v=dQw4w9WgXcQ",
    "seo": {
        "title": "Guía de antenas LoRa | Skeleton",
        "description": "Cómo elegir antenas y calcular ganancia en redes LoRa.",
        "keywords": "lora, antenas, dbi"
    },
    "published_at": "2026-11-23T10:00:00+01:00",
    "updated_at": "2026-11-23T10:00:00+01:00",
    "related_files": [
        "media\/shared\/esquema.webp"
    ],
    "extra": []
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-v1-content--collection---slug-">
            <blockquote>
            <p>Example response (200, Entrada actualizada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Entrada actualizada correctamente.&quot;,
    &quot;data&quot;: {
        &quot;collection&quot;: &quot;blog&quot;,
        &quot;id&quot;: 1,
        &quot;slug&quot;: &quot;guia-ejemplo-markdown&quot;,
        &quot;type&quot;: &quot;guide-novice&quot;,
        &quot;locale&quot;: &quot;en&quot;,
        &quot;available_locales&quot;: [
            &quot;es&quot;,
            &quot;en&quot;
        ],
        &quot;title&quot;: &quot;Sample guide&quot;,
        &quot;description&quot;: &quot;Short summary.&quot;,
        &quot;content&quot;: &quot;## Introduction\n\nContent in **Markdown**.&quot;,
        &quot;status&quot;: &quot;published&quot;,
        &quot;is_active&quot;: true,
        &quot;featured&quot;: false,
        &quot;public_url&quot;: &quot;http://localhost/blog/guia-ejemplo-markdown&quot;,
        &quot;youtube_url&quot;: &quot;https://www.youtube.com/watch?v=dQw4w9WgXcQ&quot;,
        &quot;youtube_embed_url&quot;: &quot;https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ&quot;,
        &quot;cover&quot;: null,
        &quot;gallery&quot;: [],
        &quot;inline_files&quot;: [],
        &quot;categories&quot;: [],
        &quot;tags&quot;: [],
        &quot;seo&quot;: {
            &quot;title&quot;: &quot;Sample guide&quot;,
            &quot;description&quot;: &quot;Short summary.&quot;,
            &quot;keywords&quot;: &quot;markdown, api&quot;
        },
        &quot;published_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;,
        &quot;created_at&quot;: &quot;2026-11-23T12:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-23T12:05:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Entrada no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-v1-content--collection---slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-v1-content--collection---slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-v1-content--collection---slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-v1-content--collection---slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-v1-content--collection---slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-v1-content--collection---slug-" data-method="PATCH"
      data-path="api/v1/content/{collection}/{slug}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-v1-content--collection---slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-v1-content--collection---slug-"
                    onclick="tryItOut('PATCHapi-v1-content--collection---slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-v1-content--collection---slug-"
                    onclick="cancelTryOut('PATCHapi-v1-content--collection---slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-v1-content--collection---slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/content/{collection}/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino. Example: <code>blog</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="guia-ejemplo-markdown"
               data-component="url">
    <br>
<p>Slug de la entrada existente. Example: <code>guia-ejemplo-markdown</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="es"
               data-component="body">
    <br>
<p>Idioma objetivo de la traducción enviada (<code>es</code> o <code>en</code>). Por defecto <code>es</code>; nunca sobrescribe otros idiomas ya almacenados. Example: <code>es</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>es</code></li> <li><code>en</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="guia-antenas-lora"
               data-component="body">
    <br>
<p>Slug URL opcional; por defecto se conserva el identificador de la ruta. Must match the regex /^[a-z0-9]+(?:-[a-z0-9]+)*$/. El campo value no debe tener más de 255 caracteres. Example: <code>guia-antenas-lora</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="Guía práctica de antenas LoRa"
               data-component="body">
    <br>
<p>Título de la entrada en el idioma indicado (máx. 255 caracteres; opcional en PATCH). El campo value no debe tener más de 255 caracteres. Example: <code>Guía práctica de antenas LoRa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="guide-novice"
               data-component="body">
    <br>
<p>Subtipo o formato editorial opcional (máx. 64 caracteres, p. ej. <code>guide-novice</code>, <code>tech-news</code>). El campo value no debe tener más de 64 caracteres. Example: <code>guide-novice</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="draft"
               data-component="body">
    <br>
<p>Estado de publicación (<code>draft</code> o <code>published</code>). Por defecto <code>draft</code>. Example: <code>draft</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>draft</code></li> <li><code>published</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PATCHapi-v1-content--collection---slug-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PATCHapi-v1-content--collection---slug-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PATCHapi-v1-content--collection---slug-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PATCHapi-v1-content--collection---slug-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Indica si la entrada está habilitada para mostrarse cuando su estado sea <code>published</code>. Por defecto <code>true</code>. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>featured</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PATCHapi-v1-content--collection---slug-" style="display: none">
            <input type="radio" name="featured"
                   value="true"
                   data-endpoint="PATCHapi-v1-content--collection---slug-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PATCHapi-v1-content--collection---slug-" style="display: none">
            <input type="radio" name="featured"
                   value="false"
                   data-endpoint="PATCHapi-v1-content--collection---slug-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Marca si la entrada es destacada en listados. Por defecto <code>false</code>. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM."
               data-component="body">
    <br>
<p>Resumen corto / extracto editorial y fallback para meta description (máx. 1000 caracteres). El campo value no debe tener más de 1000 caracteres. Example: <code>Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="## Introducción

Contenido en **Markdown** nativo."
               data-component="body">
    <br>
<p>Cuerpo principal en Markdown puro (opcional en PATCH; se almacena nativo y se sanea al renderizar). Example: `## Introducción</p>
<p>Contenido en <strong>Markdown</strong> nativo.`</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="antenas"
               data-component="body">
    <br>
<p>Nombre o slug de la categoría principal (<code>is_primary = true</code>, <code>position = 0</code>). El campo value no debe tener más de 100 caracteres. Example: <code>antenas</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>subcategory</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="subcategory"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="radiofrecuencia"
               data-component="body">
    <br>
<p>Nombre o slug de la subcategoría secundaria (<code>position = 1</code>); si se crea nueva hereda <code>category</code> como padre (nunca reparenta categorías ya existentes). El campo value no debe tener más de 100 caracteres. Example: <code>radiofrecuencia</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>categories</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="categories[0]"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               data-component="body">
        <input type="text" style="display: none"
               name="categories[1]"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               data-component="body">
    <br>
<p>Nombre o slug de cada categoría adicional (máx. 100 caracteres). El campo value no debe tener más de 100 caracteres.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tag</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tag"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="lora"
               data-component="body">
    <br>
<p>Nombre o slug de la etiqueta principal (<code>is_primary = true</code>, <code>position = 0</code>). El campo value no debe tener más de 100 caracteres. Example: <code>lora</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tags[0]"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               data-component="body">
        <input type="text" style="display: none"
               name="tags[1]"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               data-component="body">
    <br>
<p>Nombre o slug de cada etiqueta adicional (máx. 100 caracteres). El campo value no debe tener más de 100 caracteres.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cover_file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="cover_file_id"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="41"
               data-component="body">
    <br>
<p>ID de un archivo de imagen subido previamente vía <code>POST /api/v1/content/media</code> (<code>role = cover</code>). Example: <code>41</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>inline_file_ids</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="inline_file_ids[0]"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               data-component="body">
        <input type="number" style="display: none"
               name="inline_file_ids[1]"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               data-component="body">
    <br>
<p>ID numérico de un registro <code>File</code> existente en disco y autorizado para el actor.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>gallery</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Imágenes adicionales ordenadas para la galería (<code>role = gallery</code>, máx. 30 elementos). El campo value no debe tener más de 30 elementos.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>file_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.file_id"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="43"
               data-component="body">
    <br>
<p>ID de un registro <code>File</code> de tipo imagen válido en BD y disco. Example: <code>43</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>alt</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="gallery.0.alt"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="Vista lateral de la instalación"
               data-component="body">
    <br>
<p>Texto alternativo accesible para esa imagen de galería (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres. Example: <code>Vista lateral de la instalación</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>caption</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="gallery.0.caption"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="Mástil en azotea despejada"
               data-component="body">
    <br>
<p>Pie de foto opcional en la galería (máx. 500 caracteres). El campo value no debe tener más de 500 caracteres. Example: <code>Mástil en azotea despejada</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="gallery.0.position"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="0"
               data-component="body">
    <br>
<p>Posición de ordenación en la galería (<code>0</code> a <code>1000</code>). El campo value debe ser al menos 0. El campo value no debe ser mayor que 1000. Example: <code>0</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>youtube_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="youtube_url"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="https://www.youtube.com/watch?v=dQw4w9WgXcQ"
               data-component="body">
    <br>
<p>URL opcional de un vídeo de YouTube asociado a la entrada (<code>youtube.com/watch?v=...</code>, <code>youtu.be/...</code>, <code>embed/</code> o <code>shorts/</code>). Se expone también normalizada como <code>youtube_embed_url</code>. Must match the regex #^https?://(?:www.|m.)?(?:youtube.com/(?:watch\?(?:.<em>&amp;)?v=|embed/|shorts/)|youtu.be/|youtube-nocookie.com/embed/)([A-Za-z0-9_-]{6,20})(?:[?&amp;][^\s]</em>)?$#i. El campo value no debe tener más de 255 caracteres. Example: <code>https://www.youtube.com/watch?v=dQw4w9WgXcQ</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>seo</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Metadatos SEO explícitos para el <code>locale</code> indicado (con fallback automático a <code>title</code>, <code>description</code> y <code>tag/tags</code>).</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.title"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="Guía de antenas LoRa | Skeleton"
               data-component="body">
    <br>
<p>Título SEO personalizado (máx. 160 caracteres). El campo value no debe tener más de 160 caracteres. Example: <code>Guía de antenas LoRa | Skeleton</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.description"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="Cómo elegir antenas y calcular ganancia en redes LoRa."
               data-component="body">
    <br>
<p>Meta descripción SEO personalizada (máx. 320 caracteres). El campo value no debe tener más de 320 caracteres. Example: <code>Cómo elegir antenas y calcular ganancia en redes LoRa.</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>keywords</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="seo.keywords"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="lora, antenas, dbi"
               data-component="body">
    <br>
<p>Palabras clave SEO separadas por comas (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres. Example: <code>lora, antenas, dbi</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>published_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="published_at"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="2026-11-23T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de publicación en formato ISO 8601 (opcional). El campo value debe ser una fecha válida. Example: <code>2026-11-23T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>updated_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="updated_at"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value="2026-11-23T10:00:00+01:00"
               data-component="body">
    <br>
<p>Fecha de última edición en el sistema emisor en formato ISO 8601 (opcional). El campo value debe ser una fecha válida. Example: <code>2026-11-23T10:00:00+01:00</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>related_files</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="related_files[0]"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               data-component="body">
        <input type="text" style="display: none"
               name="related_files[1]"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               data-component="body">
    <br>
<p>Identificador o ruta relativa declarativa (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>extra</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="extra"                data-endpoint="PATCHapi-v1-content--collection---slug-"
               value=""
               data-component="body">
    <br>
<p>Objeto extensible específico de colección para proyectos derivados (en el skeleton base se valida como array opcional).</p>
        </div>
        </form>

                    <h2 id="ingesta-de-contenidos-DELETEapi-v1-content--collection---slug-">Elimina lógicamente (SoftDeletes) la entrada indicada.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-content--collection---slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/content/blog/guia-ejemplo-markdown" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/content/blog/guia-ejemplo-markdown"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-content--collection---slug-">
            <blockquote>
            <p>Example response (204, Entrada eliminada):</p>
        </blockquote>
                <pre>
<code>Empty response</code>
 </pre>
            <blockquote>
            <p>Example response (404, Entrada no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-content--collection---slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-content--collection---slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-content--collection---slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-content--collection---slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-content--collection---slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-content--collection---slug-" data-method="DELETE"
      data-path="api/v1/content/{collection}/{slug}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-content--collection---slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-content--collection---slug-"
                    onclick="tryItOut('DELETEapi-v1-content--collection---slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-content--collection---slug-"
                    onclick="cancelTryOut('DELETEapi-v1-content--collection---slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-content--collection---slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/content/{collection}/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-content--collection---slug-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-content--collection---slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="collection"                data-endpoint="DELETEapi-v1-content--collection---slug-"
               value="blog"
               data-component="url">
    <br>
<p>Colección destino. Example: <code>blog</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="DELETEapi-v1-content--collection---slug-"
               value="guia-ejemplo-markdown"
               data-component="url">
    <br>
<p>Slug de la entrada a eliminar. Example: <code>guia-ejemplo-markdown</code></p>
            </div>
                    </form>

                <h1 id="posts">Posts</h1>

    

                                <h2 id="posts-GETapi-v1-posts">Devuelve un listado paginado de posts publicados y activos.</h2>

<p>
</p>

<p>Soporta paginación con parámetro per_page (entre 1 y 50 por página).</p>

<span id="example-requests-GETapi-v1-posts">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/posts?page=1&amp;per_page=12" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/posts"
);

const params = {
    "page": "1",
    "per_page": "12",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-posts">
            <blockquote>
            <p>Example response (200, Listado paginado de posts):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;slug&quot;: &quot;articulo-ejemplo&quot;,
            &quot;title&quot;: &quot;Art&iacute;culo de ejemplo&quot;,
            &quot;excerpt&quot;: &quot;Resumen breve del art&iacute;culo.&quot;,
            &quot;content&quot;: &quot;&lt;p&gt;Contenido HTML de ejemplo.&lt;/p&gt;&quot;,
            &quot;image&quot;: &quot;posts/ejemplo.webp&quot;,
            &quot;image_url&quot;: &quot;http://localhost:8000/storage/posts/ejemplo.webp&quot;,
            &quot;status&quot;: &quot;published&quot;,
            &quot;published_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;,
            &quot;seo_title&quot;: &quot;Art&iacute;culo de ejemplo&quot;,
            &quot;seo_description&quot;: &quot;Descripci&oacute;n SEO de ejemplo.&quot;,
            &quot;seo_keywords&quot;: &quot;laravel, api&quot;,
            &quot;categories&quot;: [
                {
                    &quot;id&quot;: 1,
                    &quot;slug&quot;: &quot;tecnologia&quot;,
                    &quot;name&quot;: &quot;Tecnolog&iacute;a&quot;
                }
            ],
            &quot;created_at&quot;: &quot;2026-01-15T09:00:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;
        }
    ],
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;per_page&quot;: 12,
        &quot;total&quot;: 1,
        &quot;last_page&quot;: 1
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-posts" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-posts"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-posts"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-posts" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-posts">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-posts" data-method="GET"
      data-path="api/v1/posts"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-posts', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-posts"
                    onclick="tryItOut('GETapi-v1-posts');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-posts"
                    onclick="cancelTryOut('GETapi-v1-posts');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-posts"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/posts</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-posts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-posts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v1-posts"
               value="1"
               data-component="query">
    <br>
<p>Número de página. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-posts"
               value="12"
               data-component="query">
    <br>
<p>Elementos por página (entre 1 y 50). Example: <code>12</code></p>
            </div>
                </form>

                    <h2 id="posts-GETapi-v1-posts--slug-">Devuelve el detalle de un post específico identificado por su slug.</h2>

<p>
</p>

<p>Devuelve 404 si el post no existe, no está publicado o no está activo.</p>

<span id="example-requests-GETapi-v1-posts--slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/posts/articulo-ejemplo" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/posts/articulo-ejemplo"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-posts--slug-">
            <blockquote>
            <p>Example response (200, Detalle de post):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;slug&quot;: &quot;articulo-ejemplo&quot;,
        &quot;title&quot;: &quot;Art&iacute;culo de ejemplo&quot;,
        &quot;excerpt&quot;: &quot;Resumen breve del art&iacute;culo.&quot;,
        &quot;content&quot;: &quot;&lt;p&gt;Contenido HTML de ejemplo.&lt;/p&gt;&quot;,
        &quot;image&quot;: &quot;posts/ejemplo.webp&quot;,
        &quot;image_url&quot;: &quot;http://localhost:8000/storage/posts/ejemplo.webp&quot;,
        &quot;status&quot;: &quot;published&quot;,
        &quot;published_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;,
        &quot;seo_title&quot;: &quot;Art&iacute;culo de ejemplo&quot;,
        &quot;seo_description&quot;: &quot;Descripci&oacute;n SEO de ejemplo.&quot;,
        &quot;seo_keywords&quot;: &quot;laravel, api&quot;,
        &quot;categories&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;slug&quot;: &quot;tecnologia&quot;,
                &quot;name&quot;: &quot;Tecnolog&iacute;a&quot;
            }
        ],
        &quot;author&quot;: {
            &quot;id&quot;: 1,
            &quot;name&quot;: &quot;Autor Ejemplo&quot;
        },
        &quot;created_at&quot;: &quot;2026-01-15T09:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Post no encontrado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-posts--slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-posts--slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-posts--slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-posts--slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-posts--slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-posts--slug-" data-method="GET"
      data-path="api/v1/posts/{slug}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-posts--slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-posts--slug-"
                    onclick="tryItOut('GETapi-v1-posts--slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-posts--slug-"
                    onclick="cancelTryOut('GETapi-v1-posts--slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-posts--slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/posts/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-posts--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-posts--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-v1-posts--slug-"
               value="articulo-ejemplo"
               data-component="url">
    <br>
<p>Slug único del artículo. Example: <code>articulo-ejemplo</code></p>
            </div>
                    </form>

                <h1 id="paginas">Páginas</h1>

    

                                <h2 id="paginas-GETapi-v1-pages">Devuelve un listado paginado de páginas publicadas y activas.</h2>

<p>
</p>



<span id="example-requests-GETapi-v1-pages">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/pages?page=1&amp;per_page=12" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/pages"
);

const params = {
    "page": "1",
    "per_page": "12",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-pages">
            <blockquote>
            <p>Example response (200, Listado paginado de páginas):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;slug&quot;: &quot;servicios&quot;,
            &quot;title&quot;: &quot;Servicios&quot;,
            &quot;excerpt&quot;: &quot;Resumen de servicios corporativos.&quot;,
            &quot;content&quot;: &quot;&lt;p&gt;Contenido de la p&aacute;gina de ejemplo.&lt;/p&gt;&quot;,
            &quot;image&quot;: &quot;pages/servicios.webp&quot;,
            &quot;image_url&quot;: &quot;http://localhost:8000/storage/pages/servicios.webp&quot;,
            &quot;status&quot;: &quot;published&quot;,
            &quot;published_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;,
            &quot;seo_title&quot;: &quot;Servicios&quot;,
            &quot;seo_description&quot;: &quot;Descripci&oacute;n SEO de servicios.&quot;,
            &quot;seo_keywords&quot;: &quot;servicios, desarrollo&quot;,
            &quot;categories&quot;: [
                {
                    &quot;id&quot;: 1,
                    &quot;slug&quot;: &quot;corporativo&quot;,
                    &quot;name&quot;: &quot;Corporativo&quot;
                }
            ],
            &quot;created_at&quot;: &quot;2026-01-15T09:00:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;
        }
    ],
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;per_page&quot;: 12,
        &quot;total&quot;: 1,
        &quot;last_page&quot;: 1
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-pages" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-pages"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-pages"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-pages" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-pages">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-pages" data-method="GET"
      data-path="api/v1/pages"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-pages', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-pages"
                    onclick="tryItOut('GETapi-v1-pages');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-pages"
                    onclick="cancelTryOut('GETapi-v1-pages');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-pages"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/pages</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-pages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-pages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v1-pages"
               value="1"
               data-component="query">
    <br>
<p>Número de página. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-pages"
               value="12"
               data-component="query">
    <br>
<p>Elementos por página (entre 1 y 50). Example: <code>12</code></p>
            </div>
                </form>

                    <h2 id="paginas-GETapi-v1-pages--slug-">Devuelve el detalle de una página específica identificada por su slug.</h2>

<p>
</p>

<p>Devuelve 404 si la página no existe, no está publicada o no está activa.</p>

<span id="example-requests-GETapi-v1-pages--slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/pages/servicios" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/pages/servicios"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-pages--slug-">
            <blockquote>
            <p>Example response (200, Detalle de página):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;slug&quot;: &quot;servicios&quot;,
        &quot;title&quot;: &quot;Servicios&quot;,
        &quot;excerpt&quot;: &quot;Resumen de servicios corporativos.&quot;,
        &quot;content&quot;: &quot;&lt;p&gt;Contenido de la p&aacute;gina de ejemplo.&lt;/p&gt;&quot;,
        &quot;image&quot;: &quot;pages/servicios.webp&quot;,
        &quot;image_url&quot;: &quot;http://localhost:8000/storage/pages/servicios.webp&quot;,
        &quot;status&quot;: &quot;published&quot;,
        &quot;published_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;,
        &quot;seo_title&quot;: &quot;Servicios&quot;,
        &quot;seo_description&quot;: &quot;Descripci&oacute;n SEO de servicios.&quot;,
        &quot;seo_keywords&quot;: &quot;servicios, desarrollo&quot;,
        &quot;categories&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;slug&quot;: &quot;corporativo&quot;,
                &quot;name&quot;: &quot;Corporativo&quot;
            }
        ],
        &quot;created_at&quot;: &quot;2026-01-15T09:00:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Página no encontrada):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Recurso no encontrado.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-pages--slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-pages--slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-pages--slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-pages--slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-pages--slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-pages--slug-" data-method="GET"
      data-path="api/v1/pages/{slug}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-pages--slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-pages--slug-"
                    onclick="tryItOut('GETapi-v1-pages--slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-pages--slug-"
                    onclick="cancelTryOut('GETapi-v1-pages--slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-pages--slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/pages/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-pages--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-pages--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-v1-pages--slug-"
               value="servicios"
               data-component="url">
    <br>
<p>Slug único de la página. Example: <code>servicios</code></p>
            </div>
                    </form>

                <h1 id="tokens-de-api">Tokens de API</h1>

    

                                <h2 id="tokens-de-api-GETapi-v1-user-tokens">Lista todos los tokens de API del usuario autenticado.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Los tokens se ordenan del más reciente al más antiguo.</p>

<span id="example-requests-GETapi-v1-user-tokens">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/user/tokens" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/user/tokens"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-user-tokens">
            <blockquote>
            <p>Example response (200, Listado de tokens del usuario):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: [
        {
            &quot;id&quot;: 1,
            &quot;name&quot;: &quot;Integraci&oacute;n m&oacute;vil&quot;,
            &quot;abilities&quot;: [
                &quot;content:read&quot;
            ],
            &quot;last_used_at&quot;: &quot;2026-01-16T08:30:00.000000Z&quot;,
            &quot;expires_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-01-15T10:00:00.000000Z&quot;
        }
    ],
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-user-tokens" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-user-tokens"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-user-tokens"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-user-tokens" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-user-tokens">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-user-tokens" data-method="GET"
      data-path="api/v1/user/tokens"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-user-tokens', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-user-tokens"
                    onclick="tryItOut('GETapi-v1-user-tokens');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-user-tokens"
                    onclick="cancelTryOut('GETapi-v1-user-tokens');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-user-tokens"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/user/tokens</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-user-tokens"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-user-tokens"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-user-tokens"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="tokens-de-api-POSTapi-v1-user-tokens">Crea un nuevo token de API con alcances acotados para el usuario autenticado.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>El token en texto plano solo se devuelve en esta respuesta, no se puede recuperar después.</p>

<span id="example-requests-POSTapi-v1-user-tokens">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/user/tokens" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"Cliente Móvil\",
    \"abilities\": [
        \"content:read\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/user/tokens"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "Cliente Móvil",
    "abilities": [
        "content:read"
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-user-tokens">
            <blockquote>
            <p>Example response (201, Token creado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Token creado correctamente.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 2,
        &quot;name&quot;: &quot;Integraci&oacute;n externa&quot;,
        &quot;abilities&quot;: [
            &quot;content:read&quot;
        ],
        &quot;token&quot;: &quot;2|ejemploTokenPersonalSintetico&quot;
    },
    &quot;meta&quot;: null
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Límite máximo de tokens alcanzado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Has alcanzado el l&iacute;mite m&aacute;ximo de 20 tokens activos.&quot;,
    &quot;errors&quot;: {
        &quot;tokens&quot;: [
            &quot;Has alcanzado el l&iacute;mite m&aacute;ximo de 20 tokens activos.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-user-tokens" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-user-tokens"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-user-tokens"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-user-tokens" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-user-tokens">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-user-tokens" data-method="POST"
      data-path="api/v1/user/tokens"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-user-tokens', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-user-tokens"
                    onclick="tryItOut('POSTapi-v1-user-tokens');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-user-tokens"
                    onclick="cancelTryOut('POSTapi-v1-user-tokens');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-user-tokens"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/user/tokens</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-user-tokens"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-user-tokens"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-user-tokens"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v1-user-tokens"
               value="Cliente Móvil"
               data-component="body">
    <br>
<p>Nombre descriptivo identificativo del token personal (máx. 255 caracteres). El campo value no debe tener más de 255 caracteres. Example: <code>Cliente Móvil</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>abilities</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="abilities[0]"                data-endpoint="POSTapi-v1-user-tokens"
               data-component="body">
        <input type="text" style="display: none"
               name="abilities[1]"                data-endpoint="POSTapi-v1-user-tokens"
               data-component="body">
    <br>
<p>Alcance individual perteneciente a <code>TokenAbility::allowedPersonalValuesFor()</code>.</p>
Must be one of:
<ul style="list-style-type: square;"><li><code>content:read</code></li> <li><code>profile:read</code></li></ul>
        </div>
        </form>

                    <h2 id="tokens-de-api-DELETEapi-v1-user-tokens--tokenId-">Elimina un token de API específico del usuario autenticado.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Devuelve 204 No Content si se eliminó o 404 si no pertenece al usuario.</p>

<span id="example-requests-DELETEapi-v1-user-tokens--tokenId-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/v1/user/tokens/2" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/user/tokens/2"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-user-tokens--tokenId-">
            <blockquote>
            <p>Example response (204, Token eliminado):</p>
        </blockquote>
                <pre>
<code>Empty response</code>
 </pre>
            <blockquote>
            <p>Example response (404, Token no encontrado):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Token no encontrado.&quot;,
    &quot;data&quot;: null,
    &quot;meta&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-user-tokens--tokenId-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-user-tokens--tokenId-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-user-tokens--tokenId-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-user-tokens--tokenId-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-user-tokens--tokenId-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-user-tokens--tokenId-" data-method="DELETE"
      data-path="api/v1/user/tokens/{tokenId}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-user-tokens--tokenId-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-user-tokens--tokenId-"
                    onclick="tryItOut('DELETEapi-v1-user-tokens--tokenId-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-user-tokens--tokenId-"
                    onclick="cancelTryOut('DELETEapi-v1-user-tokens--tokenId-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-user-tokens--tokenId-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/user/tokens/{tokenId}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-user-tokens--tokenId-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-user-tokens--tokenId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-user-tokens--tokenId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tokenId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tokenId"                data-endpoint="DELETEapi-v1-user-tokens--tokenId-"
               value="2"
               data-component="url">
    <br>
<p>Identificador numérico del token. Example: <code>2</code></p>
            </div>
                    </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
