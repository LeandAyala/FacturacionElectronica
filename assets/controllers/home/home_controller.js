import mensajes from '../central/mensajes';
import { Controller } from "@hotwired/stimulus";

export default class extends Controller 
{
    idUsuario = 0;
    idSolicitud = 0;
    mensaje = new mensajes();
    tipoOperacionSolicitud = 0;
    configuracionesActualizadas = false;
    intentosCerrarPopoverConfiguraciones = 0;

    static values = 
    {
        'urlObtenerRut' : String,
        'urlValidarRuta' : String,
        'urlBuscarEmpresa' : String,
        'urlVincularEmpresa' : String,
        'urlEliminarVinculacion' : String,
        'urlActualizarListaUsuarios' : String,
        'urlCargarConfiguracionesUsuario' : String,
        'urlGuardarConfiguracionesUsuario' : String,
        'urlActulizarListaCompaniasXUsuario' : String,
        'urlAprobarSolicitudVinculacionEmpresa' : String,
        'urlGuardarSolicitudVinculacionEmpresa' : String,
        'urlActualizarListaSolicitudesVinculacionEmpresas' : String
    };

    static targets = 
    [
        
    ];

    async connect()
    {
        var self = this;
        console.log('connect');
        this.actualizarVistaPrincipal({'currentTarget' : {'dataset' : {'ruta' : 'frame_vincular_empresas', 'botonesSidebar' : false}}});
    }

    colapsarSidebar(event)
    {
        /** En esta función se colapsa/expande el sidebar */
        /** --------------------------------------------- */

        let opc = Number(event.currentTarget.dataset.opc);
        if(opc === 1)
        {
            $('#sidebar').css('width', '260px');
            $('#menu').css('margin-left', '256px');
            $('#divPrincipal').css('margin-left', '256px');
            $('.tipoPermisos').each(function(index)
            {
                if(index === 0)
                {
                    $(this).css('padding-left', '15px').text('Configuraciones');
                }
                else
                {
                    $(this).css('padding-left', '15px').text('Documentos');
                }
            });
        }
        else
        {
            $('#sidebar').css('width', '64px');
            $('#menu').css('margin-left', '60px');
            $('#divPrincipal').css('margin-left', '60px');
            $('.tipoPermisos').each(function(index)
            {
                if(index === 0)
                {
                    $(this).css('padding-left', '18px').text('Conf');
                }
                else
                {
                    $(this).css('padding-left', '18px').text('Docs');
                }
            });
        }
    }

    enfocarCampo(event)
    {
        /** En esta función se posiciona el placeholder de cada campo encima del texto ingresado en el input */
        /** ------------------------------------------------------------------------------------------------ */

        let placeholder = event.currentTarget.dataset.placeholder;
        $('#'+placeholder).css({'font-size' : '10px', 'top' : '0px'});
    }

    desenfocarCampo(event)
    {
        /** En esta función se posiciona el placeholder de un campo en el centro del input respectivo */
        /** ----------------------------------------------------------------------------------------- */

        let valor = event.currentTarget.value.trim();
        let placeholder = event.currentTarget.dataset.placeholder;
        if(valor === ''){$('#'+placeholder).css({'font-size' : '12px', 'top' : '7px'})}
    }

