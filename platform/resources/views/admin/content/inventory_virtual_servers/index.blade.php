@extends('admin.admin')

@section('content')
<!--
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">All Drivers</div>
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
                                           id="organization">
                                        <thead>
                                        <tr>
                                            <th class="center"> ID</th>
                                            <th class="center"> Organization</th>
                                            <th class="center"> Host</th>
                                            <th class="center"> Hostname</th>
                                            <th class="center"> IP</th>
                                            <th class="center"> Processor</th>
                                            <th class="center"> CPU</th>
                                            <th class="center"> RAM</th>
                                            <th class="center"> HDD</th>
                                            <th class="center"> Commision date</th>
                                            <th class="center"> Uncommision date</th>
                                            <th class="center"> Paid</th>
                                            <th class="center"> CreatedBy</th>
                                            <th class="center"> CreatedAt</th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($servers as $server)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$server->organizations->name}}</td>
                                                <td class="center">{{$server->host}}</td>
                                                <td class="center">{{$server->hostname}}</td>
                                                <td class="center">{{$server->ip}}</td>
                                                <td class="center">{{$server->processor}}</td>
                                                <td class="center">{{$server->cpu}}</td>
                                                <td class="center">{{$server->ram}}</td>
                                                <td class="center">{{$server->hdd}}</td>
                                                <td class="center">{{$server->commissioning_date}}</td>
                                                <td class="center">{{$server->uncommissioning_date}}</td>
                                                <td class="center">{{$server->is_paid}}</td>
                                                <td class="center">{{$server->created_by}}</td>
                                                <td class="center">{{\Illuminate\Support\Str::substr($server->created_at, 0, 10)}}</td>
                                                <td class="center">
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
    </div>
-->
    <!-- start header -->
