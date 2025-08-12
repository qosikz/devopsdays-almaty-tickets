@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Редактирование пользователя</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{url('visitors')}}">Пользователи</a>&nbsp;
                        <i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">{{$user->id}}</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Редактирование пользователя</header>
                    </div>
                    <form method="post" action="{{ route('visitors.update', ['visitor' => $user->id]) }}">
                        @csrf
                        @method('PUT')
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
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="lastname"
                                           value="{{$user->lastname}}">
                                    <label class="mdl-textfield__label">Фамилия</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="firstname"
                                           value="{{$user->firstname}}">
                                    <label class="mdl-textfield__label">Имя</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="company"
                                           value="{{$user->company}}">
                                    <label class="mdl-textfield__label">Компания</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="position"
                                           maxlength="12" value="{{$user->position}}">
                                    <label class="mdl-textfield__label">Должность</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="phone"
                                           value="{{$user->phone}}">
                                    <label class="mdl-textfield__label">Номер телефона</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" id="txtLName" name="email"
                                           value="{{$user->email}}">
                                    <label class="mdl-textfield__label">Email</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" id="txtLName" name="came_from"
                                           value="{{$user->came_from}}">
                                    <label class="mdl-textfield__label">Источник</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" id="txtLName" name="city"
                                           value="{{$user->city}}">
                                    <label class="mdl-textfield__label">Город</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                    <input class="mdl-textfield__input" name="payment_status" type="text" id="payment_status"
                                           value="{{$user->payment_status}}"
                                          tabIndex="-1">
                                    <label for="payment_status" class="pull-right margin-0">
                                        <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                    </label>
                                    <label for="payment_status" class="mdl-textfield__label">Статус оплаты</label>
                                    <ul data-mdl-for="payment_status"
                                        class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                        @foreach($statuses as $status)
                                            <li class="mdl-menu__item"
                                                data-val="{{$status}}">{{$status}}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                    <input class="mdl-textfield__input" name="type" type="text" id="type"
                                           value="{{$user->type}}"
                                          tabIndex="-1">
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
                                           value="{{$user->shirt_size}}"
                                          tabIndex="-1">
                                    <label for="shirt_size" class="pull-right margin-0">
                                        <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                    </label>
                                    <label for="shirt_size" class="mdl-textfield__label">Размер футболки</label>
                                    <ul data-mdl-for="shirt_size"
                                        class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                        @foreach($sizes as $size)
                                            <li class="mdl-menu__item"
                                                data-val="{{$size}}">{{$size}}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            {{--<div class="col-md-12">
                                <div class="card-box">
                                    <div class="card-body ">
                                        <div class="table-scrollable">
                                            <table class="table table-hover table-checkable order-column full-width"
                                                   id="example4">
                                                <thead>
                                                <tr>
                                                    <th class="center" style="max-width: max-content"> Роли </th>
                                                    <th class="center"></th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($roles as $role)
                                                    <tr class="odd gradeX">
                                                        <td class="center sorting_asc_disabled">{{$role->description}}</td>
                                                        <td class="center">
                                                            <div style="display: inline-flex;">
                                                                <div>
                                                                    <a href="{{ route('users.edit',['user' => $user->id]) }}"
                                                                       class="btn btn-warning btn-xs">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </a>
                                                                </div>
                                                                <div>
                                                                    <button class="btn btn-danger btn-xs user_role_destroy"
                                                                            data-id="{{$user->id}}" data-role="{{$role->id}}">
                                                                        <i class="fa fa-trash-o"></i>
                                                                    </button>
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
                            </div>--}}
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
