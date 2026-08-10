console.log('SCRIPT.JS CARGADO CORRECTAMENTE');

function mostrarConfirmacion(id) {
    document.getElementById('confirmLink').href =
        'index.php?controller=usuario&action=eliminar&id=' + id;

    document.getElementById('confirmBox').style.display = 'flex';
}

function cerrarConfirmacion() {
    document.getElementById('confirmBox').style.display = 'none';
}

const formCliente = document.getElementById('formCliente');
if (formCliente) {
    formCliente.addEventListener('submit', function (e) {
        const nombre = this.nombre.value.trim();
        const paterno = this.paterno.value.trim();
        const materno = this.materno.value.trim();
        const telefono = this.telefono.value.trim();
        const cve = this.cve_cliente.value.trim();

        const regexNombre = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
        let error = '';

        if (
            !regexNombre.test(nombre) ||
            !regexNombre.test(paterno) ||
            !regexNombre.test(materno)
        ) {
            error = 'Los nombres solo pueden contener letras.';
        } else if (!/^\d{10}$/.test(telefono)) {
            error = 'El teléfono debe tener 10 dígitos.';
        } else if (!/^GRP-\d{3}$/.test(cve)) {
            error = 'Formato incorrecto del grupo. Ej: GRP-001';
        }

        if (error) {
            e.preventDefault();

            let alerta = document.getElementById('errorCliente');
            if (!alerta) {
                alerta = document.createElement('div');
                alerta.id = 'errorCliente';
                alerta.className = 'alert alert-danger mt-2';
                this.prepend(alerta);
            }
            alerta.innerText = error;
            return;
        }
    });
}

function mostrarConfirmacionCliente(id) {
    document.getElementById('confirmLink').href =
        'index.php?controller=cliente&action=eliminar&id=' + id;

    document.getElementById('confirmBox').style.display = 'flex';
}

function cerrarConfirmacionCliente() {
    document.getElementById('confirmBox').style.display = 'none';
}

function cerrarErrorCliente() {
    document.getElementById('errorBoxCliente').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('error') === 'prestamos') {
        const errorBox = document.getElementById('errorBoxCliente');
        if (errorBox) {
            errorBox.style.display = 'flex';
            window.history.replaceState(
                {},
                document.title,
                'index.php?controller=cliente&action=listar',
            );
        }
    }
});

function toggleSubmenu(event) {
    event.preventDefault();
    const link = event.currentTarget;
    const submenu = link.nextElementSibling;
    const icon = link.querySelector('.menu-toggle-icon');

    if (submenu.style.display === 'block') {
        submenu.style.display = 'none';
        if (icon) {
            icon.textContent = '+';
        }
    } else {
        const allSubmenus = document.querySelectorAll('.sidebar .submenu');
        allSubmenus.forEach((sub) => {
            sub.style.display = 'none';
        });

        const allIcons = document.querySelectorAll(
            '.sidebar .menu-toggle-icon',
        );
        allIcons.forEach((ic) => {
            ic.textContent = '+';
        });

        submenu.style.display = 'block';
        if (icon) {
            icon.textContent = '-';
        }
    }
}

function mostrarConfirmacionGrupo(id) {
    const inputId = document.getElementById('grupoIdEliminar');
    const confirmBox = document.getElementById('confirmBoxGrupo');

    if (!inputId || !confirmBox) {
        return;
    }

    inputId.value = id;
    confirmBox.style.display = 'flex';
}

function cerrarConfirmacionGrupo() {
    const inputId = document.getElementById('grupoIdEliminar');
    const confirmBox = document.getElementById('confirmBoxGrupo');

    if (!confirmBox) {
        return;
    }

    confirmBox.style.display = 'none';

    if (inputId) {
        inputId.value = '';
    }
}

