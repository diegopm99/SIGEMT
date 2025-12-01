@extends('layouts.admin')

@section('content')
    <h2>Dashboard</h2>
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Total Mantenimientos</h6>
                    <h2 id="cardTotalMantenimientos" class="fw-bold text-primary">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Preventivos</h6>
                    <h2 id="cardPreventivos" class="fw-bold text-success">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Correctivos</h6>
                    <h2 id="cardCorrectivos" class="fw-bold text-danger">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase">Componentes Disponibles</h6>
                    <h2 id="cardComponentesOperativos" class="fw-bold text-info">0</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficas -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Mantenimientos por mes</div>
                <div class="card-body">
                    <div id="chartMantenimientosMes"></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Tipos de mantenimiento</div>
                <div class="card-body">
                    <div id="chartTipos"></div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Tipos de bienes más atendidos</div>
                <div class="card-body">
                    <div id="chartTiposBienes"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Mantenimientos por Mes
            $.get('/admin/dashboard/mantenimientos-por-mes', function(res) {
                var chart = new ApexCharts(document.querySelector("#chartMantenimientosMes"), {
                    chart: {
                        type: 'line',
                        height: 300
                    },
                    series: [{
                        name: 'Mantenimientos',
                        data: res.values
                    }],
                    xaxis: {
                        categories: res.labels
                    },
                    colors: ['#0d6efd']
                });
                chart.render()
                $("#cardTotalMantenimientos").text(res.values.reduce((a, b) => a + b, 0))
            })

            // Tipos de mantenimiento
            $.get('/admin/dashboard/tipos-mantenimiento', function(res) {
                console.log(res)
                var chart = new ApexCharts(document.querySelector("#chartTipos"), {
                    chart: {
                        type: 'donut',
                        height: 300
                    },
                    series: res.values,
                    labels: res.labels,
                    colors: ['#198754', '#dc3545']
                })
                chart.render();
                let preventivosIndex = res.labels.indexOf('Preventivo')
                let correctivosIndex = res.labels.indexOf('Correctivo')
                if (preventivosIndex >= 0) {
                    $("#cardPreventivos").text(res.values[preventivosIndex])
                }
                if (correctivosIndex >= 0) {
                    $("#cardCorrectivos").text(res.values[correctivosIndex])
                }
            })

            // Tipos bienes más atendidos
            $.get('/admin/dashboard/tipos-bienes-atendidos', function(res) {
                var chart = new ApexCharts(document.querySelector("#chartTiposBienes"), {
                    chart: {
                        type: 'bar',
                        height: 300
                    },
                    series: [{
                        name: 'Mantenimientos',
                        data: res.values
                    }],
                    xaxis: {
                        categories: res.labels
                    }
                })
                chart.render()
            });

            // Total de componentes operativos
            $.get('/admin/dashboard/componentes-operativos', function(res) {
                $("#cardComponentesOperativos").text(res.total)
            })

        })
    </script>
@endpush
