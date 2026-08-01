@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> အဝယ်ဒိုင်စာရင်း </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">အဝယ်ဒိုင်စာရင်း</li>
                </ol>
            </nav>
        </div>
        <hr>

        <div class="row">

            @foreach ($buyer as $item)
                <div class="col-md-4 mt-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <p>အဝယ်ဒိုင်ပိုင်ရှင် အမည်</p>
                                </div>
                                <div class="col-7">
                                    <p> {{ $item->name }} </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-5">
                                    <p>အဝယ်ဒိုင်လုပ်ငန်း အမည်</p>
                                </div>
                                <div class="col-7">
                                    <p> {{ $item->station_name }} </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-5">
                                    <p>ဖုန်းနံပါတ်</p>
                                </div>
                                <div class="col-7">
                                    <p> {{ $item->phone == null ? '...' : $item->phone }} </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-5">
                                    <p>နေထိုင်သည့်မြို့</p>
                                </div>
                                <div class="col-7">
                                    <p> {{ $item->city }} </p>
                                </div>
                            </div>

                            {{-- <a href="" class="btn btn-gradient-primary btn-rounded w-100 py-3">အသေးစိတ်ကြည့်ရန်</a> --}}

                            <a href="{{ route('buyer-order#warehouseList', $item->id) }}"
                                class="btn btn-gradient-info btn-rounded w-100 mt-2 py-3">ဂိုဒေါင်များကိုကြည့်ရန်</a>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
    </div>
@endsection
