<x-app-layout>
    @section('title', 'Dashboard')

    @section('content')
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <span class="avatar avatar-md bg-primary text-white rounded-circle"><i
                                        class="mdi mdi-cube-outline"></i></span>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-1">Total Proyek</h6>
                                <h3 class="mb-0 fw-bold text-primary"></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <span class="avatar avatar-md bg-info text-white rounded-circle"><i
                                        class="mdi mdi-shape"></i></span>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-1">Total Bank</h6>
                                <h3 class="mb-0 fw-bold text-info"></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Proyek Terbaru</h5>
                            <a href="">Lihat Semua</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Kategori</th>
                                        <th>Bank</th>
                                        <th>Pelanggan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0">Info Manajemen</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-3"><i class="mdi mdi-check-circle text-success me-2"></i> CRUD Proyek & Manajemen</li>
                                <li class="mb-3"><i class="mdi mdi-magnify text-primary me-2"></i> Pencarian & Pagination
                                </li>
                                <li class="mb-3"><i class="mdi mdi-bell text-warning me-2"></i> Validasi & Notifikasi</li>
                                <li><i class="mdi mdi-format-paint text-info me-2"></i> UI modern Sneat + Bootstrap 5</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
</x-app-layout>
