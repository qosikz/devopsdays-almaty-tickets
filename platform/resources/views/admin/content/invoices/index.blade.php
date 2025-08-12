@extends('admin.admin')

@section('content')


    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Счета</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                                           href="{{url('/')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item" href="{{ route('invoices.index') }}">Invoices</a>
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
                                           id="example4">
                                        <thead>
                                        <tr>
                                            <th class="center" style="max-width: max-content"> №</th>
                                            <th class="center">Номер счёта </th>
                                            <th class="center">Наименование услуги</th>
                                            <th class="center">Дата выставления счета</th>
                                            <th class="center">Сумма</th>
                                            <th class="center">Валюта</th>
                                            <th class="center">Статус</th>
                                            <th class="center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($invoices as $item)
                                            <tr class="odd gradeX">
                                                <td class="center sorting_asc_disabled">{{$loop->index+1}}</td>
                                                <td class="center sorting_asc_disabled">{{$item->account_number}}</td>
                                                <td class="center sorting_asc_disabled">{{$item->service_name}}</td>
                                                <td class="center sorting_asc_disabled">{{date_format($item->created_at,'d M o')}}</td>
                                                <td class="center sorting_asc_disabled">{{$item->sum}}</td>
                                                <td class="center sorting_asc_disabled">{{$item->currency}}</td>
                                                @if($item->status === 'paid')
                                                <td class="center sorting_asc_disabled green-color">Оплачен</td>
                                                @elseif($item->status === 'not_paid')
                                                    <td class="center sorting_asc_disabled text-primary">Не оплачен</td>
                                                @else
                                                    <td class="center sorting_asc_disabled text-danger">Отменен</td>
                                                    @endif
                                                <td class="center">
                                                    <div style="display: inline-flex;">
                                                        <div>
                                                            <a href="{{$item->file_name}}"
                                                               class="btn btn-success btn-xs" download="{{$item->file_name}}">
                                                                <i class="fa fa-download"></i>
                                                            </a>
                                                        </div>
                                                        <div>
                                                            <a href="{{url('/invoices/'.$item->id)}}"
                                                               class="btn btn-default btn-xs">
                                                                <i class="fa fa-eye"></i>
                                                            </a>
                                                        </div>
                                                        <div>
                                                            <a href="{{url('/invoices/'.$item->id.'/edit')}}"
                                                               class="btn btn-warning btn-xs">
                                                                <i class="fa fa-pencil"></i>
                                                            </a>
                                                        </div>
                                                        <div>
                                                            <form method="post"
                                                                  action="{{ route('invoices.destroy', $item->id)}}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-danger btn-xs"><i
                                                                        class="fa fa-trash-o"></i></button>
                                                            </form>
                                                        </div>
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
@endsection
