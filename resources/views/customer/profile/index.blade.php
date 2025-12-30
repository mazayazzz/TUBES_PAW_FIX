@extends('customer-layout')

@section('customertitle', 'Profile | My Cinema App')

@section('contentcustomer')
<div class="container mx-auto mt-12">
    <h1 class="text-4xl font-bold text-left text-white ">Profil Pengguna</h1>
    <p class="sub-title text-left text-white flex items-start gap-5 mt-5">Kelola informasi akun Anda</p>

    <!-- WRAPPER FLEX -->
    <div class="flex items-start gap-10 mt-6">

        <!-- ICON -->
        <div>
            <i class="fas fa-user-circle text-9xl text-white"></i>
        </div>

        <!-- INFO USER -->
        <div class="space-y-4">
            <div>
                <h3 class="info-title font-bold">USERNAME</h3>
                <p class="info-content font-semibold">{{ auth()->user()->name }}</p>
            </div>

            <div>
                <h3 class="info-title font-bold">EMAIL</h3>
                <p class="info-content font-semibold">{{ auth()->user()->email }}</p>
            </div>
        </div>

        
    </div>

    <!-- LOGOUT (PASTI DI BAWAH) -->
        <div class="logout-wrapper mx-auto mt-12">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>

</div>
@endsection

<style>
    .profile-page .sub-title{
    font-size: 1.1rem;
    opacity: .9;
}

.profile-wrapper{
    display: flex;
    align-items: flex-start;
    gap: 28px;
    margin-top: 22px;
}

/* Icon */
.profile-icon i{
    font-size: 7rem;   /* setara ~text-9xl */
    color: #fff;
    line-height: 1;
}

/* Panel kanan: info + logout jadi satu desain */
.profile-panel{
    width: 100%;
    max-width: 520px;
    background: rgba(255,255,255,0.10);
    border: 1px solid rgba(255,255,255,0.20);
    border-radius: 14px;
    padding: 18px 20px;
    backdrop-filter: blur(6px);
}

/* Info */
.profile-info{
    display: grid;
    gap: 14px;
}

.info-title{
    color: #fff;
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: .5px;
}

.info-content{
    color: #000;
    font-size: 1.1rem;
    font-weight: 700;
    background: rgba(255,255,255,0.92);
    border-radius: 10px;
    padding: 10px 12px;
    margin-top: 6px;
}

/* Logout di bawah */
.profile-actions{
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid rgba(255,255,255,0.20);
}

.logout-btn{
    width: 100px;
    padding: 12px 4px;
    border-radius: 10px;
    background: #CFAB7A;
    color: #ffffffff;
    font-weight: 500;
    border: none;
    cursor: pointer;
    transition: background-color .2s ease;
}

.logout-btn:hover{
    background: #b89461;
}

/* Responsif */
@media (max-width: 768px){
    .profile-wrapper{
        flex-direction: column;
        align-items: flex-start;
    }
    .profile-icon i{
        font-size: 6rem;
    }
    .profile-panel{
        max-width: 100%;
    }
}

</style>