document.addEventListener("DOMContentLoaded", function () {
    $('#grad').click(function () { 
        {
            $.ajax({
                url: "resultado.php", 
                type: "POST",
                data: $("#graduaciones").serialize(), 
                success: function (resultado) {
                    $("#okgrad").html(resultado);  

                }
            });
        }
    })



    $('#tbl').DataTable();
    $(".confirmar").submit(function (e) {
        e.preventDefault();
        Swal.fire({
            title: 'Esta seguro de eliminar?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'SI, Eliminar!'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    })
    $("#nom_cliente").autocomplete({
        minLength: 3,
        source: function (request, response) {
            console.log("Buscando clientes con término:", request.term);
            $.ajax({
                url: "ajax.php",
                dataType: "json",
                data: {
                    q: request.term
                },
                success: function (data) {
                    console.log("Respuesta del servidor:", data);
                    if (data && data.length > 0) {
                        console.log("Se encontraron", data.length, "clientes");
                        response(data);
                    } else {
                        console.log("No se encontraron clientes");
                        response([]);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error al buscar clientes:", error);
                    console.error("Status:", status);
                    console.error("Respuesta completa:", xhr.responseText);
                    response([]);
                }
            });
        },
        select: function (event, ui) {
            event.preventDefault();
            console.log("Cliente seleccionado:", ui.item);
            $("#idcliente").val(ui.item.id);
            $("#nom_cliente").val(ui.item.label);
            // Actualizar los campos de teléfono y dirección (mantenerlos deshabilitados)
            $("#tel_cliente").prop('disabled', true).val(ui.item.telefono || '');
            $("#dir_cliente").prop('disabled', true).val(ui.item.direccion || '');
            console.log("Datos actualizados - Teléfono:", ui.item.telefono, "Dirección:", ui.item.direccion);
            return false;
        },
        focus: function(event, ui) {
            event.preventDefault();
            $("#nom_cliente").val(ui.item.label);
            return false;
        },
        open: function() {
            console.log("Lista de autocomplete abierta");
        },
        close: function() {
            console.log("Lista de autocomplete cerrada");
        }
    })
    $("#producto").autocomplete({
        minLength: 3,
        source: function (request, response) {
            $.ajax({
                url: "ajax.php",
                dataType: "json",
                data: {
                    pro: request.term
                },
                success: function (data) {
                    response(data);
                }
            });
        },
        select: function (event, ui) {
            $("#producto").val(ui.item.value);
            setTimeout(
                function () {
                    e = jQuery.Event("keypress");
                    e.which = 13;
                    registrarDetalle(e, ui.item.id, 1, ui.item.precio);
                }
            )
        } 
    })
    
    // Modificado: Cambiado de rows > 2 a rows >= 1 para verificar si hay productos
    $('#btn_generar').click(function (e) {
        e.preventDefault();
        var rows = $('#tblDetalle tbody tr').length;
        console.log('Filas detectadas:', rows);
        
        // Verificar si hay productos (>= 1 en lugar de > 2)
        if (rows >= 1) {
            var abona = $('#abona').val();
            var action = 'procesarVenta';
            var id = $('#idcliente').val();            
            var resto = $('#resto').val();
            var descuento = $('#porc').val();
            var metodo_pago = $('input[name=pago]:checked').val();

            // Si es pago con Mercado Pago (tarjetas o QR)
            if (metodo_pago == '2' || metodo_pago == '3' || metodo_pago == '5') {
                procesarPagoMercadoPago(id, descuento, metodo_pago);
                return;
            }

            if (abona == "" || abona == null || abona == 0) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: 'El campo "Monto Pagado" no puede estar vacío',
                    showConfirmButton: false,
                    timer: 2000
                });
                return;
            }
            
            $.ajax({
                url: "ajax.php",
                type: "POST",
                dataType: "json",
                async: true,
                data: {
                    procesarVenta: action,
                    id: id,
                    descuento: descuento,
                    abona: abona,
                    resto: resto,
                    metodo_pago: metodo_pago
                },
                success: function (response) {
                    console.log('Respuesta del servidor:', response);
                    console.log('Tipo de respuesta:', typeof response);
                    
                    // La respuesta ya está parseada por jQuery (dataType: "json")
                    // No necesitamos JSON.parse() porque ya es un objeto
                    if (response && response.mensaje == 'ok') {
                        // Generar PDF automáticamente
                        generarPDF(response.id_cliente, response.id_venta);
                        
                        // Mostrar opción de compartir por WhatsApp
                        Swal.fire({
                            title: '¡Venta Generada!',
                            html: `
                                <div style="text-align: center; padding: 20px;">
                                    <i class="fas fa-check-circle" style="color: #28a745; font-size: 50px;"></i>
                                    <p style="font-size: 16px; margin: 20px 0;">
                                        Venta #${response.id_venta} registrada correctamente
                                    </p>
                                    <p style="font-size: 14px; color: #666; margin-bottom: 20px;">
                                        El comprobante se está generando...
                                    </p>
                                    <button id="btn_whatsapp_simple" class="swal2-confirm swal2-styled" style="background-color: #25d366; font-size: 16px; padding: 12px 30px;">
                                        <i class="fab fa-whatsapp"></i> Compartir Comprobante por WhatsApp
                                    </button>
                                </div>
                            `,
                            showConfirmButton: false,
                            showCancelButton: true,
                            cancelButtonText: 'Cerrar',
                            didOpen: () => {
                                document.getElementById('btn_whatsapp_simple').addEventListener('click', function() {
                                    compartirPDFWhatsApp(response.id_cliente, response.id_venta);
                                });
                            },
                            willClose: () => {
                                location.reload();
                            }
                        });
                    } else {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'Error al generar la venta: ' + (response.error || response.mensaje || 'Desconocido'),
                            showConfirmButton: true
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error AJAX:', error);
                    console.error('Status:', status);
                    console.error('Respuesta:', xhr.responseText);
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'No se pudo conectar con el servidor. Ver consola para detalles.',
                        showConfirmButton: true
                    });
                }
            });
        } else {
            Swal.fire({
                position: 'top-end',
                icon: 'warning',
                title: 'No hay productos en el carrito',
                showConfirmButton: false,
                timer: 2000
            })
        }
    });
    
    if (document.getElementById("detalle_venta")) {
        listar();
    }

    // Evento para actualizar el total automáticamente cuando cambia el descuento
    $('#porc').on('change', function() {
        calcular();
    });

    // Evento para calcular el vuelto automáticamente cuando cambia el monto pagado
    $('#abona').on('input', function() {
        calcular();
    });

    // Proteger event listeners que solo existen en otras páginas
    var borrarGrad = document.querySelector("#borrar_grad");
    if (borrarGrad) {
        borrarGrad.addEventListener("click", function () {
            $.ajax({
                url: "borrar_grad.php",
                type: "POST",
                data: $("#borrar_grad").serialize(),
                success: function (resultado) {
                    $("#okgrad").html(resultado);
                }
            });
        });
    }

})

// Proteger event listeners opcionales
var guardarCristal = document.querySelector("#guardar_cristal");
if (guardarCristal) {
    guardarCristal.addEventListener("click", function () {
        $.ajax({
            url: "colocar_cristal.php",
            type: "POST",
            data: $("#form_cristal").serialize(),
            success: function (resultado) {
                $("#div_cristal").html(resultado);
            }
        });
    });
}

var buscarVenta = document.querySelector("#buscar_venta");
if (buscarVenta) {
    buscarVenta.addEventListener("click", function () {
        $.ajax({
            url: "postpagos.php",
            type: "POST",
            data: $("#form_venta").serialize(),
            success: function (resultado) {
                $("#div_venta").html(resultado);
            }
        });
    });
}

var anularVentaBtn = document.querySelector("#anular_venta");
if (anularVentaBtn) {
    anularVentaBtn.addEventListener("click", function () {
        var idventa = $('#idanular').val();
        if(idventa == ""){
            Swal.fire({
                position: 'top-mid',
                icon: 'error',
                title: 'Complete Id Venta',
                showConfirmButton: false,
                timer: 2000
            });
            return;
        }

        Swal.fire({
            position: 'top-mid',
            icon: 'success',
            title: '',
            text: '¿Desea Eliminar la Venta?',
            showConfirmButton: true,
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, Eliminar!'    
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "anular.php",
                    type: "POST",
                    data: $("#form_anular").serialize(),
                    success: function (resultado) {
                        $("#div_anular").html(resultado);
                    }
                });
            } else if (result.isDenied || result.isDismissed) {
                Swal.fire('No se ha eliminado la venta', '', 'info')
            }
        });
    });
}
    

