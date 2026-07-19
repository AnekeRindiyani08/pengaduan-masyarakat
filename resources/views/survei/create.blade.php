@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-warning">
        <h4>⭐ Survei Kepuasan</h4>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/survei') }}" method="POST">

            @csrf

            <h5>Berikan Penilaian Anda</h5>

            <div class="rating mb-4">

                <input type="hidden" name="rating" id="rating">

                <span class="star" data-value="1">&#9733;</span>
                <span class="star" data-value="2">&#9733;</span>
                <span class="star" data-value="3">&#9733;</span>
                <span class="star" data-value="4">&#9733;</span>
                <span class="star" data-value="5">&#9733;</span>

            </div>

            <div class="mb-3">

                <label>Catatan</label>

                <textarea
                    class="form-control"
                    rows="4"
                    name="catatan"
                    placeholder="Masukkan saran atau masukan..."
                ></textarea>

            </div>

            <button class="btn btn-warning">
                Kirim Survei
            </button>

        </form>

    </div>

</div>

<style>
.star{
    font-size:40px;
    cursor:pointer;
    color:#ccc;
}

.star.active{
    color:gold;
}
</style>

<script>

const stars=document.querySelectorAll('.star');
const rating=document.getElementById('rating');

stars.forEach(star=>{

    star.addEventListener('click',function(){

        let value=this.dataset.value;

        rating.value=value;

        stars.forEach(s=>s.classList.remove('active'));

        for(let i=0;i<value;i++){

            stars[i].classList.add('active');

        }

    });

});

</script>

@endsection