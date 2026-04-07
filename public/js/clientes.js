document.addEventListener("DOMContentLoaded", function() {
    const divDatos = document.getElementById('datosServidor');
    const btnNuevoCliente = document.getElementById('btnNuevoCliente');
    const contenedorFormulario = document.getElementById('contenedorFormulario');
    const btnCerrarFormulario = document.getElementById('btnCerrarFormulario');
    const formCrearCliente = document.getElementById('formCrearCliente');
    window.todosLosMunicipios = divDatos && divDatos.dataset.municipios ? JSON.parse(divDatos.dataset.municipios) : [];

    if (btnNuevoCliente && contenedorFormulario) {

        const selectTipoCliente = document.getElementById('tipo_cliente');
        const camposRestantes = document.getElementById('camposRestantes');
        const todosLosCamposDinamicos = document.querySelectorAll('.campo-dinamico');

        const configCampos = {
            "1": {
                mostrar: ['col_documento', 'col_num_documento', 'col_nombre', 'col_nombre_comercial', 'col_correo', 'col_direccion'],
                requeridos: ['cod_tipo_documento', 'dui_nit', 'nombre']
            },
            "2": {
                mostrar: ['col_documento', 'col_num_documento', 'col_nrc', 'col_nombre', 'col_nombre_comercial', 'col_telefono', 'col_correo', 'col_giro', 'col_tipo_contribuyente', 'col_tipo_persona', 'col_departamento', 'col_municipio', 'col_descripcion', 'col_direccion', 'col_ciudad'],
                requeridos: ['cod_tipo_documento', 'dui_nit', 'nrc', 'nombre']
            },
            "3": {
                mostrar: ['col_documento', 'col_num_documento', 'col_nombre', 'col_nombre_comercial', 'col_telefono', 'col_correo', 'col_pais', 'col_descripcion', 'col_direccion', 'col_ciudad'],
                requeridos: ['cod_tipo_documento', 'dui_nit', 'nombre', 'fk_id_pais']
            },
            "4": {
                mostrar: ['col_documento', 'col_num_documento', 'col_nombre', 'col_telefono', 'col_correo', 'col_departamento', 'col_municipio', 'col_descripcion', 'col_direccion', 'col_ciudad'],
                requeridos: ['cod_tipo_documento', 'dui_nit', 'nombre']
            }
        };

        btnNuevoCliente.addEventListener('click', function(e) {
            e.preventDefault();
            contenedorFormulario.classList.remove('d-none');
        });

        if (btnCerrarFormulario) {
            btnCerrarFormulario.addEventListener('click', function() {
                contenedorFormulario.classList.add('d-none');
                camposRestantes.classList.add('d-none');
                formCrearCliente.reset();
            });
        }

        // Edición sin hardcodear URLs
        // Redirección al editar cliente
document.querySelectorAll('.btn-editar-cliente').forEach(btn => {
    btn.addEventListener('click', function(e) {
        const url = this.dataset.url;
        if (url) {
            window.location.href = url;
        }
    });
});
        let esCargaInicial = true;

        selectTipoCliente.addEventListener('change', function() {
            const tipo = this.value;
            const config = configCampos[tipo];

            if (!config) return;

            camposRestantes.classList.remove('d-none');

            todosLosCamposDinamicos.forEach(columna => {
                if (!columna) return;
                const inputElement = columna.querySelector('.input-dinamico');

                if (config.mostrar.includes(columna.id)) {
                    columna.classList.remove('d-none');

                    if(inputElement) {
                        inputElement.disabled = false;

                        if (config.requeridos.includes(inputElement.id)) {
                            inputElement.required = true;
                        } else {
                            inputElement.required = false;
                        }
                    }
                } else {
                    columna.classList.add('d-none');

                    if(inputElement) {
                        inputElement.disabled = true;
                        inputElement.required = false;
                    }
                }
            });

            if (!esCargaInicial) {
                const selectDoc = document.getElementById('cod_tipo_documento');
                if (tipo === "1" && selectDoc) selectDoc.value = "2";
                if (tipo === "2" && selectDoc) selectDoc.value = "1";
                if (tipo === "3" && selectDoc) selectDoc.value = "3";
            }
        });

       if (selectTipoCliente && selectTipoCliente.value !== "") {
            esCargaInicial = true;
            selectTipoCliente.dispatchEvent(new Event('change'));
            esCargaInicial = false;
        }
    }

    const selectDepartamento = document.getElementById('cod_departamento');
const selectMunicipio = document.getElementById('cod_municipio');

if (selectDepartamento && selectMunicipio) {
    selectDepartamento.addEventListener('change', function() {
        const idDepartamento = this.value;

        selectMunicipio.innerHTML = '<option value="" selected>Cargando municipios...</option>';
        selectMunicipio.disabled = true;

        if (idDepartamento) {
            fetch(`/municipios/departamento/${idDepartamento}`)
                .then(response => response.json())
                .then(data => {
                    selectMunicipio.innerHTML = '<option value="" selected>Seleccione un municipio...</option>';
                    data.forEach(mun => {
                        const option = document.createElement('option');
                        option.value = mun.id_municipio;
                        option.textContent = mun.municipio;
                        selectMunicipio.appendChild(option);
                    });
                    selectMunicipio.disabled = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    selectMunicipio.innerHTML = '<option value="" selected>Error al cargar</option>';
                    selectMunicipio.disabled = false;
                });
        } else {
            selectMunicipio.innerHTML = '<option value="" selected>Seleccione un departamento primero...</option>';
            selectMunicipio.disabled = true;
        }
    });
}

    const camposSoloLetras = document.querySelectorAll('#ciudad');
    camposSoloLetras.forEach(campo => {
        if(campo) {
            campo.addEventListener('keypress', function(e) {
                const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]*$/;
                if (!regex.test(e.key)) {
                    e.preventDefault();
                }
            });

            campo.addEventListener('paste', function(e) {
                let pasteData = (e.clipboardData || window.clipboardData).getData('text');
                const regexPaste = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
                if(!regexPaste.test(pasteData)) {
                    e.preventDefault();
                }
            });
        }
    });



    const inputDuiNit = document.getElementById('dui_nit');
    const selectDocumento = document.getElementById('cod_tipo_documento');
    let mascaraDocumento = null;

    if (inputDuiNit && typeof IMask !== 'undefined') {
        mascaraDocumento = IMask(inputDuiNit, {
            mask: /^[a-zA-Z0-9\-]*$/
        });

        function actualizarMascara() {
            const tipoDoc = selectDocumento.value;
            inputDuiNit.value = '';

            switch (tipoDoc) {
                case '2':
                    mascaraDocumento.updateOptions({ mask: '00000000-0' });
                    break;
                case '1':
                    mascaraDocumento.updateOptions({ mask: '0000-000000-000-0' });
                    break;
                case '3':
                    mascaraDocumento.updateOptions({ mask: '000000000' });
                    break;
                case '4':
                    mascaraDocumento.updateOptions({ mask: /^[a-zA-Z0-9\-]*$/ });
                    break;
                default:
                    mascaraDocumento.updateOptions({ mask: '00000000-0' });
                    break;


            }
            mascaraDocumento.updateValue();
        }

        selectDocumento.addEventListener('change', actualizarMascara);

        if (selectDocumento.value) {
            actualizarMascara();
        }
    }
});