    async buscarEmpresa(event)
    {
        /** En esta función se realiza la búsqueda de una empresa a partir de un nit específico */
        /** ----------------------------------------------------------------------------------- */

        let form = new FormData();
        let nitEmpresa = $('#nitEmpresa').val().trim();
        let btnBuscarEmpresa = $('#btnBuscarEmpresa')[0];
        if((event.keyCode !== undefined) && (event.keyCode !== 13)){return;}

        /** Se valida que el NIT sea un número */
        /** ---------------------------------- */

        if(isNaN(Number(nitEmpresa)))
        {
            this.mensaje.mostrarMensaje('¡Ingrese un NIT válido!');
            return;
        }

        /** Se realiza la búsqueda de la empresa */
        /** ------------------------------------ */

        if(nitEmpresa !== '')
        {
            form.append('nitEmpresa', nitEmpresa);
            $('#btnEliminarBusqueda').css('opacity', '1');
            btnBuscarEmpresa.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
            $('#frameListaCompaniasXUsuarios').css({'opacity' : '0.6', 'pointer-events' : 'none'});
            let consulta = await fetch(this.urlBuscarEmpresaValue, {'method' : 'POST', 'body' : form});
            let result = await consulta.json();
            
            /** Si la empresa existe se visualizan los detalles respectivos */
            /** ----------------------------------------------------------- */

            if(result.success)
            {
                $('#divEmpresaBusqueda').html(
                `
                    <div class="animate__animated animate__fadeIn" style="display:flex; flex-direction:column; gap:10px;">
                        <div class="bg-light" style="display:flex; align-items:center; border:5px; border:1px solid #ced4da; padding:10px 15px; border-radius:5px; justify-content:space-between;">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <i class="fa-solid fa-building" style="color:#4B4B4B; font-size:20px;"></i>
                                <div style="display:flex; flex-direction:column;">
                                    <span class="montserrat" style="font-size:10px;">${result.nombre}</span>
                                    <span class="montserrat-text" style="font-size:10px;">${result.direccion}</span>
                                </div>
                            </div>
                            <a href="#" data-id="${result.id}" data-action="home--home#vincularEmpresa"><i class="fa-solid fa-circle-plus text-success" style="font-size:15px;"></i></a>
                        </div>
                        <label class="labelRut" id="labelRut" for="rut" style="cursor:pointer; transition:all 0.5s ease; display:flex; align-items:center; justify-content:center; border:1px solid #ced4da; border-style:dashed; padding:20px; margin-bottom:0px; border-radius:5px; gap:10px;">
                            <i class="fa-solid fa-file-pdf" style="transition:all 0.5s ease; color:gray; font-size:20px;"></i>
                            <div style="display:flex; flex-direction:column;">
                                <span id="nombreAnexo" class="montserrat" style="transition:all 0.5s ease; color:gray; font-size:10px;">Arrastre el RUT de la empresa</span>
                                <span id="tipoAnexo" class="montserrat-text" style="transition:all 0.5s ease; color:gray; font-size:10px;">Solo se admiten archivos pdf</span>
                            </div>
                        </label>
                        <input type="file" name="rut" id="rut" accept=".pdf" data-action="home--home#cargarRut" hidden>
                    </div>
                `);
                this.actualizarDragDropRUT();
            }
            else
            {
                let messageEmpresa = (result.existeEmpresa)?`La empresa con el NIT ${result.nit} ya se encuentra asociada`:`No existe una empresa con el NIT ${result.nit}`;
                $('#divEmpresaBusqueda').html(
                `
                    <div class="animate__animated animate__fadeIn" style="display:flex; align-items:center; justify-content: center; gap:10px; opacity:0.8;">
                        <div style="display:flex; align-items:center; justify-content:center; width:0px; height:0px; border-radius:5px; background:#DC354526; padding:15px;">
                            <i class="fa-solid fa-building" style="color:#DC3545; font-size:15px;"></i>
                        </div>
                        <div style="display:flex; flex-direction:column;">
                            <span class="montserrat" style="font-size:10px; color:#DC3545;">Registro no encontrado</span>
                            <span class="montserrat-text" style="font-size:10px; color:#DC3545;">${messageEmpresa}</span>
                        </div>
                    </div>
                `);
            }
            $('#divEmpresaBusqueda').css('display', 'flex');
        }
        else
        {
            this.mensaje.mostrarMensaje('¡Ingrese el NIT de la empresa antes de continuar!', 2);
            btnBuscarEmpresa.classList.remove('btn-success');
            btnBuscarEmpresa.classList.add('btn-danger');
            setTimeout(() => 
            {
                btnBuscarEmpresa.classList.remove('btn-danger');
                btnBuscarEmpresa.classList.add('btn-success');
            }, 3000);
        }
        btnBuscarEmpresa.innerHTML = '<i class="fa-solid fa-magnifying-glass"></i>';
    }

    cargarRut()
    {
        /** En esta función se realiza la carga del RUT y se valida la extensión del archivo */
        /** -------------------------------------------------------------------------------- */

        let archivo = $('#rut')[0].files[0];
        let icono = $('#labelRut').find('i');
        let span = $('#labelRut div').find('span');
        if(archivo !== undefined)
        {
            let tipo = archivo.name.split('.')[archivo.name.split('.').length - 1];
            if(tipo.toLowerCase() !== 'pdf')
            {
                this.mensaje.mostrarMensaje('¡El archivo debe tener extensión .pdf!', 2);
                return;
            }
            icono.css('color', '#DC3545');
            $('#nombreAnexo').css('color', 'black').text(archivo.name);
            $('#tipoAnexo').css('color', 'black').text(`${(archivo.size/(1024)).toFixed(0)}KB - ${tipo.toUpperCase()}`);
        }
        else
        {
            icono.css('color', 'gray');
            span.each(function(){$(this).css('color', 'gray')});
            $('#labelRut').css({'border-color' : '#ced4da', 'background' : 'white'});
            $('#tipoAnexo').css('color', 'gray').text('Solo se admiten archivos pdf');
            $('#nombreAnexo').css('color', 'gray').text('Arrastre el RUT de la empresa');
        }
    }

