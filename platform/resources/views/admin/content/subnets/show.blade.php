@extends('admin.admin')

@section('content')

    <div class="page-content-wrapper" id="inventory_page2">
        <div class="page-content">
            <div class="page-bar">
                <div class="page-title-breadcrumb">
                    <div class=" pull-left">
                        <div class="page-title">IP Plan</div>
                    </div>
                    <ol class="breadcrumb page-breadcrumb pull-right">
                        <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                               href="/">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                        </li>
                        <li class="active">IP Plan</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-box">
                        <div class="card-head">
                            <header>{{$organization->name}}</header>
                            <div class="tools">
                                <a class="fa fa-plus btn-color"
                                   href="{{route('subnet.create.id', ['id' => $organization->id])}}"></a>
                            </div>
                        </div>
                        <div class="card-body ">
                            <div class="table-scrollable">
                                <table id="" style="width: 100%">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>IP</th>
                                        <th>Type</th>
                                        <th>Free</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($organization->subnets as $subnet)
                                        <tr class="host_color">
                                            <td class="host_color">{{ $loop->iteration }}</td>
                                            <td>{{$subnet->address}}</td>
                                            <td>{{$subnet->type}}</td>
                                            <td></td>
                                            <td>
                                                <div>
                                                    <a href="{{route('subnet.org.edit', ['subnet' => $subnet->id, 'organization' => $organization])}}"
                                                       class="btn btn-primary btn-xs">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                </div>
                                                <div>
                                                    <form method="post"
                                                          action="{{route('subnets.destroy', ['subnet' => $subnet->id])}}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger btn-xs"><i
                                                                class="fa fa-trash-o"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @foreach($subnet->ipAddresses as $ip)
                                            <tr>
                                                <td>{{$loop->parent->iteration}}.{{ $loop->iteration }}</td>
                                                <td>{{$ip->address}}</td>
                                                <td></td>
                                                <td>{{$ip->status()}}</td>
                                                <td></td>
                                            </tr>
                                        @endforeach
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
@stop
