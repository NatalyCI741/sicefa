@extends('sigac::layouts.master')

@push('head')
<style>
    .tracking-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .tracking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .indicator-box {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .indicator-box.success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    .indicator-box.warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .indicator-box.info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    .chart-container {
        position: relative;
        height: 300px;
    }
</style>
@endpush

@push('breadcrumbs')
    <li class="breadcrumb-item active">Panel de Seguimiento</li>
@endpush

@section('content')
    <div class="container-fluid">
        <!-- Título y descripción -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="mb-2"><i class="fas fa-chart-line text-primary"></i> Panel de Seguimiento Académico</h2>
                        <p class="text-muted mb-0">Visualización de información organizada para el control y monitoreo de los procesos académicos</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Indicadores principales -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="indicator-box success">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">85%</h3>
                            <p class="mb-0">Asistencia Promedio</p>
                        </div>
                        <i class="fas fa-user-check fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="indicator-box info">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">142</h3>
                            <p class="mb-0">Programas Activos</p>
                        </div>
                        <i class="fas fa-book fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="indicator-box warning">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">23</h3>
                            <p class="mb-0">Novedades Pendientes</p>
                        </div>
                        <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="indicator-box">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">92%</h3>
                            <p class="mb-0">Cumplimiento Trimestral</p>
                        </div>
                        <i class="fas fa-chart-pie fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tablas informativas y reportes -->
        <div class="row">
            <!-- Tabla de Estados de Programación -->
            <div class="col-lg-6 col-12 mb-4">
                <div class="card tracking-card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Estados de Programación</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Trimestre</th>
                                        <th>Estado</th>
                                        <th>Progreso</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Primer Trimestre</td>
                                        <td><span class="badge badge-success">Completado</span></td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Segundo Trimestre</td>
                                        <td><span class="badge badge-success">Completado</span></td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Tercer Trimestre</td>
                                        <td><span class="badge badge-warning">En Proceso</span></td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-warning" role="progressbar" style="width: 75%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Cuarto Trimestre</td>
                                        <td><span class="badge badge-info">Pendiente</span></td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-info" role="progressbar" style="width: 0%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registros de Asistencia -->
            <div class="col-lg-6 col-12 mb-4">
                <div class="card tracking-card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Registros de Asistencia</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Programa</th>
                                        <th>Asistencia</th>
                                        <th>Tendencia</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Análisis y Desarrollo de Software</td>
                                        <td>88%</td>
                                        <td><i class="fas fa-arrow-up text-success"></i> +5%</td>
                                    </tr>
                                    <tr>
                                        <td>Producción Multimedia</td>
                                        <td>82%</td>
                                        <td><i class="fas fa-arrow-up text-success"></i> +3%</td>
                                    </tr>
                                    <tr>
                                        <td>Gestión Empresarial</td>
                                        <td>75%</td>
                                        <td><i class="fas fa-arrow-down text-danger"></i> -2%</td>
                                    </tr>
                                    <tr>
                                        <td>Administración de Redes</td>
                                        <td>91%</td>
                                        <td><i class="fas fa-arrow-up text-success"></i> +7%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reportes Visuales -->
        <div class="row">
            <div class="col-lg-6 col-12 mb-4">
                <div class="card tracking-card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Distribución de Instructores</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="instructorsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-12 mb-4">
                <div class="card tracking-card shadow-sm">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-line"></i> Tendencia de Aprendices</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="apprenticesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información adicional -->
        <div class="row">
            <div class="col-12">
                <div class="card tracking-card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información del Sistema</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 border rounded">
                                    <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                    <h6>Total Aprendices</h6>
                                    <h4 class="text-primary">1,245</h4>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 border rounded">
                                    <i class="fas fa-chalkboard-teacher fa-2x text-success mb-2"></i>
                                    <h6>Total Instructores</h6>
                                    <h4 class="text-success">130</h4>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 border rounded">
                                    <i class="fas fa-building fa-2x text-info mb-2"></i>
                                    <h6>Ambientes Activos</h6>
                                    <h4 class="text-info">45</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gráfico de distribución de instructores
    const instructorsCtx = document.getElementById('instructorsChart').getContext('2d');
    new Chart(instructorsCtx, {
        type: 'doughnut',
        data: {
            labels: ['Planta', 'Contrato', 'Temporal'],
            datasets: [{
                data: [65, 45, 20],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(255, 206, 86, 0.8)'
                ],
                borderWidth: 2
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

    // Gráfico de tendencia de aprendices
    const apprenticesCtx = document.getElementById('apprenticesChart').getContext('2d');
    new Chart(apprenticesCtx, {
        type: 'line',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
            datasets: [{
                label: 'Aprendices Activos',
                data: [1200, 1230, 1215, 1245, 1220, 1245],
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 1100
                }
            }
        }
    });
</script>
@endpush
