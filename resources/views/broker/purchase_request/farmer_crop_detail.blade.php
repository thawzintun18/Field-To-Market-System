@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                စိုက်ပျိုးသီးနှံ အသေးစိတ်အချက်အလက်
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb align-items-center mb-0 lh-1">
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('broker#brokerDashboard') }}">
                            <i class="ri-home-8-line fs-15 text-primary me-1">
                            </i>
                            <span class="text-body fs-14 hover">
                                ပင်မစာမျက်နှာ
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <a href="{{ route('purchase_request#farmer_crop_list') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                စိုက်ပျိုးသီးနှံစာရင်း
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            အသေးစိတ်အချက်အလက်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 col-12">
                        <img src="{{ asset('FarmerImages/' . $farmer_crop[0]->image) }}" class="rounded-10" width="100%" height="200px" />
                    </div>
                    <div class="col-md-6 col-12">

                            <div class="row my-3">
                                <div class="col-md-5 col-6">
                                    <p class=" text-dark fs-4">စိုက်ပျိုးသူအမည်</p>
                                </div>
                                <div class="col-md-7 col-6">
                                    <p class=" text-dark fs-4"> {{ $farmer_crop[0]->farmer_name }} </p>
                                </div>
                            </div>
                            <div class="row my-4">
                                <div class="col-md-5 col-6">
                                    <p class=" text-dark fs-4">စိုက်ပျိုးမြေဧက</p>
                                </div>
                                <div class="col-md-7 col-6">
                                    <p class=" text-dark fs-4"> {{ $farmer_crop[0]->farm_size_acre }} ဧက </p>
                                </div>
                            </div>
                            <div class="row my-4">
                                <div class="col-md-5 col-6">
                                    <p class=" text-dark fs-4">စိုက်ပျိုးသီးနှံ</p>
                                </div>
                                <div class="col-md-7 col-6">
                                    <p class=" text-dark fs-4">{{ $farmer_crop[0]->name }}</p>
                                </div>
                            </div>
                            <div class="row my-4">
                                <div class="col-md-5 col-6">
                                    <p class=" text-dark fs-4">စုစုပေါင်းအထွက်နှုန်း</p>
                                </div>
                                <div class="col-md-7 col-6">
                                    <p class=" text-dark fs-4">{{ $farmer_crop[0]->total_quantity }}
                                        @if ($farmer_crop[0]->unit == 'basket')
                                            တင်း
                                        @elseif ($farmer_crop[0]->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($farmer_crop[0]->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($farmer_crop[0]->unit == 'ton')
                                            တန်
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="row my-4">
                                <div class="col-md-5 col-6">
                                    <p class=" text-dark fs-4">လတ္တီကျု</p>
                                </div>
                                <div class="col-md-7 col-6">
                                    <p class=" text-dark fs-4">{{ $farmer_crop[0]->latitude }} ° N</p>
                                </div>
                            </div>
                            <div class="row my-4">
                                <div class="col-md-5 col-6">
                                    <p class=" text-dark fs-4">လောင်ဂျီကျု</p>
                                </div>
                                <div class="col-md-7 col-6">
                                    <p class=" text-dark fs-4">{{ $farmer_crop[0]->longitude }} ° E</p>
                                </div>
                            </div>
                            <div class="row my-4">
                                <div class="col-md-5 col-6">
                                    <p class=" text-dark fs-4">စိုက်ပျိုးသည့်ရက်စွဲ</p>
                                </div>
                                <div class="col-md-7 col-6">
                                    <p class=" text-dark fs-4">{{ $farmer_crop[0]->planting_date }}</p>
                                </div>
                            </div>
                    </div>
                </div>
                <div class="row my-4">
                    <div class="col-md-6 d-flex justify-content-center">
                        <p class=" text-dark fs-4">တိုင်းဒေသကြီး</p>
                    </div>
                    <div class="col-md-6">
                        <p class=" text-dark fs-4 text-md-start text-center mt-md-0 mt-3" style="text-align: justify; line-height: 30px;">{{ $farmer_crop[0]->region }}</p>
                    </div>
                </div>
                <div class="row my-4">
                    <div class="col-md-6 d-flex justify-content-center">
                        <p class=" text-dark fs-4">စိုက်ပျိုးမြေ၏နေရာ</p>
                    </div>
                    <div class="col-md-6">
                        <p class=" text-dark fs-4 text-md-start text-center mt-md-0 mt-3" style="text-align: justify; line-height: 30px;">{{ $farmer_crop[0]->address }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
                <h3>ရိတ်သိမ်းမှုစာရင်း</h3>
                <form action="" method="get">
                    <div class="input-group">
                        <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class=" btn bg-dark text-white"> <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="default-table-area mx-minus-1 table-to-do-list">
                <div class="table-responsive">
                    <table class="table align-middle w-100">
                        <thead>
                            <tr>
                                <th class="fw-medium" scope="col">
                                    ရိတ်သိမ်းသည့်ရက်စွဲ
                                </th>
                                <th class="fw-medium" scope="col">
                                    ရိတ်သိမ်းရရှိသည့် အရေအတွက်
                                </th>
                                <th class="fw-medium" scope="col">
                                    မှတ်ချက်
                                </th>
                                <th class="fw-medium" scope="col">
                                    လုပ်ဆောင်ချက်
                                </th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($harvest as $item)
                                <tr>
                                    <td class="text-body">
                                        {{ $item->harvest_date }}
                                    </td>
                                    <td class="text-body">
                                        {{ $item->quantity }}
                                        @if ($item->unit == 'basket')
                                            တင်း
                                        @elseif ($item->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($item->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($item->unit == 'ton')
                                            တန်
                                        @endif
                                    </td>
                                    <td class="text-secondary">
                                        {{ $item->notes }}
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end" style="gap: 12px;">
                                            <div class=" d-flex justify-content-between">
                                                <div class="">
                                                    <a href="{{ route('purchase_request#farmer_crop_detail', $item->id) }}"
                                                        class=" mx-1 btn btn-outline-primary w-100 border-0"><i
                                                            class="fa-solid fa-eye"></i></a>
                                                </div>
                                                @if ($item->status == 'READY_TO_SELL')
                                                    <div class="">
                                                        <a href=""
                                                            class=" btn btn-outline-secondary">ဝယ်ယူခွင့်တောင်းခံချက်
                                                            ထည့်ရန်</a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
                <div
                    class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <nav aria-label="Page navigation example" class="custom-pagination">
                        <ul class="pagination mb-0 justify-content-center">
                            <li class="page-item">
                                <button aria-label="Previous" class="page-link icon">
                                    <i class="material-symbols-outlined">
                                        west
                                    </i>
                                </button>
                            </li>
                            <li class="page-item">
                                <button class="page-link active">
                                    1
                                </button>
                            </li>
                            <li class="page-item">
                                <button class="page-link">
                                    2
                                </button>
                            </li>
                            <li class="page-item">
                                <button class="page-link">
                                    3
                                </button>
                            </li>
                            <li class="page-item">
                                <button aria-label="Next" class="page-link icon">
                                    <i class="material-symbols-outlined">
                                        east
                                    </i>
                                </button>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

    </div>
@endsection