function listar() {
    let html = '';
    let detalle = 'detalle';
    $.ajax({
        url: "ajax.php",
        dataType: "json",
        data: {
            detalle: detalle
        },
        success: function (response) {
            // Si no hay productos, mostrar mensaje
            if (response.length === 0) {
                html = `<tr class="empty-cart">
                    <td colspan="8" style="text-align: center; padding: 40px;">
                        <i class="fas fa-shopping-cart" style="font-size: 4rem; opacity: 0.3; color: #6c757d;"></i>
                        <p style="color: #6c757d; margin-top: 15px;">Carrito vacío. Escanea o busca productos para agregar.</p>
                    </td>
                </tr>`;
            } else {
                // Usar un contador en lugar del ID de base de datos
                let contador = 1;
                response.forEach(row => {
                    html += `<tr>
                    <td>${contador}</td>
                    <td>${row['descripcion']}</td>
                    <td>${row['talla'] || '-'}</td>
                    <td>${row['color'] || '-'}</td>
                    <td>${row['cantidad']}</td>
                    <td>$${parseFloat(row['precio_venta']).toFixed(2)}</td>
                    <td>$${parseFloat(row['sub_total']).toFixed(2)}</td>
                    <td><button class="btn btn-danger btn-sm" type="button" onclick="deleteDetalle(${row['id']})">
                    <i class="fas fa-trash-alt"></i></button></td>
                    </tr>`;
                    contador++;
                });
            }
            document.querySelector("#detalle_venta").innerHTML = html;
            calcular();
            actualizarEstadisticas(response);
        }
    });
}

