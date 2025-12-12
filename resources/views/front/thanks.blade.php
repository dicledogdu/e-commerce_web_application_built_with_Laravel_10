@extends('front.layouts.app')

@section('content')

    <section class="container">
        <div class="col-md-12 text-center py-5">
            <h1>TEŞEKKÜRLER!</h1>
            @if(Session::has('success'))
            <div>
                {{Session::get('success')}}
            </div>
            @endif
            <p>Sipariş numaranız: {{ $id }}</p>
        </div>
    </section>
@endsection