    actualizarDragDropRUT()
    {
        /** En esta función se actuliza la funcionalidad de drag and drop para la carga del RUT */
        /** ----------------------------------------------------------------------------------- */

        const inputRut = document.querySelector('#rut');
        const labelRut = document.querySelector('#labelRut');
        labelRut.addEventListener('dragover', (e) =>
        {
            e.preventDefault();
            labelRut.classList.add('dragover');
            let icono = $('#labelRut').find('i');
            let span = $('#labelRut div').find('span');
            span.each(function(){$(this).css('color', '#17A2B8')});
            $('#labelRut').css({'border-color' : '#17A2B8', 'background' : '#17A2B840'});
            icono.css('color', '#17A2B8');
        });
        labelRut.addEventListener('dragleave', () =>
        {
            let icono = $('#labelRut').find('i');
            labelRut.classList.remove('dragover');
            let span = $('#labelRut div').find('span');
            span.each(function(){$(this).css('color', 'gray')});
            $('#labelRut').css({'border-color' : '#ced4da', 'background' : 'white'});
            icono.css('color', 'gray');
        });
        labelRut.addEventListener('drop', (e) =>
        {
            e.preventDefault();
            let icono = $('#labelRut').find('i');
            labelRut.classList.remove('dragover');
            let span = $('#labelRut div').find('span');
            span.each(function(){$(this).css('color', 'gray')});
            $('#labelRut').css({'border-color' : '#ced4da', 'background' : 'white'});
            icono.css('color', 'gray');

            /** Se cargar el archivo en el input respectivo */
            /** ------------------------------------------- */
            
            const files = e.dataTransfer.files;
            if(files.length > 0){inputRut.files = files}
            this.cargarRut();
        });
    }

    async vincularEmpresa(event)
    {
        /** En esta función se vincula al usuario de la sesión la empresa seleccionada */
        /** -------------------------------------------------------------------------- */

        event.preventDefault();
        let form = new FormData();
        let archivo = $('#rut')[0].files[0];
        let id = event.currentTarget.dataset.id;
        if(archivo !== undefined)
        {
            form.append('id', id);
            form.append('rut', archivo);
            $('#cargando').css('display', 'flex');
            let consulta = await fetch(this.urlVincularEmpresaValue, {'method' : 'POST', 'body' : form});
            let result = await consulta.json();

            /** Se valida si el registro fue exitoso */
            /** ------------------------------------ */

            if(result.success)
            {
                this.mensaje.mostrarMensaje('¡La empresa se ha vinculado con éxito!', 1);
            }
            else
            {
                this.mensaje.mostrarMensaje(result.message, 2);
            }
            this.eliminarBusqueda();
            this.actualizarListaCompaniasXUsuario();
        }   
        else
        {
            this.mensaje.mostrarMensaje('¡Cargue el RUT de la empresa antes de continuar!', 2);
        }
    }

    async eliminarVinculacion(event)
    {
        /** En esta función se elimina la vinculación a una empresa específica */
        /** ------------------------------------------------------------------ */

        let form = new FormData();
        $('#cargando').css('display', 'flex');
        form.append('id', event.currentTarget.dataset.id);
        let iconoEliminarVinculacion = (event.currentTarget).querySelector('i');
        iconoEliminarVinculacion.className = 'fa-solid fa-spinner fa-spin';
        iconoEliminarVinculacion.style.fontSize = '10px';

        /** Se elimina la vinvulación de la empresa */
        /** --------------------------------------- */

        await fetch(this.urlEliminarVinculacionValue, {'method' : 'POST', 'body' : form});
        this.mensaje.mostrarMensaje('¡La empresa se ha desvinculado con éxito!', 1);
        this.actualizarListaCompaniasXUsuario();
    }

    async actualizarListaCompaniasXUsuario()
    {
        /** En esta función se actualiza la lista de compañías vinculadas a un usuario específico */
        /** ------------------------------------------------------------------------------------- */

        $('#cargando').css('display', 'flex');
        let consulta = await fetch(this.urlActulizarListaCompaniasXUsuarioValue);
        let result = await consulta.text();
        $('#frameListaCompaniasXUsuarios').html(result);
    }

