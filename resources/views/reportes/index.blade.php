    @extends('layouts.app')

    @section('content')
        <div class="col-12 p-20 mb-3">
            <h2></h2>
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <h4>REPORTE POR ESTADO DEL {{ $departamentoNombre }}</h4>
                        </div>
                    </div>
                </div>
            </div>


            <form id="filtro" class="mb-4">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <label>FECHA INICIO</label>
                        <input type="date" name="fecha_inicio" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>FECHA FIN</label>
                        <input type="date" name="fecha_fin" class="form-control" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">FILTRAR</button>
                    </div>
                </div>
            </form>

            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">ESTAD0S POR RANGO DE FECHAS</h5>
                    <p class="mb-3">DISTRIBUCION DE REGISTROS</p>


                    <div style="max-width:350px; margin:auto;">
                        <canvas id="graficoEstados" style="width:100%; height:350px;"></canvas>
                    </div>
                </div>
            </div>


        </div>
    @endsection

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('graficoEstados').getContext('2d');
            let chart;

            document.getElementById('filtro').addEventListener('submit', function(e) {
                e.preventDefault();

                const params = new URLSearchParams(new FormData(this));
                fetch("{{ route('reportes.data', $departamentoId) }}?" + params)
                    .then(res => res.json())
                    .then(data => {
                        //console.log(data);
                        if (chart) chart.destroy();
                        chart = new Chart(ctx, {
                            type: 'pie',
                            data: {
                                labels: data.labels,
                                datasets: [{
                                    data: data.data,
                                    backgroundColor: [
                                        'rgba(255,99,132,0.6)',
                                        'rgba(54,162,235,0.6)',
                                        'rgba(255,206,86,0.6)',
                                        'rgba(75,192,192,0.6)',
                                        'rgba(153,102,255,0.6)',
                                        'rgba(255,159,64,0.6)'
                                    ]
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'bottom'
                                    },
                                    title: {
                                        display: true,
                                        text: 'Estados por rango de fechas'
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                const dataset = context.dataset;
                                                const value = dataset.data[context.dataIndex];
                                                return `${context.label}: ${value}`;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    });
            });
        </script>
    @endpush
