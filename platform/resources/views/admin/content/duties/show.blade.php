@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">График дежурство команды: {{$team->name}}</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{ route('duties.index') }}">Дежурство</a>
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
                                <div id='calendar'></div>
                                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                                     aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Выбирать дежура</h5>
                                                <button type="button" class="close-modal" data-dismiss="modal"
                                                        aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <select class="form-control form-control-lg user-id" name="user_id">
                                                    <option value="">Выбирайте дежура</option>
                                                    @foreach($users as $user)
                                                        <option
                                                            value="{{ $user->id }}">{{ $user->getFullName() }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit"
                                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink save-event">Сохранить</button>
                                                <button type="button"
                                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default close-modal">Отмена</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <script>
                                    $(document).ready(function () {

                                        var SITEURL = "{{ url('/') }}";

                                        $.ajaxSetup({
                                            headers: {
                                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                            }
                                        });

                                        $(".close-modal").on('click',function (){
                                            $("#exampleModal").modal('hide');
                                        });

                                        var calendar = $('#calendar').fullCalendar({
                                            editable: true,
                                            events: SITEURL + "/duty-calendar?team_id={{$team->id}}",
                                            displayEventTime: false,
                                            editable: true,
                                            eventRender: function (event, element, view) {
                                                if (event.allDay === 'true') {
                                                    event.allDay = true;
                                                } else {
                                                    event.allDay = false;
                                                }
                                            },
                                            selectable: true,
                                            selectHelper: true,
                                            select: function (start, end, allDay) {
                                                let user_id = null, startDate = start, endDate = end;
                                                $("#exampleModal").modal('show');

                                                $(".save-event").off("click").click(function () {
                                                    user_id = $("select[name='user_id']").val()
                                                    if ((new RegExp("^\\d$").test(user_id))) {
                                                        var start = $.fullCalendar.formatDate(startDate, "Y-MM-DD");
                                                        var end = $.fullCalendar.formatDate(endDate, "Y-MM-DD");
                                                        $.ajax({
                                                            url: SITEURL + "/duty-calendar-ajax?team_id={{$team->id}}",
                                                            data: {
                                                                user_id: user_id,
                                                                start: start,
                                                                end: end,
                                                                type: 'add'
                                                            },
                                                            type: "POST",
                                                            success: function (data) {
                                                                displayMessage("Duty successfully created.");
                                                                calendar.fullCalendar('renderEvent',
                                                                    {
                                                                        id: data.id,
                                                                        title: data.title,
                                                                        start: start,
                                                                        end: end,
                                                                        allDay: allDay
                                                                    }, true);
                                                                $("#exampleModal").modal('hide');
                                                                calendar.fullCalendar('unselect');
                                                            }
                                                        });
                                                    } else {
                                                        alert("You selected not user value!");
                                                    }
                                                });
                                            },
                                            eventDrop: function (event, delta) {
                                                var start = $.fullCalendar.formatDate(event.start, "Y-MM-DD");
                                                var end = $.fullCalendar.formatDate(event.end, "Y-MM-DD");

                                                $.ajax({
                                                    url: SITEURL + '/duty-calendar-ajax',
                                                    data: {
                                                        title: event.title,
                                                        start: start,
                                                        end: end,
                                                        id: event.id,
                                                        type: 'update'
                                                    },
                                                    type: "POST",
                                                    success: function (response) {
                                                        displayMessage("Duty successfully updated.");
                                                    }
                                                });
                                            },
                                            eventClick: function (event) {
                                                var deleteMsg = confirm("Do you really want to delete?");
                                                if (deleteMsg) {
                                                    $.ajax({
                                                        type: "POST",
                                                        url: SITEURL + '/duty-calendar-ajax',
                                                        data: {
                                                            id: event.id,
                                                            type: 'delete'
                                                        },
                                                        success: function (response) {
                                                            calendar.fullCalendar('removeEvents', event.id);
                                                            displayMessage("Duty successfully deleted.");
                                                        }
                                                    });
                                                }
                                            }

                                        });

                                    });

                                    function displayMessage(message) {
                                        //toastr.success(message, 'Notification');
                                        toastr.success(message);
                                    }

                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


