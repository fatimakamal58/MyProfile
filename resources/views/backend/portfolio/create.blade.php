@extends('backend.layouts.app')

@section('content')
   <!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Add New Portfolio Content</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
              <li class="breadcrumb-item active">Portfolio</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
        <!--Message Show -->
        @include('_message')

        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                  <h3 class="card-title"><i class="fa-solid fa-book text-light"></i>Home Intro</h3>
              </div>
              <form class="form-horizontal" method="post" action="{{route('portfolio.store')}}" enctype="multipart/form-data">
              @csrf
                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-sm-2 control-label">
                          Portfolio Image
                        </label>
                        <div class="col-sm-10">
                            <input type="file" accept=".png, .jpg, .jpeg" class="form-control" placeholder="Enter Your Name" required 
                            name="portfolioImage" />         
                          </div>
                      </div>

                    <div class="form-group row">
                    <label class="col-sm-2 control-label">
                        Portfolio Name
                    </label>
                    <div class="col-sm-10">
                        <select class="form-control" name="portfolioId" required>
                            <option value="" >-- Choose from options --</option>
                            @foreach($getPortfolio as $row)
                            <option value="{{$row->id}}">{{$row->portfolioName}}</option>
                            @endforeach
                        </select>
                    </div>
                    </div>

                    <div class="form-group row">
                    <label class="col-sm-2 control-label">
                        Portfolio Title
                    </label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" placeholder="Enter Your Portfolio Titel" required
                        name="titel" value=""/>
                    </div>
                    </div>
                    
                    <div class="form-group row">
                    <label class="col-sm-2 control-label">
                        Portfolio Type
                    </label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" placeholder="Enter Your Portfolio Type" required
                        name="type" value=""/>
                    </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-sm-2 control-label">
                          Portfolio Link
                      </label>
                      <div class="col-sm-10">
                          <input type="text" class="form-control" placeholder="Enter Your Portfolio Link" required
                          name="link" value=""/>
                      </div>
                      </div>

                    <div class="form-group row">
                    <label class="col-sm-2 control-label">
                        Portfolio Description
                    </label>
                    <div class="col-sm-10">
                        <textarea type="text" class="form-control" placeholder="Enter Your Portfolio Description" required 
                        name="description"></textarea>
                    </div>
                    </div>

              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-info" >Add</button>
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