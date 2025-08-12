@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Пользователь</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="">Пользователи</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">{{$user->id}}</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Пользователь</header>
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
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="lastname"
                                       value="{{$user->lastname}}">
                                <label class="mdl-textfield__label">Фамилия</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="firstname"
                                       value="{{$user->firstname}}">
                                <label class="mdl-textfield__label">Имя</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="middlename"
                                       value="{{$user->middlename}}">
                                <label class="mdl-textfield__label">Отчество</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="iin"
                                       maxlength="12" value="{{$user->position}}">
                                <label class="mdl-textfield__label">Должность</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="phone"
                                       value="{{$user->phone}}">
                                <label class="mdl-textfield__label">Номер телефона</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="email"
                                       value="{{$user->email}}">
                                <label class="mdl-textfield__label">Email</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="login"
                                       value="{{$user->login}}">
                                <label class="mdl-textfield__label">Логин</label>
                            </div>
                        </div>
                        @if(strcmp($user->statuses->name, 'ARCHIVE') === 0)
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" id="txtLName"
                                           name="patronymic"
                                           value="{{$user->archived_at}}">
                                    <label class="mdl-textfield__label">Дата архивирования</label>
                                </div>
                            </div>
                        @endif
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="role"
                                       value="{{$userRoles->description}}">
                                <label class="mdl-textfield__label">Роль</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
