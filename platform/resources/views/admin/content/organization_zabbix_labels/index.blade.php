@extends('admin.admin')

@section('content')


    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Этикетки</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{ route('organization-zabbix-labels.index') }}">Labels</a>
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
                                            <th class="center" style="max-width: max-content"> ID</th>
                                            <th class="center" style="max-width: max-content"> Этикетки </th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($labels as $label)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$label->id}}</td>
                                                <td class="center sorting_asc_disabled">{{$label->label}}</td>
                                                <td class="center">
                                                    <div style="display: inline-flex;">
                                                            <div>
                                                                <a href="{{url('/organization-zabbix-labels/'.$label->id)}}"
                                                                   class="btn btn-default btn-xs">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </div>
                                                            <div>
                                                                <a href="{{url('/organization-zabbix-labels/'.$label->id.'/edit')}}"
                                                                   class="btn btn-warning btn-xs">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a>
                                                            </div>
                                                            <div>
                                                                <form method="post"
                                                                       action="{{ route('organization-zabbix-labels.destroy', $label->id)}}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button class="btn btn-danger btn-xs"><i
                                                                            class="fa fa-trash-o"></i></button>
                                                                </form>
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
@endsection
