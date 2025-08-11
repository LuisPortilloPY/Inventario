@extends('adminlte::page')

@section('title', 'Apertura y cierre de cajas')

@section('content_header')
    <h1>Apertura y cierre de cajas</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-4">
                    <button type="button" class="btn btn-primary btn-info-2"
                        onClick="redirect(`{{ env('APP_URL') }}/apertura_cierre_cajas/create`)">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        Nuevo
                    </button>
                </div>
                <div class="col-8">
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Buscar aperturacierre" id="buscar"
                            onchange="onChangeBuscar()">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Monto inicial</th>
                        <th scope="col">Monto final</th>
                        <th scope="col">Fecha apertura</th>
                        <th scope="col">Fecha Cierre</th>
                        <th scope="col">Caja</th>

                    </tr>
                </thead>

                <tbody>
                    @if (count($datos['data']))
                        @foreach ($datos['data'] as $dato)
                            <tr>
                                <td>{{ $dato['monto_incial'] }}</td>
                                <td>{{ $dato['monto_final'] }}</td>
                                <td>{{ $dato['fecha_apertura'] }}</td>
                                <td>{{ $dato['fecha_cierre'] }}</td>
                                <td>{{ $dato['caja'] }}</td>

                                <td>

                                    <button class="dropdown-toggle btn-menu-buttons btn-menu" type="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-buttons dropdown-menu-right wrapper-dropdown">
                                        <div class="btn-group  dropdown-buttons dropdown" style="width:100%">
                                            <button type="button" class="btn btn-width dropdown-item" data-toggle="tooltip"
                                                data-placement="top" title="Ver"
                                                onClick="redirect(`{{ env('APP_URL') }}/apertura_cierre_cajas/{{ $dato['id'] }}`)">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-width dropdown-item" data-toggle="tooltip"
                                                data-placement="top" title="Cerrar"
                                                onClick="cerrarCaja('{{ env('APP_URL') }}/apertura_cierre_cajas/{{ $dato['id'] }}/edit', '{{ $dato['caja'] }}')">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-width dropdown-item" data-toggle="tooltip"
                                                data-placement="top" title="Eliminar"
                                                onClick="eliminarRegistro(`{{ env('APP_URL') }}/api/apertura_cierre_cajas/{{ $dato['id'] }}`,`{{ $dato['caja'] }}`)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="11">
                                <p class="text-center">No hay datos que mostrar</p>
                            </td>
                        </tr>
                    @endif

                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <div class="card-footer">
                <div class="float-right">
                    <div class="row">
                        <button type="button" class="btn btn-paginator" @disabled(is_null($datos['prev_page_url']))
                            onClick="onClickFirstPage(`{{ env('APP_URL') }}/api/apertura_cierre_cajas`)"><i
                                class="fa fa-angle-double-left" aria-hidden="true"></i></button>
                        <button type="button" class="btn btn-paginator" @disabled(is_null($datos['prev_page_url']))
                            onClick="onClickPreviusPage(`{{ env('APP_URL') }}/api/apertura_cierre_cajas`)"><i
                                class="fa fa-angle-left" aria-hidden="true"></i></button>
                        <input type="text" class="form-control" placeholder="Pagina" id="paginaActual"
                            value="{{ $datos['current_page'] }}"
                            onchange="onChangePage(`{{ env('APP_URL') }}/api/apertura_cierre_cajas`)"
                            style="width: 50px; margin-top: 6px;">
                        <button type="button" class="btn btn-paginator" @disabled(is_null($datos['next_page_url']))
                            onClick="onClickNextPage(`{{ env('APP_URL') }}/api/apertura_cierre_cajas`)"><i
                                class="fa fa-angle-right" aria-hidden="true"></i></button>
                        <button type="button" class="btn btn-paginator" @disabled(is_null($datos['next_page_url']))
                            onClick="onClickLastPage(`{{ env('APP_URL') }}/api/apertura_cierre_cajas`)"><i
                                class="fa fa-angle-double-right" aria-hidden="true"></i></button>
                        <p id="paginator-message" style="margin-top: 10px;">Mostrando {{ $datos['from'] }} al
                            {{ $datos['to'] }} de
                            {{ $datos['total'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="css/buttons.css">
    <link rel="stylesheet" href="vendor/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="vendor/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
@stop
@section('js')
    <script src="vendor/sweetalert2/sweetalert2.min.js"></script>
    <script src="js/CRUD.js"></script>
    <script>
        let LAST_PAGE = parseInt(`{{ $datos['last_page'] }}`);
        let CURRENT_PAGE = parseInt(`{{ $datos['current_page'] }}`);
        const FIRST_PAGE = 1;

        function onChangeBuscar() {
            let buscarField = document.getElementById("buscar");

            let url = `{{ env('APP_URL') }}/api/apertura_cierre_cajas?buscar=${buscarField.value}`;

            const tableBody = document.getElementsByTagName('tbody')[0];

            tableBody.innerHTML = `<tr>
                                        <td colspan="7">
                                            <p class="text-center">cargando <i class="fa fa-spinner" aria-hidden="true"></i></p>
                                        </td>
                                    </tr>`;

            fetchGetRows(url, tableBody);
        };

        const dateFormat = (p_date_string) => {
            date = new Date(p_date_string);

            return date.toLocaleDateString("en-US");
        };

        const renderTable = (p_table_body, p_data) => {
            let content = ``;


            if (p_data.length) {
                p_data.map(row => {
                    content += `<tr>`;
                    content += `<td>${ row.monto_incial}</td>`;
                    content += `<td>${ row.monto_final}</td>`;
                    content += `<td>${ row.fecha_apertura}</td>`;
                    content += `<td>${ row.fecha_cierre}</td>`;
                    content += `<td>${ row.caja}</td>`;


                    content += `<td>


                                    <button class="dropdown-toggle btn-menu-buttons btn-menu" type="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-buttons dropdown-menu-right wrapper-dropdown">
                                        <div class="btn-group  dropdown-buttons dropdown" style="width:100%">
                                            <button type="button" class="btn btn-width dropdown-item" data-toggle="tooltip"
                                                data-placement="top" title="Cerrar"
                                                onClick="redirect('{{ env('APP_URL') }}/apertura_cierre_cajas/${row.id}')">
                                                <i class="fa fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-width dropdown-item" data-toggle="tooltip"
                                                data-placement="top" title="Ver"
                                                onClick="cerrarCaja('{{ env('APP_URL') }}/apertura_cierre_cajas/${row.id}/edit',${row.caja})">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-width dropdown-item" data-toggle="tooltip"
                                                data-placement="top" title="Anular"
                                                onClick="eliminarRegistro('{{ env('APP_URL') }}/api/apertura_cierre_cajas/${row.id}')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>`;
                    content += `</tr>`;
                });

                p_table_body.innerHTML = content;
            } else {
                p_table_body.innerHTML = `<tr>
                                            <td colspan="7">
                                                <p class="text-center">No hay datos que mostrar</p>
                                            </td>
                                        </tr>`;
            }
        }

        @if (isset($mensaje) && $mensaje != '')
            toast('Aviso', $mensaje);
        @endif

        const cerrarCaja = (p_url, p_descripcion) => {
            Swal.fire({
                title: `Deseas cerrar ${p_descripcion}?`,
                showDenyButton: true,
                confirmButtonText: 'Si',
                denyButtonText: `No cerrar`,
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    fetch(p_url, {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json'
                            }
                        }).then((response) => response.json())
                        .then(result => {
                            if (result.success) {
                                const tableBody = document.getElementsByTagName('tbody')[0];
                                let url = "{{ env('APP_URL') }}/api/apertura_cierre_cajas"
                                fetchGetRows(url, tableBody);

                                Swal.fire('¡Cerrado!', `Se cerro la caja ${p_descripcion}`,
                                    'success');


                            } else {
                                Swal.fire('¡No se ha cerrado! ',
                                    `No se cerro la caja ${p_descripcion}`, 'info');
                            }
                        })
                        .catch(error => {
                            Swal.fire('¡No se ha cerrado! ', `No se cerro la caja ${p_descripcion}`,
                                'info');
                        });

                } else if (result.isDenied) {
                    Swal.fire('¡No se ha cerrado! ', `No se cerro la caja ${p_descripcion}`, 'info');
                }
            })
        }
    </script>
@stop
