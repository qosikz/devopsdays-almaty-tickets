@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Edit Team</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/teams')}}">Teams</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{route('teams.show', $team->id)}}">Team</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">{{$team->id}}</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Edit Team</header>
                    </div>
                    <div class="card-body row">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form method="post" action="{{url('/teams/'.$team->id)}}">
                            @csrf
                            @method('PUT')
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="team_name" value="{{$team->name}}">
                                    <label class="mdl-textfield__label">Team Name</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="team_lead" name="team_lead" value="{{$team->lead->lastname}}"
                                           readonly tabIndex="-1">
                                    <label for="team_lead" class="pull-right margin-0">
                                        <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                    </label>
                                    <label for="team_lead" class="mdl-textfield__label">Team Lead</label>
                                    <ul data-mdl-for="team_lead"
                                        class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                        @foreach($employees as $employee)
                                            <li class="mdl-menu__item" data-val="DE">{{$employee->lastname}}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="manager" name="manager" value="{{$team->manager->lastname}}"
                                           readonly tabIndex="-1">
                                    <label for="manager" class="pull-right margin-0">
                                        <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                    </label>
                                    <label for="manager" class="mdl-textfield__label">Manager</label>
                                    <ul data-mdl-for="manager"
                                        class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                        @foreach($employees as $employee)
                                            <li class="mdl-menu__item" data-val="DE" value="">{{$employee->lastname}}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-12 p-t-20 text-center">
                                <button type="submit"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink">Сохранить</button>
                                <button type="button"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">Отмена</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
