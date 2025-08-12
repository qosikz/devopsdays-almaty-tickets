@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Логи</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{url('logs')}}">Логи</a>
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
                                <div class="row">
                                    <form method="get" action="{{url('logs')}}">
                                        <div class="col-9 offset-9">
                                            <input name="filter" value="{{$request->filter??''}}"/>
                                            <button class="btn btn-success">Search </button>
                                        </div>
                                    </form>
                                </div>
                                <div class="table-scrollable">
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif
                                    <table class="table table-hover table-checkable order-column full-width"
                                           id="">
                                        <thead>
                                        <tr>
                                            <th class="center" style="max-width: max-content"> ID</th>
                                            <th class="center" style="max-width: max-content"> Пользователь</th>
                                            <th class="center"> Тип лога</th>
                                            <th class="center"> URL</th>
                                            <th class="center"> Модель</th>
                                            <th class="center"> Старые значения</th>
                                            <th class="center"> Новые значения</th>
                                            <th class="center"> IP</th>
                                            <th class="center"> Пользовательский агент</th>
                                            <th class="center"> Дата создания</th>
                                            <th class="center"></th>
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
                                                <td class="center">
                                                    <div>
                                                        <a href="{{ route('logs.show', ['auditable_type' => $log->auditable_type, 'auditable_id' => $log->auditable_id]) }}"
                                                           class="btn btn-default btn-xs">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            {{$logs->appends($_GET)->links()}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
