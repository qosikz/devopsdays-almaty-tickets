@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Teams</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{url('teams')}}">Teams</a>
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
                                            <th class="center"> Наименование</th>
                                            <th class="center"> Тимлид</th>
                                            <th class="center"> Менеджер</th>
                                            <th class="center"> Статус</th>
                                            <th class="center"> Дата создания</th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($teams as $team)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$team->name}}</td>
                                                <td class="center">{{$team->lead->lastname}}</td>
                                                <td class="center">{{$team->manager->lastname}}</td>
                                                <td class="center sorting_desc">
                                                    @if(strcmp($team->statuses->name, 'ACTIVE') === 0)
                                                        <span class="label label-sm box-shadow-1 label-success">
                                                            {{$team->statuses->name}}
                                                        </span>
                                                    @else
                                                        <span class="label label-sm box-shadow-1 label-danger">
                                                            {{$team->statuses->name}}
                                                        </span>
                                                    @endif
                                                    </td>
                                                <td class="center">{{\Illuminate\Support\Str::substr($team->created_at, 0, 10)}}</td>
                                                <td class="center">
                                                    <div style="display: inline-flex;">
                                                        @if(strcmp($team->statuses->name, 'ACTIVE') === 0)
                                                            <div>
                                                                <a href="{{url('/teams/'.$team->id)}}"
                                                                   class="btn btn-default btn-xs">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </div>
                                                            <div>
                                                                <a href="{{url('/teams/'.$team->id.'/edit')}}"
                                                                   class="btn btn-warning btn-xs">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
                                                            </div>
                                                            <div><form method="post"
                                                                       action="{{ route('teams.destroy', ['team' => $team->id])}}">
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
