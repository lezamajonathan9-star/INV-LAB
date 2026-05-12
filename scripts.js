/*!
    * Start Bootstrap - SB Admin v7.0.7 (https://startbootstrap.com/template/sb-admin)
    * Copyright 2013-2023 Start Bootstrap
    * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin/blob/master/LICENSE)
    */
//
// Scripts
//

//poner en espa;ol las tablas
window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

});//fin poner espa;ol nombre de las tbs


//atajo ctrl + u para salir del system
document.addEventListener('keydown', function (event) {
    // Verificamos si la tecla 'u' (o 'U') está presionada junto con Ctrl
    if (event.ctrlKey && (event.key === 's' || event.key === 'S')) {

        // Evita que el navegador abra el "Ver código fuente" (que es el uso por defecto de Ctrl+U)
        event.preventDefault();

        // 1. Buscamos el elemento del modal por su ID
        const modalElement = document.getElementById('staticBackdrop12');

        // 2. Creamos o recuperamos la instancia de Bootstrap del modal
        const modalSalir = new bootstrap.Modal(modalElement);

        // 3. Lo mostramos en pantalla
        modalSalir.show();


    }
});

//  =  ingreso de producto nuevo
document.addEventListener('keydown', function (event) {

    if (event.ctrlKey && (event.key === 'i' || event.key === 'I')) {

        // Evita que el navegador abra el "Ver código fuente" (que es el uso por defecto de Ctrl+U)
        event.preventDefault();

        // ruta a ir
        window.location.href = "../PLANTILLA/nuevoproducto.php";
    }
});

//crear user
//
if (typeof ROL_USUARIO !== 'undefined' && ROL_USUARIO === 'Administrador') {

    document.addEventListener('keydown', function (event) {
        if (event.ctrlKey && (event.key === 'u' || event.key === 'U')) {
            event.preventDefault();
            window.location.href = "../PLANTILLA/admin_usuarios.php";
        }
    });
}

//crear marca
//
document.addEventListener('keydown', function (event) {

    if (event.ctrlKey && (event.key === 'm' || event.key === 'M')) {

        // Evita que el navegador abra el "Ver código fuente" (que es el uso por defecto de Ctrl+U)
        event.preventDefault();

        // ruta a ir
        window.location.href = "../PLANTILLA/admin_marcas.php";
    }
});


//crear proveedor
//
document.addEventListener('keydown', function (event) {

    if (event.ctrlKey && (event.key === 'p' || event.key === 'P')) {

        // Evita que el navegador abra el "Ver código fuente" (que es el uso por defecto de Ctrl+U)
        event.preventDefault();

        // ruta a ir
        window.location.href = "../PLANTILLA/admin_proveedores.php";
    }
});


//crear orden
//
document.addEventListener('keydown', function (event) {

    if (event.ctrlKey && (event.key === 'o' || event.key === 'O')) {

        // Evita que el navegador abra el "Ver código fuente" (que es el uso por defecto de Ctrl+U)
        event.preventDefault();

        // ruta a ir
        window.location.href = "../PLANTILLA/ordencompra.php";
    }
});



//crear devolucion
//
document.addEventListener('keydown', function (event) {

    if (event.ctrlKey && (event.key === '1' || event.key === '1')) {

        // Evita que el navegador abra el "Ver código fuente" (que es el uso por defecto de Ctrl+U)
        event.preventDefault();

        // ruta a ir
        window.location.href = "../PLANTILLA/devolucion_producto.php";
    }
});


//crear retiro
//
document.addEventListener('keydown', function (event) {

    if (event.ctrlKey && (event.key === '2' || event.key === '2')) {

        // Evita que el navegador abra el "Ver código fuente" (que es el uso por defecto de Ctrl+U)
        event.preventDefault();

        // ruta a ir
        window.location.href = "../PLANTILLA/retiro_productos.php";
    }
});


// ayuda
document.addEventListener('keydown', function (event) {

    if (event.ctrlKey && (event.key === '9' || event.key === '9')) {

        // Evita que el navegador abra el "Ver código fuente" (que es el uso por defecto de Ctrl+U)
        event.preventDefault();

        // ruta a ir
        window.location.href = "../PLANTILLA/ayuda.php";
    }
});