// Actualizar estadísticas del carrito
function actualizarEstadisticas(productos) {
    var totalItems = 0;
    var totalProductos = productos.length;
    
    productos.forEach(function(prod) {
        totalItems += parseInt(prod.cantidad);
    });
    
    $('#total_items').text(totalItems);
    $('#total_productos').text(totalProductos);
    
    // Actualizar descuento mostrado
    var descuentoSelect = $('#porc');
    if (descuentoSelect.val() === 'custom') {
        var customInput = $('#descuento_custom').val();
        $('#descuento_aplicado').text(customInput + '%');
    } else if (descuentoSelect.val() == 1) {
        $('#descuento_aplicado').text('0%');
    } else {
        var porcentaje = Math.round((1 - parseFloat(descuentoSelect.val())) * 100);
        $('#descuento_aplicado').text(porcentaje + '%');
    }
}


function registrarDetalle(e, id, cant, precio) {
    if (document.getElementById('producto').value != '') {
        if (e.which == 13) {
            if (id != null) {
                let action = 'regDetalle';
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
                        if (response == 'registrado') {
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: 'Producto Ingresado',
                                showConfirmButton: false,
                                timer: 2000
                            })
                            document.querySelector("#producto").value = '';
                            document.querySelector("#producto").focus();
                            listar();
                        } else if (response == 'actualizado') {
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: 'Producto Actualizado',
                                showConfirmButton: false,
                                timer: 2000
                            })
                            document.querySelector("#producto").value = '';
                            document.querySelector("#producto").focus();
                            listar();
                        } else {
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: 'Error al ingresar el producto',
                                showConfirmButton: false,
                                timer: 2000
                            })
                        }
                    }
                });
            }
        }
    }
}
function deleteDetalle(id) {
    let detalle = 'Eliminar'
    $.ajax({
        url: "ajax.php",
        data: {
            id: id,
            delete_detalle: detalle
        },
        success: function (response) {
            console.log(response);
            if (response == 'restado') {
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Producto Descontado',
                    showConfirmButton: false,
                    timer: 2000
                })
                document.querySelector("#producto").value = '';
                document.querySelector("#producto").focus();
                listar();
            } else if (response == 'ok') {
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Producto Eliminado',
                    showConfirmButton: false,
                    timer: 2000
                })
                document.querySelector("#producto").value = '';
                document.querySelector("#producto").focus();
                listar();
            } else {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: 'Error al eliminar el producto',
                    showConfirmButton: false,
                    timer: 2000
                })
            }
        }
    });
}


