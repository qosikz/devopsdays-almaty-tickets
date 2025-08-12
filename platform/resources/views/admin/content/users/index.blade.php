@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Пользователи</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{ route('users.index') }}">Пользователи</a>
                    </li>
                </ol>
            </div>
        </div>
        @can('BTN_ORGANIZATION_CREATE')
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class="pull-right">
                    <form action="{{route('users.create')}}">
                        <input hidden type="text" name="organizationId" value="{{$organizationId}}">
                        <input class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-success" type="submit" value="Add user">
                    </form>
                </div>
            </div>
        </div>
        @endcan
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
                                            <th class="center" style="max-width: max-content"> Фамилия </th>
                                            <th class="center"> Имя </th>
                                            <th class="center"> Отчество </th>
                                            <th class="center"> Должность </th>
                                            <th class="center"> Номер телефона </th>
                                            <th class="center"> Email </th>
                                            <th class="center"> Логин </th>
                                            <th class="center"> Статус </th>
                                            <th class="center"> Роли </th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($users as $user)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$user->lastname}}</td>
                                                <td class="center">{{$user->firstname}}</td>
                                                <td class="center">{{$user->middlename}}</td>
                                                <td class="center">{{$user->position}}</td>
                                                <td class="center">{{$user->phone}}</td>
                                                <td class="center">{{$user->email}}</td>
                                                <td class="center">{{$user->login}}</td>
                                                <td class="center sorting_desc">
                                                    @if(strcmp($user->statuses->name, 'ACTIVE') === 0)
                                                        <span class="label label-sm box-shadow-1 label-success">
                                                            {{$user->statuses->name}}
                                                        </span>
                                                    @else
                                                        <span class="label label-sm box-shadow-1 label-danger">
                                                            {{$user->statuses->name}}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="center">
                                                    @foreach($user->roles as $role)
                                                        <li class="role_description">{{$role->description}}</li>
                                                    @endforeach
                                                </td>
                                                <td class="center">
                                                    <div style="display: inline-flex;">
                                                        <div>
                                                            <a href="{{ route('users.show', ['user' => $user->id]) }}"
                                                               class="btn btn-default btn-xs">
                                                                <i class="fa fa-eye"></i>
                                                            </a>
                                                        </div>
                                                        @if(strcmp($user->statuses->name, 'ACTIVE') === 0)
                                                            @can('BTN_ORGANIZATION_EDIT')
                                                            <div>
                                                                <a href="{{ route('users.edit',['user' => $user->id]) }}" class="btn btn-warning btn-xs">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
                                                            </div>
                                                            @endcan
                                                            @can('BTN_ORGANIZATION_ARCHIVED')
                                                            <div>
                                                                <button class="btn btn-danger btn-xs user_destroy" data-id="{{$user->id}}">
                                                                     <i class="fa fa-trash-o"></i>
                                                                </button>
                                                            </div>
                                                            @endcan
                                                        @endif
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
