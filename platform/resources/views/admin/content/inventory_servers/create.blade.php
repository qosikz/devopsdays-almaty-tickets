@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Add server</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/inventory')}}">Inventory</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Add server</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Add server</header>
                    </div>
                    <form method="post" action="{{url('/inventory')}}">
                        @csrf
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
                                
                            <div id="smartwizard">
                        <ul class="nav">
                           <li>
                               <a class="nav-link" href="#step-1">
                                  Выбор источника
                               </a>
                           </li>
                           <li>
                               <a class="nav-link" href="#step-2">
                                  Обязательные поля
                               </a>
                           </li>
                           <li>
                               <a class="nav-link" href="#step-3">
                                  Необязательные поля
                               </a>
                           </li>
                        </ul>
                     
                        <div class="tab-content">
                           <div id="step-1" class="tab-pane" role="tabpanel">
                                <div class="col-lg-6 p-t-20">
                                    <div
                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="host" class="mdl-textfield__input">
                                        @php 
                                          $sources = ["Proxmox", "Yandex cloud", "Other", "VM"];
                                        @endphp
                                        @foreach ($sources as $key => $value)
                                            <option value="{{ $value }}"
                                            >{{ $value }}</option>
                                        @endforeach
                                        </select>
                                    <label class="mdl-textfield__label">Host</label>
                                </div>
                            </div>
                           </div>
                           <div id="step-2" class="tab-pane" role="tabpanel">
                           <div class="inventory-host-step-host-2"> 
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" id="txtLName"
                                           name="hostname" value="">
                                    <label class="mdl-textfield__label">Hostname</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="type-ip" class="mdl-textfield__input inventory-type-ip">
                                            <option value="new">New</option>
                                            <option value="exist">Exist</option>
                                        </select>
                                    <label class="mdl-textfield__label">IP</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20 inventory-new-ip">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="ip" placeholder="e.g 109.233.110.171/26"
                                           value="{{old('address')}}">
                                    <label class="mdl-textfield__label">IP with mask</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20 inventory-exist-ip" style="display:none">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="ip_id" class="mdl-textfield__input">
                                            <option value="">-</option>
                                        @foreach ($organization->ipAddresses as $value)
                                            <option value="{{ $value->id }}"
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
                                           value="" id="txtLName">
                                    <label class="mdl-textfield__label">Processor</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="cpu"
                                           value="" id="txtLName">
                                    <label class="mdl-textfield__label">CPU</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="ram"
                                           value="" id="txtLName">
                                    <label class="mdl-textfield__label">RAM</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                    <label class="">HDD </label><a class="fa fa-plus btn-color inventory-hdd-add" href="javascript:void(0);"></a><br/>
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width inventory-hdd-area">
                                    <div>
                                        <input  class="" type="text" name="hdd_count[]" maxlength="2" size="2"
                                               value="" id="txtLName">
                                        x<input  class="" type="text" name="hdd_capacity[]" maxlength="4" size="4">
                                        <select name="hdd_size[]">
                                          <option value="MB">MB</option>
                                          <option value="GB">GB</option>
                                          <option value="TB">TB</option>
                                        </select>
                                        <select name="hdd_type[]">
                                          <option value="HDD">HDD</option>
                                          <option value="SSD">SSD</option>
                                          <option value="NVME">NVME</option>
                                          <option value="SAS">SAS</option>
                                        </select>
                                        <a class="fa fa-minus btn-color inventory-hdd-remove" href="javascript:void(0);"></a>
                                    </div>
                                </div>
                            </div>
                            </div>


                                
                            <div class="inventory-host-step-vm-2" style="display:none;"> 
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" id="txtLName"
                                           name="vm_hostname" value="">
                                    <label class="mdl-textfield__label">Hostname</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="vm_external_ip_id" class="mdl-textfield__input">
                                            <option value="">-</option>
                                        @foreach ($organization->ipAddresses as $value)
                                            <option value="{{ $value->id }}"
                                            >{{ $value->address }}</option>
                                        @endforeach
                                    </select>
                                    <label class="mdl-textfield__label">External IP</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="vm_internal_ip_id" class="mdl-textfield__input">
                                            <option value="">-</option>
                                        @foreach ($organization->ipAddresses as $value)
                                            <option value="{{ $value->id }}"
                                            >{{ $value->address }}</option>
                                        @endforeach
                                    </select>
                                    <label class="mdl-textfield__label">Internal IP</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="vm_cpu"
                                           value="" id="txtLName">
                                    <label class="mdl-textfield__label">CPU</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="vm_ram"
                                           value="" id="txtLName">
                                    <label class="mdl-textfield__label">RAM</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="vm_size"
                                           value="" id="txtLName">
                                    <label class="mdl-textfield__label">HDD Size</label>
                                </div>
                            </div>
                            </div>
                           </div>
                           <div id="step-3" class="tab-pane" role="tabpanel">
                            <div class="inventory-host-step-host-3"> 
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="commissioning_date" 
                                           value="" id="commissioning_date">
                                    <label class="mdl-textfield__label">Commissioning date</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="uncommissioning_date" 
                                           value="" id="uncommissioning_date">
                                    <label class="mdl-textfield__label">Uncommissioning date</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="group_id" class="mdl-textfield__input">
                                        <option value="">-</option>
                                        @foreach ($groups as $key => $value)
                                            <option value="{{ $value->id }}"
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
                                          id="txtLName">
                                    <label class="mdl-checkbox__label">Is paid?</label>
                                </div>
                            </div>
                            <input class="mdl-textfield__input" type="hidden" id="txtLName"
                                           name="organization_id" value="{{$organization->id}}">
                            <div class="col-lg-12 p-t-20 text-center">
                                <button type="submit"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink">
                                    Submit
                                </button>
                                <button type="button"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">
                                    Cancel
                                </button>
                            </div>
                            </div>
                           <div class="inventory-host-step-vm-3" style="display:none;">


    
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="vm_software"
                                           value="" id="txtLName">
                                    <label class="mdl-textfield__label">Description</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <select name="vm_group_id" class="mdl-textfield__input">
                                        <option value="">-</option>
                                        @foreach ($groups as $key => $value)
                                            <option value="{{ $value->id }}"
                                            >{{ $value->name }}</option>
                                        @endforeach
                                        </select>
                                    <label class="mdl-textfield__label">Group</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="vm_commissioning_date"
                                           value="" id="commissioning_date">
                                    <label class="mdl-textfield__label">Commissioning date</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__input" type="text" name="vm_uncommissioning_date"
                                           value="" id="uncommissioning_date">
                                    <label class="mdl-textfield__label">Uncommissioning date</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input  class="mdl-textfield__checkbox" type="checkbox" name="vm_is_paid"
                                           value="1" id="txtLName">
                                    <label class="mdl-checkbox__label">Is paid?</label>
                                </div>
                            </div>

                            <input class="mdl-textfield__input" type="hidden" id="txtLName"
                                           name="organization_id" value="{{$organization->id}}">
                            <div class="col-lg-12 p-t-20 text-center">
                                <button type="submit"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink">
                                    Submit
                                </button>
                                <button type="button"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">
                                    Cancel
                                </button>
                            </div>
                           </div>
                           </div>
                        </div>
                    </div>


                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

