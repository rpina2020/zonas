jQuery(document).ready(function($) {
    console.log("Controlador jQuery cargado ✅");

    $(document).on('click', '.retirar-efectivo', function(e) {
        e.preventDefault();

        const monto = $('#monto').val();

        if (!monto || monto <= 0) {
          alert('Ingresá un monto válido.');
          return;
        }

        $.ajax({
            url: miControlador.ajax_url,
                type: 'POST',
                dataType: 'json',
                data: {
                action: 'procesar_retiro',
                nonce: miControlador.nonce,
                monto: monto
            },
            beforeSend: function() {
                console.log("Enviando solicitud...");
            },
            success: function(res) {
                if (res.success) {
                  alert(res.data.mensaje + " Monto: $" + res.data.monto);
                } else {
                  alert("Error: " + res.data);
                }
            },
            error: function(err) {
                console.error(err);
                alert("Error de comunicación con el servidor.");
            }
        });
    });
});
