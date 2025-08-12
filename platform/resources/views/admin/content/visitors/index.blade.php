@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Посетителей (оплаченных) - {{$total}}, Спикеров - {{$totalSpeakers}}, Организаторов - {{$totalOrganizers}}, Спонсоров - {{$totalSponsors}}, Бесплатных - {{$totalFree}}, Всего - {{$totalAll}}</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{ route('visitors.index') }}">Пользователи</a>
                    </li>
                </ol>
            </div>
        </div>
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class="pull-right">
                    <form action="{{route('visitors.create')}}">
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
                                            <th class="center" style="max-width: max-content"> Фамилия </th>
                                            <th class="center"> Имя </th>
                                            <th class="center"> Компания </th>
                                            <th class="center"> Должность </th>
                                            <th class="center"> Номер телефона </th>
                                            <th class="center"> Email </th>
                                            <th class="center"> Город </th>
                                            <th class="center"> Размер </th>
                                            <th class="center"> Статус оплаты </th>
                                            <th class="center"> Источник </th>
                                            <th class="center"> Тип </th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($visitors as $user)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$user->lastname}}</td>
                                                <td class="center">{{$user->firstname}}</td>
                                                <td class="center">{{$user->company}}</td>
                                                <td class="center">{{$user->position}}</td>
                                                <td class="center">{{$user->phone}}</td>
                                                <td class="center">{{$user->email}}</td>
                                                <td class="center">{{$user->city}}</td>
                                                <td class="center">{{$user->shirt_size}}</td>
                                                <td class="center">{{$user->payment_status}}</td>
                                                <td class="center">{{$user->came_from}}</td>
                                                <td class="center">{{$user->type}}</td>
                                                <td class="center">
                                                    <div style="display: inline-flex;">
                                                            <div>
                                                                <a href="{{ route('visitors.edit',['visitor' => $user->id]) }}" class="btn btn-warning btn-xs">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
                                                            </div>


                                                             <div>
                                                                <a href="{{ route('visitors.check',['email' => $user->email]) }}" class="btn btn-warning btn-xs">
                                                                    <i class="fa fa-users"></i>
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
