@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Edit virtual server</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/inventory?organization_id=' . $server['organization_id'])}}">Inventory</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Edit virtual server</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Edit virtual server</header>
                    </div>
                    <form method="post" action="{{url('/inventory-virtual-servers/'.$server['id'])}}">
                        @csrf
                        @method('PUT')
                        <div class="card-body row">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @csrf
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" id="txtLName"
                                           name="hostname" value="{{$server['hostname']}}" {{$disabled}}>
                                    <label class="mdl-textfield__label">Hostname</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="external_ip_id" class="mdl-textfield__input">
                                            <option value="">-</option>
                                        @foreach ($server->organizations->ipAddresses as $value)
                                            <option value="{{ $value->id }}"
                                            @if ($value->id == $server['external_ip_id'])
                                                selected="selected"
                                            @endif
                                            >{{ $value->address }}</option>
                                        @endforeach
                                    </select>
                                    <label class="mdl-textfield__label">External IP</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="internal_ip_id" class="mdl-textfield__input">
                                            <option value="">-</option>
                                        @foreach ($server->organizations->ipAddresses as $value)
                                            <option value="{{ $value->id }}"
                                            @if ($value->id == $server['internal_ip_id'])
                                                selected="selected"
                                            @endif
                                            >{{ $value->address }}</option>
                                        @endforeach
                                    </select>
                                    <label class="mdl-textfield__label">Internal IP</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="cpu"
                                           value="{{$server['cpu']}}" id="txtLName" {{$disabled}}>
                                    <label class="mdl-textfield__label">CPU</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="ram"
                                           value="{{$server['ram']}}" id="txtLName" {{$disabled}}>
                                    <label class="mdl-textfield__label">RAM</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="size"
                                           value="{{$server['size']}}" id="txtLName" {{$disabled}}>
                                    <label class="mdl-textfield__label">Size</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="status"
                                           value="{{$server['status']}}" id="txtLName" {{$disabled}}>
                                    <label class="mdl-textfield__label">Status</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="software"
                                           value="{{$server['software']}}" id="txtLName">
                                    <label class="mdl-textfield__label">Description</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="group_id" class="mdl-textfield__input">

                                        <option value="">-</option>
                                        @foreach ($groups as $key => $value)
                                            <option value="{{ $value->id }}"
                                            @if ($value->id == $server['group_id'])
                                                selected="selected"
                                            @endif
                                            >{{ $value->name }}</option>
                                        @endforeach
                                        </select>
                                    <label class="mdl-textfield__label">Group</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="commissioning_date"
                                           value="{{$server['commissioning_date']}}" id="commissioning_date">
                                    <label class="mdl-textfield__label">Commissioning date</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="uncommissioning_date"
                                           value="{{$server['uncommissioning_date']}}" id="uncommissioning_date">
                                    <label class="mdl-textfield__label">Uncommissioning date</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__checkbox" type="checkbox" name="is_paid"
                                           value="1" {{  ($server['is_paid'] == 1 ? ' checked' : '') }} id="txtLName">
                                    <label class="mdl-checkbox__label">Is paid?</label>
                                </div>
                            </div>
                            <div class="col-lg-12 p-t-20 text-center">
                                <div class="row">
                                    <div class="offset-4 col-1">
                                        <button type="submit"
                                                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink">
                                            Submit
                                        </button>
                                    </div>
                                    <div class="col-2">
                                        <button type="button"
                                                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-r-20 m-b-10 btn-default">
                                            Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="offset-10 col-2">
                        <form method="post"
                              action="{{url('/inventory-virtual-servers/'.$server['id'])}}">
                            @csrf
                            @method('DELETE')
                            <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-danger">DELETE</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
