   
    <a href="{{route('resum.create')}}" class="btn btn-primary" > Add new Work Experience </a>
    <br/>
    <hr/>
    <div class=" table-responsive">
        <table id="data_table" class="table table-bordered table-hover" >
            <thead class="text-center">
                <tr>
                    <th>ID</th>
                    <th>Company Name</th>
                    <th>Job Title</th>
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
                        {{$value->companyName}}
                    </td>
                    <td>
                        {{$value->jobTitle}}
                    </td>
                    <td>
                        {{$value->description}}
                    </td>
                    <td>{{$value->form}}  </td>
                    @if ($value->to != null)
                    <td>{{$value->to}}</td>
                    @else
                    <td> Up to now </td>
                    @endif
                    
                    <td class=" text-center System">
                        <a  href="{{route('resum.edit',$value->id)}}" class=" edit mr-2 btn btn-primary ">
                            <i class="fa fa-edit btn-icon-wrapper"> </i>
                        </a>
                        
                        <form action="{{route('resum.destroy',$value->id)}}" method="POST">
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