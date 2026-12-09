# Portafolio

En **Administración → Portafolio → Categorías**, crea las categorías que utilizarán los trabajos. Una categoría se puede eliminar después de reasignar o eliminar sus trabajos.

En **Administración → Portafolio → Nuevo trabajo**, escribe el título y la descripción, selecciona una categoría y sube las fotos o videos. Guarda como borrador para revisar los archivos en el panel. Cambia el estado a **Publicado** cuando el trabajo esté listo. La página `/portafolio` agrupa los trabajos publicados por categoría y usa la primera foto como portada cuando hay una.

El panel acepta fotos JPG, PNG y WebP y videos MP4 y WebM. Se pueden subir hasta cuatro archivos de 25 MiB por guardado y conservar hasta veinte por trabajo. Para videos MP4, H.264 es una opción compatible con los navegadores habituales.

## Instalación y despliegue

Aplica las migraciones con `php artisan migrate` en local o `php artisan migrate --force` en producción. El despliegue automático del repositorio no ejecuta las migraciones.

Configura `upload_max_filesize = 25M` y `post_max_size = 110M` en el PHP que atiende la web. Si el servidor frontal limita el tamaño de las peticiones, permite un cuerpo de al menos 110 MiB para aceptar cuatro archivos de tamaño máximo.

Incluye `storage/app/private/portfolio` y las tablas del portafolio en los respaldos. Laravel valida el acceso a los archivos a través de sus rutas. Los archivos de un borrador solo se sirven al panel autenticado.
