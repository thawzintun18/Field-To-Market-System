@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">တောင်သူစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item" aria-current="page">တောင်သူစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle farmer-table w-100">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th>ပရိုဖိုင်ပုံ</th>
                                <th>အမည်</th>
                                <th>အီးမေးလ်</th>
                                <th>ဖုန်းနံပါတ်</th>
                                <th>လုပ်ဆောင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($accountList as $item)
                                <tr class="text-center">
                                    <td> <img
                                            src="{{ $item->profile == null ? asset('Image/default.jpg') : asset('FarmerProfileImg/' . $item->profile) }}"
                                            class="img-thumbnail rounded-circle profile-img" alt="Profile Image"> </td>
                                    <td> {{ $item->name }} </td>
                                    <td>
                                        {{ $item->email }} </td>
                                    <td>
                                        {{ $item->phone == null ? '...' : $item->phone }} </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('farmer#farmerDetail', $item->id) }}"
                                                class="btn btn-outline-info border-0" title="ကြည့်ရန်"> <i
                                                    class="fa-solid fa-eye"></i> </a>
                                            <a href=" {{ route('farmer#farmList', $item->id) }} " class="btn btn-primary">
                                                စိုက်ခင်းမြေကြည့်ရန် </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div
                        class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                        <span>{{ $accountList->links() }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
    </div>
@endsection
