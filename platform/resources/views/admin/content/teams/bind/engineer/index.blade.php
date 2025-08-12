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
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class="pull-right">
                    <form action="{{route('teams.create.engineer')}}">
                        <input hidden type="text" name="teamId" value="{{$team->id}}">
                        <input
                            class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-success"
                            type="submit" value="Add engineer">
                    </form>
                </div>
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
                                           id="example4">
                                        <thead>
                                        <tr>
                                            <th class="center" style="max-width: max-content"> Фамилия</th>
                                            <th class="center"> Имя</th>
                                            <th class="center"> Статус</th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($employees as $employee)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$employee->lastname}}</td>
                                                <td class="center">{{$employee->firstname}}</td>
                                                <td class="center sorting_desc">
                                                    @if(strcmp($employee->statuses->name, 'ACTIVE') === 0)
                                                        <span class="label label-sm box-shadow-1 label-success">
                                                            {{$employee->statuses->name}}
                                                        </span>
                                                    @else
                                                        <span class="label label-sm box-shadow-1 label-danger">
                                                            {{$employee->statuses->name}}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="center">
                                                    <div style="display: inline-flex;">
                                                        <div>
                                                            <a href="{{ route('employees.show', ['employee' => $employee->id]) }}"
                                                               class="btn btn-default btn-xs">
                                                                <i class="fa fa-eye"></i>
                                                            </a>
                                                        </div>
                                                        <div>
                                                            <a href="{{ route('teams.unbind.engineer',['engineer' => $employee->id, 'team' => $team->id]) }}" class="btn btn-danger btn-xs">
                                                                <i class="fa fa-trash-o"></i>
                                                            </a>
                                                        </div>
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
