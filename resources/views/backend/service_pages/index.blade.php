@extends('layouts.admin')
@section('title', '| Services')
@section('page_name', 'Services')
@section('section_name', 'Services List')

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
                @if ($message = Session::get('success'))
                  <div class="alert alert-success">
                    <p>{{ $message }}</p>
                  </div>
                @endif
                <div class="row">
                    <div class="col-lg-12 margin-tb">
                        <div class="pull-right">
                            <a class="btn btn-success" href="{{ route('service-pages.create') }}"> Add New</a>
                        </div>
                    </div>
                </div>
                <br/>
                <table id="small-table" class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Short Title</th>
                      <th>Main Title</th>
                      <th>Image</th>
                      <th>Status</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($data as $values)
                    <tr>
                      <td>{{ $values->short_title }}</td>
                      <td>{{ $values->main_title }}</td>
                      <td>
                        @if(!empty($values->image))
                          <img src="{{ asset('uploads/service_pages/'.$values->image) }}" alt="{{ $values->main_title }}" style="width: 80px; height: 60px; object-fit: cover;">
                        @endif
                      </td>
                      <td>{{ ($values->status == 1)? "Active" : "Not Active" }}</td>
                      <td>
                        <a href="{{ route('service-pages.edit',$values->id) }}" title="Edit"><i class="fa fa-wrench"></i></a>
                        {!! Form::open(['method' => 'DELETE','route' => ['service-pages.destroy', $values->id],'style'=>'display:inline','onclick'=>'return confirm("Are you sure?")']) !!}
                          {!! Form::button('<i class="fas fa-trash-alt"></i>',['type'=>'submit','title'=>'Delete']) !!}
                        {!! Form::close() !!}
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        </div>
      </div>
    </section>
  </div>

<script type="text/javascript">
  $(function () {
    $("#small-table").DataTable();
  });
</script>

@endsection

