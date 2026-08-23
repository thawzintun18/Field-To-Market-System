@switch($status)

    {{-- Pending --}}
    @case('pending')

        <span class="badge bg-warning text-dark">

            <i class="fa-solid fa-clock me-1"></i>

            စောင့်ဆိုင်းနေသည်

        </span>

    @break


    {{-- Shipped --}}
    @case('shipped')

        <span class="badge bg-primary">

            <i class="fa-solid fa-box me-1"></i>

            ပို့ဆောင်ရန် အသင့်ဖြစ်သည်

        </span>

    @break


    {{-- In Transit --}}
    @case('inTransit')

        <span class="badge bg-info text-dark">

            <i class="fa-solid fa-truck-fast me-1"></i>

            ပို့ဆောင်နေသည်

        </span>

    @break


    {{-- Delivered --}}
    @case('delivered')

        <span class="badge bg-success">

            <i class="fa-solid fa-circle-check me-1"></i>

            ပစ္စည်းရောက်ရှိပြီး

        </span>

    @break


    {{-- Rejected --}}
    @case('rejected')

        <span class="badge bg-danger">

            <i class="fa-solid fa-ban me-1"></i>

            ငြင်းပယ်ပြီး

        </span>

    @break


    {{-- Cancelled --}}
    @case('cancelled')

        <span class="badge bg-dark">

            <i class="fa-solid fa-circle-xmark me-1"></i>

            ပယ်ဖျက်ပြီး

        </span>

    @break


    @default

        <span class="badge bg-secondary">

            {{ $status ?? 'Unknown' }}

        </span>

@endswitch