function cerrarErrorGrupo() {
    const errorBox = document.getElementById('errorBoxGrupo');

    if (errorBox) {
        errorBox.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const paterno = document.getElementById('paterno');
    const materno = document.getElementById('materno');
    const telefono = document.getElementById('telefono');

    function soloLetras(e) {
        const tecla = e.key;
        const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]$/;

        if (
            !regex.test(tecla) &&
            tecla !== 'Backspace' &&
            tecla !== 'ArrowLeft' &&
            tecla !== 'ArrowRight' &&
            tecla !== 'Tab'
        ) {
            e.preventDefault();
        }
    }

    function soloNumerosInput(e) {
        const tecla = e.key;
        const input = e.target;

        if (
            !/[0-9]/.test(tecla) &&
            tecla !== 'Backspace' &&
            tecla !== 'ArrowLeft' &&
            tecla !== 'ArrowRight' &&
            tecla !== 'Tab'
        ) {
            e.preventDefault();
            return;
        }

        if (/[0-9]/.test(tecla)) {
            const selectionLength = input.selectionEnd - input.selectionStart;
            if (input.value.length - selectionLength >= 10) {
                e.preventDefault();
            }
        }
    }

    if (paterno) paterno.addEventListener('keydown', soloLetras);
    if (materno) materno.addEventListener('keydown', soloLetras);
    if (telefono) telefono.addEventListener('keydown', soloNumerosInput);
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.solo-letras').forEach(function (input) {
        input.addEventListener('keydown', function (e) {
            let tecla = e.key;

            if (
                tecla === 'Backspace' ||
                tecla === 'Delete' ||
                tecla === 'ArrowLeft' ||
                tecla === 'ArrowRight' ||
                tecla === 'Tab'
            ) {
                return;
            }

            if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]$/.test(tecla)) {
                e.preventDefault();
            }
        });
    });

    document.querySelectorAll('.solo-numeros').forEach(function (input) {
        input.addEventListener('keydown', function (e) {
            let tecla = e.key;

            if (
                tecla === 'Backspace' ||
                tecla === 'Delete' ||
                tecla === 'ArrowLeft' ||
                tecla === 'ArrowRight' ||
                tecla === 'Tab'
            ) {
                return;
            }

            if (!/^[0-9]$/.test(tecla)) {
                e.preventDefault();
            }
        });
    });

    document.querySelectorAll('.mayusculas').forEach(function (input) {
        input.addEventListener('input', function () {
            this.value = this.value.toUpperCase();
        });
    });
});

function soloNumeros(e) {
    var key = e.keyCode || e.which;
    var tecla = String.fromCharCode(key);
    var numeros = '0123456789';

    if (!numeros.includes(tecla)) {
        return false;
    }
}

const mesesInput = document.querySelector('[name="meses"]');
const modalidadSelect = document.querySelector('[name="modalidad"]');
const noPagosInput = document.getElementById('no_pagos');

if (mesesInput && modalidadSelect && noPagosInput) {
    function calcularPagos() {
        let meses = parseInt(mesesInput.value) || 0;
        const opcionSeleccionada =
            modalidadSelect.options[modalidadSelect.selectedIndex];
        const intervalo =
            parseInt(opcionSeleccionada?.dataset.intervalo, 10) || 0;
        const pagos =
            intervalo > 0
                ? Math.max(1, Math.floor((meses * 30) / intervalo))
                : 0;

        noPagosInput.value = pagos > 0 ? pagos : '';
    }

    mesesInput.addEventListener('input', calcularPagos);
    modalidadSelect.addEventListener('change', calcularPagos);
}

function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('icono');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

function toggleIconVisibility() {
    const input = document.getElementById('password');
    const iconContainer = document.getElementById('toggleIcon');

    if (input.value.length > 0) {
        iconContainer.style.display = 'block';
    } else {
        iconContainer.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const tipo = document.getElementById('tipo');
    const estado = document.getElementById('estado');

    if (!tipo || !estado) {
        return;
    }

    function cambiarEstado() {
        if (tipo.value === 'admin') {
            estado.value = 'activo';
            estado.disabled = true;
        } else {
            estado.disabled = false;
        }
    }

    tipo.addEventListener('change', cambiarEstado);

    cambiarEstado();
});

document.addEventListener('DOMContentLoaded', function () {
    const tipo = document.getElementById('tipo');
    const clave = document.getElementById('cve_usuario');

    if (!tipo || !clave) {
        console.log('No se encontraron los elementos tipo o clave.');
        return;
    }

    console.log('Generador de claves iniciado.');

    function actualizarClave() {
        const tipoSeleccionado = tipo.value;

        console.log('Tipo seleccionado:', tipoSeleccionado);

        if (tipoSeleccionado !== 'admin' && tipoSeleccionado !== 'empleado') {
            clave.value = '';
            return;
        }

        const url =
            window.location.pathname +
            '?controller=usuario&action=siguienteClave&tipo=' +
            encodeURIComponent(tipoSeleccionado);

        console.log('Consultando:', url);

        fetch(url, {
            method: 'GET',
            cache: 'no-store',
        })
            .then(function (response) {
                console.log('Respuesta HTTP:', response.status);

                if (!response.ok) {
                    throw new Error('Error HTTP: ' + response.status);
                }

                return response.text();
            })
            .then(function (data) {
                console.log('Respuesta del servidor:', data);

                const nuevaClave = data.trim();

                if (nuevaClave !== '') {
                    clave.value = nuevaClave;

                    console.log('Clave asignada:', nuevaClave);
                } else {
                    console.log('El servidor devolvió una clave vacía.');
                }
            })
            .catch(function (error) {
                console.error('Error al generar la clave:', error);
            });
    }

    tipo.addEventListener('change', actualizarClave);

    actualizarClave();
});
