```html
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
            margin-bottom: 35px;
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

        .subtitulo {
            color: #947B78;
            margin-bottom: 28px;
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
            transform: translateY(-7px);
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

        .btn-dark {
            background: #B97985;
            border-color: #B97985;
            color: white;
        }

        .btn-dark:hover {
            background: #985C68;
            border-color: #985C68;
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
            placeholder="🔍 Buscar por título o autor..."
        >

        <select id="filtroGenero">
            <option value="">Todos los géneros</option>
        </select>
    </div>

    <div class="contador" id="contador">
        Cargando libros...
    </div>

    <div class="libros-grid" id="catalogo">
        <div class="mensaje">Cargando catálogo...</div>
    </div>

</main>

<script>

    let libros = [];

    const catalogo = document.getElementById('catalogo');
    const buscar = document.getElementById('buscar');
    const filtroGenero = document.getElementById('filtroGenero');
    const contador = document.getElementById('contador');

    async function cargarLibros() {

        try {

            const respuesta = await fetch('/api/libros');

            if (!respuesta.ok) {
                throw new Error('No se pudieron consultar los libros');
            }

            libros = await respuesta.json();

            cargarGeneros();
            mostrarLibros(libros);

        } catch (error) {

            catalogo.innerHTML = `
                <div class="mensaje">
                    <h3>No se pudo cargar el catálogo</h3>
                    <p>Verifica que la API de libros esté funcionando.</p>
                    <button class="btn btn-dark" onclick="cargarLibros()">
                        Intentar nuevamente
                    </button>
                </div>
            `;

            contador.textContent = 'Error al consultar los libros.';

            console.error(error);
        }
    }

    function cargarGeneros() {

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

                        <p class="autor">
                            ${autor}
                        </p>

                        <span class="genero">
                            ${genero}
                        </span>

                        <p class="anio">
                            Año de publicación: ${anio}
                        </p>

                    </div>

                </article>
            `;

        }).join('');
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

    buscar.addEventListener('input', filtrarLibros);
    filtroGenero.addEventListener('change', filtrarLibros);

    cargarLibros();

</script>

</body>
</html>