    eliminarBusqueda()
    {
        /** En esta función se elimina el NIT ingresado en el campo de búsqueda y se oculta la sección donde se visualizan los resultados de este proceso */
        /** --------------------------------------------------------------------------------------------------------------------------------------------- */

        $('#nitEmpresa').val('').focus();
        $('#btnEliminarBusqueda').css('opacity', '0');
        setTimeout(() => {$('#divEmpresaBusqueda').hide()}, 700);
        $('#divEmpresaBusqueda').prop('class', 'animate__animated animate__fadeOut');
        $('#frameListaCompaniasXUsuarios').css({'opacity' : '1', 'pointer-events' : ''});
        setTimeout(() => {$('#divEmpresaBusqueda').prop('class', 'animate__animated animate__fadeIn')}, 800);
    }

    async mostrarModalRut(event)
    {
        /** En esta función se hace visible el RUT configurado para una empresa específica */
        /** ------------------------------------------------------------------------------ */

        let form = new FormData();
        let btnMostrarRut = event.currentTarget;
        let empresa = event.currentTarget.dataset.empresa;
        form.append('id', event.currentTarget.dataset.id);
        $('#nombreEmpresaModal').text(empresa);
        btnMostrarRut.innerHTML = 
        `
            <i class="fa-solid fa-spinner fa-spin" style="color:white; font-size:10px;"></i>
            <span class="montserrat-text" style="font-size:10px; color:white;">Cargando</span>
        `;
        let consulta = await fetch(this.urlObtenerRutValue, {'method' : 'POST', 'body' : form});
        let result = await consulta.json();

        /** Se valida si el RUT se obtuvo correctamente */
        /** ------------------------------------------- */

        if(result.success)
        {
            $('#pdfRUT').modal('show');
            $('#archivoRUT').prop('src', `data:application/pdf;base64,${result.rut}`);
            if(result.rut.trim() === ''){this.mensaje.mostrarMensaje('¡No se encontró un RUT asociado para esta empresa!', 2)}
            btnMostrarRut.innerHTML = 
            `
                <i class="fa-solid fa-file" style="color:white; font-size:11px;"></i>
                <span class="montserrat-text" style="font-size:10px; color:white;">Ver RUT</span>
            `;
        }
        else
        {
            this.mensaje.mostrarMensaje(result.message, 2);
            this.actualizarListaCompaniasXUsuario();
        }
    }

    async enviarSolicitudVinculacionEmpresas(event)
    {
        /** En esta función se envía una solicitud de vinculación de empresas para su respectiva revisión */
        /** --------------------------------------------------------------------------------------------- */

        let btnEnviarSolicitud = event.currentTarget;
        btnEnviarSolicitud.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enviando solicitud';
        let consulta = await fetch(this.urlGuardarSolicitudVinculacionEmpresaValue);
        let result = await consulta.json();
        
        /** Se valida si la solicitud se envió correctamente */
        /** ------------------------------------------------ */

        if(result.success)
        {
            this.mensaje.mostrarMensaje('¡La solicitud de vinculación de empresas se ha enviado con éxito!', 1);
        }
        else
        {
            this.mensaje.mostrarMensaje(result.message, 2);
        }
        this.actualizarListaCompaniasXUsuario();
    }

    async actualizarVistaPrincipal(event)
    {
        /** En esta función se actualiza la vista principal con el frame de la opción de menú seleccionada */
        /** ---------------------------------------------------------------------------------------------- */
        
        let divBotonSidebar = event.currentTarget;
        let ruta = event.currentTarget.dataset.ruta;

        /** Se valida si la ruta es correcta */
        /** -------------------------------- */

        let resultValidarRuta = await this.validarRuta(ruta);
        if(!resultValidarRuta.success)
        {
            this.mensaje.mostrarMensaje(resultValidarRuta.message, 2);
            return;
        }

        /** Se actualizan los estilos de la opción seleccionada */
        /** --------------------------------------------------- */

        if(divBotonSidebar.dataset.botonesSidebar === undefined)
        {
            $('.botonesSidebar').each(function()
            {
                let divInterno = $(this).find('div');
                divInterno.css('background', 'transparent');
                $(this).css('border-left', '2px solid transparent');
            });
            let divInterno = divBotonSidebar.querySelector('div');
            divBotonSidebar.style.borderLeft = '2px solid #FFC107';
            divInterno.style.background = '#FFFFFF26';
        }

        /** Se actualiza la vista principal con el frame correspondiente */
        /** ------------------------------------------------------------ */

        let consulta = await fetch(resultValidarRuta.path);
        $('#divPrincipal').html(await consulta.text());
        $('.selectpicker').selectpicker('refresh');
    }

