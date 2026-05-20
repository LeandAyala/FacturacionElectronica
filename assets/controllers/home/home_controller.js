import mensajes from '../central/mensajes';
import { Controller } from "@hotwired/stimulus";

export default class extends Controller 
{
    mensaje = new mensajes();

    static values = 
    {
        'urlObtenerRut' : String,
        'urlBuscarEmpresa' : String,
        'urlVincularEmpresa' : String,
        'urlEliminarVinculacion' : String,
        'urlActualizarCompaniasXUsuarios' : String,
        'urlActulizarListaCompaniasXUsuario' : String
    };

    static targets = 
    [
        
    ];

    async connect()
    {
        var self = this;
        console.log('connect');
        let consulta = await fetch(this.urlActualizarCompaniasXUsuariosValue);
        $('#divPrincipal').html(await consulta.text());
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
        }
        else
        {
            $('#sidebar').css('width', '64px');
            $('#menu').css('margin-left', '60px');
            $('#divPrincipal').css('margin-left', '60px');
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
}