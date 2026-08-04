@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ဂိုဒေါင်စာရင်း </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#brokerList') }}"
                            class=" text-decoration-none">အဝယ်ဒိုင်စာရင်း</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ဂိုဒေါင်စာရင်း</li>
                </ol>
            </nav>
        </div>
        <hr>

        <div class="row">

            @if ($warehouse->count() > 0)
                @foreach ($warehouse as $item)
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-5">
                                        <p>ဂိုဒေါင်အမည်</p>
                                    </div>
                                    <div class="col-7">
                                        <p> {{ $item->name }} </p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5">
                                        <p>ဂိုဒေါင်တည်ရှိသည့်မြို့</p>
                                    </div>
                                    <div class="col-7">
                                        <p> {{ $item->city }} </p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5">
                                        <p>ဂိုဒေါင်တည်နေရာ</p>
                                    </div>
                                    <div class="col-7">
                                        <p> {{ $item->location }} </p>
                                    </div>
                                </div>

                                <a href="{{ route('buyer-order#batchList' , $item->id) }}" class="btn btn-gradient-info btn-rounded w-100 mt-2 py-3">Batch
                                    များကိုကြည့်ရန်</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="d-flex justify-content-center mt-3">
                    <p class=" text-primary">ဂိုဒေါင်များ မရှိသေးပါ</p>
                </div>
            @endif


        </div>
    </div>
@endsection
