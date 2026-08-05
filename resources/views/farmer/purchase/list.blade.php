@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-start my-5">
            <div class="d-flex justify-content-start">
                <h3 class=" fw-bold">ရောင်းချပြီးသောသီးနှံစာရင်း</h3>
            </div>
            {{-- <div class="d-flex justify-content-end mt-1">
                <a href="{{ route('farmer-crop#directPage') }}" class=" add-btn"><i
                        class=" me-2 fa-solid fa-plus"></i>စိုက်ပျိုးမှုအသစ်ထည့်ရန်</a>
            </div> --}}
        </div>

        <div class="row">
            <div class="table-section col">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>အဝယ်ဒိုင်ပိုင်ရှင်အမည်</th>
                                <th>အဝယ်ဒိုင်အမည်</th>
                                <th>စိုက်ပျိုးမြေဧက</th>
                                <th>ရောင်းလိုက်သောသီးနှံအမည်</th>
                                <th>ရောင်းချအလေးချိန်</th>
                                <th>စုစုပေါင်းရရှိငွေ</th>
                                <th>ငွေပေးချေမှုအခြေအနေ</th> {{-- အသစ်ထည့် --}}
                                <th>ရောင်းချသည့်ရက်စွဲ</th>
                                <th>လုပ်ဆောင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>

                            @if ($purchase->count() > 0)
                                @foreach ($purchase as $item)
                                    <tr>
                                        <td> {{ $item->name }} </td>
                                        <td> {{ $item->station_name }} </td>
                                        <td> {{ $item->farm_size_acre }} ဧက</td>
                                        <td> {{ $item->crop_name }} </td>
                                        <td> {{ $item->total_gross_weight }}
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
                                        <td> {{ $item->total_amount }} ကျပ် </td>
                                        <td>
                                            @if ($item->remaining_amount == '၀')
                                                <span class="badge bg-success">ပေးချေပြီး</span>
                                            @elseif ($item->paid_amount != '၀')
                                                <span class="badge bg-warning text-dark">တစ်စိတ်တစ်ပိုင်း</span>
                                                <br>
                                                <small class="text-muted">
                                                    {{ $item->paid_amount }} / {{ $item->total_amount }} ကျပ်
                                                </small>
                                            @else
                                                <span class="badge bg-danger">မပေးချေရသေး</span>
                                            @endif
                                        </td>
                                        <td> {{ $item->purchased_at }}</td>
                                        <td>
                                            <a href="{{ route('farmer-purchase#detail', $item->purchase_id) }}"
                                                class=" mx-1 btn btn-outline-primary"><i
                                                    class="fa-solid fa-eye fs-md-5 fs-4"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class=" text-primary text-center">ရောင်းချပြီးသောသီးနှံစာရင်း
                                    </td>
                                </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-3 offset-9">
                <span>{{ $purchase->links() }}</span>
            </div>
        </div>
    </div>
@endsection
