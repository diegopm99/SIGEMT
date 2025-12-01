@extends('layouts.admin')

@section('title', 'Cargar data de patrimonio')

@section('content')

    <style>
        .patrimonio-import-container {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .patrimonio-import-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }

        .patrimonio-import-card .card-header {
            background: #3b5998;
            color: white;
            font-weight: bold;
            padding: 15px 20px;
            text-align: center;
            font-size: 1.2rem;
            border: none;
        }

        .patrimonio-import-card .card-title {
            color: #3b5998;
            margin-bottom: 25px;
            font-weight: 600;
            text-align: center;
        }

        .patrimonio-import-card .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
        }

        .patrimonio-import-card .form-control {
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s;
        }

        .patrimonio-import-card .form-control:focus {
            border-color: #3b5998;
            box-shadow: 0 0 0 0.25rem rgba(59, 89, 152, 0.25);
        }

        .patrimonio-import-card .btn-patrimonio {
            background-color: #3b5998;
            border-color: #3b5998;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
            color: white;
        }

        .patrimonio-import-card .btn-patrimonio:hover {
            background-color: #2d4373;
            border-color: #2d4373;
            transform: translateY(-2px);
            color: white;
        }

        .patrimonio-import-card .card-footer {
            background-color: #dfe3ee;
            color: #555;
            font-size: 0.9rem;
            border: none;
        }

        .patrimonio-upload-icon {
            font-size: 3rem;
            color: #3b5998;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .patrimonio-import-card {
                width: 100% !important;
                max-width: 100%;
            }

            .patrimonio-import-card .card-body {
                padding: 20px;
            }

            .patrimonio-import-card .card-title {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 576px) {
            .patrimonio-import-container {
                padding: 15px;
            }

            .patrimonio-import-card .card-header {
                padding: 12px 15px;
                font-size: 1.1rem;
            }

            .patrimonio-import-card .card-body {
                padding: 15px;
            }

            .patrimonio-import-card .btn-patrimonio {
                padding: 8px 16px;
            }
        }
    </style>

    <div class="patrimonio-import-container d-flex justify-content-center align-items-center" style="height: 85vh">
        <div class="card patrimonio-import-card text-center">
            <div class="card-header">
                Sistema de Gestión de Mantenimientos
            </div>
            <div class="card-body">
                <div class="patrimonio-upload-icon">
                    <i class="fas fa-file-excel"></i>
                </div>
                <h5 class="card-title">Cargar data de patrimonio</h5>
                <form id="import-form" enctype="multipart/form-data">
                    <div class="mb-3 text-start">
                        <label for="excel-file" class="form-label">A continuación subir archivo Excel:</label>
                        <input class="form-control" type="file" name="file" id="excel-file"
                            accept=".xlsx, .xls, .csv">
                        <div class="form-text">Formatos aceptados: .xlsx, .xls, .csv</div>
                    </div>
                    <button class="btn btn-patrimonio" type="submit">
                        <i class="fas fa-upload me-2"></i>Cargar
                    </button>
                </form>
            </div>
            <div class="card-footer text-muted">
                Universidad Nacional de Educación "Enrique Guzmán y Valle"
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('#import-form').on('submit', function(e) {
                e.preventDefault()
                if (validateForm()) {
                    Swal.fire({
                        title: "¿Está seguro?",
                        text: "La data actual se eliminará por completo.",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Sí, confirmar",
                        cancelButtonText: "Cancelar"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#loader').show()
                            importarData()
                        }
                    });
                }
            })

            function validateForm() {
                const fileInput = $('#excel-file')[0];
                if (!fileInput.files.length) {
                    toastr.warning('Por favor selecciona un archivo');
                    return false;
                }
                return true;
            }

            function importarData() {
                const formData = new FormData($('#import-form')[0])
                $.ajax({
                    url: '/admin/patrimonio/import',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('#csrf-token').attr('content')
                    },
                    success: function(response) {
                        console.log(response)
                        if (response.success) {
                            $('#loader').hide()
                            Swal.fire({
                                title: "Completado!",
                                text: response.stats,
                                icon: "success"
                            })
                            $('#excel-file').val("")
                        } else {
                            toastr.error('Ocurrió un error en el servidor.')
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Error de conexión';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        showResult('danger', errorMessage);
                    }
                })
            }
        })
    </script>
@endpush
