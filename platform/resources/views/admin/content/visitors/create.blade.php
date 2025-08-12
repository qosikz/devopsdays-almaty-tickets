@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Добавить пользователя</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li>
                        <i class="fa fa-home"></i>&nbsp;
                        <a class="parent-item" href="{{url('/visitors')}}">Посетители</a>
                        <i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Добавить поситителя</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Добавить поситителя</header>
                    </div>
                    <form method="post" action="{{url('/visitors')}}">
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
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName"
                                           name="lastname" value="{{old('lastname')}}">
                                    <label class="mdl-textfield__label">Фамилия</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName"
                                           name="firstname" value="{{old('firstname')}}">
                                    <label class="mdl-textfield__label">Имя</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName"
                                           name="company" value="{{old('company')}}">
                                    <label class="mdl-textfield__label">Компания</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName"
                                           name="position" value="{{old('position')}}">
                                    <label class="mdl-textfield__label">Должность</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input id="phone" class="mdl-textfield__input" type="text"
                                           name="phone" value="{{old('phone')}}">
                                    <label class="mdl-textfield__label">Номер телефона</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="email"
                                           data-inputmask="'alias': 'email'" value="{{old('email')}}">
                                    <label class="mdl-textfield__label">Email</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" id="txtLName" name="city"
                                           value="{{old('city')}}">
                                    <label class="mdl-textfield__label">Город</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                    <input class="mdl-textfield__input" name="payment_status" type="text" id="payment_status" value=""
                                           readonly tabIndex="-1">
                                    <label for="payment_status" class="pull-right margin-0">
                                        <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                    </label>
                                    <label for="payment_status" class="mdl-textfield__label">Платежный статус</label>
                                    <ul data-mdl-for="payment_status"
                                        class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                        @foreach($statuses as $status)
                                            <li class="mdl-menu__item"
                                                data-val="{{$status}}">{{$status}}</li>
                                        @endforeach
                                    </ul>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                    <input class="mdl-textfield__input" name="type" type="text" id="type" value=""
                                           readonly tabIndex="-1">
                                    <label for="type" class="pull-right margin-0">
                                        <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                    </label>
                                    <label for="type" class="mdl-textfield__label">Тип</label>
                                    <ul data-mdl-for="type"
                                        class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                        @foreach($types as $type)
                                            <li class="mdl-menu__item"
                                                data-val="{{$type}}">{{$type}}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                    <input class="mdl-textfield__input" name="shirt_size" type="text" id="shirt_size"
                                           value="{{old('shirt_size')}}"
                                          tabIndex="-1">
                                    <label for="shirt_size" class="pull-right margin-0">
                                        <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                    </label>
                                    <label for="shirt_size" class="mdl-textfield__label">C мерчем или нет?</label>
                                    <ul data-mdl-for="shirt_size"
                                        class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                        @foreach($sizes as $size)
                                            <li class="mdl-menu__item"
                                                data-val="{{$size}}">{{$size}}</li>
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
