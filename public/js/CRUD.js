const TEXT_CARGANDO = `<tr>
                                        <td colspan="7">
                                            <p class="text-center">cargando <i class="fa fa-spinner" aria-hidden="true"></i></p>
                                        </td>
                                    </tr>`;
const toast = (p_cabecera, p_cuerpo, p_options = {}) => {
    $(document).Toasts('create', {
        title: p_cabecera,
        body: p_cuerpo,
        autohide: true,
        autoremove: true,
        delay: 3000,
        class: 'bg-info m-5',
        ...p_options
    })
};

const configurePaginator = (p_data) => {
    const buttonsPaginator = document.getElementsByClassName('btn btn-paginator');
    const firstPageButton = buttonsPaginator[0];
    const prevPageButton = buttonsPaginator[1];
    const nextPageButton = buttonsPaginator[2];
    const lastPageButton = buttonsPaginator[3];
    const paginaActual = document.getElementById('paginaActual');
    const paginatorMessage = document.getElementById('paginator-message');

    paginatorMessage.innerHTML = `Mostrando ${p_data.from} al ${p_data.to} de ${p_data.total}`;

    paginaActual.value = p_data.current_page;

    firstPageButton.disabled = false;
    prevPageButton.disabled = false;

    if (p_data.prev_page_url == null) {
        firstPageButton.disabled = true;
        prevPageButton.disabled = true;
    }

    nextPageButton.disabled = false;
    lastPageButton.disabled = false;

    if (p_data.next_page_url == null) {
        nextPageButton.disabled = true;
        lastPageButton.disabled = true;
    }
};

const fetchGetRows = (p_url, p_table_body) => {
    fetch(p_url, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json'
        }
    }).then((response) => response.json())
        .then(data => {
            renderTable(p_table_body, data.data)
            configurePaginator(data);
        })
        .catch(error => {
            console.log(error);
        });
};

const onClickNextPage = (p_url) => {
    CURRENT_PAGE++
    if (LAST_PAGE < CURRENT_PAGE) {
        toast('Aviso', 'No existe siguiente pagina',)
        return
    }

    let buscarField = document.getElementById("buscar");

    let url = `${p_url}?buscar=${buscarField.value}&pagina=${CURRENT_PAGE}`;

    const tableBody = document.getElementsByTagName('tbody')[0];

    tableBody.innerHTML = TEXT_CARGANDO;

    fetchGetRows(url, tableBody);
};

const onClickLastPage = (p_url) => {
    let buscarField = document.getElementById("buscar");

    let url = `${p_url}?buscar=${buscarField.value}&pagina=${LAST_PAGE}`;

    const tableBody = document.getElementsByTagName('tbody')[0];

    tableBody.innerHTML = TEXT_CARGANDO;

    fetchGetRows(url, tableBody);
}

const onClickPreviusPage = (p_url) => {
    CURRENT_PAGE--
    if (LAST_PAGE < CURRENT_PAGE) {
        toast('Aviso', 'No existe pagina anterior',)
        return
    }

    let buscarField = document.getElementById("buscar");

    let url = `${p_url}?buscar=${buscarField.value}&pagina=${CURRENT_PAGE}`;

    const tableBody = document.getElementsByTagName('tbody')[0];

    tableBody.innerHTML = TEXT_CARGANDO;

    fetchGetRows(url, tableBody);
};

const onClickFirstPage = (p_url) => {
    let buscarField = document.getElementById("buscar");

    let url = `${p_url}?buscar=${buscarField.value}&pagina=1`;

    const tableBody = document.getElementsByTagName('tbody')[0];

    tableBody.innerHTML = TEXT_CARGANDO;

    fetchGetRows(url, tableBody);
}

const onChangePage = (p_url) => {
    const paginaActual = document.getElementById('paginaActual');

    if (LAST_PAGE < paginaActual.value || paginaActual.value < 1) {
        toast('Aviso', 'No existe pagina',)
        return
    }

    let buscarField = document.getElementById("buscar");

    let url = `${p_url}?buscar=${buscarField.value}&pagina=${paginaActual.value}`;

    const tableBody = document.getElementsByTagName('tbody')[0];

    tableBody.innerHTML = TEXT_CARGANDO;

    fetchGetRows(url, tableBody);
}

const redirect = (p_url) => {
    location.replace(p_url);
}

const eliminarRegistro = (p_url, p_descripcion) => {
    Swal.fire({
        title: `Deseas eliminar el registro ${p_descripcion}?`,
        showDenyButton: true,
        confirmButtonText: 'Si',
        denyButtonText: `No eliminar`,
    }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
            fetch(p_url, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                }
            }).then((response) => response.json())
                .then(result => {
                    if (result.success) {
                        const tableBody = document.getElementsByTagName('tbody')[0];
                        let url = p_url.split('/');

                        tableBody.innerHTML = TEXT_CARGANDO;
                        url.pop();

                        fetchGetRows(url.toString().replaceAll(',', '/'), tableBody);

                        Swal.fire('¡Eliminado!', `Se elimino el registro ${p_descripcion}`, 'success');


                    } else {
                        Swal.fire('¡No se ha eliminado! ', `No se elimino el registro ${p_descripcion}`, 'info');
                    }
                })
                .catch(error => {
                    Swal.fire('¡No se ha eliminado! ', `No se elimino el registro ${p_descripcion}`, 'info');
                });

        } else if (result.isDenied) {
            Swal.fire('¡No se ha eliminado! ', `No se elimino el registro ${p_descripcion}`, 'info');
        }
    })
}
