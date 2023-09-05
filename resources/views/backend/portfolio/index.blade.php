@extends('backend.layouts.app')

@section('content')
   <!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Portfolio</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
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
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fa-solid fa-book text-light"></i> Portfolio Contents</h3>
                </div>
                <div class="card-body">
                    @include('_message')
                    <form class="form-horizontal" method="post" action="{{route('portfolio.intro')}}" enctype="multipart/form-data">
                      @csrf
                        <div class="card-body">
                        <div class="form-group row">
                          <label class="col-sm-2 control-label">
                            Portfolio Name
                          </label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" placeholder="Enter Portfolio Name" required 
                            name="portfolioName" value="{{@$getPortfolio[0]->portfolioName}}"/>
                          </div>
                        </div>
        
                        <div class="form-group row">
                          <label class="col-sm-2 control-label">
                            Portfolio Intro
                          </label>
                          <div class="col-sm-10">
                            <textarea type="text" class="form-control" placeholder="Enter Portfolio Intro" required
                             name="portfolioIntro" >{{@$getPortfolio[0]->portfolioIntro}}</textarea>
                          </div>
                        </div>
        
                        
                        <input type="hidden" name="id" value="{{@$getPortfolio[0]->id}}"/> 
        
                      </div>
                      <div class="form-group row">
                      <div class="col-sm-6">
                        <button type="submit" name="AddandUpdate" value="@if(count($getPortfolio)>0)Edit @else Add @endif"
                          class=" btn btn-info" >@if(count($getPortfolio)>0)Edit @else Add @endif</button>
                      </div>
                       <div class="col-sm-6">
                        <button type="reset" class="btn btn-default float-right" >Cancel</button>
                       </div>
                      </div>
                     </form>
                     <hr/>
                     <br/>
                    <a href="{{route('portfolio.create')}}" class="btn btn-primary" > Add new Portfolio
                      <i class="fa-solid fa-book"></i></a>
                    <br/>
                    <hr/>
                    <div class=" table-responsive">
                        <table id="data_table" class="table table-bordered table-hover" >
                            <thead class="text-center">
                                <tr>
                                    <th>ID</th>
                                    <th>Portfolio</th>
                                    <th>Portfolio Title</th>
                                    <th>Portfolio Type</th>
                                    <th>Portfolio Link</th>
                                    <th>Portfolio Image</th>
                                    <th>Portfolio Description</th>
                                    
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                @foreach ($getrecord as $value)
                                <tr>
                                    <td>
                                        {{$value->id}}
                                    </td>
                                    <td>
                                        {{$value->portfolio->portfolioName ?? ""}}
                                    </td>
                                    <td>
                                        {{$value->titel}}
                                    </td>
                                    <td>
                                        {{$value->type}}
                                    </td>
                                    <td>
                                        {{$value->link}}
                                    </td>
                                    <td>
                                      <!-- Show Profile Image -->
                                        <img class="brand-image img-circle elevation-3 float-right" src="{{asset('public/images/portfolio/'.$value->portfolioImage)}}"
                                        width="200" height="200" />
                                        
                                    </td>
                                    <td>
                                        {{$value->description}}
                                    </td>
                                    <td class=" text-center System">
                                        <a  href="{{route('portfolio.edit',$value->id)}}" class=" edit mr-2 btn btn-primary ">
                                            <i class="fa fa-edit btn-icon-wrapper"> </i>
                                        </a>
                                        
                                         <form action="{{route('portfolio.destroy',$value->id)}}" method="POST">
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


@endsection