# JDCEditorial · web

Web de la editorial independiente **JDCEditorial** (Laravel 12, PHP 8.2). Sin base de datos para el contenido: el catálogo vive en un archivo de configuración, así que publicar un libro nuevo es editar un archivo.

## Arrancar en local

```powershell
php artisan serve
```

Abre http://localhost:8000

## Páginas

| Ruta | Contenido |
|---|---|
| `/` | Portada: hero, saga destacada, cómo trabajamos, catálogo, llamada a Instagram |
| `/libros` | Catálogo agrupado por sagas (+ autoconclusivos) |
| `/libros/{slug}` | Ficha de libro: portada, sinopsis, botones de Amazon, datos técnicos |
| `/colecciones/{slug}` | Landing de saga: mundo, personajes y libros en orden de lectura |
| `/sobre-nosotros`, `/contacto` | La editorial y contacto |
| `/marca` | Guía de marca con logos descargables |
| `/aviso-legal`, `/privacidad`, `/cookies` | Textos legales (LSSI / RGPD) |

## Añadir o actualizar libros

Edita [`config/catalog.php`](config/catalog.php):

- **Sagas** en `series`: título, lema, descripción, color de acento, lugares y personajes.
- **Libros** en `books`: saga, número, título, sinopsis, estado (`proximamente` / `preventa` / `disponible`), formatos, portada y enlaces de Amazon.
- Portadas: guarda la imagen en `public/img/libros/` y pon su ruta en `cover`. Mientras sea `null` se genera una portada provisional con la marca.
- Amazon: cuando tengas el ASIN, rellena `amazon.es` / `amazon.com` (p. ej. `https://www.amazon.es/dp/ASIN`). Los botones aparecen solos.

Si cambias config en producción, ejecuta `php artisan config:clear` (o `config:cache`).

## Datos de la editorial

[`config/editorial.php`](config/editorial.php) o variables en `.env`:

```
EDITORIAL_EMAIL=contacto@jdceditorial.com
EDITORIAL_INSTAGRAM=jdceditorial
EDITORIAL_LEGAL_OWNER="Nombre o razón social"
EDITORIAL_LEGAL_NIF=...
EDITORIAL_LEGAL_ADDRESS="..."
EDITORIAL_DOMAIN=jdceditorial.com
```

⚠️ Rellena los datos legales antes de publicar la web.

## Marca

Logos en [`public/brand/`](public/brand): horizontal, vertical, isotipo (cada uno en versión tinta y en versión clara) y favicon. Guía visual en `/marca`.

- Tinta `#14213D` · Papel `#F7F1E5` · Oro `#C8963E` · Lacre `#7A2E3A` · Grafito `#3A3F4B`
- Titulares: Playfair Display · Texto: Inter (cargadas desde Bunny Fonts)
- Los SVG usan texto con esas fuentes: para imprenta (portadas KDP, merchandising) conviértelos a trazados en Inkscape/Illustrator.

## Estructura

- `app/Support/Catalog.php`: lee y prepara el catálogo
- `app/Http/Controllers/CatalogController.php`: portada, catálogo, ficha y saga
- `resources/views/components/`: `logo`, `book-cover`, `book-card`
- `public/css/app.css`: estilos (sin compilación, no hace falta npm)
