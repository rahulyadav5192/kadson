@extends('layouts.admin')
@section('title', '| Catalogues')
@section('page_name', 'Catalogues')
@section('section_name', 'Add Catalogue')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">@yield('page_name')</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <section class="col-lg-12 connectedSortable">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-file-alt"></i>
                  @yield('section_name')
                </h3>
              </div>
              <div class="card-body">
                @if (count($errors) > 0)
                  <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

                {!! Form::open(array('route' => 'catalogues.store','method'=>'POST', 'enctype'=>'multipart/form-data')) !!}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <strong>Name:</strong>
                                {!! Form::text('name', null, array('placeholder' => 'Catalogue Name','class' => 'form-control','required' => true)) !!}
                            </div>
                        </div>

                        <div class="col-md-12">
                          <div class="form-group">
                            <strong>Thumbnail (Recommended: 1200 X 900 px, 4:3 ratio):</strong><br />
                            <input type="file" name="thumbnail" required>
                          </div>
                        </div>

                        <div class="col-md-12">
                          <div class="form-group">
                            <strong>Document (PDF/DOC/DOCX):</strong><br />
                            <input type="file" name="document" required>
                          </div>
                        </div>

                        <div class="col-md-12">
                          <div class="form-group">
                            {{ Form::label('active', 'Active') }}
                            {{ Form::checkbox('active', 1, true) }}
                          </div>
                        </div>

                        <div class="col-md-12 text-left">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                {!! Form::close() !!}
              </div>
            </div>
          </section>
        </div>
      </div>
    </section>
</div>
@endsection

