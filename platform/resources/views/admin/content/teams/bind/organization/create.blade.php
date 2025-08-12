@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Добавить организацию в команду</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/teams')}}">Команды</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Добавить организацию в команду</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Добавить организацию</header>
                    </div>
                    <form method="post" action="{{route('teams.bind.organization')}}">
                        <input hidden type="text" name="teamId" value="{{$team->id}}">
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
                            @csrf
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" id="txtLName"
                                           name="team_name" value="{{$team->name}}">
                                    <label class="mdl-textfield__label">Team name</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                    <input class="mdl-textfield__input" name="organization" type="text" id="organizations"
                                           value=""
                                           readonly tabIndex="-1">
                                    <label for="organizations" class="pull-right margin-0">
                                        <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                    </label>
                                    <label for="organizations" class="mdl-textfield__label">Organization</label>
                                    <ul data-mdl-for="organizations"
                                        class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                        @foreach($organizations as $organization)
                                            <li class="mdl-menu__item">{{$organization->name}}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-12 p-t-20 text-center">
                                <button type="submit"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink">
                                    Submit
                                </button>
                                <button type="button"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
