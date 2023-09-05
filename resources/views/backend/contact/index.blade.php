@extends('backend.layouts.app')

@section('content')
   <!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Contact</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Contact</li>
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
                  <h3 class="card-title"><i class="fa-solid fa-book text-light"></i>Contact Intro</h3>
              </div>
              <form class="form-horizontal" method="post" action="{{route('contact.contact.store')}}" enctype="multipart/form-data">
              @csrf
                <div class="card-body">

                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                   Title
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Title" required 
                    name="title" value="{{@$getrecord[0]->title}}"/>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Intro
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Intro" required
                     name="intro" value="{{@$getrecord[0]->intro}}"/>
                  </div>
                </div>

                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Address
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Address" required 
                    name="address" value="{{@$getrecord[0]->address}}"/>
                  </div>
                </div>
                
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    City
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your City" required 
                    name="city" value="{{@$getrecord[0]->city}}"/>
                  </div>
                </div>

                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Country
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Country" required 
                    name="country" value="{{@$getrecord[0]->country}}"/>
                  </div>
                </div>
                
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Phone
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Phone"  
                    name="phone" value="{{@$getrecord[0]->phone}}"/>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Mobile
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Mobile"  
                    name="mobile" value="{{@$getrecord[0]->mobile}}"/>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Fax
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Fax"  
                    name="fax" value="{{@$getrecord[0]->fax}}"/>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Email Me At
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Email Me At"  
                    name="emailAt" value="{{@$getrecord[0]->emailAt}}"/>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-2 control-label">
                    Email Info
                  </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" placeholder="Enter Your Email Info"  
                    name="emailInfo" value="{{@$getrecord[0]->emailInfo}}"/>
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