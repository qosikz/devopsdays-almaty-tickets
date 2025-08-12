@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">История логов модели</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li>>История логов модели</li>
                </ol>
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
                                           id="example4">
                                        <thead>
                                        <tr>
                                            <th class="center" style="max-width: max-content"> ID</th>
                                            <th class="center" style="max-width: max-content"> Пользователь</th>
                                            <th class="center"> Тип лога</th>
                                            <th class="center"> URL</th>
                                            <th class="center"> Модель</th>
                                            <th class="center"> ID модели</th>
                                            <th class="center"> Старые значения</th>
                                            <th class="center"> Новые значения</th>
                                            <th class="center"> IP</th>
                                            <th class="center"> Пользовательский агент</th>
                                            <th class="center"> Дата создания</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($logs as $log)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$log->id}}</td>
                                                <td class="center sorting_asc_disabled">{{$log->user->full_name}}</td>
                                                <td class="center sorting_asc_disabled">{{$log->event}}</td>
                                                <td class="center sorting_asc_disabled"><a href="{{$log->url}}"></a>{{$log->url}}</td>
                                                <td class="center sorting_asc_disabled">{{$log->auditable_type}}</td>
                                                <td class="center sorting_asc_disabled">{{$log->auditable_id}}</td>
                                                <td class="center sorting_asc_disabled">
                                                    @foreach($log->old_values as $key=>$value)
                                                        <b>{{$key}}</b>
                                                        =>
                                                        {{$value}}
                                                        <br>
                                                    @endforeach
                                                </td>
                                                <td class="center sorting_asc_disabled">
                                                    @foreach($log->new_values as $key=>$value)
                                                        <b>{{$key}}</b>
                                                        =>
                                                        {{$value}}
                                                        <br>
                                                    @endforeach
                                                </td>
                                                <td class="center sorting_asc_disabled">{{$log->ip_address}}</td>
                                                <td class="center sorting_asc_disabled">{{$log->user_agent}}</td>
                                                <td class="center sorting_asc_disabled">{{$log->created_at}}</td>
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
