document.addEventListener("DOMContentLoaded", function () {
    $('#grad').on('click', function () {
        enviarFormulario('#graduaciones', 'resultado.php', '#okgrad');
    });

    $('#tbl').DataTable();

    $('.confirmar').on('submit', function (e) {
        e.preventDefault();
        Swal.fire({
            title: '¿Está seguro de eliminar?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, Eliminar!'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });

    configurarAutocomplete("#nom_cliente", "ajax.php",
    function(request) {
        return { q: request.term };
    },
    function (event, ui) {
        $("#idcliente").val(ui.item.id);
        $("#nom_cliente").val(ui.item.label);
        $("#tel_cliente").val(ui.item.telefono);
        $("#dir_cliente").val(ui.item.direccion);
        $("#obrasocial").val(ui.item.obrasocial);
        }
    );

    configurarAutocomplete("#producto", "ajax.php",
    function(request) {
        return { pro: request.term };
    },
    function (event, ui) {
        $("#producto").val(ui.item.value);
        setTimeout(() => {
            registrarDetalle(ui.item.id, 1, ui.item.precio);
        }, 0);
      }
    );


    $('#btn_generar').on('click', function (e) {
        e.preventDefault();
        generarVenta();
    });

    if (document.getElementById("detalle_venta")) {
        listar();
    }

    $('#borrar_grad').on('click', function () {
        enviarFormulario('#borrar_grad', 'borrar_grad.php', '#okgrad');
    });

    $('#guardar_cristal').on('click', function () {
        enviarFormulario('#form_cristal', 'colocar_cristal.php', '#div_cristal');
    });

    $('#buscar_venta').on('click', function () {
        enviarFormulario('#form_venta', 'postpagos.php', '#div_venta');
    });

    $('#anular_venta').on('click', function () {
        anularVenta();
    });
});

function configurarAutocomplete(elemento, url, dataFunc, onSelectCallback) {
    $(elemento).autocomplete({
        minLength: 3,
        source: function (request, response) {
            $.ajax({
                url: url,
                dataType: "json",
                data: dataFunc(request),
                success: function (data) {
                    response(data);
                },
                error: function () {
                    console.error("Error al obtener los datos de autocomplete.");
                }
            });
        },
        select: onSelectCallback
    });
}


function enviarFormulario(formSelector, url, resultSelector) {
    $.ajax({
        url: url,
        type: "POST",
        data: $(formSelector).serialize(),
        success: function (resultado) {
            $(resultSelector).html(resultado);
        },
        error: function () {
            console.error("Error al enviar el formulario.");
        }
    });
}

function registrarDetalle(id, cant, precio) {
    if ($('#producto').val() !== '') {
        const action = 'regDetalle';
        $.ajax({
            url: "ajax.php",
            type: 'POST',
            dataType: "json",
            data: {
                id: id,
                cant: cant,
                action: action,
                precio: precio
            },
            success: function (response) {
                manejarRespuestaRegistro(response);
            },
            error: function () {
                console.error("Error al registrar el detalle.");
            }
        });
    }
}

function manejarRespuestaRegistro(response) {
    if (response === 'registrado' || response === 'actualizado') {
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: response === 'registrado' ? 'Producto Ingresado' : 'Producto Actualizado',
            showConfirmButton: false,
            timer: 2000
        });
        $('#producto').val('').focus();
        listar();
    } else {
        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: 'Error al ingresar el producto',
            showConfirmButton: false,
            timer: 2000
        });
    }
}

function generarVenta() {
    const rows = $('#tblDetalle tr').length;
    if (rows > 2) {
        const abona = $('#abona').val();
        const action = 'procesarVenta';
        const id = $('#idcliente').val();
        const resto = $('#resto').val();
        const descuento = $('#porc').val();
        const metodo_pago = $('input[name=pago]:checked').val();
        const obrasocial = $('#obra_social').val();

        if (!abona) {
            mostrarError('El campo abona no puede estar vacío');
            return;
        }

        $.ajax({
            url: 'ajax.php',
            type: 'POST',
            dataType: 'json',
            data: {
                procesarVenta: action,
                id: id,
                abona: abona,
                resto: resto,
                descuento: descuento,
                obrasocial: obrasocial,
                metodo_pago: metodo_pago
            },
            success: function (response) {
                manejarRespuestaVenta(response);
            },
            error: function () {
                mostrarError('Error al procesar la venta.');
            }
        });
    } else {
        mostrarAdvertencia('No hay producto para generar la venta');
    }
}

