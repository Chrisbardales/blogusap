<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Muestra la vista principal del blog con la lista de artículos.
     */
    public function index(Request $request)
    {
        // Categorías disponibles para el filtro
        $categorias = ['DESIGN', 'RESOURCES', 'PROTOTYPING', 'CODE', 'UX'];

        // Categoría seleccionada (por defecto DESIGN)
        $categoriaActual = $request->query('categoria', 'DESIGN');
        $busqueda = $request->query('q', '');

        // Datos de ejemplo (en un proyecto real vendrían de la base de datos)
        $articulos = [
            [
                'titulo' => 'Biodegradable Food Packaging',
                'extracto' => 'After recognizing the need for more eco-friendly fast food practices and products, designer Laia Aviñoa created biodegradable food packaging as part of a school project.',
                'imagen' => 'https://images.unsplash.com/photo-1530587191325-3db32d826c18?w=600&q=80',
                'tags' => ['Food', 'Packaging'],
                'categoria' => 'DESIGN',
            ],
            [
                'titulo' => 'Placeit: Create Mockups right in your Browser (now 15% off!)',
                'extracto' => 'Creating perfect mockups has never been so easy. With Placeit\'s user-friendly online tools you can find incredible templates no matter what your project is about.',
                'imagen' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&q=80',
                'tags' => ['iPhone', 'Laptop', 'MacBook', 'Mugs', 'T-Shirt'],
                'categoria' => 'DESIGN',
            ],
            [
                'titulo' => 'Flatscreen TV Modifies Perception, Reduces Package Damage During Delivery',
                'extracto' => 'For some reason, bicycles in big cardboard boxes have a tendency to get dropped, bashed or crushed by delivery companies, which has spurred Dutch manufacturer Vanmoof into action to find a solution.',
                'imagen' => 'https://images.unsplash.com/photo-1601524909162-ae8725290836?w=600&q=80',
                'tags' => ['Packaging', 'Marketing'],
                'categoria' => 'DESIGN',
            ],
            [
                'titulo' => 'Minimalist UI Trends to Watch This Year',
                'extracto' => 'Cleaner interfaces, more white space and focused typography continue to lead the design conversation. Here is what teams are adopting across mobile and web.',
                'imagen' => 'https://images.unsplash.com/photo-1559028012-481c04fa702d?w=600&q=80',
                'tags' => ['UI', 'Trends'],
                'categoria' => 'UX',
            ],
            [
                'titulo' => 'Building Reusable Components with Tailwind',
                'extracto' => 'A practical guide to extracting patterns into reusable components without losing the utility-first workflow that makes Tailwind productive.',
                'imagen' => 'https://images.unsplash.com/photo-1547658719-da2b51169166?w=600&q=80',
                'tags' => ['CSS', 'Frontend'],
                'categoria' => 'CODE',
            ],
            [
                'titulo' => 'Prototyping in Figma: From Sketch to Interactive Flow',
                'extracto' => 'How to take a hand-drawn idea and turn it into a clickable prototype your team can test before writing a single line of code.',
                'imagen' => 'https://images.unsplash.com/photo-1561070791-2526d30994b8?w=600&q=80',
                'tags' => ['Figma', 'Prototyping'],
                'categoria' => 'PROTOTYPING',
            ],
        ];

        // Filtrado básico por categoría y búsqueda
        $articulosFiltrados = array_filter($articulos, function ($a) use ($categoriaActual, $busqueda) {
            $coincideCategoria = $a['categoria'] === $categoriaActual;
            $coincideBusqueda = $busqueda === '' || stripos($a['titulo'], $busqueda) !== false
                || stripos($a['extracto'], $busqueda) !== false;
            return $coincideCategoria && $coincideBusqueda;
        });

        return view('blog.index', [
            'articulos' => array_values($articulosFiltrados),
            'categorias' => $categorias,
            'categoriaActual' => $categoriaActual,
            'busqueda' => $busqueda,
        ]);
    }
}
