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
					<div class="row">
						<div class="col-md-12">
							<div class="card card-box">
								<div class="card-head">
                  <header>Host: {{$server->hostname}}</header>
									<div class="tools">
									</div>
								</div>
								<div class="card-body ">
									<div class="table-scrollable">
										<table id="tableExport" style="width: 100%">
											<thead>
												<tr>
													<th>#</th>
                          <th>Hostname</th>
                          <th>Server</th>
													<th>External IP</th>
													<th>Internal IP</th>
													<th>RAM (Gb)</th>
													<th>CPU (Cores)</th>
													<th>DISK (Gb)</th>
													<th>Date start</th>
													<th>Monitoring</th>
													<th>Group</th>
													<th>Description</th>
                          <th>Location</th>
                          <th></th>
												</tr>
											</thead>
											<tbody>
                          @foreach($server->virtualServers as $vs)
                          <tr>
													    <td>{{ $loop->iteration }}</td>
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
                                    <span class="label label-sm box-shadow-1 label-success">Enable</span>
                                  @else 
                                    <span class="label label-sm box-shadow-1 label-danger">Disable</span>
                                  @endif
                              </td>
													    <td>{{$vs->group}}</td>
													    <td>{{$vs->software}}</td>
                              <td>{{$server->location}}</td>
                              <td>
                                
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
                                                                <form method="post"
                                                                   action="{{url('/inventory-virtual-servers/'.$vs->id)}}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-danger btn-xs"><i
                                                                        class="fa fa-trash-o"></i></button>
                                                            </form></div>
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
@stop
