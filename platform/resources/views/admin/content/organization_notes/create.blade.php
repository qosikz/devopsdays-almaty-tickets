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
                    <li class="active">Добавить примечание</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Добавить примечание для организации <b>{{$organization->name}}</header>
                    </div>
                    <form method="post" action="{{route('organization.notes.store', ['organization' => $organization])}}">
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
                                    <input class="mdl-textfield__input" type="month" id="month"
                                           name="month" value="{{old('month')}}">
                                    <label class="mdl-textfield__label">Для месяца</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="note"
                                           value="{{old('note')}}" id="note">
                                    <label class="mdl-textfield__label">Примечание</label>
                                </div>
                            </div>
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
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        function toggleCheckbox()
        {
            if(document.getElementById('checkbox-2').checked === true)
            {
                $("#vm_price").prop("hidden", "true");
                $("#hour_price").prop("hidden", "true");
                $("#support_price").removeAttr("hidden");
            }
            else
            {
                $("#vm_price").removeAttr("hidden");
                $("#hour_price").removeAttr("hidden");
                $("#support_price").prop("hidden", "true");
            }
        }
    </script>
@stop
