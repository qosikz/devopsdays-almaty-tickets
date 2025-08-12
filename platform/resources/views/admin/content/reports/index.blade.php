@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">All Drivers</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{url('organizations')}}">Роли</a>
                    </li>
                </ol>
            </div>
        </div>
        <div class="tab-content tab-space">
            <div class="tab-pane active show" id="tab1">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card-box">
                            <div class="card-body ">
                                <form action="{{route('report.billings')}}" method="GET">
                                    <div class="row center">
                                        <div class="col-3">
                                            <input type="month" name="date_from" value="{{$request->date_from ?? ''}}">
                                        </div>
                                        <div class="col-3">
                                            <input type="month" name="date_to" value="{{$request->date_to ?? ''}}">
                                        </div>
                                        <div class="col-3">
                                            <button type="submit"
                                                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink">
                                                Filter
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                <br>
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
                                            <th class="left">  </th>
                                            <th class="left"> Name </th>
                                            <th class="right"> Label </th>
                                            <th class="center"> Ставка вм </th>
                                            <th class="center"> Ставка час </th>
                                            <th class="center"> Кол-во ВМ </th>
                                            <th class="center"> Кол-во часов </th>
                                            <th class="center"> Техническая поддержка </th>
                                            <th class="center"> Дополнительные часы </th>
                                            <th class="center"> Итого обслуживание </th>
                                            <th class="center"> Примечание </th>
                                            <th class="center"> Контакт менеджера </th>
                                            <th class="center"> Имя менеджер проекта </th>
                                            <th class="center"> Team </th>
                                            <th class="center"> Задолженность по платажем </th>
                                            <th class="center"> Примечание </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($organizations as $organization)
                                            <tr>
                                                <td class="center"></td>
                                                <td class="center">{{$organization->name}}</td>
                                                <td class="center">{{$organization->label}}</td>
                                                <td class="center">{{$organization->vm_price}}</td>
                                                <td class="center">{{$organization->hour_price}}</td>
                                                <td class="center">{{$organization->countVirtualServers()}}</td>
                                                <td class="center">{{$time[$organization->id]}}</td>
                                                <td class="center">{{$organization->support_price}}</td>
                                                <td class="center">{{$time[$organization->id] * $organization->hour_price}}</td>
                                                <td class="center">
                                                    @if($organization->technical_and_hour_support)
                                                        {{$organization->support_price+$organization->countVirtualServers()*$organization->vm_price+$time[$organization->id] * $organization->hour_price}}
                                                    @elseif($organization->only_technical_support)
                                                        {{$organization->support_price}}
                                                    @else
                                                        {{$organization->countVirtualServers()*$organization->vm_price+$time[$organization->id] * $organization->hour_price}}
                                                    @endif
                                                </td>
                                                <td class="center"></td>
                                                <td class="center">{{$organization->billing_manager_phone}}</td>
                                                <td class="center">{{$organization->billing_manager_name}}</td>
                                                <td class="center"></td>
                                                <td class="center"></td>
                                                <td class="center">
                                                    <a class="btn btn-success" href="{{route('organization.notes', ['organization' => $organization])}}">
                                                        Посмотреть
                                                    </a>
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

