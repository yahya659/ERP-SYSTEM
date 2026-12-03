@extends('layouts.admin')
@section('title')

    الحسابات العملاء
@endsection

@section('contentheader')
    الحسابات العملاء
@endsection
@section('contentlink')
    الحسابات العملاء

@endsection
@section('this is teast')
    عرض
@endsection

@section('content')
    @if(session('success'))
        <div
            style="
                                                                                                                                                    background-color: #d4edda;
                                                                                                                                                    color: #155724;
                                                                                                                                                    border: 1px solid #c3e6cb;
                                                                                                                                                    padding: 15px;
                                                                                                                                                    border-radius: 5px;
                                                                                                                                                    margin-bottom: 20px;
                                                                                                                                                    font-weight: bold;
                                                                                                                                                    text-align: center;
                                                                                                                                                ">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div
            style="
                                                                                                                                                        background-color: #d82f15;
                                                                                                                                                        color: #c3e6cb;
                                                                                                                                                        border: 1px solid #c3e6cb;
                                                                                                                                                        padding: 15px;
                                                                                                                                                        border-radius: 5px;
                                                                                                                                                        margin-bottom: 20px;
                                                                                                                                                        font-weight: bold;
                                                                                                                                                        text-align: center;
                                                                                                                                                    ">
            {{ session('error') }}
        </div>
    @endif
    <div class="row">
        <div class="col-12">

            @if($data)
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title card_title_center"> الحسابات العملاء</h3>
                        <a href="{{ route('customers.create') }}" class="btn btn-sm btn-success">
                            اضافه جديد
                        </a>

                    </div>


<div class="card-header">
    <form action="{{ route('admin.customers.search') }}" method="GET" class="w-100">

        <div class="row align-items-end">

            {{-- حالة الرصيد --}}
            <div class="col-md-3 col-sm-6">
                <div class="form-group">
                    <label for="statusbybalancestatus">حالة الرصيد</label>
                    <select name="statusbybalancestatus"
                            id="statusbybalancestatus"
                            class="form-control">

                        <option value="">جميع الأرصدة</option>
                        <option value="1" {{ request('statusbybalancestatus') == '1' ? 'selected' : '' }}>مدين</option>
                        <option value="2" {{ request('statusbybalancestatus') == '2' ? 'selected' : '' }}>دائن</option>
                        <option value="0" {{ request('statusbybalancestatus') === '0' ? 'selected' : '' }}>متزن</option>

                    </select>
                </div>
            </div>

            {{-- حالة الحساب --}}
            <div class="col-md-3 col-sm-6">
                <div class="form-group">
                    <label for="status">حالة الحساب</label>
                    <select name="status" id="status" class="form-control">

                        <option value="">جميع الحالات</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>مفعل</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>غير مفعل</option>

                    </select>
                </div>
            </div>

            {{-- نوع البحث --}}
            <div class="col-md-3 col-sm-6">
                <div class="form-group">
                    <label>نوع البحث</label>

                    <select name="search_type" class="form-control">
                        <option value="name" {{ request('search_type', 'name') == 'name' ? 'selected' : '' }}>
                            اسم الحساب
                        </option>

                        <option value="customer_code" {{ request('search_type') == 'customer_code' ? 'selected' : '' }}>
                            رقم الكود
                        </option>

                        <option value="account_number" {{ request('search_type') == 'account_number' ? 'selected' : '' }}>
                            رقم الحساب
                        </option>
                    </select>
                </div>
            </div>

            {{-- كلمة البحث --}}
            <div class="col-md-3 col-sm-6">
                <div class="form-group">
                    <label for="search">كلمة البحث</label>
                    <input type="text"
                           name="search"
                           id="search"
                           value="{{ request('search') }}"
                           placeholder="اكتب  البحث هنا..."
                           class="form-control">
                </div>
            </div>

        </div>

        {{-- الأزرار --}}
        <div class="row mt-2">

            <div class="col-md-3 col-sm-6 mb-2">
                <button class="btn btn-primary btn-block" type="submit">
                    <i class="fas fa-search"></i>
                    بحث
                </button>
            </div>

            <div class="col-md-3 col-sm-6 mb-2">
                <a href="{{ route('customers.index') }}" class="btn btn-info btn-block">
                    <i class="fas fa-sync-alt"></i>
                    عرض الجميع
                </a>
            </div>

        </div>

    </form>
