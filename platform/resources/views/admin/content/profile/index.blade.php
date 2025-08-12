@extends('admin.admin')
@section('content')
    <!-- start page content -->
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Профиль</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="index.html">Главная</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Профиль</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <!-- BEGIN PROFILE SIDEBAR -->
                <div class="profile-sidebar">
                    <div class="card card-topline-red">
                        <div class="card-body no-padding height-9">
                            <div class="row">
                                <div class="profile-userpic">
                                    <img
                                        src="{{(auth()->user() && auth()->user()->photo) ? asset('storage/'.auth()->user()->photo) : '../../assets/img/driver.jpg'}}"
                                        class="img-responsive" alt="">
                                </div>
                            </div>
                            <div class="profile-usertitle">
                                <div
                                    class="profile-usertitle-name"> {{(auth()->user() && auth()->user()->full_name) ? auth()->user()->full_name : ''}} </div>
                                <div class="profile-usertitle-job">
                                    Level: {{(auth()->user() && auth()->user()->position) ? auth()->user()->position : ''}}</div>
                            </div>
                            <div class="profile-userbuttons">
                                <a href="{{(auth()->user() && auth()->user()->link_linkedin) ? auth()->user()->link_linkedin : ''}}"
                                   role="button" target="_blank"
                                   class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-circle btn-primary">
                                    LinkedIn
                                </a>
                                <a href="{{(auth()->user() && auth()->user()->link_telegram) ? auth()->user()->link_telegram : ''}}"
                                   role="button" target="_blank"
                                   class="btn btn-primary mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-circle btn-info">
                                    Telegram
                                </a>
                                <a href="{{(auth()->user() && auth()->user()->phone) ? auth()->user()->phone : ''}}"
                                   role="button" target="_blank"
                                   class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-circle btn-success">
                                    Mobile
                                </a>
                            </div>
                            <!-- END SIDEBAR BUTTONS -->
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-head card-topline-red">
                            <header>Статус</header>
                        </div>
                        <div class="card-body no-padding height-9">
                            <div class="profile-desc">
                                We provide 24×7x365 production maintenance and developers assistance.
                            </div>
                            <ul class="list-group list-group-unbordered">

                                <li class="list-group-item">
                                    <b>Образования</b>
                                    <div
                                        class="profile-desc-item pull-right">{{(auth()->user() && auth()->user()->education) ? auth()->user()->education : ''}}</div>
                                </li>
                                <li class="list-group-item">
                                    <b>Уровень</b>
                                    <div
                                        class="profile-desc-item pull-right">{{(auth()->user() && auth()->user()->position) ? auth()->user()->position : ''}}</div>
                                </li>
                            </ul>
                            <div class="row list-separated profile-stat">
                                <div class="col-md-4 col-sm-4 col-6">
                                    <div class="uppercase profile-stat-title"> 37</div>
                                    <div class="uppercase profile-stat-text"> Систем</div>
                                </div>
                                <div class="col-md-4 col-sm-4 col-6">
                                    <div class="uppercase profile-stat-title"> 51</div>
                                    <div class="uppercase profile-stat-text"> Задач</div>
                                </div>
                                <div class="col-md-4 col-sm-4 col-6">
                                    <div class="uppercase profile-stat-title"> 61</div>
                                    <div class="uppercase profile-stat-text"> Часов</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-head card-topline-red">
                            <header>Опыт</header>
                        </div>
                        <div class="card-body no-padding height-9">
                            <div class="work-monitor work-progress">
                                @if((auth()->user() && auth()->user()->technologies))
                                    @foreach(auth()->user()->technologies as $technology)
                                        <div class="states">
                                            <div class="info">
                                                <div class="desc pull-left">{{$technology->name}}</div>
                                                <div class="percent pull-right">{{$technology->level}}</div>
                                            </div>
                                            <div class="progress progress-xs">
                                                <div
                                                    class="progress-bar progress-bar-danger progress-bar-striped active"
                                                    role="progressbar" aria-valuenow="{{$technology->level}}"
                                                    aria-valuemin="0"
                                                    aria-valuemax="100" style="width: {{$technology->level}}%">
                                                    <span class="sr-only">{{$technology->level}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END BEGIN PROFILE SIDEBAR -->
                <!-- BEGIN PROFILE CONTENT -->
                <div class="profile-content">
                    <div class="row">
                        <div class="profile-tab-box">
                            <div class="p-l-20">
                                <ul class="nav ">
                                    <li class="nav-item tab-all"><a class="nav-link active show"
                                                                    href="#tab1" data-bs-toggle="tab">Профиль</a>
                                    </li>
                                    <li class="nav-item tab-all p-l-20">
                                        <a class="nav-link" href="{{route('edit.profile')}}">Изменить</a>
                                    </li>
                                    <li class="nav-item tab-all p-l-20"><a class="nav-link" href="#tab3"
                                                                           data-bs-toggle="tab">Настройки</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="white-box">
                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div class="tab-pane active fontawesome-demo" id="tab1">
                                    <div id="biography">
                                        <div class="row">
                                            <div class="col-md-3 col-6 b-r"><strong>ФИО</strong>
                                                <br>
                                                <p class="text-muted">{{(auth()->user() && auth()->user()->full_name) ? auth()->user()->full_name : ''}}</p>
                                            </div>
                                            <div class="col-md-3 col-6 b-r"><strong>Телефон</strong>
                                                <br>
                                                <p class="text-muted">{{(auth()->user() && auth()->user()->phone) ? auth()->user()->phone : ''}}</p>
                                            </div>
                                            <div class="col-md-3 col-6 b-r"><strong>E-mail</strong>
                                                <br>
                                                <p class="text-muted">{{(auth()->user() && auth()->user()->email) ? auth()->user()->email : ''}}</p>
                                            </div>
                                            <div class="col-md-3 col-6"><strong>Локация</strong>
                                                <br>
                                                <p class="text-muted">{{(auth()->user() && auth()->user()->location) ? auth()->user()->location : ''}}</p>
                                            </div>
                                        </div>
                                        <section id="cd-timeline" class="cd-container">
                                            @if(auth()->user() && auth()->user()->workExperiencies)
                                                @foreach(auth()->user()->workExperiencies as $workExperiency)
                                                    <div class="cd-timeline-block">
                                                        <div
                                                            class="cd-timeline-img {{$loop->iteration % 2 ==1 ? 'cd-picture':'cd-movie'}}">
                                                            <span class="date">{{$workExperiency->year}}</span>
                                                        </div> <!-- cd-timeline-img -->
                                                        <div class="cd-timeline-content">
                                                            <h3>{{$workExperiency->position}}</h3>
                                                            <i>{{$workExperiency->place}}</i>
                                                            <p>{{$workExperiency->description}}</p>

                                                        </div> <!-- cd-timeline-content -->
                                                    </div> <!-- cd-timeline-block -->
                                                    <!-- cd-timeline-block -->
                                                @endforeach
                                            @endif
                                        </section> <!-- cd-timeline -->

                                    </div>
                                </div>
                                <div class="tab-pane" id="tab2">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="full-width p-l-20">
                                                <div class="panel">
                                                    <form>
                                                                                                                                        <textarea
                                                                                                                                            class="form-control p-text-area"
                                                                                                                                            rows="4"
                                                                                                                                            placeholder="Whats in your mind today?"></textarea>
                                                    </form>
                                                    <footer class="panel-footer">
                                                        <button
                                                            class="btn btn-post pull-right">Post
                                                        </button>
                                                        <ul class="nav nav-pills p-option">
                                                            <li>
                                                                <a href="#"><i class="fa fa-user"></i></a>
                                                            </li>
                                                            <li>
                                                                <a href="#"><i class="fa fa-camera"></i></a>
                                                            </li>
                                                            <li>
                                                                <a href="#"><i
                                                                        class="fa  fa-location-arrow"></i></a>
                                                            </li>
                                                            <li>
                                                                <a href="#"><i class="fa fa-meh-o"></i></a>
                                                            </li>
                                                        </ul>
                                                    </footer>
                                                </div>
                                            </div>
                                            <div class="full-width p-l-20">
                                                <ul class="activity-list">
                                                    <li>
                                                        <div class="avatar">
                                                            <img src="../../assets/img/user/user1.jpg"
                                                                 alt=""/>
                                                        </div>
                                                        <div class="activity-desk">
                                                            <h5><a href="#">Rajesh</a> <span>Uploaded 3 new
                                                                                                                                                                photos</span>
                                                            </h5>
                                                            <p class="text-muted">7 minutes ago near Alaska,
                                                                USA</p>
                                                            <div class="album">
                                                                <a href="#">
                                                                    <img alt=""
                                                                         src="../../assets/img/mega-img1.jpg">
                                                                </a>
                                                                <a href="#">
                                                                    <img alt=""
                                                                         src="../../assets/img/mega-img2.jpg">
                                                                </a>
                                                                <a href="#">
                                                                    <img alt=""
                                                                         src="../../assets/img/mega-img3.jpg">
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="avatar">
                                                            <img src="../../assets/img/user/user3.jpg"
                                                                 alt=""/>
                                                        </div>
                                                        <div class="activity-desk">
                                                            <h5><a href="#">John Doe</a> <span>attended a
                                                                                                                                                                meeting with</span>
                                                                <a href="#">Lina Smith.</a></h5>
                                                            <p class="text-muted">2 days ago near Alaska,
                                                                USA</p>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="avatar">
                                                            <img src="../../assets/img/user/user4.jpg"
                                                                 alt=""/>
                                                        </div>
                                                        <div class="activity-desk">
                                                            <h5><a href="#">Kehn Anderson</a>
                                                                <span>completed the task “wireframe design”
                                                                                                                                                                within the dead line</span>
                                                            </h5>
                                                            <p class="text-muted">4 days ago near Alaska,
                                                                USA</p>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="avatar">
                                                            <img src="../../assets/img/user/user5.jpg"
                                                                 alt=""/>
                                                        </div>
                                                        <div class="activity-desk">
                                                            <h5><a href="#">Jacob Ryan</a> <span>was absent
                                                                                                                                                                office due to sickness</span>
                                                            </h5>
                                                            <p class="text-muted">4 days ago near Alaska,
                                                                USA</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                                <div class="post-box"> <span
                                                        class="text-muted text-small"><i
                                                            class="fa fa-clock-o" aria-hidden="true"></i> 13
                                                                                                                                        minutes ago</span>
                                                    <div class="post-img"><img
                                                            src="../../assets/img/slider/fullimage1.jpg"
                                                            class="img-responsive" alt=""></div>
                                                    <div>
                                                        <h4 class="">Lorem Ipsum is simply dummy text of the
                                                            printing</h4>
                                                        <p>Lorem Ipsum is simply dummy text of the printing
                                                            and typesetting industry. Lorem Ipsum has been
                                                            the industry's standard dummy text ever since
                                                            the 1500s, </p>
                                                        <p><a href=""
                                                              class="btn btn-raised btn-info btn-sm"><i
                                                                    class="fa fa-heart-o"
                                                                    aria-hidden="true"></i> Like (5) </a> <a
                                                                href=""
                                                                class="btn btn-raised bg-soundcloud btn-sm"><i
                                                                    class="zmdi zmdi-long-arrow-return"></i>
                                                                Reply</a></p>
                                                    </div>
                                                </div>
                                                <div class="post-box"> <span
                                                        class="text-muted text-small"><i
                                                            class="fa fa-clock-o" aria-hidden="true"></i> 37
                                                                                                                                        minutes ago</span>
                                                    <div class="post-img"><img
                                                            src="../../assets/img/slider/fullimage2.jpg"
                                                            class="img-responsive" alt=""></div>
                                                    <div>
                                                        <h4 class="">Lorem Ipsum is simply dummy text of the
                                                            printing</h4>
                                                        <p>Lorem Ipsum is simply dummy text of the printing
                                                            and typesetting industry. Lorem Ipsum has been
                                                            the industry's standard dummy text ever since
                                                            the 1500s, </p>
                                                        <p><a href=""
                                                              class="btn btn-raised btn-info btn-sm"><i
                                                                    class="fa fa-heart-o"
                                                                    aria-hidden="true"></i> Like (5) </a> <a
                                                                href=""
                                                                class="btn btn-raised bg-soundcloud btn-sm"><i
                                                                    class="zmdi zmdi-long-arrow-return"></i>
                                                                Reply</a></p>
                                                    </div>
                                                </div>
                                                <div class="post-box"> <span
                                                        class="text-muted text-small"><i
                                                            class="fa fa-clock-o" aria-hidden="true"></i> 53
                                                                                                                                        minutes ago</span>
                                                    <div class="post-img"><img
                                                            src="../../assets/img/slider/fullimage3.jpg"
                                                            class="img-responsive" alt=""></div>
                                                    <div>
                                                        <h4 class="">Lorem Ipsum is simply dummy text of the
                                                            printing</h4>
                                                        <p>Lorem Ipsum is simply dummy text of the printing
                                                            and typesetting industry. Lorem Ipsum has been
                                                            the industry's standard dummy text ever since
                                                            the 1500s, </p>
                                                        <p><a href=""
                                                              class="btn btn-raised btn-info btn-sm"><i
                                                                    class="fa fa-heart-o"
                                                                    aria-hidden="true"></i> Like (5) </a> <a
                                                                href=""
                                                                class="btn btn-raised bg-soundcloud btn-sm"><i
                                                                    class="zmdi zmdi-long-arrow-return"></i>
                                                                Reply</a></p>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 p-t-20 text-center">
                                                    <button type="button"
                                                            class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-info">
                                                        Load
                                                        More
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="tab3">
                                    <div class="row">
                                        <div class="col-md-12 col-sm-12">
                                            <div class="card-head">
                                                <header>Изменить пароль</header>
                                                <button id="panel-button2"
                                                        class="mdl-button mdl-js-button mdl-button--icon pull-right"
                                                        data-upgraded=",MaterialButton">
                                                    <i class="material-icons">more_vert</i>
                                                </button>
                                                <ul class="mdl-menu mdl-menu--bottom-right mdl-js-menu mdl-js-ripple-effect"
                                                    data-mdl-for="panel-button2">
                                                    <li class="mdl-menu__item"><i
                                                            class="material-icons">assistant_photo</i>Action
                                                    </li>
                                                    <li class="mdl-menu__item"><i
                                                            class="material-icons">print</i>Another action
                                                    </li>
                                                    <li class="mdl-menu__item"><i
                                                            class="material-icons">favorite</i>Something
                                                        else here
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="card-body " id="bar-parent1">
                                                <form method="post" action="{{route('update.password')}}">
                                                    @csrf
                                                    @method('PUT')
                                                    @if ($errors->any())
                                                        <div class="alert alert-danger">
                                                            <strong>Whoops!</strong> There were some problems with your
                                                            input.<br><br>
                                                            <ul>
                                                                @foreach ($errors->all() as $error)
                                                                    <li>{{ $error }}</li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                    <div class="form-group">
                                                        <label for="simpleFormPassword">Текущий пароль</label>
                                                        <input type="password" class="form-control"
                                                               id="current_password"
                                                               name="current_password"
                                                               placeholder="Текущий пароль">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="simpleFormPassword">Новый пароль</label>
                                                        <input type="password" class="form-control"
                                                               id="new_password"
                                                               name="new_password"
                                                               placeholder="Новый пароль">
                                                    </div>
                                                    <button type="submit"
                                                            class="btn btn-primary">Изменить
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END PROFILE CONTENT -->
            </div>
        </div>
    </div>
    <!-- end page content -->
@endsection
