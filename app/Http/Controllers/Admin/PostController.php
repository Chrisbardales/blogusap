<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Listado de todos los artículos.
     */
    public function index(): View
    {
        $articulos = Post::with(['user', 'tags'])
            ->latest()
            ->get();

        return view('admin.posts.index', compact('articulos'));
    }

    /**
     * Formulario para crear un nuevo artículo.
     */
    public function create(): View
    {
        return view('admin.posts.create');
    }

    /**
     * Guarda un nuevo artículo en la base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarArticulo($request);

        $articulo = Post::create([
            'title' => $datos['title'],
            'content' => $datos['content'],
            'user_id' => auth()->id(),
        ]);

        // Sincronizar la categoría (tag): buscar o crear y asociar
        $tag = Tag::firstOrCreate(['name' => $datos['categoria']]);
        $articulo->tags()->sync([$tag->id]);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Artículo creado correctamente.');
    }

    /**
     * Formulario para editar un artículo existente.
     */
    public function edit(Post $post): View
    {
        $post->load('tags');
        return view('admin.posts.edit', ['articulo' => $post]);
    }

    /**
     * Actualiza un artículo en la base de datos.
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        $datos = $this->validarArticulo($request);

        $post->update([
            'title' => $datos['title'],
            'content' => $datos['content'],
        ]);

        // Reemplaza la categoría asociada
        $tag = Tag::firstOrCreate(['name' => $datos['categoria']]);
        $post->tags()->sync([$tag->id]);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Artículo actualizado correctamente.');
    }

    /**
     * Elimina un artículo de la base de datos.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $post->tags()->detach();
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Artículo eliminado correctamente.');
    }

    /**
     * Reglas de validación reutilizables para crear y actualizar.
     */
    private function validarArticulo(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'categoria' => ['required', 'string', 'max:100'],
        ], [
            'title.required' => 'El nombre del artículo es obligatorio.',
            'content.required' => 'El contenido es obligatorio.',
            'categoria.required' => 'La categoría es obligatoria.',
        ]);
    }
}