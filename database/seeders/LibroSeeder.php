<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Libro;

class LibroSeeder extends Seeder
{
    public function run(): void
    {
        $libros = [
            ['Cien años de soledad', 'Gabriel García Márquez', 'Realismo mágico', 1967],
            ['Don Quijote de la Mancha', 'Miguel de Cervantes', 'Novela', 1605],
            ['El principito', 'Antoine de Saint-Exupéry', 'Fábula', 1943],
            ['La Odisea', 'Homero', 'Épica', -800],
            ['Orgullo y prejuicio', 'Jane Austen', 'Romance', 1813],
            ['Crimen y castigo', 'Fiódor Dostoyevski', 'Novela psicológica', 1866],
            ['1984', 'George Orwell', 'Ciencia ficción', 1949],
            ['Rebelión en la granja', 'George Orwell', 'Sátira', 1945],
            ['El amor en los tiempos del cólera', 'Gabriel García Márquez', 'Romance', 1985],
            ['Rayuela', 'Julio Cortázar', 'Novela', 1963],
            ['La sombra del viento', 'Carlos Ruiz Zafón', 'Misterio', 2001],
            ['Fahrenheit 451', 'Ray Bradbury', 'Ciencia ficción', 1953],
            ['Matar a un ruiseñor', 'Harper Lee', 'Drama', 1960],
            ['El alquimista', 'Paulo Coelho', 'Ficción', 1988],
            ['Los miserables', 'Victor Hugo', 'Drama', 1862],
            ['Drácula', 'Bram Stoker', 'Terror', 1897],
            ['Frankenstein', 'Mary Shelley', 'Terror', 1818],
            ['La metamorfosis', 'Franz Kafka', 'Ficción', 1915],
            ['El retrato de Dorian Gray', 'Oscar Wilde', 'Ficción', 1890],
            ['Alicia en el país de las maravillas', 'Lewis Carroll', 'Fantasía', 1865],
            ['Moby Dick', 'Herman Melville', 'Aventura', 1851],
            ['El código Da Vinci', 'Dan Brown', 'Suspenso', 2003],
            ['Harry Potter y la piedra filosofal', 'J.K. Rowling', 'Fantasía', 1997],
            ['El señor de los anillos', 'J.R.R. Tolkien', 'Fantasía', 1954],
            ['Los juegos del hambre', 'Suzanne Collins', 'Ciencia ficción', 2008],
            ['Crepúsculo', 'Stephenie Meyer', 'Romance', 2005],
            ['It', 'Stephen King', 'Terror', 1986],
            ['Carrie', 'Stephen King', 'Terror', 1974],
            ['La casa de los espíritus', 'Isabel Allende', 'Realismo mágico', 1982],
            ['Pedro Páramo', 'Juan Rulfo', 'Novela', 1955],
            ['El túnel', 'Ernesto Sabato', 'Novela psicológica', 1948],
            ['Como agua para chocolate', 'Laura Esquivel', 'Romance', 1989],
            ['Aura', 'Carlos Fuentes', 'Ficción', 1962],
            ['La ciudad y los perros', 'Mario Vargas Llosa', 'Novela', 1963],
            ['El nombre de la rosa', 'Umberto Eco', 'Misterio', 1980],
            ['Ensayo sobre la ceguera', 'José Saramago', 'Ficción', 1995],
            ['Siddhartha', 'Hermann Hesse', 'Filosofía', 1922],
            ['El viejo y el mar', 'Ernest Hemingway', 'Novela', 1952],
            ['La divina comedia', 'Dante Alighieri', 'Épica', 1320],
            ['Hamlet', 'William Shakespeare', 'Tragedia', 1603],
            ['Romeo y Julieta', 'William Shakespeare', 'Tragedia', 1597],
            ['El diario de Ana Frank', 'Ana Frank', 'Biografía', 1947],
            ['Las aventuras de Tom Sawyer', 'Mark Twain', 'Aventura', 1876],
            ['Mujercitas', 'Louisa May Alcott', 'Drama', 1868],
            ['La naranja mecánica', 'Anthony Burgess', 'Ciencia ficción', 1962],
            ['El perfume', 'Patrick Süskind', 'Misterio', 1985],
            ['Los pilares de la Tierra', 'Ken Follett', 'Histórica', 1989],
            ['El psicoanalista', 'John Katzenbach', 'Suspenso', 2002],
            ['La ladrona de libros', 'Markus Zusak', 'Drama', 2005],
            ['Bajo la misma estrella', 'John Green', 'Romance', 2012],
        ];

        foreach ($libros as [$titulo, $autor, $genero, $anio]) {

            $imagen = null;

            // Buscar imagen en Google Books
            try {
                $respuesta = Http::timeout(15)->get(
                    'https://www.googleapis.com/books/v1/volumes',
                    [
                        'q' => 'intitle:' . $titulo . ' inauthor:' . $autor,
                        'maxResults' => 10,
                    ]
                );

                if ($respuesta->successful()) {
                    $items = $respuesta->json('items', []);

                    foreach ($items as $item) {
                        $imagen = $item['volumeInfo']['imageLinks']['thumbnail'] ?? null;

                        if ($imagen) {
                            $imagen = str_replace('http://', 'https://', $imagen);
                            break;
                        }
                    }
                }
            } catch (\Exception $e) {
                $imagen = null;
            }
            if (!$imagen) {
                try {
                    $respuesta = Http::timeout(15)->get(
                        'https://openlibrary.org/search.json',
                        [
                            'title' => $titulo,
                            'author' => $autor,
                            'limit' => 10,
                            'fields' => 'cover_i,title,author_name',
                        ]
                    );

                    if ($respuesta->successful()) {
                        $documentos = $respuesta->json('docs', []);

                        foreach ($documentos as $documento) {
                            if (!empty($documento['cover_i'])) {
                                $imagen = 'https://covers.openlibrary.org/b/id/' .
                                    $documento['cover_i'] . '-L.jpg';
                                break;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $imagen = null;
                }
            }

            if (!$imagen) {
                $nombreArchivo = Str::slug($titulo . '-' . $autor) . '.svg';

                $tituloSeguro = htmlspecialchars(
                    $titulo,
                    ENT_QUOTES | ENT_XML1,
                    'UTF-8'
                );

                $autorSeguro = htmlspecialchars(
                    $autor,
                    ENT_QUOTES | ENT_XML1,
                    'UTF-8'
                );

                $portadaSVG = '
                <svg xmlns="http://www.w3.org/2000/svg" width="400" height="600">
                    <rect width="100%" height="100%" fill="#243447"/>
                    <rect x="20" y="20" width="360" height="560"
                          fill="none" stroke="#ffffff" stroke-width="3"/>
                    <text x="200" y="250" font-size="28" fill="white"
                          text-anchor="middle" font-family="Arial">
                        ' . $tituloSeguro . '
                    </text>
                    <text x="200" y="350" font-size="20" fill="#dddddd"
                          text-anchor="middle" font-family="Arial">
                        ' . $autorSeguro . '
                    </text>
                    <text x="200" y="520" font-size="18" fill="#ffffff"
                          text-anchor="middle" font-family="Arial">
                        BIBLIOTECA
                    </text>
                </svg>';

                Storage::disk('public')->put(
                    'covers/' . $nombreArchivo,
                    $portadaSVG
                );

                $imagen = asset('storage/covers/' . $nombreArchivo);
            }

            
            Libro::updateOrCreate(
                [
                    'titulo' => $titulo,
                    'autor' => $autor,
                ],
                [
                    'genero' => $genero,
                    'anio_publicacion' => $anio,
                    'imagen_url' => $imagen,
                ]
            );
        }
    }
}
