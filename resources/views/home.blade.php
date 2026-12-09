@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container mt-4 mb-5">
        <div class="border rounded-3 p-3 bg-white">
            <h5>Jumlah Karyawan per Posisi</h5>
            <canvas id="employeeChart"></canvas>
        </div>
    </div>
    <div class="container mb-5">
        <div class="border rounded-3 p-3 bg-white">
            <h5>Jumlah Karyawan per Kelompok Umur</h5>
            <div style="max-width: 400px; margin: auto;">
                <canvas id="ageChart"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        fetch('/chart-data')
            .then(response => response.json())
            .then(data => {
                new Chart(document.getElementById('employeeChart'), {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Jumlah Karyawan',
                            data: data.counts,
                        }],
                    },
                });

                new Chart(document.getElementById('ageChart'), {
                    type: 'doughnut',
                    data: {
                        labels: data.ageLabels,
                        datasets: [{
                            label: 'Jumlah Karyawan',
                            data: data.ageCounts,
                        }],
                    },
                });
            });
    </script>
@endpush