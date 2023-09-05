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
                     <hr/>
                     <br/>
                     <a href="{{route('resum.index')}}" class="btn btn-primary float-right" > Back to Resum </a>
                     {{-- <hr/>
                     <br/> --}}
                       
                    <a href="{{route('education.create')}}" class="btn btn-primary" > Add new Education </a>
                    <br/>
                    <hr/>
                    <div class=" table-responsive">
                        <table id="data_table" class="table table-bordered table-hover" >
                            <thead class="text-center">
                                <tr>
                                    <th>ID</th>
                                    <th>University Name</th>
                                    <th>Collage Name</th>
                                    <th>Degree </th>
                                    <th>Description</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                @foreach ($getRecord as $value)
                                <tr>
                                    <td>
                                        {{$value->id}}
                                    </td>
                                    <td>
                                        {{$value->universityName}}
                                    </td>
                                    <td>
                                        {{$value->collageName}}
                                    </td>
                                    <td>
                                        {{$value->degree}}
                                    </td>
                                    <td>
                                        {{$value->description}}
                                    </td>
                                    <td>{{$value->form}}  </td>
                                    
                                    <td> {{isset($value->to) ? $value->to : "Up to now"}}</td>
                                    
                                    <td class=" text-center System">
                                        <a  href="{{route('education.edit',$value->id)}}" class=" edit mr-2 btn btn-primary ">
                                            <i class="fa fa-edit btn-icon-wrapper"> </i>
                                        </a>
                                        
                                        <form action="{{route('education.destroy',$value->id)}}" method="POST">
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