@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Добавить подсети</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/subnets/'.$organization->id)}}">Подсети</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Добавить подсети</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Добавить подсети</header>
                    </div>
                    <form method="post" action="{{url('/subnets')}}">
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
                            <input class="mdl-textfield__input" type="hidden" name="organization_id"
                                    value="{{$organization->id}}" >
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="address" placeholder="e.g 109.233.110.171/26"
                                           value="{{old('address')}}">
                                    <label class="mdl-textfield__label">IP адрес c маской</label>
                                </div>
                            </div>
{{--                                <div class="col-lg-6 p-t-20">--}}
{{--                                    <div--}}
{{--                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">--}}
{{--                                        <select class="mdl-textfield__input" name="type">--}}
{{--                                            <option value="white">Белая</option>--}}
{{--                                            <option value="gray">Серая</option>--}}
{{--                                        </select>--}}
{{--                                        <label class="mdl-textfield__label">Тип</label>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
                                <button type="submit"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink">
                                    Добавить
                                </button>
                                <button type="button"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">
                                    Назад
                                </button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