    async validarRuta(ruta)
    {
        /** En esta función se valida si una ruta es correcta */
        /** ------------------------------------------------- */

        let form = new FormData();
        form.append('ruta', ruta);
        let consulta = await fetch(this.urlValidarRutaValue, {'method' : 'POST', 'body' : form});
        let result = await consulta.json();
        return result;
    }

    showSeccionEmpresas(event)
    {
        /** En esta función se muestra/oculta la sección de empresas asociadas a una solicitud de vinculación */
        /** ------------------------------------------------------------------------------------------------- */

        let id = event.currentTarget.dataset.id;
        let contenido = $('#divEmpresas'+id).find('div');
        let opc = Number(event.currentTarget.dataset.opc);
        if(opc === 0)
        {
            opc = 1;
            $('#divEmpresas'+id).show('400');
            setTimeout(() => {contenido.css('opacity', '1')}, 600);
        }
        else
        {
            opc = 0;
            contenido.css('opacity', '0');
            setTimeout(() => {$('#divEmpresas'+id).hide('400')}, 600);
        }
        event.currentTarget.dataset.opc = opc;
    }

    async actualizarListaSolicitudesVinculacionEmpresas(event)
    {
        /** En esta función se actualiza la lista de solicitudes de vinculación de empresas */
        /** ------------------------------------------------------------------------------- */

        $('#cargando').css('display', 'flex');
        let form = new FormData($('#formFiltros')[0]);
        let consulta = await fetch(this.urlActualizarListaSolicitudesVinculacionEmpresasValue, {'method' : 'POST', 'body' : form});
        let result = await consulta.json();

        /** Se actualiza la lista de solicitudes */
        /** ------------------------------------ */

        $('#frameListaSolicitudesVinculacionEmpresas').html(result.plantilla);
        $('#cargando').css('display', 'none');
    }

    showPopoverConfirmarAprobacionSolicitud(event)
    {
        /** En esta función se hace visible el popover para Aprobar/Rechazar solicitudes de vinvulación de empresas */
        /** ------------------------------------------------------------------------------------------------------- */

        let titulo = '';
        let cuerpo = '';
        $('#justificacionPopover').val('');
        let numero = event.currentTarget.dataset.numero;
        let id = Number(event.currentTarget.dataset.id);
        let opc = Number(event.currentTarget.dataset.opc);
        let usuario = event.currentTarget.dataset.usuario;

        /** Se actualiza la información del popover */
        /** --------------------------------------- */

        if(opc === 1)
        {
            titulo = 'Aprobar solicitud';
            $('#divJustificacionPopover').css('display', 'none');
            $('#iconoTituloPopover').prop('class', 'fa-solid fa-receipt text-success');
            cuerpo = 
            `
                Al ejecutar esta acción, se aprobará la solicitud de vinculación de empresas <span class="montserrat" style="font-size:11px;">N° ${numero}</span> y se autorizará al usuario 
                <span class="montserrat" style="font-size:11px;">${usuario}</span> la consulta de documentos electrónicos generados en las empresas que se especifican en esta solicitud. 
                <span class="montserrat" style="font-size:11px;">¿Está seguro de continuar?</span>
            `;
        }
        else
        {
            titulo = 'Rechazar solicitud';
            $('#divJustificacionPopover').css('display', '');
            $('#iconoTituloPopover').prop('class', 'fa-solid fa-receipt text-danger');
            cuerpo = 
            `
                Al ejecutar esta acción, se rechazará la solicitud de vinculación de empresas <span class="montserrat" style="font-size:11px;">N° ${numero}</span> generada por el usuario 
                <span class="montserrat" style="font-size:11px;">${usuario}</span>. Además, se notificará mediante un correo electrónico el motivo del rechazo. 
                <span class="montserrat" style="font-size:11px;">¿Está seguro de continuar?</span>
            `;
        }
        $('#detallePopover').text(`Solicitud de vinculación de empresas N° ${numero}`);
        $('#divPopover').css('display', 'flex');
        this.tipoOperacionSolicitud = opc;
        $('#tituloPopover').text(titulo);
        $('#cuerpoPopover').html(cuerpo);
        this.idSolicitud = id;
    }

    hidePopoverConfirmarAprobacionSolicitud()
    {
        /** En esta función se oculta el popover para Aprobar/Rechazar solicitudes de vinvulación de empresas */
        /** ------------------------------------------------------------------------------------------------- */

        $('#divPopover').prop('class', 'animate__animated animate__fadeOut');
        setTimeout(() => {$('#divPopover').hide().prop('class', 'animate__animated animate__fadeIn')}, 700);
    }