// FUNCIÓN MEJORADA: Calcula el total automáticamente y aplica descuento
function calcular() {
    console.log('Calculando total...');
    var total = 0;
    // obtenemos todas las filas del tbody
    var filas = document.querySelectorAll("#tblDetalle tbody tr");
    console.log('Filas encontradas:', filas.length);

    // recorremos cada una de las filas
    filas.forEach(function (e) {
        // obtenemos las columnas de cada fila
        var columnas = e.querySelectorAll("td");
        console.log('Columnas en fila:', columnas.length);
        
        // Verificar que haya columnas suficientes (no es la fila vacía)
        if (columnas.length >= 7) {
            // obtenemos el valor del subtotal (columna 6, índice 6)
            var textoSubtotal = columnas[6].textContent.replace('$', '').trim();
            var importe = parseFloat(textoSubtotal);
            console.log('Subtotal parseado:', importe);
            if (!isNaN(importe)) {
                total += importe;
            }
        }
    });

    console.log('Total sin descuento:', total);

    // Aplicar descuento si existe
    var descuentoSelect = document.getElementById('porc');
    var descuento = 1;
    
    if (descuentoSelect.value === 'custom') {
        // Usar descuento personalizado
        var customValue = $(descuentoSelect).data('custom-value');
        descuento = parseFloat(customValue) || 1;
    } else {
        descuento = parseFloat(descuentoSelect.value) || 1;
    }
    console.log('Descuento aplicado:', descuento);
    var totalConDescuento = total * descuento;
    console.log('Total con descuento:', totalConDescuento);

    // Actualizar el total en la interfaz usando querySelector más específico
    var totalDisplays = document.querySelectorAll('.total-section h4');
    console.log('Elementos de total encontrados:', totalDisplays.length);
    
    if (totalDisplays.length > 0) {
        totalDisplays[0].textContent = '$' + totalConDescuento.toFixed(2);
    }
    
    // También actualizar si existe el id específico
    var totalById = document.getElementById('total_display');
    if (totalById) {
        totalById.textContent = '$' + totalConDescuento.toFixed(2);
    }
    
    // Guardar el total en un campo oculto
    var totalHidden = document.getElementById('total');
    if (totalHidden) {
        totalHidden.value = totalConDescuento.toFixed(2);
    }

    // Calcular el vuelto automáticamente
    var abona = document.getElementById('abona');
    var resto = document.getElementById('resto');
    
    if (abona && resto && abona.value) {
        var montoPagado = parseFloat(abona.value) || 0;
        var vuelto = montoPagado - totalConDescuento;
        resto.value = vuelto.toFixed(2);
        console.log('Vuelto calculado:', vuelto);
    }
}

function generarPDF(cliente, id_venta) {
    url = 'pdf/generar.php?cl=' + cliente + '&v=' + id_venta;
    window.open(url, '_blank');
}