<div class="page-content-wrapper" id="inventory_page2">
				<div class="page-content">
					<div class="page-bar">
						<div class="page-title-breadcrumb">
							<div class=" pull-left">
								<div class="page-title">Системы</div>
							</div>
							<ol class="breadcrumb page-breadcrumb pull-right">
								<li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
										href="index.html">Главная</a>&nbsp;<i class="fa fa-angle-right"></i>
								</li>
								<li class="active">Системы</li>
							</ol>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card card-box">
								<div class="card-head">
									<header>Azimut Labs</header>
									<div class="tools">
										<a class="fa fa-repeat btn-color box-refresh" href="javascript:;"></a>
										<a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
										<a class="t-close btn-color fa fa-times" href="javascript:;"></a>
									</div>
								</div>
								<div class="card-body ">
									<div class="table-scrollable">
										<table id="tableExport" style="width: 100%">
											<thead>
												<tr>
													<th>#</th>
													<th>Hostname</th>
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
                        @foreach($servers as $server)
                          <tr class="host_color">
													  <td class="host_color">{{ $loop->iteration }}</td>
													  <td>{{$server->hostname}}</td>
													  <td>{{$server->ip}}</td>
													  <td></td>
													  <td>{{$server->ram}}</td>
													  <td>{{$server->cpu}}</td>
													  <td>{{$server->hdd}}</td>
													  <td>{{$server->commissioning_date}}</td>
													  <td><span class="label label-sm box-shadow-1 label-success">Enable</span></td>
													  <td>Host system</td>
													  <td>{{$server->type}}</td>
                            <td>{{$server->location}}</td>
                            <td>
                                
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
                                                                <form method="post"
                                                                   action="{{ route('inventory.destroy', ['inventory' => $server->id])}}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-danger btn-xs"><i
                                                                        class="fa fa-trash-o"></i></button>
                                                            </form></div>
                            </td>
                          </tr>
                          @foreach($server->virtualServers as $vs)
                          <tr>
													    <td>{{$loop->parent->iteration}}.{{ $loop->iteration }}</td>
													    <td>{{$vs->hostname}}</td>
													    <td>{{$vs->external_ip}}</td>
													    <td>{{$vs->internal_ip}}</td>
													    <td>{{$vs->ram}}</td>
													    <td>{{$vs->cpu}}</td>
													    <td>{{$vs->size}}</td>
													    <td>{{$vs->created_at}}</td>
													    <td><span class="label label-sm box-shadow-1 label-success">Enable</span></td>
													    <td>{{$vs->group}}</td>
													    <td>{{$vs->software}}</td>
                              <td>{{$server->location}}</td>
                              <td>
                                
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
                                                                <form method="post"
                                                                   action="{{ route('inventory.destroy', ['inventory' => $vs->id])}}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-danger btn-xs"><i
                                                                        class="fa fa-trash-o"></i></button>
                                                            </form></div>
                              </td>
                            </tr>
                            @endforeach
                          
                                      <!--<tr class="odd gradeX">
                                               <td class="center sorting_asc_disabled">{{$server->organizations->name}}</td>
                                                <td class="center">{{$server->host}}</td>
                                                <td class="center">{{$server->hostname}}</td>
                                                <td class="center">{{$server->ip}}</td>
                                                <td class="center">{{$server->processor}}</td>
                                                <td class="center">{{$server->cpu}}</td>
                                                <td class="center">{{$server->ram}}</td>
                                                <td class="center">{{$server->hdd}}</td>
                                                <td class="center">{{$server->commissioning_date}}</td>
                                                <td class="center">{{$server->uncommissioning_date}}</td>
                                                <td class="center">{{$server->is_paid}}</td>
                                                <td class="center">{{$server->created_by}}</td>
                                                <td class="center">{{\Illuminate\Support\Str::substr($server->created_at, 0, 10)}}</td>
                                                <td class="center">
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
                                            </tr> -->
                        @endforeach
                        <!--
                        <tr class="host_color">
													<td class="host_color">1</td>
													<td>pds01.alabs.kz</td>
													<td>185.35.223.100</td>
													<td>192.168.120.4</td>
													<td>20</td>
													<td>10</td>
													<td>1500 + 500</td>
													<td>02.05.2021</td>
													<td><span class="label label-sm box-shadow-1 label-success">Enable</span></td>
													<td>Host system</td>
													<td>Proxmox</td>
													<td>PS</td>
												</tr>
												<tr>
													<td>1.1</td>
													<td>lb01.alabs.kz</td>
													<td>185.35.223.100</td>
													<td>192.168.120.4</td>
													<td>2</td>
													<td>1</td>
													<td>50</td>
													<td>02.05.2021</td>
													<td><span class="label label-sm box-shadow-1 label-success">Enable</span></td>
													<td>Load Balaner</td>
													<td>https://jira.alabs.team; https://git.alabs.team;</td>
													<td>PS</td>
												</tr>
												<tr>
													<td>1.2</td>
													<td>runner01.alabs.kz</td>
													<td>-</td>
													<td>192.168.120.2</td>
													<td>6</td>
													<td>2</td>
													<td>50</td>
													<td>02.05.2021</td>
													<td><span class="label label-sm box-shadow-1 label-warning">Pending</span></td>
													<td>СI/CD</td>
													<td>Gitlab-ci runner</td>
													<td>PS</td>

												</tr>
												<tr>
												  <td>1.3</td>
												  <td>zproxy.alabs.kz</td>
												  <td>185.35.223.101</td>
												  <td>192.168.120.5</td>
												  <td>2</td>
												  <td>1</td>
												  <td>20</td>
												  <td>02.05.1991</td>
													<td><span class="label label-sm box-shadow-1 label-warning">Pending</span></td>
												  <td>Monitoring</td>
												  <td>Zabbix proxy, infrastucture monitoring</td>
													<td>PS</td>
												</tr>
												<tr>
												  <td>1.4</td>
												  <td>jira.alabs.space</td>
												  <td>-</td>
												  <td>192.168.120.8</td>
												  <td>16</td>
												  <td>4</td>
												  <td>50 + 185</td>
												  <td>02.05.2001</td>
													<td><span class="label label-sm box-shadow-1 label-warning">Pending</span></td>
												  <td>Ticket system</td>
												  <td>Jira, Confluence</td>
													<td>PS</td>
												</tr>
												<tr class="host_color">
													<td class="host_color">2</td>
													<td>pds01.alabs.kz</td>
													<td>185.35.223.100</td>
													<td>192.168.120.4</td>
													<td>20</td>
													<td>10</td>
													<td>1500 + 500</td>
													<td>02.05.2021</td>
													<td><span class="label label-sm box-shadow-1 label-success">Enable</span></td>
													<td>Host system</td>
													<td>Proxmox</td>
													<td>PS</td>
												</tr>
												<tr>
													<td>2.1</td>
													<td>lb01.alabs.kz</td>
													<td>185.35.223.100</td>
													<td>192.168.120.4</td>
													<td>2</td>
													<td>1</td>
													<td>50</td>
													<td>02.05.2021</td>
													<td><span class="label label-sm box-shadow-1 label-success">Enable</span></td>
													<td>Load Balaner</td>
													<td>https://jira.alabs.team; https://git.alabs.team;</td>
													<td>PS</td>
												</tr>
												<tr>
													<td>2.2</td>
													<td>runner01.alabs.kz</td>
													<td>-</td>
													<td>192.168.120.2</td>
													<td>6</td>
													<td>2</td>
													<td>50</td>
													<td>02.05.2021</td>
													<td><span class="label label-sm box-shadow-1 label-warning">Pending</span></td>
													<td>СI/CD</td>
													<td>Gitlab-ci runner</td>
													<td>PS</td>
												</tr>
												<tr>
												  <td>2.3</td>
												  <td>zproxy.alabs.kz</td>
												  <td>185.35.223.101</td>
												  <td>192.168.120.5</td>
												  <td>2</td>
												  <td>1</td>
												  <td>20</td>
												  <td>02.05.1991</td>
													<td><span class="label label-sm box-shadow-1 label-warning">Pending</span></td>
												  <td>Monitoring</td>
												  <td>Zabbix proxy, infrastucture monitoring</td>
													<td>PS</td>
												</tr>
												<tr>
												  <td>2.4</td>
												  <td>jira.alabs.space</td>
												  <td>-</td>
												  <td>192.168.120.8</td>
												  <td>16</td>
												  <td>4</td>
												  <td>50 + 185</td>
												  <td>02.05.2001</td>
													<td><span class="label label-sm box-shadow-1 label-warning">Pending</span></td>
												  <td>Ticket system</td>
												  <td>Jira, Confluence</td>
													<td>PS</td>
												</tr> -->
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
