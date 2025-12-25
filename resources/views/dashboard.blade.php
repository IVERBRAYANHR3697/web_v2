@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h1 class="mb-4">TABLERO PRINCIPAL</h1>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-4">

                    {{-- Partes de Hoy --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="card style-5 bg-primary text-white mb-md-0 mb-4 shadow-sm">
                            <div class="card-content">
                                <div class="card-top-content d-flex justify-content-center py-3">
                                    <div class="icon-wrapper">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                            height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                            <line x1="16" x2="8" y1="13" y2="13" />
                                            <line x1="16" x2="8" y1="17" y2="17" />
                                            <polyline points="10 9 9 9 8 9" />
                                        </svg>

                                    </div>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-2">PARTES DE HOY</h5>
                                    <p class="h3 mb-0">{{ $partesHoy }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Partes Verificadas --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="card style-5 bg-success text-white mb-md-0 mb-4 shadow-sm">
                            <div class="card-content">
                                <div class="card-top-content d-flex justify-content-center py-3">
                                    <div class="icon-wrapper">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                            height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                            <polyline points="22 4 12 14.01 9 11.01" />
                                        </svg>

                                    </div>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-2">PARTES VERIFICADOS</h5>
                                    <p class="h3 mb-0">{{ $partesVerif }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Partes sin Verificar --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="card style-5 bg-danger text-white mb-md-0 mb-4 shadow-sm">
                            <div class="card-content">
                                <div class="card-top-content d-flex justify-content-center py-3">
                                    <div class="icon-wrapper">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                            height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="15" x2="9" y1="9" y2="15" />
                                            <line x1="9" x2="15" y1="9" y2="15" />
                                        </svg>

                                    </div>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-2">PARTES SIN VERIFICAR</h5>
                                    <p class="h3 mb-0">{{ $partesPend }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Partes Aprobadas --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="card style-5 bg-info text-white mb-md-0 mb-4 shadow-sm">
                            <div class="card-content">
                                <div class="card-top-content d-flex justify-content-center py-3">
                                    <div class="icon-wrapper">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                            height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>

                                    </div>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-2">PARTES APROBADOS</h5>
                                    <p class="h3 mb-0">{{ $partesAprob }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Total Staff --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="card style-5 bg-warning text-dark mb-md-0 mb-4 shadow-sm">

                            <div class="card-content">
                                <div class="card-top-content d-flex justify-content-center py-3">
                                    <div class="icon-wrapper">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"
                                            fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-2">PERSONAL</h5>
                                    <p class="h3 mb-0">{{ $totalStaff }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Total Departamentos --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="card style-5 bg-secondary text-white mb-md-0 mb-4 shadow-sm">
                            <div class="card-content">
                                <div class="card-top-content d-flex justify-content-center py-3">
                                    <div class="icon-wrapper">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                            height="24" class="main-grid-item-icon" fill="none"
                                            stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2">
                                            <polygon points="12 2 2 7 12 12 22 7 12 2" />
                                            <polyline points="2 17 12 22 22 17" />
                                            <polyline points="2 12 12 17 22 12" />
                                        </svg>

                                    </div>
                                </div>
                                <div class="card-body text-center">
                                    <h6 class="card-title mb-2">DPTOS</h6>
                                    <h6 class="card-title mb-2">REPARTICIONES</h6>
                                    <p class="h3 mb-0">{{ $totalDeptos }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Total Usuarios --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="card style-5 bg-dark text-white mb-md-0 mb-4 shadow-sm">
                            <div class="card-content">
                                <div class="card-top-content d-flex justify-content-center py-3">
                                    <div class="icon-wrapper">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                            height="24" class="main-grid-item-icon" fill="none"
                                            stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                            <circle cx="8.5" cy="7" r="4" />
                                            <polyline points="17 11 19 13 23 9" />
                                        </svg>

                                    </div>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title mb-2">USUARIOS</h5>
                                    <p class="h3 mb-0">{{ $totalUsers }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">DISTRIBUCION GLOBAL DE ESTADOS</h5>
                        <p class="mb-3">DE LOS REGISTROS DE HOY</p>

                        <div style="width:100%; height:350px;">
                            <canvas id="graficoGlobal"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between">
                            <h5 class="card-title mb-3">Parte General del estado mayor general</h5>

                            {{-- Botón de Configuración (arriba a la derecha) --}}
                            <button type="button" class="btn btn-outline-secondary btn-sm" title="Configuración"
                                id="btnConfigGeneral">
                                <!-- https://feathericons.dev/?search=settings&iconset=feather -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                    height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                    <circle cx="12" cy="12" r="3" />
                                    <path
                                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                                </svg>

                            </button>
                        </div>

                        <div class="text-center">
                            <form id="parteGeneralForm" method="GET" target="_blank" class="mx-auto"
                                style="max-width: 360px;">
                                <div class="mb-3">
                                    <input type="date" id="fechaParteGeneral" name="fecha"
                                        class="form-control text-center" max="{{ now()->toDateString() }}" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> Generar PDF
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="configGeneralModal" tabindex="-1" aria-hidden="true"
            aria-labelledby="configGeneralLabel">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="configGeneralLabel">Configuración de Parte General</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar">
                            <svg> ... </svg>
                        </button>
                    </div>

                    <form id="configGeneralForm">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="cfg_titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" id="cfg_titulo" name="titulo"
                                    maxlength="255">
                            </div>
                            <div class="mb-3">
                                <label for="cfg_comandante" class="form-label">Comandante</label>
                                <input type="text" class="form-control" id="cfg_comandante" name="comandante"
                                    maxlength="255">
                            </div>
                            <div class="mb-3">
                                <label for="cfg_pie" class="form-label">Pie de firma</label>
                                <input type="text" class="form-control" id="cfg_pie" name="pie_de_firma"
                                    maxlength="255">
                            </div>

                            <div id="cfg_alert" class="alert alert-success d-none mb-0" role="alert">
                                Configuración actualizada.
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal"><i
                                    class="flaticon-cancel-12"></i> Cerrar</button>
                            <button type="submit" class="btn btn-primary">
                                Actualizar datos
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>




    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.getElementById('parteGeneralForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const fecha = document.getElementById('fechaParteGeneral').value;
            if (!fecha) {
                alert('Por favor, seleccione una fecha.');
                return;
            }
            const url = `/parte-general/${fecha}`;
            window.open(url, '_blank');
        });
        const ctxGlobal = document.getElementById('graficoGlobal').getContext('2d');


        new Chart(ctxGlobal, {
            type: 'pie',
            data: {
                labels: @json($labelsGlobal),
                datasets: [{
                    data: @json($dataGlobal),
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
                        position: 'bottom',
                        labels: {
                            generateLabels: function(chart) {
                                const data = chart.data;
                                if (data.labels.length && data.datasets.length) {
                                    return data.labels.map((label, i) => {
                                        const value = data.datasets[0].data[i];
                                        const bgColor = data.datasets[0].backgroundColor[i];
                                        return {
                                            text: `${label} (${value})`,
                                            fillStyle: bgColor,
                                            strokeStyle: bgColor,
                                            index: i
                                        };
                                    });
                                }
                                return [];
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Estados – Totales históricos hoy'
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
    </script>
    <script>
        (function() {
            const btn = document.getElementById('btnConfigGeneral');
            const modalEl = document.getElementById('configGeneralModal');
            const modal = new bootstrap.Modal(modalEl);
            const form = document.getElementById('configGeneralForm');
            const alertBox = document.getElementById('cfg_alert');

            const inpTitulo = document.getElementById('cfg_titulo');
            const inpComandante = document.getElementById('cfg_comandante');
            const inpPie = document.getElementById('cfg_pie');

            btn.addEventListener('click', async () => {
                alertBox.classList.add('d-none');

                try {
                    const res = await fetch('{{ route('dashboard.config.show') }}', {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const data = await res.json();


                    inpTitulo.value = data.titulo ?? '';
                    inpComandante.value = data.comandante ?? '';
                    inpPie.value = data.pie_de_firma ?? '';

                    modal.show();
                } catch (e) {
                    console.error(e);

                    inpTitulo.value = '';
                    inpComandante.value = '';
                    inpPie.value = '';
                    modal.show();
                }
            });

            form.addEventListener('submit', async (ev) => {
                ev.preventDefault();
                alertBox.classList.add('d-none');

                const payload = {
                    titulo: inpTitulo.value || null,
                    comandante: inpComandante.value || null,
                    pie_de_firma: inpPie.value || null
                };

                try {
                    const res = await fetch('{{ route('dashboard.config.update') }}', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(payload)
                    });

                    const data = await res.json();
                    if (data.ok) {

                        alertBox.classList.remove('d-none');
                    } else {
                        console.error('Error de actualización', data);
                        alert('No se pudo actualizar.');
                    }
                } catch (e) {
                    console.error(e);
                    alert('Ocurrió un error al actualizar.');
                }
            });
        })();
    </script>
@endpush
