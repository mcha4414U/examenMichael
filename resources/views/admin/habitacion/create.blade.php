@extends('adminlte::page')

@section('title', 'Habitación')

@section('content_header')
    <h1>Datos de la habitación</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">

            <div class="card-header">
                <h3 class="card-title">Bienvenido a la sección de habitaciones</h3>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.habitacion.store') }}" method="POST" enctype="multipart/form-data">
                   @csrf

                    <div class="row">

                        <!-- FOTO -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Foto de la habitación <b>(*)</b></label>

                                <input type="file" class="form-control"
                                       name="foto"
                                       onchange="mostrarImagen(event)"
                                       accept="image/*">

                                <br>

                                <center>
                                    <img id="preview" style="max-width: 100px; margin-top: 10px;"
                                         src="{{ $habitacion->foto ?? '' }}">
                                </center>

                                @error('foto')
                                    <small style="color: red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

<script>
const mostrarImagen = e =>
document.getElementById('preview').src = URL.createObjectURL(e.target.files[0]);
</script>

                        <div class="col-md-8">

                            <div class="row">

                                <!-- NUMERO -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Número <b>(*)</b></label>
                                        <input type="text" class="form-control"
                                               value="{{ old('numero', $habitacion->numero ?? '') }}"
                                               name="numero"
                                               placeholder="Número de habitación">
                                    </div>
                                </div>

                                <!-- PISO -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Piso <b>(*)</b></label>
                                        <input type="number" class="form-control"
                                               value="{{ old('piso', $habitacion->piso ?? '') }}"
                                               name="piso"
                                               placeholder="Piso">
                                    </div>
                                </div>

                                <!-- TIPO -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tipo <b>(*)</b></label>
                                        <select name="tipo" class="form-control">
                                            <option value="">Seleccione</option>
                                            <option value="Simple"
                                                {{ old('tipo', $habitacion->tipo ?? '')=='Simple'?'selected':'' }}>
                                                Simple
                                            </option>
                                            <option value="Doble"
                                                {{ old('tipo', $habitacion->tipo ?? '')=='Doble'?'selected':'' }}>
                                                Doble
                                            </option>
                                            <option value="Suite"
                                                {{ old('tipo', $habitacion->tipo ?? '')=='Suite'?'selected':'' }}>
                                                Suite
                                            </option>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <!-- PRECIO -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Precio <b>(*)</b></label>
                                        <input type="number" step="0.01" class="form-control"
                                               value="{{ old('precio', $habitacion->precio ?? '') }}"
                                               name="precio"
                                               placeholder="Precio">
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ url('/admin') }}" class="btn btn-default">
                                    <i class="fas fa-fw fa-arrow-left"></i> Cancelar
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Guardar
                                </button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@stop

@section('css')
@stop

@section('js')
@stop