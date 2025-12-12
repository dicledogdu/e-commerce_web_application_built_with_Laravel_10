@extends('admin.layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Kontrol Paneli</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Ana Sayfa</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->
        <div class="row">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-info elevation-1"><i class="fas fa-shopping-cart"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Toplam Sipariş</span>
                        <span class="info-box-number">{{$totalOrders}}</span>
                        <span class="info-box-text">Aktif Siparişler</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-success elevation-1"><i class="fas fa-box"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Toplam Ürün</span>
                        <span class="info-box-number">{{$totalProducts}}</span>
                        <span class="info-box-text">Stokta Ürünler</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Toplam Müşteri</span>
                        <span class="info-box-number">{{$totalCustomers}}</span>
                        <span class="info-box-text">Kayıtlı Müşteriler</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-money-bill-wave"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Toplam Satış</span>
                        <span class="info-box-number">{{number_format($totalRevenue, 2)}}₺</span>
                        <span class="info-box-text">Genel Gelir</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-chart-line mr-1"></i>
                            Bu Ayki Gelir
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <h2 class="text-success">{{number_format($RevenueThisMonth, 2)}}₺</h2>
                            <p class="text-muted">Bu ay toplanan toplam gelir</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-calendar mr-1"></i>
                            Sipariş Durumu Dağılımı
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="text-warning">
                                    <h4>{{$pendingOrders ?? 0}}</h4>
                                    <small>Bekleyen</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-info">
                                    <h4>{{$shippedOrders ?? 0}}</h4>
                                    <small>Kargolandı</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-success">
                                    <h4>{{$deliveredOrders ?? 0}}</h4>
                                    <small>Teslim Edildi</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list mr-1"></i>
                            Son Siparişler
                        </h3>
                        <div class="card-tools">
                            <a href="{{route('orders.index')}}" class="btn btn-primary btn-sm">
                                Tüm Siparişleri Gör
                            </a>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>Sipariş ID</th>
                                    <th>Müşteri</th>
                                    <th>Durum</th>
                                    <th>Tutar</th>
                                    <th>Tarih</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($recentOrders) && $recentOrders->isNotEmpty())
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td>
                                                <a href="{{route('orders.detail', $order->id)}}" class="text-primary">
                                                    #{{$order->id}}
                                                </a>
                                            </td>
                                            <td>{{$order->first_name}} {{$order->last_name}}</td>
                                            <td>
                                                @if($order->status == 'pending')
                                                    <span class="badge badge-warning">Beklemede</span>
                                                @elseif($order->status == 'shipped')
                                                    <span class="badge badge-info">Kargolandı</span>
                                                @elseif($order->status == 'delivered')
                                                    <span class="badge badge-success">Teslim Edildi</span>
                                                @elseif($order->status == 'cancelled')
                                                    <span class="badge badge-danger">İptal Edildi</span>
                                                @else
                                                    <span class="badge badge-secondary">{{$order->status}}</span>
                                                @endif
                                            </td>
                                            <td>{{number_format($order->grand_total, 2)}}₺</td>
                                            <td>{{$order->created_at->format('d.m.Y H:i')}}</td>
                                            <td>
                                                <a href="{{route('orders.detail', $order->id)}}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center">Henüz sipariş bulunmamaktadır.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-chart-bar mr-1"></i>
                            Haftalık Gelir Grafiği
                        </h3>
                    </div>
                    <div class="card-body">
                        <canvas id="weeklyRevenueChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-chart-pie mr-1"></i>
                            Sipariş Durumu Dağılımı
                        </h3>
                    </div>
                    <div class="card-body">
                        <canvas id="orderStatusChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-bolt mr-1"></i>
                            Hızlı İşlemler
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <a href="{{route('orders.index')}}" class="btn btn-outline-primary btn-block">
                                    <i class="fas fa-shopping-cart mr-2"></i>
                                    Siparişleri Yönet
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{route('products.index')}}" class="btn btn-outline-success btn-block">
                                    <i class="fas fa-box mr-2"></i>
                                    Ürünleri Yönet
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{route('categories.index')}}" class="btn btn-outline-info btn-block">
                                    <i class="fas fa-tags mr-2"></i>
                                    Kategorileri Yönet
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{route('users.index')}}" class="btn btn-outline-warning btn-block">
                                    <i class="fas fa-users mr-2"></i>
                                    Müşterileri Yönet
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
@endsection

@section('customJs')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Auto-refresh dashboard every 5 minutes
        setInterval(function() {
            location.reload();
        }, 300000); // 5 minutes

        // Weekly Revenue Chart
        const weeklyRevenueCtx = document.getElementById('weeklyRevenueChart').getContext('2d');
        new Chart(weeklyRevenueCtx, {
            type: 'line',
            data: {
                labels: @json(collect($weeklyRevenue ?? [])->pluck('week')),
                datasets: [{
                    label: 'Haftalık Gelir (₺)',
                    data: @json(collect($weeklyRevenue ?? [])->pluck('revenue')),
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value + '₺';
                            }
                        }
                    }
                }
            }
        });

        // Order Status Chart
        const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
        new Chart(orderStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Bekleyen', 'Kargolandı', 'Teslim Edildi', 'İptal Edildi'],
                datasets: [{
                    data: [
                        {{$pendingOrders ?? 0}},
                        {{$shippedOrders ?? 0}},
                        {{$deliveredOrders ?? 0}},
                        {{$cancelledOrders ?? 0}}
                    ],
                    backgroundColor: [
                        '#ffc107',
                        '#17a2b8',
                        '#28a745',
                        '#dc3545'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endsection
