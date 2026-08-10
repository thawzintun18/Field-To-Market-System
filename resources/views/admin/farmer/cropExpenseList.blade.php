@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">စိုက်ပျိုးစရိတ်စာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('farmer#farmList', $user_id) }}">စိုက်ခင်းမြေစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">စိုက်ပျိုးစရိတ်စာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="crop-nav-wrapper">

            <div class="crop-nav">

                {{-- Crop List --}}
                <a href="{{ route('farmer#farmerCropList', [$farmer_id , $user_id]) }}" class="nav-link-item ">

                    <i class="ti ti-seeding me-1"></i>
                    သီးနှံစာရင်း

                </a>


                {{-- Harvest --}}
                <a href="{{ route('farmer#harvestList', [$farmer_id , $user_id]) }}" class="nav-link-item">

                    <i class="ti ti-basket me-1"></i>
                    ရိတ်သိမ်းစာရင်း

                </a>


                {{-- Crop Expense --}}
                <a href="{{ route('farmer#cropExpenseList', [$farmer_id , $user_id]) }}"
                    class="nav-link-item {{ request()->routeIs('farmer#cropExpenseList') ? 'active' : '' }}">

                    <i class="ti ti-wallet me-1"></i>
                    စိုက်ပျိုးစရိတ်

                </a>


                {{-- Purchase Request --}}
                <a href="{{ route('farmer#purchaseRequestList', [$farmer_id , $user_id]) }}" class="nav-link-item">

                    <i class="ti ti-file-invoice me-1"></i>
                    ဝယ်ယူတောင်းဆိုမှု

                </a>

            </div>

            <div class="expense-section my-4">

                {{-- Total Expense --}}
                <div class="total-expense-card mb-4">

                    <div class="total-expense-icon">
                        <i class="ti ti-wallet"></i>
                    </div>

                    <div class="total-expense-content">

                        <div class="total-expense-label">
                            စုစုပေါင်းကုန်ကျစရိတ်
                        </div>

                        <div class="total-expense-amount">

                            {{ $totalExpense }}

                            <span>ကျပ်</span>

                        </div>

                    </div>

                </div>


                {{-- Expense Cards --}}
                <div class="row g-4">

                    @forelse ($cropExpenseList as $item)
                        <div class="col-12 col-md-6 col-lg-4">

                            <div class="expense-card">

                                {{-- Top --}}
                                <div class="expense-card-top">

                                    <div class="expense-type">

                                        {{ $item->expense_type ?? 'အမျိုးအစားမရှိ' }}

                                    </div>

                                    <div class="expense-date">

                                        <i class="ti ti-calendar me-1"></i>

                                        {{ $item->expense_date ?? 'ရက်စွဲမရှိ' }}

                                    </div>

                                </div>


                                {{-- Body --}}
                                <div class="expense-card-body">

                                    {{-- Crop --}}
                                    <div class="expense-crop-name">

                                        {{ $item->farm_size_acre }}ဧက <span>တွင်စိုက်ပျိုးထားသော သီးနှံကုန်ကျစရိတ်</span>

                                    </div>


                                    {{-- Farmer --}}
                                    <div class="expense-farmer">

                                        <i class="ti ti-user me-1"></i>

                                        {{ $item->farmer_name }}

                                    </div>


                                    {{-- Amount --}}
                                    <div class="expense-amount-box">

                                        <div class="amount-icon">

                                            <i class="ti ti-cash"></i>

                                        </div>

                                        <div>

                                            <small>
                                                ကုန်ကျငွေ
                                            </small>

                                            <h4>

                                                {{ $item->amount }}

                                                <span>ကျပ်</span>

                                            </h4>

                                        </div>

                                    </div>


                                    {{-- Description --}}
                                    @if ($item->description)
                                        <div class="expense-description">

                                            <i class="ti ti-align-left me-1"></i>

                                            {{ $item->description }}

                                        </div>
                                    @endif


                                    {{-- Receipt --}}
                                    @if ($item->receipt_image)
                                        <div class="receipt-area">

                                            <div class="receipt-title">
                                                <i class="ti ti-photo me-1"></i>
                                                ဘောက်ချာ / ဓာတ်ပုံ
                                            </div>

                                            <img src="{{ asset('CropExpenseReceiptImages/' . $item->receipt_image) }}"
                                                class="receipt-thumbnail receipt-click"
                                                data-image="{{ asset('CropExpenseReceiptImages/' . $item->receipt_image) }}"
                                                data-title="{{ $item->expense_type }}" alt="Receipt">

                                        </div>
                                    @else
                                        <div class="no-receipt">

                                            <i class="ti ti-photo-off me-1"></i>

                                            ဘောက်ချာပုံ မရှိပါ

                                        </div>
                                    @endif

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="empty-expense">

                                {{-- <div class="empty-expense-icon">

                                    <i class="ti ti-wallet-off"></i>

                                </div> --}}

                                <h5>
                                    စိုက်ပျိုးစရိတ်စာရင်း မရှိသေးပါ
                                </h5>

                                <p>
                                    ဤသီးနှံအတွက် ကုန်ကျစရိတ်မှတ်တမ်း မတွေ့ရှိပါ။
                                </p>

                            </div>

                        </div>
                    @endforelse
                    {{-- Receipt Image Modal --}}
                    <div class="modal fade" id="receiptImageModal" tabindex="-1" aria-labelledby="receiptImageModalLabel"
                        aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered modal-lg">

                            <div class="modal-content receipt-modal">

                                <div class="modal-header">

                                    <h5 class="modal-title" id="receiptImageModalLabel">
                                        <i class="ti ti-receipt me-1"></i>
                                        ဘောက်ချာ
                                    </h5>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    </button>

                                </div>

                                <div class="modal-body text-center">

                                    <img id="receiptLargeImage" src="" class="receipt-large-image" alt="Receipt">

                                </div>

                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection

@section('ReceiptImg')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const receiptImages =
                document.querySelectorAll('.receipt-click');

            const modalElement =
                document.getElementById('receiptImageModal');

            const largeImage =
                document.getElementById('receiptLargeImage');

            const modalTitle =
                document.getElementById('receiptImageModalLabel');


            receiptImages.forEach(function(image) {

                image.addEventListener('click', function() {

                    const imageUrl =
                        this.getAttribute('data-image');

                    const title =
                        this.getAttribute('data-title');


                    largeImage.src = imageUrl;

                    modalTitle.innerHTML =
                        '<i class="ti ti-receipt me-1"></i> ' +
                        title;


                    const modal =
                        bootstrap.Modal.getOrCreateInstance(
                            modalElement
                        );

                    modal.show();

                });

            });

        });
    </script>
@endsection
