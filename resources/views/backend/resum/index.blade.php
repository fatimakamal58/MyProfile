@extends('backend.layouts.app')

@section('content')
   <!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Resum</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Resum</li>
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
                    <h3 class="card-title"> Resum </h3>
                </div>
                <div class="card-body">
                    @include('_message')
                    <form class="form-horizontal" method="post" action="{{route('resum.intro')}}" enctype="multipart/form-data">
                      @csrf
                        <div class="card-body">
                        <div class="form-group row">
                          <label class="col-sm-2 control-label">
                            Resum Title
                          </label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" placeholder="Enter Resum Title" required 
                            name="title" value="{{@$getResum[0]->title}}"/>
                          </div>
                        </div>
        
                        <div class="form-group row">
                          <label class="col-sm-2 control-label">
                            Resum Intro
                          </label>
                          <div class="col-sm-10">
                            <textarea type="text" class="form-control" placeholder="Enter Resum Intro" required
                             name="intro" >{{@$getResum[0]->intro}}</textarea>
                          </div>
                        </div>
        
                        
                        <input type="hidden" name="id" value="{{@$getResum[0]->id}}"/> 
        
                      </div>
                      <div class="form-group row">
                      <div class="col-sm-6">
                        <button type="submit" name="AddandUpdate" value="@if(@$getResum[0] != null) Edit @else Add @endif"
                          class=" btn btn-info" >@if(@$getResum[0] != null)Edit @else Add @endif</button>
                      </div>
                       <div class="col-sm-6">
                        <button type="reset" class="btn btn-default float-right" >Cancel</button>
                       </div>
                      </div>
                    </form>
                     <hr/>
                     <br/>
                     <a href="{{route('education.index')}}" class="btn btn-primary float-right" > Education </a>
                     {{-- <hr/>
                     <br/> --}}
                    @include('backend.resum.workExperience')
                    <br/>
                    <hr/>
                    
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

@endsection