</div>

                    <div class="card-body">
                        <div class="row mb-3">

    <div class="col-md-6">
        <div class="card bg-danger">
            <div class="card-body text-center">
                <h5>إجمالي المبالغ المدينة (عليه)</h5>

                <h3>
                    {{ number_format($totalDebit, ) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card bg-success">
            <div class="card-body text-center">
                <h5>إجمالي المبالغ الدائنة (له)</h5>

                <h3>
                    {{ number_format($totalCredit,) }}
                </h3>
            </div>
        </div>
    </div>

</div>

                        <div class="table-responsive">
  @if(isset($search) && $data->count() == 0)

    @if($searchType == 'account_number')

        <div class="alert alert-danger text-center">
            لا يوجد رقم حساب بهذا الرقم: {{ $search }}
        </div>
        @elseif ($searchType == 'customer_code')
         <div class="alert alert-danger text-center">
            لا يوجد كود بهذا الرقم: {{ $search }}
        </div>

    @else

        <div class="alert alert-danger text-center">
            لا يوجد حسابات عملاء بهذا الاسم: {{ $search }}
        </div>

    @endif


@endif
                            <table id="example2" class="table table-bordered table-hover">
                                <thead class="custom_thead">
                                    {{-- <th>مسلسل</th> --}}
                                    <th>اسم العميل</th>
                                    <th>رقم الحساب</th>
                                    <th>الكود</th>
                                    <th>العنوان</th>
                                    <th>الرقم</th>
                                    {{-- <th>الحساب الاب</th> --}}
                                    <th>الرصيد الحالي</th>
                                    {{-- <th>ملاحضات</th> --}}
                                    {{-- <th>هل هو مدين او داين او متزن</th> --}}
                                    <th>حاله التفعيل </th>
                                    <th>#</th>
                                </thead>

                                <tbody>
                                    @foreach($data as $info)
                                        <tr>
                                            {{-- <td>{{ $loop->iteration }}</td> --}}
                                            <td>{{ $info->name }}</td>
                                            <td>{{ $info->account_number }}</td>
                                            <td>{{ $info->customer_code}}</td>
                                            <td>{{ $info->address }}</td>
                                            <td>
                                                {{ $info->phone }}
                                            </td>
                                            <td>{{ $info->current_balance }}</td>
                                            {{-- <td>{{ $info->nodes }}</td> --}}
                                            {{-- <td>
                                                {{ $info->start_balance_status == 0 ? 'متزن' : ($info->start_balance_status == 1 ?
                                                'مدين' : 'دائن') }}
                                            </td> --}}
                                            <td>{{ $info-> active== 1 ? 'نعم  ' : 'ليس مفعل' }}</td>
                                            <td>
                                                <a href="{{ route('customers.edit', $info->id) }}" class="btn btn-sm btn-success">
                                                    تعديل
                                                </a>

                                                <form action="{{ route('customers.destroy', $info->id) }}" method="POST"
                                                    class="d-inline-block" style="margin: 0 5px;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        onclick="return confirm('هل أنت متأكد من الحذف ..لن تتمكن من استرجاعها مجددا')"
                                                        class="btn btn-sm btn-danger">
                                                        حذف
                                                    </button>
                                                </form>

                                                <a href="{{ route('customers.show',$info->id) }}" class="btn btn-sm btn-info">
                                                    عرض المزيد
                                                </a>
                                            </td>


                                        </tr>
                                    @endforeach

                                </tbody>



                            </table>
                            {{ $data->links() }}
                        </div>
                    </div>

            @else
                    <a href="{{ route('customers.create') }}" class="btn btn-sm btn-success">
                        اضافه جديد
                    </a>
                    <button type="button" class="btn btn-danger" onclick="window.history.back()">الغاء</button>


                    <div class="alert alert-danger text-center">
                        عفوا....لاتوجد حسابات عملاء لعرضها
                    </div>

                @endif

            </div>
        </div>
    </div>


@endsection
