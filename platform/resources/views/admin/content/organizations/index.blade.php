@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">All Drivers</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{url('organizations')}}">Роли</a>
                    </li>
                </ol>
            </div>
        </div>
        <div class="tab-content tab-space">
            <div class="tab-pane active show" id="tab1">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card-box">
                            <div class="card-body ">
                                <div class="table-scrollable">
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif
                                    <table class="table table-hover table-checkable order-column full-width"
                                           id="organization">
                                        <thead>
                                        <tr>
                                            <th class="center"> #</th>
                                            <th class="center"> Наименование</th>
                                            <th class="center"> БИН</th>
                                            <th class="center"> Статус</th>
                                            <th class="center"> Дата создания</th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($organizations as $organization)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$organization->id}}</td>
                                                <td class="center sorting_asc_disabled">{{$organization->name}}</td>
                                                <td class="center">{{$organization->bin}}</td>
                                                <td class="center sorting_desc">
                                                    @if(strcmp($organization->statuses->name, 'ACTIVE') === 0)
                                                        <span class="label label-sm box-shadow-1 label-success">
                                                            {{$organization->statuses->name}}
                                                        </span>
                                                    @else
                                                        <span class="label label-sm box-shadow-1 label-danger">
                                                            {{$organization->statuses->name}}
                                                        </span>
                                                    @endif
                                                    </td>
                                                <td class="center">{{\Illuminate\Support\Str::substr($organization->created_at, 0, 10)}}</td>
                                                <td class="center">
                                                    <div style="display: inline-flex;">
                                                        @if(strcmp($organization->statuses->name, 'ACTIVE') === 0)
                                                            <div>
                                                                <a href="{{url('/organizations/'.$organization->id)}}"
                                                                   class="btn btn-default btn-xs">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </div>
                                                            <div>
                                                                <a href="{{url('/organizations/'.$organization->id.'/edit')}}"
                                                                   class="btn btn-warning btn-xs">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
                                                            </div>
                                                            <div><form method="post"
                                                                       action="{{ route('organizations.destroy', ['organization' => $organization->id])}}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button class="btn btn-danger btn-xs"><i
                                                                            class="fa fa-trash-o"></i></button>
                                                                </form></div>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
