@extends('admin.admin')

@section('content')
				<div class="page-content">
					<div class="page-bar">
						<div class="page-title-breadcrumb">
							<div class=" pull-left">
								<div class="page-title">Clients</div>
							</div>
							<ol class="breadcrumb page-breadcrumb pull-right">
								<li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
										href="/">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
								</li>
								<li class="active">Clients</li>
							</ol>
						</div>
          </div>
					<!-- start widget -->
          <div class="row">
            @php
              $invertCheck = true;
              $previousIteration = 1;
            @endphp
            @foreach($organizations as $organization)
                <a class="col-lg-3 col-md-6 col-sm-12 col-12" href="{{url('/inventory?organization_id='.$organization->id.'')}}">
                    <div class="card 
                          bg-b-white
                    ">
                        <div class="panel-body">
                            <h3>{{$organization->name}}</h3>
                            @php
                              $utilization = $organization->utilization();
                              $widthRamBar = $utilization['ram'];
                              $colorRam = 'green';
                              if ($widthRamBar > 100) {
                                  $widthRamBar = 100;
                              }
                              if ($utilization['ram'] > 50 && $utilization['ram'] < 90) {
                                  $colorRam = 'orange';
                              }
                              if ($utilization['ram'] > 90) {
                                  $colorRam = 'danger';
                              }
                              
                              $widthHDDBar = $utilization['hdd'];
                              $colorHdd = 'green';
                              if ($widthHDDBar > 100) {
                                  $widthHDDBar = 100;
                              }
                              if ($utilization['hdd'] > 50 && $utilization['hdd'] < 90) {
                                  $colorHdd = 'orange';
                              }
                              if ($utilization['hdd'] > 90) {
                                  $colorHdd = 'danger';
                              }
                            @endphp
                            <div class="progressbar-xs progress box-shadow-1">
                                <div class="progress-bar progress-bar-{{$colorRam}}" role="progressbar"
                                     aria-valuenow="{{$utilization['ram']}}" aria-valuemin="0" aria-valuemax="100"
                                     style="width: {{$widthRamBar}}%;"></div>
                            </div>
                            <span class="text-small margin-top-10 full-width">RAM utilization {{$utilization['ram']}}%</span>
                            <!--<br/><br/> 
                            <div class="progressbar-xs progress box-shadow-1">
                                <div class="progress-bar progress-bar-{{$colorHdd}}" role="progressbar"
                                     aria-valuenow="{{$utilization['hdd']}}" aria-valuemin="0" aria-valuemax="100"
                                     style="width: {{$widthHDDBar}}%;"></div>
                            </div>
                            <span class="text-small margin-top-10 full-width">HDD utilization {{$utilization['hdd']}}%</span> -->
                        </div>
                    </div>
                </a>
                @endforeach


						<!--<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card bg-b-orange">
								<div class="panel-body">
									<h3>INFIN-IT</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-green" role="progressbar"
											aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"
											style="width: 35%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 35%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card">
								<div class="panel-body">
									<h3>RELOG</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-orange" role="progressbar"
											aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"
											style="width: 75%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 75%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card  bg-b-orange">
								<div class="panel-body">
									<h3>AZIMUT LABS</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-danger" role="progressbar"
											aria-valuenow="52" aria-valuemin="0" aria-valuemax="100"
											style="width: 92%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 92%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card">
								<div class="panel-body">
									<h3>IOKA</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-green" role="progressbar"
											aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"
											style="width: 10%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 10%</span>
								</div>
							</div>
						</a>
					</div>
          <div class="row">

						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card">
								<div class="panel-body">
									<h3>INFIN-IT</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-green" role="progressbar"
											aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"
											style="width: 35%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 35%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card  bg-b-orange">
								<div class="panel-body">
									<h3>RELOG</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-orange" role="progressbar"
											aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"
											style="width: 75%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 75%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card">
								<div class="panel-body">
									<h3>AZIMUT LABS</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-danger" role="progressbar"
											aria-valuenow="52" aria-valuemin="0" aria-valuemax="100"
											style="width: 92%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 92%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card  bg-b-orange">
								<div class="panel-body">
									<h3>IOKA</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-green" role="progressbar"
											aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"
											style="width: 10%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 10%</span>
								</div>
							</div>
						</a>-->
					</div>
          <!--
          <div class="row">
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card  bg-b-orange">
								<div class="panel-body">
									<h3>INFIN-IT</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-green" role="progressbar"
											aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"
											style="width: 35%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 35%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card">
								<div class="panel-body">
									<h3>RELOG</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-orange" role="progressbar"
											aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"
											style="width: 75%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 75%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card  bg-b-orange">
								<div class="panel-body">
									<h3>AZIMUT LABS</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-danger" role="progressbar"
											aria-valuenow="52" aria-valuemin="0" aria-valuemax="100"
											style="width: 92%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 92%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card">
								<div class="panel-body">
									<h3>IOKA</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-green" role="progressbar"
											aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"
											style="width: 10%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 10%</span>
								</div>
							</div>
						</a>
					</div>
					<div class="row">
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card">
								<div class="panel-body">
									<h3>INFIN-IT</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-green" role="progressbar"
											aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"
											style="width: 35%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 35%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card  bg-b-orange">
								<div class="panel-body">
									<h3>RELOG</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-orange" role="progressbar"
											aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"
											style="width: 75%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 75%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card">
								<div class="panel-body">
									<h3>AZIMUT LABS</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-danger" role="progressbar"
											aria-valuenow="52" aria-valuemin="0" aria-valuemax="100"
											style="width: 92%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 92%</span>
								</div>
							</div>
						</a>
						<a class="col-lg-3 col-md-6 col-sm-12 col-12" href="inventory_page2.html">
							<div class="card  bg-b-orange">
								<div class="panel-body">
									<h3>IOKA</h3>
									<div class="progressbar-xs progress box-shadow-1">
										<div class="progress-bar progress-bar-green" role="progressbar"
											aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"
											style="width: 10%;"></div>
									</div>
									<span class="text-small margin-top-10 full-width">Утилизация 10%</span>
								</div>
							</div>
						</a>
					</div>-->
					<!-- end widget -->
				</div>
			</div>



    <!-- start header -->
@stop
