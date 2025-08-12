@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Доступы</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/accesses')}}">Доступы</a>&nbsp;<i class="fa fa-angle-right"></i>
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
                                            <th class="center"> Код роли </th>
                                            <th class="center"> Наименование роли </th>
                                            <th class="center"> Код формы </th>
                                            <th class="center"> Наименование формы </th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($accesses as $access)
                                            <tr class="odd gradeX">
                                                <td class="center">{{$access->roles->name}}</td>
                                                <td class="center">{{$access->roles->description}}</td>
                                                <td class="center">{{$access->forms->name}}</td>
                                                <td class="center">{{$access->forms->description}}</td>
                                                <td class="center">
                                                    <form method="post" action="{{ route('accesses.destroy', ['access' => $access->id])}}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-tbl-delete btn-xs" {{--style="background: none; padding: 0; border: none;"--}}><i class="fa fa-trash-o"></i></button>
                                                    </form>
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
