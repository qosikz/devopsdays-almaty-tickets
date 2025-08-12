@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Добавить организацию</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/organizations')}}">Организации</a>&nbsp;<i
                            class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Добавить организацию</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Добавить организацию</header>
                    </div>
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
                                <input readonly class="mdl-textfield__input" type="text" id="txtLName"
                                       name="organization_name" value="{{$organization['name']}}">
                                <label class="mdl-textfield__label">Наименование организации</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="organization_bin"
                                       value="{{$organization['bin']}}" id="txtLName">
                                <label class="mdl-textfield__label">БИН организации</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text"
                                       name="organization_account_number"
                                       value="{{$organization['account_number']}}" id="txtLName">
                                <label class="mdl-textfield__label">Номер счета (ИИК)</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text"
                                       name="organization_bank_name"
                                       value="{{$organization['bank_name']}}" id="txtLName">
                                <label class="mdl-textfield__label">Наименование банка</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text"
                                       name="organization_bank_bik"
                                       value="{{$organization['bank_bik']}}" id="txtLName">
                                <label class="mdl-textfield__label">БИК банка</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <h3>Адреса организации</h3>
                        </div>
                        <div class="col-lg-12">
                            <h4>Фактический адрес</h4>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text"
                                       name="address_fact[country_code]"
                                       value="{{$organization['addresses']['ACTUAL']['country_code'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Код страны</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text"
                                       name="address_fact[country_name]"
                                       value="{{$organization['addresses']['ACTUAL']['country_name'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Наименование страны</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_fact[region]"
                                       value="{{$organization['addresses']['ACTUAL']['region'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Регион</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_fact[city]"
                                       value="{{$organization['addresses']['ACTUAL']['city'] ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Город</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_fact[street]"
                                       value="{{$organization['addresses']['ACTUAL']['street'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Улица</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_fact[house]"
                                       value="{{$organization['addresses']['ACTUAL']['house'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Дом</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_fact[office]"
                                       value="{{$organization['addresses']['ACTUAL']['office'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Офис</label>
                            </div>
                        </div>
                        <div class="col-lg-12 p-t-20">
                            <input type="checkbox" id="checkbox-1" class="mdl-checkbox__input">
                            <span class="mdl-checkbox__label">Дублировать данные в юридический адрес</span>
                        </div>
                        <div class="col-lg-12">
                            <h4>Юридический адрес</h4>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text"
                                       name="address_ur[country_code]"
                                       value="{{$organization['addresses']['LEGAL']['country_code'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Код страны</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text"
                                       name="address_ur[country_name]"
                                       value="{{$organization['addresses']['LEGAL']['country_name'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Наименование страны</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[region]"
                                       value="{{$organization['addresses']['LEGAL']['region'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Регион</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[city]"
                                       value="{{$organization['addresses']['LEGAL']['city'] ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Город</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[street]"
                                       value="{{$organization['addresses']['LEGAL']['street'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Улица</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[house]"
                                       value="{{$organization['addresses']['LEGAL']['house'] ?? ''}}" id="txtLName">
                                <label class="mdl-textfield__label">Дом</label>
                            </div>
                        </div>
                        <div class="col-lg-6 p-t-20">
                            <div
                                class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                <input readonly class="mdl-textfield__input" type="text" name="address_ur[office]"
                                       value="{{$organization['addresses']['LEGAL']['office'] ?? ''}}"
                                       id="txtLName">
                                <label class="mdl-textfield__label">Офис</label>
                            </div>
                        </div>
                            <div class="col-lg-12">
                                <h4>Биллинг</h4>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" name="vm_price"
                                           value="{{$organization['vm_price']}}" id="txtLName">
                                    <label class="mdl-textfield__label">Ставка вм</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" name="hour_price"
                                           value="{{$organization['hour_price']}}" id="txtLName">
                                    <label class="mdl-textfield__label">Ставка часа</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" name="support_price"
                                           value="{{$organization['support_price']}}" id="txtLName">
                                    <label class="mdl-textfield__label">Техническая поддержка</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" name="billing_manager_phone"
                                           value="{{$organization['billing_manager_phone']}}" id="txtLName">
                                    <label class="mdl-textfield__label">Контакт менеджера</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text" name="billing_manager_name"
                                           value="{{$organization['billing_manager_name']}}" id="txtLName">
                                    <label class="mdl-textfield__label">Имя менеджера</label>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <h4>Лейблы Организации</h4>
                            </div>
                            <div class="col-lg-12 p-t-20">
                                <div
                                    class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text"
                                           name="zabbix_label"
                                           value="{{$organization['zabbix_label']}}"
                                           id="txtLName">
                                    <label class="mdl-textfield__label">Zabbix Label организации</label>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <h4>Дополнительный Лейблы Организации</h4>
                            </div>
                            <div class="col-lg-12 p-t-20">
                                <div
                                    class="ur-data mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input readonly class="mdl-textfield__input" type="text"
                                           name="additional_label"
                                           value="{{$organization['additional_label']}}"
                                           id="txtLName">
                                    <label class="mdl-textfield__label">Дополнительный Лейблы Организации</label>
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
@stop
