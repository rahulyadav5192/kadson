@extends('layouts.admin')
@section('title', '| Catalogues')
@section('page_name', 'Catalogues')
@section('section_name', 'Catalogues List')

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
                @if ($message = Session::get('success'))
                  <div class="alert alert-success">
                    <p>{{ $message }}</p>
                  </div>
                @endif
                <div class="row">
                    <div class="col-lg-12 margin-tb">
                        <div class="pull-right">
                            <a class="btn btn-success" href="{{ route('catalogues.create') }}"> Add New</a>
                        </div>
                    </div>
                </div>
                <br/>
                <table id="small-table" class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Thumbnail</th>
                      <th>Document</th>
                      <th>Status</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($data as $values)
                    <tr>
                      <td>{{ $values->name }}</td>
                      <td>
                        @if(!empty($values->thumbnail))
                          <img src="{{ asset('uploads/catalogues/thumbnails/'.$values->thumbnail) }}" alt="{{ $values->name }}" style="width: 90px; height: 60px; object-fit: cover;">
                        @endif
                      </td>
                      <td>
                        @if(!empty($values->document))
                          <a href="{{ asset('uploads/catalogues/documents/'.$values->document) }}" target="_blank" rel="noopener noreferrer">View Document</a>
                        @else
                          -
                        @endif
                      </td>
                      <td>{{ ($values->status == 1)? "Active" : "Not Active" }}</td>
                      <td>
                        <a href="{{ route('catalogues.edit',$values->id) }}" title="Edit"><i class="fa fa-wrench"></i></a>
                        {!! Form::open(['method' => 'DELETE','route' => ['catalogues.destroy', $values->id],'style'=>'display:inline','onclick'=>'return confirm("Are you sure?")']) !!}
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

