@extends('backend.layouts.app')

@section('content')
   <!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Edit Education Info</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
              <li class="breadcrumb-item"><a href="{{route('resum.index')}}">Resum</a></li>
              <li class="breadcrumb-item active">Education</li>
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
                  <h3 class="card-title"><i class="fa-solid fa-book text-light"></i>Education Info</h3>
              </div>
              <form class="form-horizontal" method="post" action="{{route('education.update',$getRecord->id)}}" enctype="multipart/form-data">
              @csrf
              @method('put')
                <div class="card-body">
                  
                    <input type="hidden" name="resumId" value="{{$getRecord->resum->id}}" /> 
                    <div class="form-group row">
                    <label class="col-sm-2 control-label">
                        University Name
                    </label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" placeholder="Enter Your University Name" required
                        name="universityName" value="{{$getRecord->universityName}}"/>
                    </div>
                    </div>
                    
                    <div class="form-group row">
                    <label class="col-sm-2 control-label">
                        Collage Name
                    </label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" placeholder="Enter Your Collage Name" required
                        name="collageName" value="{{$getRecord->collageName}}"/>
                    </div>
                    </div>
                    
                    <div class="form-group row">
                    <label class="col-sm-2 control-label">
                        Degree
                    </label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" placeholder="Enter Your Degree" required
                        name="degree" value="{{$getRecord->degree}}"/>
                    </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2 control-label">
                            Description
                        </label>
                        <div class="col-sm-10">
                            <textarea type="text" class="form-control" placeholder="Enter Your Description" required 
                            name="description">{{$getRecord->description}}</textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 control-label">
                            Form
                        </label>
                        <div class="col-sm-6">
                            <input type="date" class="form-control" required name="form" value="{{$getRecord->form}}"/>
                        </div>
                    </div>
                  
                    <div class="form-group row">
                        <label class="col-sm-2 control-label">
                            To
                        </label>
                        <div class="col-sm-6">
                            <input type="date" class="form-control"  required name="to" value="{{$getRecord->to}}" id="inputId"/>
                        </div>
                        <div class="col-sm-1"></div>
                        <div class="col-sm-2 form-check">
                          <label class="form-check-label">
                          <input class="form-check-input" type="checkbox" 
                          name="upToNow" id="checkboxId"
                          value="{{$getRecord->upToNow}}" />
                          Up to now
                          </label>
                      </div>
                    </div>
                    
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-info" >Edit</button>
                <a href="{{route('education.index')}}" class="btn btn-default float-right" >Back</a>
              </div>
             </form>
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

  <script type="text/javascript">
    let checkboxId = document.getElementById("checkboxId");
    checkboxId.addEventListener('change', function(){
        let inputId = document.getElementById("inputId");
        if (checkboxId.checked == true) {
          debugger
        inputId.setAttribute('disabled','disabled');
    }else if (checkboxId.checked == false) {
        inputId.removeAttribute('disabled', 'disabled');
    }
    });
    
    </script>
@endsection