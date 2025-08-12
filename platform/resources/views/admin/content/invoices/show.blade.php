@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Invoice</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li><li><a class="parent-item"
                                href="{{url('/invoices')}}">Invoices</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">invoice</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Счет</header>
                    </div>
                    <form method="post" action="{{url('/invoices/'.$invoice->id)}}">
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
                            @csrf
                            <div class="col-lg-12 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" name="account_number"
                                           value="{{$invoice->account_number}}" id="account_number">
                                    <label class="mdl-textfield__label">Номер счёта</label>
                                </div>
                            </div>
                                <div class="col-lg-12 p-t-20">
                                    <div
                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                        <input readonly class="mdl-textfield__input" type="text" name="service_name"
                                               value="{{$invoice->service_name}}" id="service_name">
                                        <label class="mdl-textfield__label">Наименование услуги</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 p-t-20">
                                    <div
                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                        <input readonly class="mdl-textfield__input" type="text" name="sum"
                                               value="{{$invoice->sum}}" id="sum">
                                        <label class="mdl-textfield__label">Сумма</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 p-t-20">
                                    <div
                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                        <input readonly class="mdl-textfield__input" type="text" name="currency"
                                               value="{{$invoice->currency}}" id="currency">
                                        <label class="mdl-textfield__label">Валюта</label>
                                    </div>
                                </div>
                                <div class="col-lg-12 p-t-20">
                                    <div
                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                        <input readonly class="mdl-textfield__input" type="text" name="status"
                                               value="{{$invoice->status}}" id="status">
                                        <label class="mdl-textfield__label">Статус</label>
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
                                <a href="{{url('/invoices')}}"
                                   class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">
                                    Назад
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
