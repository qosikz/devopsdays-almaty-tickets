@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
{{--                    <li><a class="parent-item" href="{{url('organizations')}}">IP план</a>--}}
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
                                <div class="pull-right">
{{--                                    <div class="page-title"><b>Организация: {{$organization->name}}</b></div>--}}
                                </div>
                                <br>
{{--                                <a href="{{route('subnet.create.id', ['id' => $organization->id])}}" class="btn btn-info">Создать</a>--}}
                                <div class="table-scrollable">
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif
                                    <table class="table table-hover table-checkable order-column full-width"
                                           id="organization">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>IP адрес</th>
                                            <th>Статус</th>
                                            <th>Создатель</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @foreach($ipAddresses as $ip)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$ip->id}}</td>
                                                <td class="center sorting_asc_disabled">{{$ip->address}}</td>
                                                <td class="center sorting_asc_disabled">{{$ip->status}}</td>
                                                <td class="center sorting_asc_disabled">{{$ip->creator->name}}</td>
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