function manejarRespuestaVenta(response) {
    if (response !== 'error') {
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: 'Venta Generada',
            showConfirmButton: false,
            timer: 2000
        });
        setTimeout(() => {
            generarPDF(response.id_cliente, response.id_venta);
            location.reload();
        }, 300);
    } else {
        mostrarError('Error al generar la venta');
    }
}

function anularVenta() {
    const idventa = $('#idanular').val();
    if (!idventa) {
        mostrarError('Complete Id Venta');
        return;
    }

    Swal.fire({
        position: 'top-mid',
        icon: 'warning',
        title: '¿Desea Eliminar la Venta?',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, Eliminar!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "anular.php",
                type: "POST",
                data: $("#form_anular").serialize(),
                success: function (resultado) {
                    $("#div_anular").html(resultado);
                },
                error: function () {
                    mostrarError('Error al anular la venta.');
                }
            });
        } else {
            Swal.fire('No se ha eliminado la venta', '', 'info');
        }
    });
}

function listar() {
    $.ajax({
        url: "ajax.php",
        dataType: "json",
        data: {
            detalle: 'detalle'
        },
        success: function (response) {
            let html = '';
            response.forEach(row => {
                html += `<tr>
                    <td>${row.id}</td>
                    <td>${row.descripcion}</td>
                    <td>${row.cantidad}</td>
                    <td>${row.precio_venta}</td>
                    <td>${row.sub_total}</td>
                    <td><button class="btn btn-danger" type="button" onclick="deleteDetalle(${row.id})">
                    <i class="fas fa-trash-alt"></i></button></td>
                    </tr>`;
            });
            $("#detalle_venta").html(html);
            calcular();
        },
        error: function () {
            mostrarError('Error al listar detalles.');
        }
    });
}

function deleteDetalle(id) {
    if (!id) {
        console.error('ID no proporcionado a deleteDetalle');
        return;
    }

    $.ajax({
        url: "ajax.php",
        type: "POST",
        data: { id: id, delete_detalle: 'Eliminar' },
        success: function (response) {
            if (response.error) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: 'Error al eliminar el detalle',
                    showConfirmButton: false,
                    timer: 2000
                });
                return;
            }

            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Detalle eliminado correctamente',
                showConfirmButton: false,
                timer: 2000
            });

            listar();  // Suponiendo que listar() actualiza la lista de detalles en la página
        },
        error: function () {
            Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: 'Error en la solicitud AJAX',
                showConfirmButton: false,
                timer: 2000
            });
        }
    });
}


function manejarRespuestaEliminacion(response) {
    let mensaje = '';
    if (response === 'restado' || response === 'ok') {
        mensaje = response === 'restado' ? 'Producto Descontado' : 'Producto Eliminado';
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: mensaje,
            showConfirmButton: false,
            timer: 2000
        });
        $('#producto').val('').focus();
        listar();
    } else {
        mostrarError('Error al eliminar el producto');
    }
}

function calcular() {
    let total = 0;
    $("#tblDetalle tbody tr").each(function () {
        const importe = parseFloat($(this).find("td").eq(4).text());
        total += importe;
    });

    $("#tblDetalle tfoot tr td").eq(1).text(total.toFixed(2));

    $("#btn_parcial").on('click', function () {
        const abona = $('#abona');
        if (!abona.val() || parseFloat(abona.val()) > total) {
            mostrarError('Error en campo abona, revise');
            return;
        }

        const descuento = $('#porc').val() || 0;
        const obrasocial = $('#obra_social').val() || 0;

        if (parseFloat(obrasocial) > total) {
            mostrarError('Obra Social es mayor que Total');
            return;
        }

        const resto = $('#resto');
        const totalConDescuento = (total - parseFloat(obrasocial)) * parseFloat(descuento);
        const totalFinal = totalConDescuento - parseFloat(abona.val());

        resto.val(totalFinal.toFixed(2));
        $("#tblDetalle tfoot tr td").eq(1).text(totalConDescuento.toFixed(2));
    });
}

function mostrarError(mensaje) {
    Swal.fire({
        position: 'top-end',
        icon: 'error',
        title: mensaje,
        showConfirmButton: false,
        timer: 2000
    });
}

function mostrarAdvertencia(mensaje) {
    Swal.fire({
        position: 'top-end',
        icon: 'warning',
        title: mensaje,
        showConfirmButton: false,
        timer: 2000
    });
}

function generarPDF(cliente, id_venta) {
    const url = `pdf/generar.php?cl=${cliente}&v=${id_venta}`;
    window.open(url, '_blank');
}
