<?php

require_once realpath(__DIR__ . "/../../../core/ViewHelpers.php");

startSection('title'); ?>
    Planes de clientes
<?php endSection(); ?>
<?php startSection('content'); ?>
    <button class="btn btn-outline-info mb-2" type="button" data-toggle="modal" data-target="#modalPago">Agregar Pago</button>

    <div class="card shadow-lg">
        <div class="card-body">
            <form id="formulario" onsubmit="register(event)">
                <div class="row">
                    <div class="col-lg-3 col-md-3">
                        <div class="form-group mb-3">
                            <label for="customers"><i class="fas fa-users"></i> Buscar Cliente</label>
                            <select class="form-control" id="customers" required></select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3">
                        <div class="form-group mb-3">
                            <label for="buscar_planes"><i class="fas fa-lista"></i> Buscar Plan</label>
                            <select class="form-control" id="buscar_planes" required></select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3">
                        <div class="form-group mb-3">
                            <label for="precio_plan"><i class="fas fa-dollar-sign"></i> Precio Plan</label>
                            <input type="text" id="precio_plan" class="form-control" disabled>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3">
                        <div class="d-grid gap-2">
                            <label for="">Accion</label>
                            <button class="btn btn-outline-primary btn-block" type="submit"><i class="fas fa-sign-in-alt"></i><span id="btnAccion"> Procesar</span></button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="row mb-2">
                <div class="col-md-4">
                    <label for="min">Desde</label>
                    <input class="form-control" id="min" type="date" name="plan_min">
                </div>
                <div class="col-md-4">
                    <label for="max">Hasta</label>
                    <input class="form-control" id="max" type="date" name="plan_max">
                </div>
            </div>
            <div class="table-responsive my-2">
                <table class="table table-striped table-hover display responsive nowrap" id="tablaPlanCliente" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>F. registro</th>
                            <th>Cliente</th>
                            <th>Plan</th>
                            <th>P. Plan</th>
                            <th>F. Venc.</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Pago</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="cliente" class="form-label">Cliente</label>
                        <input class="form-control" id="cliente" type="text" readonly>
                        <input type="hidden" id="id">
                    </div>
                    <div class="form-group mb-3">
                        <label for="plan" class="form-label">Plan</label>
                        <input class="form-control" id="plan" type="text" readonly>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-outline-primary" onclick="generarPago();">Pagar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalPago" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Pago</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frmPago" onsubmit="savePago(event)" autocomplete="off">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="nombre_cliente"><i class="fas fa-users"></i> Buscar Cliente</label>
                                    <select class="form-control" id="nombre_cliente" required></select>
                                    <input type="hidden" id="plan_detail_id" name="plan_detail_id" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="nombre_plan"><i class="fas fa-users"></i> Plan</label>
                                    <input type="text" id="nombre_plan" class="form-control" required readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label for="vencimiento"><i class="fas fa-users"></i> Vencimiento</label>
                                    <input type="text" id="vencimiento" class="form-control" required readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label for="precio"><i class="fas fa-users"></i> Precio Plan</label>
                                    <input type="text" id="precio" class="form-control" required readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-primary" type="submit">Procesar Pago</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lista de Pagos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div style="padding-bottom: 8px;">
                        <h5 class="d-inline">Cliente: </h5><h5 class="d-inline" id="customer"></h5>
                    </div>
                    <table class="table table-striped table-hover display responsive nowrap" id="tablaClientePago" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Plan</th>
                                <th>Precio</th>
                                <th>Fecha de pago</th>
                                <th>Hora</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
