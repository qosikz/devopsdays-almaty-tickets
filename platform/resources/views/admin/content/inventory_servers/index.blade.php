@extends('admin.admin')

@section('content')
<div class="page-content-wrapper" id="inventory_page2">
				<div class="page-content">
					<div class="page-bar">
						<div class="page-title-breadcrumb">
							<div class=" pull-left">
								<div class="page-title">Inventory</div>
							</div>
							<ol class="breadcrumb page-breadcrumb pull-right">
								<li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
										href="/">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
								</li>
								<li class="active">Inventory</li>
							</ol>
						</div>
					</div>
          @if (session('error'))
            <div class="alert alert-success">
              {{ session('error') }}
            </div>
          @endif
					<div class="row">
						<div class="col-md-12">
							<div class="card card-box">
								<div class="card-head">
                  <header>{{$organization->name}}</header>
									<div class="tools">
                  <a class="fa fa-plus btn-color" href="{{url('/inventory/create?organization_id='.$organization->id)}}"></a>
									</div>
								</div>
								<div class="card-body ">
									<div class="table-scrollable">
										<table id="tableExport" class="resp-tab" style="width:100%">
											<thead class=namebold>
												<tr>
													<th >#</th>
                          <th>Hostname</th>
                          <th>Server</th>
													<th>External IP&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
													<th>Internal IP</th>
													<th>RAM (Gb)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
													<th>CPU (Cores)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
													<th>DISK (Gb)</th>
													<th>Date start</th>
													<th style="min-width: 70px">Monitoring</th>
													<th>Group</th>
													<th>Description</th>
                          <th>Location&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
                          <th></th>
												</tr>
											</thead>
											<tbody>
                        @foreach($servers as $server)
                          <tr class="host_color">
													  <td class="host_color">{{ $loop->iteration }}</td>
                            <td>{{$server->hostname}}</td>
                            <td></td>
                            <td>
                                @if ($server->externalIp != null)
                                  {{$server->externalIp->address}}
                                @else
                                  @if ($server->ip != "")
                                    <div style="color:red">{{$server->ip}}</div>
                                  @endif
                                @endif
													  <td></td>
													  <td>{{$server->ram}}/{{$server->childRam()}}</td>
													  <td>{{$server->cpu}}/{{$server->childCpu()}}</td>
													  <td>{{$server->hdd}}</td>
													  <td>{{$server->commissioning_date}}</td>
													  <td><span class="label label-sm box-shadow-1 label-success">Enable</span></td>
													  <td>Host system</td>
													  <td>{{$server->type}}</td>
                            <td>{{($server->locations) ? $server->locations->name : '';}}</td>
                            <td class="rowflex">

                                                        <div>
                                                            <a href="{{url('/inventory/'.$server->id)}}"
                                                               class="btn btn-success btn-xs">
                                                                <i class="fa fa-eye"></i>
                                                            </a>
                                                        </div>
                                                        <div>
                                                            <a href="{{url('/inventory/'.$server->id.'/edit')}}"
                                                               class="btn btn-primary btn-xs">
                                                                <i class="fa fa-pencil"></i>
                                                            </a>
                                                        </div>
                                                        <div>
{{--                                                                <form method="post"--}}
{{--                                                                   action="{{ route('inventory.destroy', ['inventory' => $server->id])}}">--}}
{{--                                                                @csrf--}}
{{--                                                                @method('DELETE')--}}
{{--                                                                <button class="btn btn-danger btn-xs"><i--}}
{{--                                                                        class="fa fa-trash-o"></i></button>--}}
{{--                                                            </form>--}}
                                                        </div>
                            </td>
                          </tr>
                          @foreach($server->virtualServers as $vs)
                          <tr>
													    <td>{{$loop->parent->iteration}}.{{ $loop->iteration }}</td>
                              <td>{{$vs->hostname}}</td>
                              <td>{{$vs->server->hostname}}</td>
                              <td>
                                @if ($vs->externalIp != null)
                                  {{$vs->externalIp->address}}
                                @else
                                  @if ($vs->external_ip != "")
                                    <div style="color:red">{{$vs->external_ip}}</div>
                                  @endif
                                @endif
                              </td>
                              <td>
                                @if ($vs->internalIp != null)
                                  {{$vs->internalIp->address}}
                                @else
                                  @if ($vs->internal_ip != "")
                                    <div style="color:red">{{$vs->internal_ip}}</div>
                                  @endif
                                @endif
                              </td>
													    <td>{{$vs->ram}}</td>
													    <td>{{$vs->cpu}}</td>
													    <td>{{str_replace("G","",$vs->size)}}</td>
													    <td>{{$vs->created_at}}</td>
                              <td>
                                  @if ($vs->zabbix)
                                    @if ($vs->zabbix_status == "enabled")
                                    <span class="label label-sm box-shadow-1 label-success">Enable</span>
                                    @else

                                    <span class="label label-sm box-shadow-1 label-danger">Pending</span>
                                     @endif 
                                  @else
                                    <span class="label label-sm box-shadow-1 label-danger">Disable</span>
                                  @endif
                              </td>
													    <td>{{($vs->group) ? $svs->group->name : '';}}</td>
													    <td>{{$vs->software}}</td>
                              <td>{{($server->locations) ? $server->locations->name : '';}}</td>
                              <td class="rowflex">

                                                        <div>
                                                            <a href="{{url('/inventory-virtual-servers/'.$vs->id)}}"
                                                               class="btn btn-success btn-xs">
                                                                <i class="fa fa-eye"></i>
                                                            </a>
                                                        </div>
                                                        <div>
                                                            <a href="{{url('/inventory-virtual-servers/'.$vs->id.'/edit')}}"
                                                               class="btn btn-primary btn-xs">
                                                                <i class="fa fa-pencil"></i>
                                                            </a>
                                                        </div>
                                                        <div>
{{--                                                                <form method="post"--}}
{{--                                                                   action="{{url('/inventory-virtual-servers/'.$vs->id)}}">--}}
{{--                                                                @csrf--}}
{{--                                                                @method('DELETE')--}}
{{--                                                                <button class="btn btn-danger btn-xs"><i--}}
{{--                                                                        class="fa fa-trash-o"></i></button>--}}
{{--                                                            </form>--}}
                                                        </div>
                              </td>
                            </tr>
                            @endforeach

                          @endforeach
                          @if (count($noHostServers) > 0)
                            <tr class="host_color">
                              <td class="host_color"></td>
                              <td>NO HOST</td>
                              <td></td>
                              <td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td>No host system</td>
                              <td></td>
                              <td></td>
                              <td>
                              </td>
                            </tr>
                            @foreach ($noHostServers as $ns)

                            <tr>
													    <td>0.{{ $loop->iteration }}</td>
                              <td>{{$ns->hostname}}</td>
                              <td>NO HOST</td>
                              <td>
                                @if ($ns->externalIp != null)
                                  {{$ns->externalIp->address}}
                                @else
                                  @if ($ns->external_ip != "")
                                    <div style="color:red">{{$ns->external_ip}}</div>
                                  @endif
                                @endif
                              </td>
                              <td>
                                @if ($ns->internalIp != null)
                                  {{$ns->internalIp->address}}
                                @else
                                  @if ($ns->internal_ip != "")
                                    <div style="color:red">{{$ns->internal_ip}}</div>
                                  @endif
                                @endif
                              </td>
													    <td>{{$ns->ram}}</td>
													    <td>{{$ns->cpu}}</td>
													    <td>{{str_replace("G","",$ns->size)}}</td>
													    <td>{{$ns->created_at}}</td>
                              <td>
                                  @if ($ns->zabbix)
                                    @if ($ns->zabbix_status == "enabled")
                                    <span class="label label-sm box-shadow-1 label-success">Enable</span>
                                    @else

                                    <span class="label label-sm box-shadow-1 label-danger">Pending</span>
                                     @endif 
                                  @else
                                    <span class="label label-sm box-shadow-1 label-danger">Disable</span>
                                  @endif
                              </td>
													    <td>{{($ns->groups) ? $ns->groups->name : '';}}</td>
													    <td>{{$ns->software}}</td>
                              <td></td>
                              <td class="rowflex">

                                                        <div>
                                                            <a href="{{url('/inventory-virtual-servers/'.$ns->id)}}"
                                                               class="btn btn-success btn-xs">
                                                                <i class="fa fa-eye"></i>
                                                            </a>
                                                        </div>
                                                        <div>
                                                            <a href="{{url('/inventory-virtual-servers/'.$ns->id.'/edit')}}"
                                                               class="btn btn-primary btn-xs">
                                                                <i class="fa fa-pencil"></i>
                                                            </a>
                                                        </div>
                                                        <div>
{{--                                                                <form method="post"--}}
{{--                                                                   action="{{url('/inventory-virtual-servers/'.$ns->id)}}">--}}
{{--                                                                @csrf--}}
{{--                                                                @method('DELETE')--}}
{{--                                                                <button class="btn btn-danger btn-xs"><i--}}
{{--                                                                        class="fa fa-trash-o"></i></button>--}}
{{--                                                            </form>--}}
                                                        </div>
                              </td>
                            </tr>
                            @endforeach
                          @endif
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