    async aprobarSolicitudVinculacionEmpresa(event)
    {
        /** En esta función se aprueba/rechaza una solicitud de vinculación de empresa */
        /** -------------------------------------------------------------------------- */

        let form = new FormData();
        form.append('id', this.idSolicitud);
        let btnAprobarSolicitud = event.currentTarget;
        $('#divPopover').css('pointer-events', 'none');
        form.append('opc', this.tipoOperacionSolicitud);
        let contenidoBoton = event.currentTarget.innerHTML;
        let justificacion = $('#justificacionPopover').val().trim();
        let accion = (this.tipoOperacionSolicitud === 1)?'aprobado':'rechazado';

        /** Se valida la justificación si se rechaza la solicitud */
        /** ----------------------------------------------------- */

        if(this.tipoOperacionSolicitud === 2 && justificacion === '')
        {
            setTimeout(() => {$('#justificacionPopover').css('border', '1px solid #ced4da').removeClass('is-invalid')}, 3000);
            $('#justificacionPopover').css('border', '1px solid #DC3545').addClass('is-invalid').focus();
            this.mensaje.mostrarMensaje('¡Ingrese una justificación antes de continuar!', 2);
            $('#divPopover').css('pointer-events', '');
            return;
        }

        /** Se aprueba/rechaza la solicitud */
        /** ------------------------------- */

        form.append('justificacion', justificacion);
        btnAprobarSolicitud.innerHTML = 
        `
            <i class="fa-solid fa-spinner fa-spin" style="color:white; font-size:10px;"></i>
            <span class="montserrat-text" style="font-size:10px; color:white;">Cargando</span>
        `;
        let consulta = await fetch(this.urlAprobarSolicitudVinculacionEmpresaValue, {'method' : 'POST', 'body' : form});
        let result = await consulta.json();

        /** Se valida si la solicitud de aprobó/rechazo con éxito */
        /** ----------------------------------------------------- */

        if(result.success)
        {
            this.hidePopoverConfirmarAprobacionSolicitud();
            this.actualizarListaSolicitudesVinculacionEmpresas();
            this.mensaje.mostrarMensaje(`¡La solicitud se ha ${accion} con éxito!`, 1);
        }
        else
        {
            this.mensaje.mostrarMensaje(result.message, 2);
            if(result.tipoError === 2)
            {
                $('#justificacionPopover').css('border', '1px solid #DC3545').addClass('is-invalid').focus();
                setTimeout(() => {$('#justificacionPopover').css('border', '1px solid #ced4da').removeClass('is-invalid')}, 3000);
            }
            else
            {
                this.hidePopoverConfirmarAprobacionSolicitud();
                this.actualizarListaSolicitudesVinculacionEmpresas();
            }
        }
        $('#divPopover').css('pointer-events', '');
        btnAprobarSolicitud.innerHTML = contenidoBoton;
    }

    async showPopoverConfiguracionesUsuario(event)
    {
        /** En esta función se hace visible el popover que contiene las configuraciones de un usuario */
        /** ----------------------------------------------------------------------------------------- */

        let form = new FormData();
        this.configuracionesActualizadas = false;
        this.intentosCerrarPopoverConfiguraciones = 0;
        let id = Number(event.currentTarget.dataset.id);
        let nombre = event.currentTarget.dataset.nombre;
        $('#cargandoConfiguraciones').css('display', 'flex');
        let superUsuario = Number(event.currentTarget.dataset.super);

        /** Se cargan las configuraciones del usuario seleccionado */
        /** ------------------------------------------------------ */

        $('#detallePopover').text(nombre);
        $('#divPopover').css('display', 'flex');
        $('#superUsuario').prop('checked', superUsuario);
        form.append('id', event.currentTarget.dataset.id);
        let consulta = await fetch(this.urlCargarConfiguracionesUsuarioValue, {'method' : 'POST', 'body' : form});
        $('#cuerpoPopover').html(await consulta.text());
        $('.selectpicker').selectpicker('refresh');
        $('.permisos .filter-option-inner-inner').each(function()
        {
            if($(this).text() === 'Nothing selected'){$(this).text('Seleccione')}
        });
        this.activarDragAndDropPermisos();
        this.idUsuario = id;
    }

