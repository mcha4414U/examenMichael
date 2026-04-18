@extends('adminlte::page')

@section('content_header')
    <h1><b>Lista de habitaciones reservadas</b></h1>
    <hr>

    <a href="{{ route('admin.habitacion.create') }}" class="btn btn-primary">
        Crear nueva reserva
    </a>
@stop

@section('content')

<div class="row">

@foreach ($habitaciones as $habitacion)

<div class="col-md-3 col-sm-6 col-12">
    <div class="info-box zoomP">

        <img src="{{ asset($habitacion->foto) }}" width="70px" alt="">

        <div class="info-box-content">
            <span class="info-box-text"><b>Habitación</b></span>

            <span class="info-box-number" style="color: rgb(12,133,247); font-size:18pt;">
                N° {{ $habitacion->numero }}
            </span>

            <span class="info-box-text">
                Piso: {{ $habitacion->piso }}
            </span>

            <span class="info-box-text">
                Tipo: {{ $habitacion->tipo }}
            </span>

            <span class="info-box-text">
                Precio: {{ $habitacion->precio }}
            </span>

            <div class="mt-2">

                <a href="{{ route('admin.habitacion.edit', $habitacion->id) }}"
                   class="btn btn-success btn-sm">
                    <i class="fas fa-pencil-alt"></i> Editar
                </a>

                <form action="{{ route('admin.habitacion.destroy', $habitacion->id) }}"
                      method="POST"
                      class="form-eliminar"
                      style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>

@endforeach

</div>

@stop

@section('css')
@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.form-eliminar').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: '¿Desea eliminar esta reserva?',
            text: 'Esta acción no se puede revertir',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Eliminar',
            confirmButtonColor: '#a5161d',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

@stop

@section('css')
@stop

@section('js')
@stop