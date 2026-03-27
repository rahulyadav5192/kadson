@extends('layouts.admin')
@section('title', '| Services')
@section('page_name', 'Services')
@section('section_name', 'Edit Service')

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
                  <i class="fas fa-concierge-bell"></i>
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

                {!! Form::model($data, ['method' => 'PATCH','route' => ['service-pages.update', $data->id],'enctype'=>'multipart/form-data']) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <strong>Short Title:</strong>
                                {!! Form::text('short_title', null, array('placeholder' => 'Short Title','class' => 'form-control','required' => true)) !!}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <strong>Main Title:</strong>
                                {!! Form::text('main_title', null, array('placeholder' => 'Main Title','class' => 'form-control','required' => true)) !!}
                            </div>
                        </div>

                        <div class="col-md-12">
                          <div class="form-group">
                            <strong>Select Image (Recommended for Services page: 1200 X 900 px, 4:3 ratio):</strong><br />
                            <small class="text-muted">Use a landscape image with 4:3 aspect ratio for best frontend display.</small><br />
                            <input type="file" name="service_image">
                          </div>
                          @if(!empty($data->image))
                            <img src="{{ asset('uploads/service_pages/'.$data->image) }}" alt="{{ $data->main_title }}" style="width: 180px; height: 120px; object-fit: cover;">
                          @endif
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <strong>Description:</strong>
                                {!! Form::textarea('description', null, array('placeholder' => 'Description','class' => 'form-control','rows' => 4)) !!}
                            </div>
                        </div>

                        <div class="col-md-12">
                          <div class="form-group">
                            {{ Form::label('active', 'Active') }}
                            {!! Form::checkbox('active',1, $data->status) !!}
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

