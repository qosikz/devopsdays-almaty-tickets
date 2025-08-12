@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Редактирование сотрудника</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="">Сотрудники</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">{{$employee->id}}</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Редактирование сотрудника</header>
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
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="surname"
                                       value="{{$employee->lastname}}">
                                <label class="mdl-textfield__label">Фамилия</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="name"
                                       value="{{$employee->firstname}}">
                                <label class="mdl-textfield__label">Имя</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="patronymic"
                                       value="{{$employee->middlename}}">
                                <label class="mdl-textfield__label">Отчество</label>
                            </div>
                        </div>
                        @if($employee->is_engineer)
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" id="txtLName"
                                           name="patronymic"
                                           value="Инженер">
                                    <label class="mdl-textfield__label">Инженер</label>
                                </div>
                            </div>
                        @endif
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="iin"
                                       maxlength="12" value="{{$employee->iin}}">
                                <label class="mdl-textfield__label">ИИН</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="phone"
                                       value="{{$employee->phone}}">
                                <label class="mdl-textfield__label">Номер телефона</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="email"
                                       value="{{$employee->email}}">
                                <label class="mdl-textfield__label">Email</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="login"
                                       value="{{$employee->login}}">
                                <label class="mdl-textfield__label">Логин</label>
                            </div>
                        </div>
                        @if(strcmp($employee->statuses->name, 'ARCHIVE') === 0)
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" id="txtLName"
                                           name="patronymic"
                                           value="{{$employee->archived_at}}">
                                    <label class="mdl-textfield__label">Дата архивирования</label>
                                </div>
                            </div>
                        @endif
                        <div class="col-lg-12">
                            <h3>Адреса сотрудника</h3>
                        </div>
                        <div class="col-lg-12">
                            <h4>Фактический адрес</h4>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text"
                                       name="address_fact[country_code]"
                                       value="{{$addresses['ACTUAL']->pivot->country_code ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Код страны</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text"
                                       name="address_fact[country_name]"
                                       value="{{$addresses['ACTUAL']->pivot->country_name ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Наименование страны</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_fact[region]"
                                       value="{{$addresses['ACTUAL']->pivot->region ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Регион</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_fact[city]"
                                       value="{{$addresses['ACTUAL']->pivot->city ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Город</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_fact[street]"
                                       value="{{$addresses['ACTUAL']->pivot->street ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Улица</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_fact[house]"
                                       value="{{$addresses['ACTUAL']->pivot->house ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Дом</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_fact[office]"
                                       value="{{$addresses['ACTUAL']->pivot->office ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Офис</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <h4>Юридический адрес</h4>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[country_code]"
                                       value="{{$addresses['LEGAL']->pivot->country_code ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Код страны</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[country_name]"
                                       value="{{$addresses['LEGAL']->pivot->country_name ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Наименование страны</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[region]"
                                       value="{{$addresses['LEGAL']->pivot->region ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Регион</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[city]"
                                       value="{{$addresses['LEGAL']->pivot->city ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Город</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[street]"
                                       value="{{$addresses['LEGAL']->pivot->street ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Улица</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[house]"
                                       value="{{$addresses['LEGAL']->pivot->house ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Дом</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[office]"
                                       value="{{$addresses['LEGAL']->pivot->office ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Офис</label>
                            </div>
                        </div>
                        <div class="col-lg-12 p-t-20 text-center">
                            <button type="button"
                                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
