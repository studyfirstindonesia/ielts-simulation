<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IELTS Simulation API - Swagger UI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.32.0/swagger-ui.css">
</head>
<body>
    <div id="swagger-ui"></div>
    <noscript>Aktifkan JavaScript untuk membuka dokumentasi API interaktif.</noscript>
    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.32.0/swagger-ui-bundle.js"></script>
    <script>
        window.onload = function () {
            SwaggerUIBundle({
                url: {{ Illuminate\Support\Js::from(route('api.openapi', absolute: false)) }},
                dom_id: '#swagger-ui',
                deepLinking: true,
                filter: true,
                displayRequestDuration: true,
                validatorUrl: null,
                requestInterceptor: function (request) {
                    request.headers['Accept'] = 'application/json';
                    return request;
                },
                presets: [SwaggerUIBundle.presets.apis],
                layout: 'BaseLayout',
            });
        };
    </script>
</body>
</html>
