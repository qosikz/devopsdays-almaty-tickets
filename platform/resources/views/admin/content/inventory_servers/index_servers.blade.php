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
                  <header>All servers</header>
									<div class="tools">
									</div>
								</div>
								<div class="card-body ">
									<div class="table-scrollable">
										<table id="tableExport" class="resp-tab" style="width: 100%">
											<thead  class=namebold>
												<tr>
													<th>#</th>
                          <th>Hostname</th>
                          <th>Server</th>
													<th>External IP</th>
													<th>Internal IP</th>
													<th>Utilization</th>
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
                        @foreach($servers as $server)
                          <tr>
													  <td>{{ $loop->iteration }}</td>
                            <td><a href="{{url('/inventory/'.$server->id.'/vms')}}">{{$server->hostname}}</a></td>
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
                            <td>
                                <div
                                    @if ($server->utilization() >= 90)
                                      style="color:red"
                                    @endif
                                    >{{$server->utilization()}}%</div>
                            </td>
													  <td>{{$server->ram}}</td>
													  <td>{{$server->cpu}}</td>
													  <td>{{$server->hdd}}</td>
													  <td>{{$server->commissioning_date}}</td>
													  <td><span class="label label-sm box-shadow-1 label-success">Enable</span></td>
													  <td>Host system</td>
													  <td>{{$server->type}}</td>
                            <td>{{($server->locations) ? $server->locations->name : '';}}</td>
                            <td  class="rowflex">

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
