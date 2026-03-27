@extends('layouts.admin')
@section('title', '| Sub Categories')
@section('page_name', 'Sub Categories')
@section('section_name', 'Add Sub Category')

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
                <i class="fas fa-layer-group"></i>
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
              <br />

              {!! Form::open(array('route' => 'sub-categories.store','method'=>'POST')) !!}
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6">
                  <div class="form-group">
                    <strong>Main Category:</strong>
                    {!! Form::select('category_id', $categories, null, array('placeholder' => 'Select Main Category','class' => 'form-control', 'required' => 'required')) !!}
                  </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-6">
                  <div class="form-group">
                    <strong>Name:</strong>
                    {!! Form::text('name', null, array('placeholder' => 'Sub Category Name','class' => 'form-control', 'required' => 'required')) !!}
                  </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    {{ Form::label('active', 'Active') }}
                    {{ Form::checkbox('active', 1, true) }}
                  </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 text-left">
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