<?php endSection(); ?>
<?php startSection('scripts'); ?>
    <script>
        $('#customers').select2({
            placeholder: 'Buscar Cliente',
            language: {
                noResults: function () {
                    return "No hay resultado";
                },
                searching: function () {
                    return "Buscando..";
                }
            },
            allowClear: true,
            closeOnSelect: true,
            minimumInputLength: 2,
            ajax: {
                url: `${api_admin_url}/customers`,
                headers: {
                    'Authorization': `Bearer ${token}`,
                },
                data: function (params) {
                    return {
                        search: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.map(function (item) {
                            return {
                                id: item.id,
                                text: `${item.name} ${item.lastname}`
                            };
                        })
                    };
                },
                cache: true
            }
        });

        $('#buscar_planes').select2({
            placeholder: 'Buscar Plan',
            language: {
                noResults: function () {
                    return "No hay resultado";
                },
                searching: function () {
                    return "Buscando..";
                }
            },
            allowClear: true,
            closeOnSelect: true,
            minimumInputLength: 3,
            ajax: {
                url: `${api_admin_url}/plans`,
                headers: {
                    'Authorization': `Bearer ${token}`,
                },
                data: function (params) {
                    return {
                        search: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.map(function (item) {
                            return {
                                id: item.id,
                                text: item.name,
                                price: item.price
                            };
                        })
                    };
                },
                cache: true
            }
        });

        $('#nombre_cliente').select2({
            placeholder: 'Buscar Cliente',
            width: '100%',
            language: {
                noResults: function () {
                    return "No hay resultado";
                },
                searching: function () {
                    return "Buscando..";
                }
            },
            allowClear: true,
            closeOnSelect: true,
            minimumInputLength: 2,
            ajax: {
                url: `${api_admin_url}/customers/plan`,
                headers: {
                    'Authorization': `Bearer ${token}`,
                },
                data: function (params) {
                    return {
                        search: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.map(function (item) {
                            return {
                                id: item.id,
                                text: `${item.name} ${item.lastname}`,
                                plan_name: item.plan_details[0].plan.name,
                                plan_price: item.plan_details[0].plan.price,
                                due_date: item.plan_details[0].due_date
                            };
                        })
                    };
                },
                cache: true,
            },
            dropdownParent: $('#modalPago')
        });

        $('#buscar_planes').on('change', function () {
            const selectedPlan = $(this).select2('data')[0];
            $('#precio_plan').val(selectedPlan ? selectedPlan.price : '');
        });

        $('#nombre_cliente').on('change', function () {
            const selectedCliente = $(this).select2('data')[0];
            $('#plan_detail_id').val(selectedCliente ? selectedCliente.id : '');
            $('#nombre_plan').val(selectedCliente ? selectedCliente.plan_name : '');
            $('#vencimiento').val(selectedCliente ? selectedCliente.due_date : '');
            $('#precio').val(selectedCliente ? selectedCliente.plan_price : '');
        });

        tablaPlanCliente = $('#tablaPlanCliente').DataTable({
            responsive: true,
            processing: true,
            serverSide: false,
            ajax: {
                url: `${api_admin_url}/plans/customer`,
                dataSrc: '',
                headers: {
                    'Authorization': `Bearer ${token}`,
                },
            },
            columns: [
                { 'data': 'date' },
                { 'data': 'customer.name' },
                { 'data': 'plan.name' },
                { 'data': 'plan.price' },
                { 'data': 'due_date' },
                {
                    data: 'id',
                    render: function (data, type, full) {
                        if (full.status == 1) {
                            return `<span class="badge badge-success badge-pill">Habilitado</span>`
                        } else {
                            return `<span class="badge badge-danger badge-pill">Deshabilitado</span>`;
                        }
                    }
                },
                {
                    data: 'id',
                    render: function (data, type, full) {
                        if (full.status == 1) {
                            return `<div>
                                <button class="btn btn-outline-primary" type="button" onclick="pagoPlan(${data});"><i class="fas fa-dollar-sign"></i></button>
                                <button class="btn btn-outline-danger view-payments" type="button" data-customer-id="${full.customer.id}" data-customer="${full.customer.name} ${full.customer.lastname}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-outline-warning" type="button" onclick="deshabilitar(${data});"><i class="fas fa-ban"></i></button>
                            </div>`
                        } else {
                            return `<button class="btn btn-outline-danger view-payments" type="button" data-customer-id="${full.customer.id}" data-customer="${full.customer.name} ${full.customer.lastname}">
                                <i class="fas fa-eye"></i>
                            </button>`;
                        }
                    }
                }
            ],
            language: {
                "url": "//cdn.datatables.net/plug-ins/1.10.11/i18n/Spanish.json"
            },
            createdRow: function (row, data, index) {
                // Pintar una celda
                let yourDate = new Date();
                var nuevoAnio = yourDate.getFullYear();
                var nuevoMes = ('0' + (yourDate.getMonth() + 1)).slice(-2);
                var nuevoDia = ('0' + yourDate.getDate()).slice(-2);
                var current_date = nuevoAnio + '-' + nuevoMes + '-' + nuevoDia;
                if (data.due_date < current_date) {
                    $('td', row).eq(4).html('<span class="badge badge-danger badge-pill">' + data.due_date + '</span>');
                    $(row).addClass('table-warning');
                }
            },
            resonsieve: true,
            bDestroy: true,
            iDisplayLength: 10,
            order: [
                [0, "desc"]
            ]
        });

        $('#min').change(function (e) {
            tablaPlanCliente.draw();
        });

        $('#max').change(function (e) {
            tablaPlanCliente.draw();
        });

        if (document.getElementById('min') && document.getElementById('max')) {
            $.fn.dataTable.ext.search.push(
                function (settings, data, dataIndex) {
                    let desde = $('#min').val();
                    let hasta = $('#max').val();
                    let fecha_registro = data[1].trim();
                    if (desde == '' || hasta == '') {
                        return true;
                    }
                    if (fecha_registro >= desde && fecha_registro <= hasta) {
                        return true;
                    } else {
                        return false;
                    }
                }
            );
        }

        function register(e) {
            e.preventDefault();
            const customer_id = document.getElementById("customers").value;
            const plan_id = document.getElementById("buscar_planes").value;
            const due_date = document.getElementById("min").value;
            const limit_date = document.getElementById("max").value;
            if (customer_id == '' || plan_id == '') {
                alertas('Todo los campos son obligatorios', 'warning');
            } else {
                const frm = document.getElementById("formulario");
                $.ajax({
                    type: "post",
                    url: `${api_admin_url}/plans/customer`,
                    headers: {
                        'Authorization': `Bearer ${token}`,
                    },
                    data: {
                        customer_id,
                        plan_id,
                        due_date,
                        limit_date,
                        user_id
                    },
                    dataType: "json",
                    success: function (response) {
                        alertas(response.message, 'success');
                        frm.reset();
                        tablaPlanCliente.ajax.reload();
                    }
                });
            }
        }

        $('#tablaPlanCliente').on('click', '.view-payments', function() {
            var id = $(this).data('customer-id');
            var customer = $(this).data('customer');
            $('#customer').text(customer);
            $('#paymentModal').modal('show');
            tablaClientePago = $('#tablaClientePago').DataTable({
                responsive: true,
                processing: true,
                serverSide: false,
                ajax: {
                    url: `${api_admin_url}/customers/payments/${id}`,
                    dataSrc: '',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                    },
                },
                columns: [
                    { 'data': 'id' },
                    { 'data': 'plan.name' },
                    { 'data': 'plan.price' },
                    { 'data': 'date' },
                    { 'data': 'hour' },
                    {
                        data: 'id',
                        render: function (data, type, full) {
                            return `<button type="button" class="btn btn-outline-info invoice-pdf" data-id="${data}"><i class="fas fa-file-pdf"></i></button>`;
                        }
                    }
                ],
                language: {
                    "url": "//cdn.datatables.net/plug-ins/1.10.11/i18n/Spanish.json"
                },
                resonsieve: true,
                bDestroy: true,
                iDisplayLength: 10,
                order: [
                    [0, "desc"]
                ]
            });
        });

        function pagoPlan(id) {
            $.ajax({
                type: "get",
                url: `${api_admin_url}/plans/customer/${id}`,
                headers: {
                    'Authorization': `Bearer ${token}`,
                },
                dataType: "json",
                success: function (response) {
                    document.getElementById('id').value = response.id;
                    document.getElementById('cliente').value = response.customer.name;
                    document.getElementById('plan').value = response.plan.name;
                    $('#myModal').modal('show');
                }
            });
        }

        function generarPago() {
            Swal.fire({
                title: 'Procesar Pago?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si!',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    var id = document.getElementById('id').value
                    $.ajax({
                        type: "post",
                        url: `${api_admin_url}/payments/plan/${id}`,
                        headers: {
                            'Authorization': `Bearer ${token}`,
                        },
                        data: {
                            user_id
                        },
                        dataType: "json",
                        success: function (response) {
                            alertas(response.message, 'success');
                            $('#myModal').modal('hide');
                            tablaPlanCliente.ajax.reload();
                        }
                    });
                }
            })
        }

        function deshabilitar(id) {
            Swal.fire({
                title: 'Esta seguro de deshabilitar?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si!',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "put",
                        url: `${api_admin_url}/plans/customer/details/${id}`,
                        headers: {
                            'Authorization': `Bearer ${token}`,
                        },
                        data: {
                            status: 0
                        },
                        dataType: "json",
                        success: function (response) {
                            alertas(response.message, 'success');
                            tablaPlanCliente.ajax.reload();
                        }
                    });
                }
            })
        }

        function savePago(e) {
            e.preventDefault();
            const plan_detail_id = document.getElementById('plan_detail_id').value;
            const cliente_id = document.getElementById('nombre_cliente').value;
            const plan = document.getElementById('nombre_plan').value;
            const precio = document.getElementById('precio').value;
            const vencimiento = document.getElementById('vencimiento').value;
            if (plan_detail_id == '' || cliente_id == '' || plan == '' || precio == '' || vencimiento == '') {
                alertas('Todo los campos con * son requeridos', 'warning');
            } else {
                $.ajax({
                    type: "post",
                    url: `${api_admin_url}/payments`,
                    headers: {
                        'Authorization': `Bearer ${token}`,
                    },
                    data: {
                        plan_detail_id,
                        user_id
                    },
                    dataType: "json",
                    success: function (response) {
                        alertas(response.message, 'success');
                        document.getElementById('plan_detail_id').value = '';
                        document.getElementById('frmPago').reset();
                        $('#modalPago').modal('hide');
                        tablaPlanCliente.ajax.reload();
                    }
                });
            }
        }

        $('#tablaClientePago').on('click', '.invoice-pdf', function () {
            var id =  $(this).data('id');
            $.ajax({
                type: "get",
                url: `${api_admin_url}/customers/payment/${id}/pdf`,
                headers: {
                    'Authorization': `Bearer ${token}`,
                },
                xhrFields: {
                    responseType: 'blob'
                },
                success: function (response) {
                    // Crear un blob a partir de la respuesta
                    var blob = new Blob([response], { type: 'application/pdf' });

                    // Crear una URL para el blob
                    var blobUrl = URL.createObjectURL(blob);

                    // Abrir el PDF en una nueva pestaña
                    window.open(blobUrl, '_blank');
                },
                error: function (xhr, status, error) {
                    console.error('Error al generar el PDF:', error);
                }
            });
        });
    </script>
<?php endSection(); ?>
<?php

// Incluir el layout
include realpath(__DIR__ . "/../layouts/app.php");
