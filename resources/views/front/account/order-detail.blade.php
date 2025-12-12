@extends('front.layouts.app')
@section('content')
    <section class="section-5 pt-3 pb-3 mb-3 bg-white">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="#">Hesabım</a></li>
                    <li class="breadcrumb-item">Ayarlar</li>
                </ol>
            </div>
        </div>
    </section>

    <section class=" section-11 ">
        <div class="container  mt-5">
            <div class="row">
                <div class="col-md-3">
                    @include('front.account.common.sidebar')
                </div>
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="h5 mb-0 pt-2 pb-2">Sipariş: {{$order->id}}</h2>
                        </div>

                        <div class="card-body pb-0">
                            <!-- Info -->
                            <div class="card card-sm">
                                <div class="card-body bg-light mb-3">
                                    <div class="row">
                                        <div class="col-6 col-lg-3">
                                            <h6 class="heading-xxxs text-muted">Sipariş No:</h6>
                                            <p class="mb-lg-0 fs-sm fw-bold">
                                                {{$order->id}}
                                            </p>
                                        </div>
                                        <div class="col-6 col-lg-3">
                                            <h6 class="heading-xxxs text-muted">Kargoya Verilme Tarihi:</h6>
                                            <p class="mb-lg-0 fs-sm fw-bold">
                                                <time datetime="2019-10-01">
                                                    @if(!empty($order->shipped_date))
                                                        {{\Carbon\Carbon::parse($order->shipped_date)->format('d M,Y')}}
                                                    @else
                                                        Yok
                                                    @endif
                                                </time>
                                            </p>
                                        </div>
                                        <div class="col-6 col-lg-3">
                                            <h6 class="heading-xxxs text-muted">Durum:</h6>
                                            <p class="mb-0 fs-sm fw-bold">
                                                @if($order->status =='pending')
                                                    <span class="badge bg-danger">Beklemede</span>
                                                @elseif($order->status =='shipped')
                                                    <span class="badge bg-info">Kargolandı</span>
                                                @elseif($order->status =='delivered')
                                                    <span class="badge bg-success">Teslim Edildi</span>
                                                @else
                                                    <span class="badge bg-danger">İptal Edildi</span>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-6 col-lg-3">
                                            <h6 class="heading-xxxs text-muted">Sipariş Tutarı:</h6>
                                            <p class="mb-0 fs-sm fw-bold">
                                                ${{number_format($order->grand_total,2)}}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer p-3">
                            <h6 class="mb-7 h5 mt-4">Sipariş Kalemleri {{$orderItemsCount}}</h6>
                            <hr class="my-3">

                            <ul>
                                @foreach($orderItems as $item)
                                    <li class="list-group-item">
                                        <div class="row align-items-center">
                                            <div class="col-4 col-md-3 col-xl-2">
                                                @if($item->image)
                                                    <img class="card-img-top" src="{{ asset('uploads/products/' . $item->image) }}" alt="">
                                                @else
                                                    <img class="card-img-top" src="{{ asset('front-assets/images/product-1.jpg') }}" alt="">
                                                @endif
                                            </div>
                                            <div class="col">
                                                <p class="mb-4 fs-sm fw-bold">
                                                    <a class="text-body" href="product.html">{{{$item->name}}} x {{$item->qty}}</a> <br>
                                                    <span class="text-muted">${{$item->total}}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="card card-lg mb-5 mt-3">
                        <div class="card-body">
                            <h6 class="mt-0 mb-3 h5">Sipariş Toplamı</h6>
                            <ul>
                                <li class="list-group-item d-flex">
                                    <span>Ara Toplam</span>
                                    <span class="ms-auto">₺{{number_format($order->grand_total,2)}}</span>
                                </li>
                                <li class="list-group-item d-flex">
                                    <span>Kargo</span>
                                                                            <span class="ms-auto">₺0.00</span>
                                </li>
                                <li class="list-group-item d-flex fs-lg fw-bold">
                                    <span>Toplam</span>
                                    <span class="ms-auto">₺{{number_format($order->grand_total,2)}}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
