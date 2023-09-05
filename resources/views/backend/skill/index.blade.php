@extends('backend.layouts.app')

@section('content')
   <!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Skills</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
              <li class="breadcrumb-item active">Skills</li>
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
                        <h3 class="card-title"><i class="fa-solid fa-book text-light"></i> Skills</h3>
                    </div>
                    <div class="card-body">
                        @include('_message')
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addModal">
                            Add new Skill
                            <i class="fa-solid fa-book"></i>
                        </button>
                        <br/>
                        <hr/>
                        <div class=" table-responsive">
                            <table id="data_table" class="table table-bordered table-hover" >
                                <thead class="text-center">
                                    <tr>
                                        <th>ID</th>
                                        <th>Skill Name</th>
                                        <th>Skill Percent %</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    @foreach ($getskills as $value)
                                    <tr>
                                        <td>
                                            {{$value->id}}
                                        </td>
                                        <td>
                                            {{$value->name}}
                                        </td>
                                        <td>
                                            {{$value->percent}}
                                        </td>
                                        <td class=" text-center System">
                                            <button type="button" onclick="Edit(this,'{{$value->id}}','{{$value->name}}','{{$value->percent}}')" class=" edit mr-2 btn btn-primary  ">
                                                <i class="fa fa-edit btn-icon-wrapper"> </i>
                                             </button>
                                            
                                             <form action="{{route('skills.destroy',$value->id)}}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                 <button type="button" class=" mr-2 btn-icon btn-icon-only btn btn-outline-danger">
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
                <h4 class="modal-title">Add Skill</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form  novalidate method="POST" action="{{route('skills.store')}}" id="Form" >
                @csrf
                <div class="modal-body">
                    <div class="md-form">
                        <div class="form-group">
                            <label for="name" class="mr-2">
                                Skill Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Skill Name" required>
                        </div>
                        <div class="form-group">
                            <label for="percent" class="mr-2">
                                Percent</label>
                            <input type="text" name="percent" id="percent" class="form-control" placeholder="Enter Percent" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" id="btnSubmit"  class="btn btn-primary" value="Add" />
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
                <h4 class="modal-title">Edit Skill  </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            
            <form class="was-validate needs-validation" novalidate action="{{route('skills.update', ['id'])}}" method="POST" id="Form" >
               @csrf
               @method('PUT')
                <div class="modal-body">
                    <div class="md-form">
                        <div class="form-group">
                            <label for="name" class="mr-2">Skill Name</label>   
                            <input type="text" id="idval" name="id" hidden>         
                            <input type="text" name="name" id="name1" class="form-control " required>
                        </div>
                        <div class="form-group">
                            <label for="percent" class="mr-2">
                                Percent</label>
                                <input type="text" name="percent" id="percent1" class="form-control " required>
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
    var Edit = function (MY, ID, name ,percent) {
               $('#EditModal').modal('toggle');
               $('#EditModal').modal('show');
               $("#idval").val(ID);
               $("#name1").val(name);
               $("#percent1").val(percent);
    }
   
</script>
@endsection
