@extends('adminlte::page')

@section('content_header')
    <h1><b>Editar habitación</b></h1>
    <hr>
@stop

@section('content')

<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">

            <div class="card-header">
                <h3 class="card-title">Modificar datos de la habitación</h3>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.habitacion.update', $habitacion) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- FOTO -->
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control">

                        <br>
                        <img src="{{ asset($habitacion->foto) }}" width="100px">
                    </div>

                    <!-- NUMERO -->
                    <div class="form-group">
                        <label>Número</label>
                        <input type="text"
                               class="form-control"
                               name="numero"
                               value="{{ old('numero', $habitacion->numero) }}"
                               required>
                    </div>

                    <!-- PISO -->
                    <div class="form-group">
                        <label>Piso</label>
                        <input type="number"
                               class="form-control"
                               name="piso"
                               value="{{ old('piso', $habitacion->piso) }}"
                               required>
                    </div>

                    <!-- TIPO -->
                    <div class="form-group">
                        <label>Tipo</label>
                        <select name="tipo" class="form-control">
                            <option value="Simple" {{ $habitacion->tipo=='Simple'?'selected':'' }}>Simple</option>
                            <option value="Doble" {{ $habitacion->tipo=='Doble'?'selected':'' }}>Doble</option>
                            <option value="Suite" {{ $habitacion->tipo=='Suite'?'selected':'' }}>Suite</option>
                        </select>
                    </div>

                    <!-- PRECIO -->
                    <div class="form-group">
                        <label>Precio</label>
                        <input type="number" step="0.01"
                               class="form-control"
                               name="precio"
                               value="{{ old('precio', $habitacion->precio) }}"
                               required>
                    </div>

                    <hr>

                    <a href="{{ route('admin.habitacion.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

@stop

@section('css')
@stop

@section('js')
<script>
    console.log("Editando habitación");
</script>
@stop