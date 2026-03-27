@extends('layouts.admin')
@section('title', '| Sub Categories')
@section('page_name', 'Sub Categories')
@section('section_name', 'Sub Categories List')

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
              @if ($message = Session::get('success'))
                <div class="alert alert-success">
                  <p>{{ $message }}</p>
                </div>
              @endif

              @can('categories-create')
              <div class="row">
                <div class="col-lg-12 margin-tb">
                  <div class="pull-right">
                    <a class="btn btn-success" href="{{ route('sub-categories.create') }}"> Add New</a>
                  </div>
                </div>
              </div>
              @endcan
              <br />

              <table id="small-table" class="table table-bordered">
                <thead>
                  <tr>
                    <th>Main Category</th>
                    <th>Sub Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($data as $values)
                  <tr>
                    <td>{{ $values->category_name }}</td>
                    <td>{{ $values->name }}</td>
                    <td>{{ ($values->status == 1) ? 'Active' : 'Not Active' }}</td>
                    <td>
                      @can('categories-edit')
                      <a href="{{ route('sub-categories.edit', $values->id) }}" title="Edit"><i class="fa fa-wrench"></i></a>
                      @endcan
                      @can('categories-delete')
                      {!! Form::open(['method' => 'DELETE','route' => ['sub-categories.destroy', $values->id],'style'=>'display:inline','onclick'=>'return confirm("Are you sure?")']) !!}
                      {!! Form::button('<i class="fas fa-trash-alt"></i>',['type'=>'submit','title'=>'Delete']) !!}
                      {!! Form::close() !!}
                      @endcan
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

