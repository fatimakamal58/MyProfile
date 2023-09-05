@extends('backend.layouts.app')

@section('content')
   <!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">About</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">About</li>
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
                  <h3 class="card-title"><i class="fa-solid fa-book text-light"></i>Home Intro</h3>
              </div>
              <form class="form-horizontal" method="post" action="{{route('admin.about.store')}}" enctype="multipart/form-data">
              @csrf
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-2 control-label">
                      Profile Image
                    </label>
                    <div class="col-sm-10">
                      <!-- Show Profile Image if isset -->
                      @if (@$getrecord[0]->profileImage)
                      <img class="brand-image img-circle elevation-3 float-right" src="{{asset('public/images/'.@$getrecord[0]->profileImage)}}"
                      width="200" height="200" />
                     @endif
                      <br/>
                      <input type="file" accept=".png, .jpg, .jpeg" class="form-control" placeholder="Enter Your Name" required 
                      name="profileImage" value="{{@$getrecord[0]->profileImage}}"/>         
                    </div>
                  </div>
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                   Full Name
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Full Name" required 
                    name="fullName" value="{{@$getrecord[0]->fullName}}"/>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                   Birth Date
                  </label>
                  <div class="col-sm-10">
                    <input type="date" class="form-control" placeholder="Birth Date" required 
                    name="birthDate" value="{{@$getrecord[0]->birthDate}}"/>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Job
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Job" required
                     name="job" value="{{@$getrecord[0]->job}}"/>
                  </div>
                </div>

                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Website
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Website" required 
                    name="website" value="{{@$getrecord[0]->website}}"/>
                  </div>
                </div>
                
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Email
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Email" required 
                    name="email" value="{{@$getrecord[0]->email}}"/>
                  </div>
                </div>
                
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Description
                  </label>
                  <div class="col-sm-10">
                    <textarea type="text" rows="5" class="form-control" placeholder="Enter Your Description" required 
                    name="description">{{@$getrecord[0]->description}}</textarea>
                  </div>
                </div>
                
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Profile Info
                  </label>
                  <div class="col-sm-10">
                    <textarea type="text" rows="5" class="form-control" placeholder="Enter Your Profile Info" required 
                    name="profileInfo">{{@$getrecord[0]->profileInfo}}</textarea>
                  </div>
                </div>
                
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Skills Info
                  </label>
                  <div class="col-sm-10">
                    <textarea type="text" rows="5" class="form-control" placeholder="Enter Your Skills Info" required 
                    name="skillsInfo">{{@$getrecord[0]->skillsInfo}}</textarea>
                  </div>
                </div>
              
                <!-- record id -->
                <input type="hidden" name="id" value="{{@$getrecord[0]->id}}"/> 

              </div>
              <div class="card-footer">
                <button type="submit" name="AddandUpdate" value="@if(count($getrecord)>0)Edit @else Add @endif"
                   class="btn btn-info" >@if(count($getrecord)>0)Edit @else Add @endif</button>
                <button type="reset" class="btn btn-default float-right" >Cancel</button>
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

@endsection