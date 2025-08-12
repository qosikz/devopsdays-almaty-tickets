@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Добавить Доступ</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/accesses')}}">Доступы</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Добавить Доступ</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Добавить Доступ</header>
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
                            <form method="post" action="{{url('/access')}}">
                                @csrf
                                <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                        <input class="mdl-textfield__input" name="role" type="text" id="roles" value=""
                                               readonly tabIndex="-1">
                                        <label for="roles" class="pull-right margin-0">
                                            <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                        </label>
                                        <label for="roles" class="mdl-textfield__label">Роль</label>
                                        <ul data-mdl-for="roles"
                                            class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                            @foreach($roles as $role)
                                                <li class="mdl-menu__item" data-val="{{$role->name}}">{{$role->description}}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                    <div
                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                        <input class="mdl-textfield__input" name="form" type="text" id="forms" value=""
                                               readonly tabIndex="-1">
                                        <label for="forms" class="pull-right margin-0">
                                            <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                        </label>
                                        <label for="forms" class="mdl-textfield__label">Доступ</label>
                                        <ul data-mdl-for="forms" class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                            @foreach($forms as $form)
                                                <li class="mdl-menu__item" data-val="{{$form->name}}">{{$form->description}}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-12 p-t-20 text-center">
                                    <button type="submit"
                                            class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink">Submit</button>
                                    <button type="button"
                                            class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">Cancel</button>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