    hidePopoverConfiguracionesUsuario()
    {
        /** En esta función se oculta el popover para Aprobar/Rechazar solicitudes de vinvulación de empresas */
        /** ------------------------------------------------------------------------------------------------- */

        if(this.configuracionesActualizadas)
        {
            if(this.intentosCerrarPopoverConfiguraciones === 0)
            {
                this.mensaje.mostrarMensaje('¡Si vuelve a cerrar las configuraciones se perderán todos los cambios que no han sido guardados!', 2);
                this.intentosCerrarPopoverConfiguraciones ++;
                return;
            }
        }
        $('#divPopover').prop('class', 'animate__animated animate__fadeOut');
        setTimeout(() => {$('#divPopover').hide().prop('class', 'animate__animated animate__fadeIn')}, 700);
    }

    agregarPermiso(event)
    {
        /** En esta función se agregan permisos a un usuario */
        /** ------------------------------------------------ */

        let tipo = '';
        let permisos = [];
        let permisosExistentes = [];
        let cantidadPermisos = $('.permiso').length;
        let btnAgregarPermiso = event.currentTarget;
        $('.permiso').each(function(){permisosExistentes.push(Number(this.dataset.id))});
        $('#permisosUsuario option:selected').each(function(){permisos.push({'id' : Number($(this).val()), 'nombre' : $(this).text(), 'tipo' : Number(this.dataset.tipo)})});
        if(permisos.length > 0)
        {
            setTimeout(() => {$('#permisosVacios').remove()}, 800);
            $('#permisosVacios').prop('class', 'animate__animated animate__fadeOut');
            btnAgregarPermiso.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="font-size:12px;"></i>';
            setTimeout(() =>
            {
                permisos.forEach((item) => 
                {
                    cantidadPermisos ++;
                    tipo = (item.tipo === 1)?'Conf':'Doc';
                    if(!permisosExistentes.includes(item.id))
                    {
                        this.configuracionesActualizadas = true;
                        $('#containerPermisos').append(
                        `
                            <div class="permiso animate__animated animate__fadeIn" id="permiso${item.id}" data-id="${item.id}" style="transition:all 0.3s ease; background:#F8F9FA; display:flex; align-items:center; justify-content:space-between; padding:10px 15px; border:1px solid #ced4da; border-radius:5px; cursor:grab;" draggable="true">
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                    <div class="montserrat" style="display:flex; align-items:center; justify-content:center; border-radius:50%; width:0px; height:0px; padding:11px; font-size:8px; background:gray; box-shadow:0px 0px 3px #E5E5E5; color:white;">
                                        ${cantidadPermisos}
                                    </div>
                                    <span class="montserrat" style="font-size:10px;">
                                        <span class="montserrat-text" style="font-size:10px; margin-right:1px;">${tipo}</span><span class="montserrat-text" style="font-size:10px; margin-right:1px;">/</span>${item.nombre}
                                    </span>
                                </div>
                                <a class="btnEliminarPermiso" href="#" data-id="${item.id}" data-action="home--home#eliminarPermiso"><i class="fa-solid fa-trash" style="transition:all 0.5s ease; color:gray"></i></a>
                            </div>   
                        `);
                    }
                });
                btnAgregarPermiso.innerHTML = '<i class="fa-solid fa-plus" style="font-size:12px;"></i>'
                let contenidoPermisos = $('#containerPermisos').html();
                $('#containerPermisos').empty();
                $('#containerPermisos').html(contenidoPermisos);
                this.activarDragAndDropPermisos();
            }, 800);
            $('#permisosUsuario').val('').selectpicker('refresh');
            $('.permisos .filter-option-inner-inner').each(function(){if($(this).text() === 'Nothing selected'){$(this).text('Seleccione')}});
        }
        else
        {
            this.mensaje.mostrarMensaje('¡Seleccione al menos un permiso antes de continuar!', 2);
        }  
    }

    activarDragAndDropPermisos()
    {
        /** En esta función se asignan los eventos de drag and drop en los div de permisos */
        /** ------------------------------------------------------------------------------ */

        let self = this;
        let elementoArrastrado = null;
        const items = document.querySelectorAll('.permiso');
        items.forEach(item => 
        {
            item.addEventListener('dragstart', function() 
            {
                elementoArrastrado = this;
                this.classList.add('dragging');
                $(this).css({'background' : '#17A', 'color' : 'white'});
            });
            item.addEventListener('dragend', function() 
            {
                this.classList.remove('dragging');
                $(this).css({'background' : '#F8F9FA', 'color' : ''});
                self.organizarPermisos();
            });
            item.addEventListener('dragover', function(e) 
            {
                e.preventDefault();
            });
            item.addEventListener('drop', function(e) 
            {
                e.preventDefault();
                if (elementoArrastrado === this) 
                {
                    return;
                }
                const contenedor = document.getElementById('containerPermisos');
                const elementos = [...contenedor.children];
                const indiceOrigen = elementos.indexOf(elementoArrastrado);
                const indiceDestino = elementos.indexOf(this);
                if (indiceOrigen < indiceDestino) 
                {
                    contenedor.insertBefore(elementoArrastrado, this.nextSibling);

                } 
                else 
                {
                    contenedor.insertBefore(elementoArrastrado, this);
                }
            });
        });
    }

