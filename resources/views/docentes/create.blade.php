@extends('layouts.admin')

@section('content')
<div class="page-header">  
    <h4 class="page-title">
        <font dir="auto" style="vertical-align: inherit;">
            <font dir="auto" style="vertical-align: inherit;">
                Crear Docente
            </font>
        </font>
    </h4>          
</div>
<div class="page-category">
    <div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Perfil de usuario</div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <div class="form-group form-inline">
                          <label for="inlineinput" class="col-md-3 col-form-label">Nombre completo*</label>
                          <div class="col-md-9 p-0">
                            <input type="text" class="form-control input-full" id="inlineinput" placeholder="Enter Input">
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="email2">Correo electronico</label>
                          <input type="email" class="form-control" id="email2" placeholder="Enter Email">
                          <small id="emailHelp2" class="form-text text-muted">We'll never share your email with anyone
                            else.</small>
                        </div>
                        <div class="form-group form-inline">
                          <label for="inlineinput" class="col-md-3 col-form-label">Carnet de Identidad*</label>
                          <div class="col-md-9 p-0">
                            <input type="text" class="form-control input-full" id="inlineinput" placeholder="Enter Input">
                          </div>
                        </div>


                      
                    </div>
                </div>
                <div class="card-action">
                    <button class="btn btn-success">Submit</button>
                    <button class="btn btn-danger">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection