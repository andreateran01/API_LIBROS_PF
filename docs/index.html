<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libros</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #FAF4F0;
            color: #514044;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background: #C98791;
            padding: 18px 0;
            box-shadow: 0 3px 12px rgba(120, 70, 80, 0.10);
        }

        .navbar-brand {
            color: white;
            font-size: 23px;
            font-weight: 700;
            text-align: center;
            width: 100%;
            display: block;
        }

        .contenedor {
            max-width: 1200px;
            margin: auto;
            padding: 45px 20px;
        }

        .busqueda {
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .busqueda input,
        .busqueda select {
            border: 1px solid #E8CDD0;
            padding: 14px;
            border-radius: 12px;
            background: #FFFCFA;
            outline: none;
            color: #514044;
            transition: .3s;
        }

        .busqueda input:focus,
        .busqueda select:focus {
            border-color: #C98791;
            box-shadow: 0 0 0 3px rgba(201, 135, 145, .15);
        }

        .busqueda input {
            flex: 1;
            min-width: 220px;
        }

        .busqueda select {
            min-width: 190px;
        }

        .btn-agregar {
            background: #B97985;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 12px;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .btn-agregar:hover {
            background: #985C68;
            color: white;
        }

        .libros-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .libro {
            background: #FFFCFA;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(150, 100, 105, .09);
            transition: .3s;
            border: 1px solid #F1E3DF;
        }

        .libro:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(185, 121, 133, .20);
        }

        .portada {
            height: 290px;
            width: 100%;
            object-fit: contain;
            background: #F1E4DA;
            padding: 12px;
        }

        .libro-info {
            padding: 20px;
        }

        .libro-info h3 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #754D55;
        }

        .autor {
            color: #947B78;
            font-size: 14px;
            margin-bottom: 13px;
        }

        .genero {
            display: inline-block;
            background: #F4DDE0;
            color: #985C68;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .anio {
            color: #947B78;
            font-size: 13px;
        }

        .contador {
            color: #B97985;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .mensaje {
            grid-column: 1 / -1;
            text-align: center;
            background: #FFFCFA;
            border-radius: 15px;
            padding: 35px;
            color: #947B78;
            border: 1px solid #F1E3DF;
        }

        .acciones {
            display: flex;
            gap: 8px;
            margin-top: 15px;
        }

        .acciones button {
            flex: 1;
            font-size: 12px;
            border-radius: 9px;
            padding: 9px 5px;
        }

        .btn-editar {
            background: #C98791;
            color: white;
            border: none;
        }

        .btn-editar:hover {
            background: #A96573;
            color: white;
        }

        .btn-eliminar {
            background: #754D55;
            color: white;
            border: none;
        }

        .btn-eliminar:hover {
            background: #51343A;
            color: white;
        }

        .modal-content {
            background: #FFFCFA;
            border-radius: 18px;
            border: 1px solid #F1E3DF;
        }

        .modal-header {
            background: #C98791;
            color: white;
            border-radius: 17px 17px 0 0;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .form-label {
            color: #754D55;
            font-weight: 600;
        }

        .form-control {
            border: 1px solid #E8CDD0;
            border-radius: 10px;
            padding: 11px;
        }

        .form-control:focus {
            border-color: #C98791;
            box-shadow: 0 0 0 3px rgba(201, 135, 145, .15);
        }

        .btn-guardar {
            background: #B97985;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 22px;
        }

        .btn-guardar:hover {
            background: #985C68;
            color: white;
        }

        footer {
            background: #B97985;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
        }

        footer p {
            margin: 0;
        }

        @media(max-width: 600px) {
            .busqueda {
                flex-direction: column;
            }

            .busqueda input,
            .busqueda select {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <span class="navbar-brand">LIBROS</span>
    </div>
</nav>

<main class="contenedor">

    <div class="busqueda">
        <input
            type="text"
            id="buscar"
            placeholder="Buscar por título o autor..."
        >

        <select id="filtroGenero">
            <option value="">Todos los géneros</option>
        </select>
    </div>

    <button class="btn btn-agregar" onclick="abrirFormulario()">
        + Agregar libro
    </button>

    <div class="contador" id="contador">
        Cargando libros...
    </div>

    <div class="libros-grid" id="catalogo">
        <div class="mensaje">Cargando catálogo...</div>
    </div>

</main>

<div class="modal fade" id="modalLibro" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="tituloModal">Agregar libro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form id="formularioLibro">

                    <input type="hidden" id="libroId">

                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" class="form-control" id="titulo" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Autor</label>
                        <input type="text" class="form-control" id="autor" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Género</label>
                        <input type="text" class="form-control" id="genero" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Año de publicación</label>
                        <input type="number" class="form-control" id="anio_publicacion" min="0" max="2100" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">URL de la portada</label>
                        <input type="url" class="form-control" id="imagen_url" placeholder="https://ejemplo.com/portada.jpg">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" class="btn btn-guardar" id="btnGuardar">
                            Guardar libro
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let libros = [];

    const catalogo = document.getElementById('catalogo');
    const buscar = document.getElementById('buscar');
    const filtroGenero = document.getElementById('filtroGenero');
    const contador = document.getElementById('contador');

    const modal = new bootstrap.Modal(document.getElementById('modalLibro'));

    const formulario = document.getElementById('formularioLibro');

    async function cargarLibros() {
        try {
            const respuesta = await fetch('/api/libros');

            if (!respuesta.ok) {
                throw new Error('No se pudieron consultar los libros');
            }

            libros = await respuesta.json();

            cargarGeneros();
            filtrarLibros();

        } catch (error) {
            catalogo.innerHTML = `
                <div class="mensaje">
                    <h3>No se pudo cargar el catálogo</h3>
                    <p>Verifica que la API de libros esté funcionando.</p>
                    <button class="btn btn-agregar" onclick="cargarLibros()">
                        Intentar nuevamente
                    </button>
                </div>
            `;

            contador.textContent = 'Error al consultar los libros.';
            console.error(error);
        }
    }

    function cargarGeneros() {
        const generoActual = filtroGenero.value;

        const generos = [...new Set(
            libros.map(libro => libro.genero).filter(Boolean)
        )];

        filtroGenero.innerHTML = '<option value="">Todos los géneros</option>';

        generos.forEach(genero => {
            const opcion = document.createElement('option');
            opcion.value = genero;
            opcion.textContent = genero;
            filtroGenero.appendChild(opcion);
        });

        filtroGenero.value = generos.includes(generoActual) ? generoActual : '';
    }

    function escaparHTML(valor) {
        return String(valor).replace(/[&<>"']/g, caracter => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[caracter]);
    }

    function mostrarLibros(lista) {
        contador.textContent = `${lista.length} libros encontrados`;

        if (lista.length === 0) {
            catalogo.innerHTML = `
                <div class="mensaje">
                    <h3>No se encontraron libros</h3>
                    <p>Intenta buscar con otro título o género.</p>
                </div>
            `;
            return;
        }

        catalogo.innerHTML = lista.map(libro => {
            const titulo = escaparHTML(libro.titulo || 'Sin título');
            const autor = escaparHTML(libro.autor || 'Autor desconocido');
            const genero = escaparHTML(libro.genero || 'Sin género');
            const anio = escaparHTML(String(libro.anio_publicacion || 'No disponible'));

            const portada = libro.imagen_url
                ? escaparHTML(libro.imagen_url)
                : 'https://placehold.co/300x420/F1E4DA/985C68?text=Libro';

            const id = escaparHTML(libro.id);

            return `
                <article class="libro">

                    <img
                        class="portada"
                        src="${portada}"
                        alt="Portada de ${titulo}"
                        onerror="this.onerror=null;this.src='https://placehold.co/300x420/F1E4DA/985C68?text=Libro';"
                    >

                    <div class="libro-info">

                        <h3>${titulo}</h3>

                        <p class="autor">${autor}</p>

                        <span class="genero">${genero}</span>

                        <p class="anio">
                            Año de publicación: ${anio}
                        </p>

                        <div class="acciones">
                            <button class="btn btn-editar" onclick="editarLibro('${id}')">
                                Editar
                            </button>

                            <button class="btn btn-eliminar" onclick="eliminarLibro('${id}')">
                                Eliminar
                            </button>
                        </div>

                    </div>
                </article>
            `;
        }).join('');
    }

    function filtrarLibros() {
        const texto = buscar.value.toLowerCase().trim();
        const genero = filtroGenero.value;

        const resultado = libros.filter(libro => {
            const coincideTexto =
                (libro.titulo || '').toLowerCase().includes(texto) ||
                (libro.autor || '').toLowerCase().includes(texto);

            const coincideGenero =
                !genero || libro.genero === genero;

            return coincideTexto && coincideGenero;
        });

        mostrarLibros(resultado);
    }

    function abrirFormulario() {
        formulario.reset();

        document.getElementById('libroId').value = '';
        document.getElementById('tituloModal').textContent = 'Agregar libro';
        document.getElementById('btnGuardar').textContent = 'Guardar libro';

        modal.show();
    }

    function editarLibro(id) {
        const libro = libros.find(item => String(item.id) === String(id));

        if (!libro) {
            alert('No se encontró el libro.');
            return;
        }

        document.getElementById('libroId').value = libro.id;
        document.getElementById('titulo').value = libro.titulo || '';
        document.getElementById('autor').value = libro.autor || '';
        document.getElementById('genero').value = libro.genero || '';
        document.getElementById('anio_publicacion').value = libro.anio_publicacion || '';
        document.getElementById('imagen_url').value = libro.imagen_url || '';

        document.getElementById('tituloModal').textContent = 'Editar libro';
        document.getElementById('btnGuardar').textContent = 'Actualizar libro';

        modal.show();
    }

    formulario.addEventListener('submit', async function(event) {
        event.preventDefault();

        const id = document.getElementById('libroId').value;

        const datos = {
            titulo: document.getElementById('titulo').value.trim(),
            autor: document.getElementById('autor').value.trim(),
            genero: document.getElementById('genero').value.trim(),
            anio_publicacion: Number(document.getElementById('anio_publicacion').value),
            imagen_url: document.getElementById('imagen_url').value.trim() || null
        };

        const boton = document.getElementById('btnGuardar');

        boton.disabled = true;

        try {
            const respuesta = await fetch(
                id ? `/api/libros/${encodeURIComponent(id)}` : '/api/libros',
                {
                    method: id ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(datos)
                }
            );

            const resultado = await respuesta.json();

            if (!respuesta.ok) {
                const errores = resultado.errors
                    ? Object.values(resultado.errors).flat().join('\n')
                    : resultado.message || 'No se pudo guardar el libro.';

                throw new Error(errores);
            }

            modal.hide();

            alert(id ? 'Libro actualizado correctamente.' : 'Libro agregado correctamente.');

            await cargarLibros();

        } catch (error) {
            alert(error.message);
            console.error(error);
        } finally {
            boton.disabled = false;
        }
    });

    async function eliminarLibro(id) {
        const libro = libros.find(item => String(item.id) === String(id));

        if (!libro) {
            alert('No se encontró el libro.');
            return;
        }

        const confirmar = confirm(
            `¿Estás segura de que deseas eliminar "${libro.titulo}"?`
        );

        if (!confirmar) {
            return;
        }

        try {
            const respuesta = await fetch(
                `/api/libros/${encodeURIComponent(id)}`,
                {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            const resultado = await respuesta.json();

            if (!respuesta.ok) {
                throw new Error(resultado.message || 'No se pudo eliminar el libro.');
            }

            alert('Libro eliminado correctamente.');

            await cargarLibros();

        } catch (error) {
            alert(error.message);
            console.error(error);
        }
    }

    buscar.addEventListener('input', filtrarLibros);
    filtroGenero.addEventListener('change', filtrarLibros);

    cargarLibros();
</script>

</body>
</html>