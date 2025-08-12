@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Edit server</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/inventory')}}">Inventory</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Edit</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Edit</header>
                    </div>
                    <form method="post" action="{{url('/inventory/'.$server['id'])}}">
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
                                    <select name="host" class="mdl-textfield__input">
                                        @php
                                          $sources = ["Proxmox", "Yandex cloud", "Other"];
                                        @endphp
                                        @foreach ($sources as $key => $value)
                                            <option value="{{ $value }}"
                                            @if ($value == $server['host'])
                                                selected="selected"
                                            @endif
                                            >{{ $value }}</option>
                                        @endforeach
                                        </select>
                                    <label class="mdl-textfield__label">Host</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" id="txtLName"
                                           name="hostname" value="{{$server['hostname']}}">
                                    <label class="mdl-textfield__label">Hostname</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="ip_id" class="mdl-textfield__input">
                                            <option value="">-</option>
                                        @foreach ($server->organizations->ipAddresses as $value)
                                            <option value="{{ $value->id }}"
                                            @if ($value->id == $server['ip_id'])
                                                selected="selected"
                                            @endif
                                            >{{ $value->address }}</option>
                                        @endforeach
                                    </select>
                                    <label class="mdl-textfield__label">IP</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="processor"
                                           value="{{$server['processor']}}" id="txtLName">
                                    <label class="mdl-textfield__label">Processor</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="cpu"
                                           value="{{$server['cpu']}}" id="txtLName">
                                    <label class="mdl-textfield__label">CPU</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="ram"
                                           value="{{$server['ram']}}" id="txtLName">
                                    <label class="mdl-textfield__label">RAM</label>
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
                                    <select name="group_id" class="mdl-textfield__input">
                                        @foreach ($groups as $key => $value)
                                            <option value="">-</option>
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
                                    <select name="location_id" class="mdl-textfield__input">
                                        <option value="">-</option>
                                        @foreach ($locations as $key => $value)
                                            <option value="{{ $value->id }}"
                                            @if ($value->id == $server['location_id'])
                                                selected="selected"
                                            @endif
                                            >{{ $value->name }}</option>
                                        @endforeach
                                        </select>
                                    <label class="mdl-textfield__label">Locations</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__checkbox" type="checkbox" name="is_paid"
                                           value="{{$server['is_paid']}}" id="txtLName" {{  ($server['is_paid'] == 1 ? ' checked' : '') }}>
                                    <label class="mdl-checkbox__label">Is paid?</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                    <label class="">HDD </label><a class="fa fa-plus btn-color inventory-hdd-add" href="javascript:void(0);"></a><br/>
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width inventory-hdd-area">
                                    @foreach ($hdds as $hdd)
                                    <div>
                                        <input  class="" type="text" name="hdd_count[]" maxlength="2" size="2"
                                               value="{{$hdd['count']}}" id="txtLName">
                                        x<input  class="" type="text" value="{{$hdd['hdd_capacity']}}" name="hdd_capacity[]" maxlength="4" size="4">
                                        <select name="hdd_size[]">
                                          <option value="MB" {{  ($hdd['hdd_size'] == "MB" ? 'selected' : '')}} >MB</option>
                                          <option value="GB" {{  ($hdd['hdd_size'] == "GB" ? 'selected' : '')}} >GB</option>
                                          <option value="TB" {{  ($hdd['hdd_size'] == "TB" ? 'selected' : '')}} >TB</option>
                                        </select>
                                        <select name="hdd_type[]">
                                          <option value="HDD" {{  ($hdd['hdd_type'] == "HDD" ? 'selected' : '')}} >HDD</option>
                                          <option value="SSD" {{  ($hdd['hdd_type'] == "SSD" ? 'selected' : '')}} >SSD</option>
                                          <option value="NVME" {{  ($hdd['hdd_type'] == "NVME" ? 'selected' : '')}} >NVME</option>
                                          <option value="SAS" {{  ($hdd['hdd_type'] == "SAS" ? 'selected' : '')}} >SAS</option>
                                        </select>
                                        <a class="fa fa-minus btn-color inventory-hdd-remove" href="javascript:void(0);"></a>
                                    </div>
                                    @endforeach
                                </div>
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
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">
                                    Cancel
                                </button>
                                    </div>
                            </div>
                        </div>
                    </form>
                    <div class="offset-10 col-2">
                        <form method="post"
                              action="{{url('/inventory/'.$server['id'])}}">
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
