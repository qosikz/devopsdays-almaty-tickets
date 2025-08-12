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
                                                           href="/">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Duties</li>
                </ol>
            </div>
        </div>
        <div class="row">
            @foreach($teams as $team)
                <a class="col-lg-3 col-md-6 col-sm-12 col-12"
                   href="{{route('duties.team.calendar', ['team' => $team])}}"
                >
                    <div class="card
                          bg-b-white
                    ">
                        <div class="panel-body">
                            <h3>{{$team->name}}</h3>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@stop
