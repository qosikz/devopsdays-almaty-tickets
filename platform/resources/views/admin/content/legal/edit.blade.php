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
                    <li><a class="parent-item" href="{{url('legals')}}">Юр. Пользователи</a>&nbsp;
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
                        <header>Редактирование заявки</header>
                    </div>
                    <form method="post" action="{{ route('legal.update', ['legal' => $user->id]) }}">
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
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="legal_company_name"
                                           value="{{$user->legal_company_name}}">
                                    <label class="mdl-textfield__label">Название компании</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="legal_adress"
                                           value="{{$user->legal_adress}}">
                                    <label class="mdl-textfield__label">Юридический адрес компании</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="legal_bin"
                                           value="{{$user->legal_bin}}">
                                    <label class="mdl-textfield__label">БИН</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="legal_iik"
                                           maxlength="12" value="{{$user->legal_iik}}">
                                    <label class="mdl-textfield__label">ИИК</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="legal_bank"
                                           value="{{$user->legal_bank}}">
                                    <label class="mdl-textfield__label">Банк</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" id="txtLName" name="legal_bik"
                                           value="{{$user->legal_bik}}">
                                    <label class="mdl-textfield__label">БИК банка</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="txtLName" name="legal_ticket_count"
                                           value="{{$user->legal_ticket_count}}">
                                    <label class="mdl-textfield__label">Количество билетов</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" id="txtLName" name="legal_email"
                                           value="{{$user->legal_email}}">
                                    <label class="mdl-textfield__label">Email</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label getmdl-select getmdl-select__fix-height txt-full-width">
                                    <input class="mdl-textfield__input" name="status" type="text" id="status"
                                           value="{{$user->status}}"
                                          tabIndex="-1">
                                    <label for="status" class="pull-right margin-0">
                                        <i class="mdl-icon-toggle__label material-icons">keyboard_arrow_down</i>
                                    </label>
                                    <label for="status" class="mdl-textfield__label">Статус оплаты</label>
                                    <ul data-mdl-for="status"
                                        class="mdl-menu mdl-menu--bottom-left mdl-js-menu">
                                        @foreach($statuses as $status)
                                            <li class="mdl-menu__item"
                                                data-val="{{$status}}">{{$status}}</li>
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
