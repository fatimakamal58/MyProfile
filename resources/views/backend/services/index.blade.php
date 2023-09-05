@extends('backend.layouts.app')

@section('content')
   <!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Services</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
              <li class="breadcrumb-item active">Services</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-12">
              <div class="card">
                  <div class="card-header">
                      <h3 class="card-title"><i class="fa-solid fa-book text-light"></i> Services</h3>
                  </div>
                  <div class="card-body">
                      @include('_message')
                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                          Add new Service
                      </button>
                      <br/>
                      <hr/>
                      <div class=" table-responsive">
                          <table id="data_table" class="table table-bordered table-hover" >
                              <thead class="text-center">
                                  <tr>
                                      <th>ID</th>
                                      <th>Service Title</th>
                                      <th>Service Icon</th>
                                      <th>Service Description</th>
                                      <th></th>
                                  </tr>
                              </thead>
                              <tbody class="text-center">
                                  @foreach ($getRecords as $value)
                                  <tr>
                                      <td>
                                          {{$value->id}}
                                      </td>
                                      <td>
                                          {{$value->title}}
                                      </td>
                                      <td>
                                         {{$value->icon}}</i> 
                                      </td>
                                      <td>
                                          {{$value->description}}
                                      </td>
                                      <td class=" text-center System">
                                          <button type="button" onclick="Edit(this,'{{$value->id}}','{{$value->title}}','{{$value->icon}}','{{$value->description}}')" class=" edit mr-2 btn btn-primary  ">
                                              <i class="fa fa-edit btn-icon-wrapper"> </i>
                                           </button>
                                          
                                           <form action="{{route('services.destroy',$value->id)}}" method="POST">
                                              @csrf
                                              @method('DELETE')
                                               <button type="submet" class=" mr-2 btn-icon btn-icon-only btn btn-outline-danger">
                                              <i class="fa-regular fa-trash-o"></i>
                                              </button>
                                           </form>
                                      </td>
                                  </tr>      
                                  @endforeach   
                              </tbody>
                          </table>
                      </div>
                  </div>
              </div>
          </div>
        <!-- ./col -->
      </div>
        <!-- /.row -->
        <!-- Main row -->
        <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
 <!-- Modal -->
 <div class="modal fade" id="addModal" role="dialog">
  <div class="modal-dialog ">
      <!-- Modal content-->
      <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Add Service</h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>

          <form  novalidate method="POST" action="{{route('services.store')}}" id="Form" >
              @csrf
              <div class="modal-body">
                  <div class="md-form">
                      <div class="form-group">
                          <label for="title" class="mr-2">
                            Service Title</label>
                          <input type="text" name="title" class="form-control" placeholder="Enter Service Title" required>
                      </div>
                      <div class="form-group">
                          <label for="icon" class="mr-2">
                            Service Icon</label>
                          <input type="text" name="icon"  class="form-control" placeholder="Enter Service Icon" required>
                      </div>
                      <div class="form-group">
                          <label for="description" class="mr-2">
                            Service Description</label>
                          <input type="text" name="description"  class="form-control" placeholder="Enter Service Description" required>
                      </div>
                  </div>
              </div>
              <div class="modal-footer">
                  <input type="submit" class="btn btn-primary" value="Add" />
              </div>
          </form>
      </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade"  id="EditModal" role="dialog">
  <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Edit Service  </h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          
          <form novalidate action="{{route('services.update', ['id'])}}" method="POST" >
             @csrf
             @method('PUT')
              <div class="modal-body">
                  <div class="md-form">
                      <div class="form-group">
                          <label for="title" class="mr-2">Service Title</label>   
                          <input type="text" id="idval" name="id" hidden>         
                          <input type="text" name="title" id="one" class="form-control " required>
                      </div>
                      <div class="form-group">
                          <label for="icon" class="mr-2">
                            Service Icon</label>
                              <input type="text" name="icon" id="two" class="form-control " required>
                      </div>
                      <div class="form-group">
                          <label for="description" class="mr-2">
                            Service Description</label>
                              <input type="text" name="description" id="three" class="form-control " required>
                      </div>
                  </div>
              </div>
              <div class="modal-footer">
                  <input type="submit" class="btn btn-primary" value="Edit" />
              </div>
          </form>
      </div>
  </div>
</div>   
<script>
  var Edit = function (MY, ID, valOne ,valTwo, valThree) {
             $('#EditModal').modal('toggle');
             $('#EditModal').modal('show');
             $("#idval").val(ID);
             $("#one").val(valOne);
             $("#two").val(valTwo);
             $("#three").val(valThree);
  }
 
</script>
@endsection