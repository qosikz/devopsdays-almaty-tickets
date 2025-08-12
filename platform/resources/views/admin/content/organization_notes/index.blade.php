@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">
                        <span>Примечания организации {{$organization->name}}
                        </span>
                    </div>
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
            <div class="tab-pane active show">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card-box">
                            <div class="card-body">
                                    <div class="offset-10 col-2 text-right">
                                        <a class="btn btn-success" href="{{route('organization.notes.create', ['organization' => $organization->id])}}">
                                            Добавить
                                        </a>
                                    </div>
                                <div class="table-scrollable">
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif
                                    <table class="table table-hover table-checkable order-column full-width">
                                        <thead>
                                        <tr>
                                            <th class="center"> # </th>
                                            <th class="center"> Организация </th>
                                            <th class="center"> Создатель </th>
                                            <th class="center"> Для месяца </th>
                                            <th class="center"> Примечание</th>
                                            <th class="center"> Дата создания</th>
                                            <th class="center"></th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($notes as $note)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$note->id}}</td>
                                                <td class="center sorting_asc_disabled">{{$note->organization->name}}</td>
                                                <td class="center sorting_asc_disabled">{{$note->creator->full_name}}</td>
                                                <td class="center sorting_asc_disabled">{{$note->month}}</td>
                                                <td class="center sorting_asc_disabled">{{$note->note}}</td>
                                                <td class="center sorting_asc_disabled">{{$note->created_at}}</td>
                                                <td class="center sorting_asc_disabled">
                                                    <div>
                                                        <a href="{{route('organization.notes.edit', ['organization' => $note->organization_id, 'note' => $note])}}"
                                                           class="btn btn-warning btn-xs">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                                <td class="center sorting_asc_disabled"></td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                {{$notes->links()}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
