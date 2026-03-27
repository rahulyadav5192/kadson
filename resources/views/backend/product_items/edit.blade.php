@extends('layouts.admin')
@section('title', '| Products')
@section('page_name', 'Products')
@section('section_name', 'Edit Products')

@section('content')

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">@yield('page_name')</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <!-- <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol> -->
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->

      <!-- Main row -->
      <div class="row">
        <!-- Left col -->
        <section class="col-lg-12 connectedSortable">
          <!-- Custom tabs (Charts with tabs)-->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="fas fa-dolly"></i>
                @yield('section_name')
              </h3>
            </div>
            <!-- /.card-header -->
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
              {!! Form::model($data, ['method' => 'PATCH','route' => ['product-items.update', $data->id],'enctype'=>'multipart/form-data']) !!}
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                      <div class="form-group">
                        <strong>Product Code:</strong>
                        {!! Form::text('product_code', null, array('placeholder' => 'Product Code','class' => 'form-control')) !!}
                        @if ($errors->has('product_code'))
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $errors->first('product_code') }}</strong>
                        </span>
                        @endif
                      </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                      <div class="form-group">
                        <strong>Name:</strong>
                        {!! Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control')) !!}
                        @if ($errors->has('name'))
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $errors->first('name') }}</strong>
                        </span>
                        @endif
                      </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                      <div class="form-group">
                        <strong>Category:</strong>
                        {{Form::select('category_id', $categories, $data->category_id,['class' => 'form-control','id'=>'category_id','required'])}}
                        @if ($errors->has('category_id'))
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $errors->first('category_id') }}</strong>
                        </span>
                        @endif
                      </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                      <div class="form-group">
                        <strong>Base Material:</strong>
                        {{Form::select('base_material', $baseMaterials, $data->base_material,['class' => 'form-control','id'=>'base_material','placeholder' => 'Select Base Material'])}}
                        @if ($errors->has('base_material'))
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $errors->first('base_material') }}</strong>
                        </span>
                        @endif
                      </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                      <div class="form-group">
                        <strong>Heights:</strong>
                        <div id="heights-wrapper">
                          @php
                            $heights = old('heights', $data->heights ?? []);
                            if (!is_array($heights)) {
                              $heights = [];
                            }
                            if (count($heights) === 0) {
                              $heights = [''];
                            }
                          @endphp
                          @foreach($heights as $height)
                          <div class="input-group mb-2">
                            <input type="text" name="heights[]" class="form-control" value="{{ $height }}" placeholder='Example: 8", 10", 12"' />
                            <div class="input-group-append">
                              <button type="button" class="btn btn-danger remove-height" @if($loop->first && count($heights) === 1) style="display:none;" @endif>Remove</button>
                            </div>
                          </div>
                          @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-info" id="add-height">+ Add Height</button>
                        @if ($errors->has('heights') || $errors->has('heights.*'))
                        <span class="invalid-feedback d-block" role="alert">
                          <strong>{{ $errors->first('heights') ?: $errors->first('heights.*') }}</strong>
                        </span>
                        @endif
                      </div>
                    </div>


                    <div class="col-xs-12 col-sm-12 col-md-12">
                      <div class="form-group">
                        <strong>Description:</strong>
                        {!! Form::textarea('description', null, array('placeholder' => 'Item description','class' => 'form-control', 'required')) !!}
                        @if ($errors->has('description'))
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $errors->first('description') }}</strong>
                        </span>
                        @endif
                      </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12">
                      <div class="form-group">
                        <strong>Select Thumbnail Image (Size 5220 X 601 px):</strong>
                        <br />
                        <input type="file" name="service_image">
                        @if ($errors->has('service_image'))
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $errors->first('service_image') }}</strong>
                        </span>
                        @endif
                      </div>
                      <img src="{{asset('uploads/product_items/'.$data->image)}}" width="270px" height="270px">
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-6">
                      <div class="form-group">
                        {{ Form::label('active', 'Active') }}
                        {!! Form::checkbox('active',1, $data->status) !!}
                      </div>
                    </div>



                    <div class="col-xs-12 col-sm-12 col-md-12 text-right">
                      <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                  </div>
                  {!! Form::close() !!}
                </div>
                <!-- /.card-body -->

              </div>
              <!-- /.card -->
        </section>
      </div>
      <!-- /.row (main row) -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<script type="text/javascript">
  $(document).ready(function() {
    if (typeof CKEDITOR !== 'undefined' && document.getElementById('description')) {
      CKEDITOR.replace('description');
    }

    if (document.getElementById('product_id')) {
      $('#product_id').select2();
    }

    $('#add-height').on('click', function() {
      $('#heights-wrapper').append(
        '<div class="input-group mb-2">' +
        '<input type="text" name="heights[]" class="form-control" placeholder=\'Example: 8", 10", 12"\' />' +
        '<div class="input-group-append">' +
        '<button type="button" class="btn btn-danger remove-height">Remove</button>' +
        '</div>' +
        '</div>'
      );
    });

    $(document).on('click', '.remove-height', function() {
      $(this).closest('.input-group').remove();
    });

  });
</script>
<style>
  .select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #007bff;
  }
</style>
@endsection