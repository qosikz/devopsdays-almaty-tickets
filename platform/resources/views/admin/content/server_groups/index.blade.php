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
                    <li><a class="parent-item" href="{{url('server-groups')}}">Группа серверов</a>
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
                                           id="server-location">
                                        <thead>
                                        <tr>
                                            <th class="center"> Наименование</th>
                                            <th class="center"> Дата создания</th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($serverGroups as $serverGroup)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$serverGroup->name}}</td>
                                                <td class="center sorting_asc_disabled">{{$serverGroup->created_at}}</td>

                                                <td class="center">
                                                    <div style="display: inline-flex;">
                                                            <div>
                                                                <a href="{{url('/server-groups/'.$serverGroup->id.'/edit')}}"
                                                                   class="btn btn-warning btn-xs">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
                                                            </div>
                                                            <div><form method="post"
                                                                       action="{{ route('server-groups.destroy', ['server_group' => $serverGroup->id])}}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button class="btn btn-danger btn-xs"><i
                                                                            class="fa fa-trash-o"></i></button>
                                                                </form></div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            {{$serverGroups->links()}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
