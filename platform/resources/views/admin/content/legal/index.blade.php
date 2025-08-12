@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Юр лиц - {{$total}}, Всего - {{$totalAll}}</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{ route('legal.index') }}">Пользователи</a>
                    </li>
                </ol>
            </div>
        </div>
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class="pull-right">
                    <form action="{{route('legal.create')}}">
                        <input class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-success" type="submit" value="Add user">
                    </form>
                </div>
            </div>
        </div>
        <div class="tab-content tab-space">
            <div class="tab-pane active show" id="tab1">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card-box">
                            <div class="card-body ">
                                <div class="table-scrollable">
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif
                                    <table class="table table-hover table-checkable order-column full-width"
                                           id="tableExport">
                                        <thead>
                                        <tr>
                                            <th class="center" style="max-width: max-content"> Название компании </th>
                                            <th class="center"> Юридический адрес компании </th>
                                            <th class="center"> БИН </th>
                                            <th class="center"> ИИК </th>
                                            <th class="center"> Банк </th>
                                            <th class="center"> БИК банка </th>
                                            <th class="center"> Количество билетов </th>
                                            <th class="center"> Email </th>
                                            <th class="center"> Телефон </th>
                                            <th class="center"> Дата </th>
                                            <th class="center"> Статус </th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($visitors as $user)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$user->legal_company_name}}</td>
                                                <td class="center">{{$user->legal_adress}}</td>
                                                <td class="center">{{$user->legal_bin}}</td>
                                                <td class="center">{{$user->legal_iik}}</td>
                                                <td class="center">{{$user->legal_bank}}</td>
                                                <td class="center">{{$user->legal_bik}}</td>
                                                <td class="center">{{$user->legal_ticket_count}}</td>
                                                <td class="center">{{$user->legal_email}}</td>
                                                <td class="center">{{$user->legal_phone}}</td>
                                                <td class="center">{{$user->created_at}}</td>
                                                <td class="center">{{$user->status}}</td>
                                                <td class="center">
                                                    <div style="display: inline-flex;">
                                                            <div>
                                                                <a href="{{ route('legal.edit',['legal' => $user->id]) }}" class="btn btn-warning btn-xs">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
