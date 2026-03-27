@extends('layouts.admin')
@section('title', '| Enquiry')
@section('page_name', 'Enquiry')
@section('section_name', 'Enquiry')

@section('content')
@php
  $fullMessage = (string) ($data->message ?? '');
  $engravingDetails = '';
  if (preg_match('/Custom Engraving Details:\s*(.*)$/si', $fullMessage, $matches)) {
      $engravingDetails = trim((string) ($matches[1] ?? ''));
      $fullMessage = trim(preg_replace('/\n?Custom Engraving Details:\s*.*$/si', '', $fullMessage));
  }
@endphp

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
                <i class="fas fa-tag"></i>
                @yield('section_name')
              </h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">


              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6">
                  <div class="form-group">
                    <strong>Name:</strong>
                {{$data->name}}
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Email Id:</strong>
                    {{$data->email}}
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Phone Number:</strong>
                    {{$data->contact_no}}
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Subject:</strong>
                    {{$data->subject}}
                  </div>
                </div>
              </div>
              @if(($enquiredProducts ?? collect())->count() > 0)
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Enquired Product Details:</strong><br>
                    <div style="margin-top:8px;">
                      @foreach(($enquiredProducts ?? collect()) as $item)
                        <div style="padding:10px 0; border-bottom:1px solid #eee;">
                          <div><strong>Product ID:</strong> {{ $item->product_id }}</div>
                          @if(!empty($item->product))
                            <div><strong>Name:</strong> {{ $item->product->name }}</div>
                            @if(!empty($item->product->base_material))
                              <div><strong>Base Material:</strong> {{ $item->product->base_material }}</div>
                            @endif
                            @if(!empty($item->product->image))
                              <div style="margin-top:8px;">
                                <img src="{{ asset('uploads/product_items/' . $item->product->image) }}" alt="{{ $item->product->name }}" style="max-width:180px; height:auto; border:1px solid #ddd; border-radius:6px;">
                              </div>
                            @endif
                          @else
                            <div style="color:#856404;">Product not found (ID: {{ $item->product_id }}).</div>
                          @endif
                          <div><strong>Requested Quantity:</strong> {{ $item->quantity }}</div>
                          @if(!empty($item->engraving_details))
                            <div><strong>Custom Engraving Details:</strong> {{ $item->engraving_details }}</div>
                          </div>
                          @endif
                        </div>
                      @endforeach
                    </div>
                  </div>
                </div>
              </div>
              @elseif(!empty($data->product_id))
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Enquired Product Details:</strong><br>
                    @if(!empty($product))
                      <div style="margin-top:8px;">
                        <div><strong>Product ID:</strong> {{$product->id}}</div>
                        <div><strong>Name:</strong> {{$product->name}}</div>
                        @if(!empty($product->base_material))
                          <div><strong>Base Material:</strong> {{$product->base_material}}</div>
                        @endif
                        @if(!empty($product->image))
                          <div style="margin-top:8px;">
                            <img src="{{ asset('uploads/product_items/' . $product->image) }}" alt="{{$product->name}}" style="max-width:180px; height:auto; border:1px solid #ddd; border-radius:6px;">
                          </div>
                        @endif
                      </div>
                    @else
                      <div style="margin-top:8px;color:#856404;">Product not found (ID: {{$data->product_id}}).</div>
                    @endif
                  </div>
                </div>
              </div>
              @endif
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Message:</strong>
                    {{ $fullMessage }}
                  </div>
                </div>
              </div>
              @if(!empty($engravingDetails))
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Custom Engraving Details:</strong>
                    {{ $engravingDetails }}
                  </div>
                </div>
              </div>
              @endif
              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                  <div class="form-group">
                    <strong>Date:</strong>
                    {{$data->updated_at}}
                  </div>
                </div>
              </div>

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

@endsection