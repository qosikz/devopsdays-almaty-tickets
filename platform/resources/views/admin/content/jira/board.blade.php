@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">SD board</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{url('server-groups')}}">Board</a>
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
                                <div id="loadingScreen">
                                    <div class="loader"></div>
                                </div>
                                <div class="controls p-3">
                                    <form class="form-inline">
                                        {{--<label for="titleInput">Title:</label>
                                        <input class="form-control form-control-sm" type="text" name="title"
                                               id="titleInput" autocomplete="off">
                                        <label for="descriptionInput">Description:</label>
                                        <input class="form-control form-control-sm" type="text" name="description"
                                               id="descriptionInput" autocomplete="off">--}}
                                        <button class="btn btn-dark" id="add">Add</button>
                                        {{--<button class="btn btn-danger mx-2" id="deleteAll">Delete All</button>
                                        <button class="btn" id="theme-btn">
                                            Dark/Light
                                        </button>--}}
                                    </form>
                                </div>
                                <div class="controls">
                                    <ul class="board-column-header">
                                        <li class="board-column">
                                            <div class="board-column-content">
                                                <h6>Open</h6>
                                            </div>
                                        </li>
                                        <li class="board-column">
                                            <div class="board-column-content">
                                                <h6>In Progress</h6>
                                            </div>
                                        </li>
                                        <li class="board-column">
                                            <div class="board-column-content">
                                                <h6>Done(In prod)</h6>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                @foreach($organizations as $key => $organization)
                                    <div class="issue">
                                        <div class="issue_title">
                                            <div class="issue_label">
                                            </div>
                                            <span>{{\Illuminate\Support\Str::ucfirst($key)}}</span>
                                            <span>{{$organization['count']}} issues</span>
                                        </div>
                                        <div class="boards overflow-auto p-0" id="boardsContainer">
                                            @foreach($organization as $key => $issues)
                                                @if(!is_array($issues))
                                                    @continue
                                                @endif
                                            <div class="board">
                                                <div class="dropzone" id="{{$colors[$key]}}">
                                                @foreach($issues as $issue)
                                                        <div id={{$colors[$key]}} class="kanbanCard {{$colors[$key]}}" draggable="true">
                                                            <div class="content">
                                                                <h4 class="title">{{$issue->key}}</h4>
                                                                <p class="description" data-id="{{$issue->id}}">{{$issue->fields->summary}}</p>
                                                            </div>
                                                            {{--<form class="row mx-auto justify-content-between">
                                                    <span id="span-4" onclick="togglePriority(event)" class="material-icons priority is-priority}">
                                                        star
                                                    </span>
                                                                <button class="invisibleBtn">
                                                        <span class="material-icons delete" onclick="deleteCard(4)">
                                                            remove_circle
                                                        </span>
                                                                </button>
                                                            </form>--}}
                                                        </div>
                                                @endforeach
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        if (typeof module === 'object') {
            window.module = module;
            module        = undefined;
        }
    </script>
    <script src="{{ URL::to('/') }}/assets/js/kanban/script.js" defer></script>
    <script src="{{ URL::to('/') }}/assets/js/kanban/web.min.js" defer></script>
    <script>if (window.module) module = window.module;</script>
@stop