// Función para compartir PDF por WhatsApp
function compartirPDFWhatsApp(id_cliente, id_venta) {
    // Primero, guardar el PDF en el servidor
    Swal.fire({
        title: 'Preparando comprobante...',
        html: 'Generando PDF para compartir',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Generar y guardar el PDF
    $.ajax({
        url: 'pdf/generar.php?modo=guardar&cl=' + id_cliente + '&v=' + id_venta,
        type: 'GET',
        dataType: 'json',
        success: function(pdfData) {
            console.log('PDF generado:', pdfData);
            
            // Obtener datos del cliente
            $.ajax({
                url: 'ajax.php',
                type: 'GET',
                data: {
                    obtenerTelefonoCliente: true,
                    id_cliente: id_cliente
                },
                dataType: 'json',
                success: function(datos) {
                    // Limpiar teléfono
                    var telefonoCliente = '';
                    if (datos.telefono && datos.telefono != '0' && datos.telefono != '0000000000') {
                        telefonoCliente = datos.telefono;
                    }
                    
                    Swal.close();
                    
                    // Pedir número de teléfono
                    Swal.fire({
                        title: 'Compartir Comprobante PDF',
                        html: `
                            <div style="text-align: left;">
                                <p style="margin-bottom: 15px;">
                                    <i class="fas fa-file-pdf" style="color: #dc3545; font-size: 40px;"></i>
                                </p>
                                <p style="margin-bottom: 15px;">Se compartirá el comprobante PDF por WhatsApp</p>
                                <label style="font-weight: bold;">Número de teléfono del cliente:</label>
                                <input type="text" id="telefono_whatsapp" class="swal2-input" 
                                       placeholder="Ej: 5491112345678" 
                                       value="${telefonoCliente}"
                                       style="width: 100%; margin-top: 10px;">
                                <small style="color: #666; display: block; margin-top: 5px;">
                                    <strong>Argentina:</strong> 549 + código de área + número<br>
                                    <strong>Ejemplo:</strong> 5491112345678
                                </small>
                            </div>
                        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fab fa-whatsapp"></i> Compartir PDF',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#25d366',
                        preConfirm: () => {
                            const telefono = document.getElementById('telefono_whatsapp').value;
                            if (!telefono) {
                                Swal.showValidationMessage('Por favor ingrese un número de teléfono');
                                return false;
                            }
                            const telefonoLimpio = telefono.replace(/\D/g, '');
                            if (telefonoLimpio.length < 10) {
                                Swal.showValidationMessage('El número parece incompleto');
                                return false;
                            }
                            return telefonoLimpio;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const telefono = result.value;
                            
                            // URL completa del PDF guardado
                            const urlPDF = window.location.origin + pdfData.url;
                            
                            // Mensaje con enlace formateado para que WhatsApp lo detecte como hipervínculo
                            // WhatsApp detecta automáticamente URLs si están en una línea separada
                            var mensaje = `Hola ${datos.nombre_cliente}!\n\n`;
                            mensaje += `Tu comprobante de compra está listo:\n\n`;
                            mensaje += `🧾 Venta #${id_venta}\n`;
                            mensaje += `💰 Total: $${datos.total}\n\n`;
                            mensaje += `📄 *Descargar Comprobante PDF:*\n`;
                            mensaje += `${urlPDF}\n\n`; // Enlace en línea separada para que WhatsApp lo detecte
                            mensaje += `Gracias por tu compra! ✨`;
                            
                            const mensajeCodificado = encodeURIComponent(mensaje);
                            const urlWhatsApp = `https://wa.me/${telefono}?text=${mensajeCodificado}`;
                            
                            // Abrir WhatsApp
                            window.open(urlWhatsApp, '_blank');
                            
                            Swal.fire({
                                icon: 'success',
                                title: '¡Listo!',
                                html: 'WhatsApp se abrió con el enlace del comprobante.<br>El cliente podrá descargarlo directamente.',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo obtener la información del cliente'
                    });
                }
            });
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo generar el PDF'
            });
        }
    });
}