    eliminarPermiso(event)
    {
        /** En esta función se elimina un permiso de manera temporal */
        /** -------------------------------------------------------- */

        let cantidadPermisos = 0;
        let id = event.currentTarget.dataset.id;
        this.configuracionesActualizadas = true;
        $('#permiso'+id).prop('class', 'animate__animated animate__fadeOut');
        event.currentTarget.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-danger"></i>';
        setTimeout(() => 
        {
            $('#permiso'+id).remove(); 
            cantidadPermisos = $('.permiso').length;
            if(cantidadPermisos === 0)
            {
                $('#containerPermisos').append(
                `
                    <div id="permisosVacios" class="animate__animated animate__fadeIn" style="padding:15px 35px; display:flex; align-items:center; justify-content:center; width:100%; position:relative; flex-direction:column; gap:10px;">
                        <div style="display:flex; align-items:center; justify-content:center; width:0px; height:0px; border-radius: 50%; padding:25px; background:#80808020;">
                            <i class="fa-solid fa-clipboard-list" style="color:gray; font-size:25px; opacity:0.8;"></i>
                        </div>
                        <div style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
                            <span class="montserrat" style="font-size:11px;">Sin registros</span>
                            <span class="montserrat-text" style="font-size:11px;">No se encontraron permisos configurados</span>
                        </div>
                    </div>
                `);
            }
            this.organizarPermisos();
        }, 700);
    }

    organizarPermisos()
    {
        /** En esta función se asigna la secuencia respectiva a cada permiso */
        /** ---------------------------------------------------------------- */

        $('.permiso').each(function(index)
        {
            let div = $(this).find('div');
            div = div.find('div');
            div.text(index + 1);
        });
    }

    actualizarEstadoPermisos()
    {
        /** En esta función se controla si las configuraciones de un usuarios fueron actualizadas */
        /** ------------------------------------------------------------------------------------- */

        this.configuracionesActualizadas = true;
    }

    async actualizarListaUsuarios()
    {
        /** En esta función se actualiza la lista de usuarios que correspondan a los filtros de búsqueda seleccionados */
        /** ---------------------------------------------------------------------------------------------------------- */

        let form = new FormData($('#formFiltros')[0]);
        $('#cargando').css('display', 'flex');
        let consulta = await fetch(this.urlActualizarListaUsuariosValue, {'method' : 'POST', 'body' : form});
        let result = await consulta.json();
        $('#frameListaUsuarios').html(result.plantilla);
    }

    async guardarConfiguracionesUsuario(event)
    {
        /** En esta función se registran las configuraciones seleccionadas para un usuario específico */
        /** ----------------------------------------------------------------------------------------- */
        
        let listPermisos = [];
        let form = new FormData();
        form.append('usuario', this.idUsuario);
        form.append('rol', $('#rolUsuario').val());
        let btnActual = event.currentTarget.innerHTML;
        $('#divPopover').css('pointer-events', 'none');
        form.append('estado', $('#estadoUsuario').val());
        let btnGuardarConfiguracionesUsuario = event.currentTarget;
        form.append('super', ($('#superUsuario').prop('checked'))?1:0);
        $('.permiso').each(function(){listPermisos.push(this.dataset.id)});
        btnGuardarConfiguracionesUsuario.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="font-size:10px; color:white"></i>';

        /** Se realiza el registro de las configuraciones */
        /** --------------------------------------------- */

        form.append('permisos', JSON.stringify(listPermisos));
        await fetch(this.urlGuardarConfiguracionesUsuarioValue, {'method' : 'POST', 'body' : form});
        this.mensaje.mostrarMensaje('¡Las configuraciones del usuario se han guardado con éxito!', 1);
        btnGuardarConfiguracionesUsuario.innerHTML = btnActual;
        $('#divPopover').css('pointer-events', '');
        this.configuracionesActualizadas = false;
        this.hidePopoverConfiguracionesUsuario();
        this.actualizarListaUsuarios();
    }
}