@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Редактирование счет</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{url('invoices')}}">Invocies</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    <li class="active">{{$invoice->id}}</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Редактирование счет</header>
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
                        <form method="post" action="{{url('/invoices/'.$invoice->id)}}">
                            @csrf
                            @method('PUT')
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="service_name" value="{{$invoice->service_name}}" id="service_name">
                                    <label class="mdl-textfield__label">Наименование Сервиса</label>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="account_number" value="{{$invoice->account_number}}" id="account_number">
                                    <label class="mdl-textfield__label">Номер счёта</label>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-5 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="sum" value="{{$invoice->sum}}" id="sum">
                                    <label class="mdl-textfield__label">Сумма</label>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-5 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select class="mdl-textfield__input" name="currency" id="currency">
                                        <option value="KZT" @if($invoice->currency == 'KZT')selected @endif>KZT</option>
                                        <option value="RUB" @if($invoice->currency == 'RUB')selected @endif>RUB</option>
                                        <option value="USD" @if($invoice->currency == 'USD')selected @endif>USD</option>
                                        <option value="EUR" @if($invoice->currency == 'EUR')selected @endif>EUR</option>
                                        <option value="USDT" @if($invoice->currency == 'USDT')selected @endif>USDT</option>
                                    </select>
                                    <label class="mdl-textfield__label">Валюта</label>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-5 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select class="mdl-textfield__input" name="status" id="status">
                                        <option value="paid" @if($invoice->status == 'paid')selected @endif>Оплачен</option>
                                        <option value="not_paid" @if($invoice->status == 'not_paid')selected @endif>Не оплачен</option>
                                        <option value="canceled" @if($invoice->status == 'canceled')selected @endif>Отменен</option>
                                    </select>
                                    <label class="mdl-textfield__label">Статус</label>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-5 col-sm-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select class="mdl-textfield__input" name="organization_id" id="organization_id">
                                        @foreach($organizations as $item)
                                            <option value="{{$item->id}}" @if($invoice->organization_id === $item->id) selected @endif>{{$item->name}}</option>
                                        @endforeach
                                    </select>
                                    <label class="mdl-textfield__label">Выбрать организацию</label>
                                </div>
                            </div>
                            <div class="col-lg-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <a href="{{$invoice->file_name}}" class="btn btn-success mdl-textfield__input" download="{{$invoice->file_name}}">
                                        <i class="fa fa-download"> Скачат файл</i>
                                    </a>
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
