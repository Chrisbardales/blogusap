@extends('admin.layouts.app')

@section('title', 'Artículos')

@section('styles')
    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
@endsection

@section('content')

<div class="page-card">
    <div class="page-card__header">
        <h1 class="page-card__title">Artículos</h1>
    </div>

    <div class="page-card__body">
        <div class="page-card__actions">
            <a href="{{ route('admin.posts.create') }}" class="btn btn--primary">
                <i class="bi bi-person-plus"></i>
                Crear
            </a>
        </div>

        <div class="table-wrapper">
            <table id="tablaArticulos" class="data-table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Categoría</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articulos as $articulo)
                        <tr>
                            <td><strong>{{ $articulo->title }}</strong></td>
                            <td>{{ $articulo->user->name ?? 'Sin autor' }}</td>
                            <td>{{ $articulo->tags->first()->name ?? '—' }}</td>
                            <td>
                                <a href="{{ route('admin.posts.edit', $articulo) }}" class="btn btn--outline">
                                    Editar artículo
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
    {{-- jQuery + DataTables --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#tablaArticulos').DataTable({
                language: {
                    "decimal": "",
                    "emptyTable": "No hay artículos disponibles.",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ artículos",
                    "infoEmpty": "Mostrando 0 a 0 de 0 artículos",
                    "infoFiltered": "(filtrado de _MAX_ artículos en total)",
                    "lengthMenu": "Mostrar _MENU_ artículos",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscar:",
                    "zeroRecords": "No se encontraron resultados.",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                columnDefs: [
                    { orderable: false, targets: 3 }
                ]
            });
        });
    </script>
@endsection