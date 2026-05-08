import { Controller } from "@hotwired/stimulus";

export default class extends Controller 
{
    

    static values = 
    {
        'urlHome' : String,
        'urlLogin' : String
    };

    static targets = 
    [
        
    ];

    connect()
    {
        var self = this;
        console.log('connect');

        /** Animaciones de la sección de documentos electrónicos */
        /** ---------------------------------------------------- */

        setTimeout(() => {$('#divConector1').css('height', '23px')}, 16000);
        setTimeout(() => {$('#divConector2').css('height', '23px')}, 18000);
        setTimeout(() => {$('#divConector3').css('height', '23px')}, 20000);
        setTimeout(() => {$('#imgDivPresentacionEmpresa').css('filter', '')}, 3000);
        setTimeout(() => {$('#divInformacionDocumentos').css('display', 'flex')}, 9000);
        setTimeout(() => {$('#divPresentacionEmpresa').addClass('animate__animated animate__fadeOut')}, 7000);
        setTimeout(() => {$('#divPresentacionEmpresa').hide().removeClass('animate__animated animate__fadeOut')}, 8000);
        setTimeout(() => 
        {
            $('#divTextoConsultaDocumentos').addClass('animate__animated animate__fadeOutLeft');
            $('#divListInformacionDocumentos').prop('class', 'animate__animated animate__fadeOutRight');
        }, 30000);

        /** Se reestablecen los estilos de la sección de documentos electrónicos */
        /** -------------------------------------------------------------------- */

        setTimeout(() => 
        {
            $('#divInformacionDocumentos').hide();
            $('#divConector1').css('height', '0px');
            $('#divConector2').css('height', '0px');
            $('#divConector3').css('height', '0px');
            $('#divTextoConsultaDocumentos').removeClass('animate__animated animate__fadeOutLeft');
            $('#divListInformacionDocumentos').prop('class', 'animate__animated animate__fadeInLeft animate__delay-4s');
        }, 31000);

        /** Animaciones de la sección de información de la empresa */
        /** ------------------------------------------------------ */

        setTimeout(() => {$('#divCorreo').css('display', 'flex')}, 37000);
        setTimeout(() => {$('#divTelefono').css('display', 'flex')}, 36000);
        setTimeout(() => {$('#divDireccion').css('display', 'flex')}, 38000);
        setTimeout(() => {$('#divInformacionEmpresa').css('opacity', '1')}, 35500);
        setTimeout(() => {$('#divContactoEmpresa').css('display', 'flex')}, 31500);
        setTimeout(() => {$('#divSolicitarAsistencia').css('height', '130px')}, 39000);
        setTimeout(() => {$('#divContenedorTextoSolicitarAsistencia').css('width', '270px')}, 40500);
        setTimeout(() => {$('#divContactoEmpresa').addClass('animate__animated animate__fadeOut')}, 55000);
        setTimeout(() => {$('#enlaceSolicitarAsistencia').css({'background' : '#17A2B8', 'filter' : 'drop-shadow(0px 0px 6px)', 'border-radius' : '50%'})}, 40000);
        setTimeout(() => 
        {
            $('#divInformacionEmpresa').css('width', '58%');
            $('#divNuestraEmpresa').css('margin-right', '-40px');
            $('#divInformacionEmpresa').css('padding-left', '20px');
        }, 35000);
        setTimeout(() => 
        {
            $('#divTextoSolicitarAsistencia').css('opacity', '1');
            $('#iconoSolicitarAsistencia').addClass('fa-shake').css('--fa-animation-duration', '6s');
        }, 41000);

        /** Se reestablecen los estilos de la sección de información empresa */
        /** ---------------------------------------------------------------- */

        setTimeout(() => 
        {
            $('#divCorreo').css('display', 'none');
            $('#divTelefono').css('display', 'none');
            $('#divDireccion').css('display', 'none');
            $('#divInformacionEmpresa').css('width', '0%');
            $('#divInformacionEmpresa').css('opacity', '1');
            $('#divContactoEmpresa').css('display', 'none');
            $('#divNuestraEmpresa').css('margin-right', '0px');
            $('#divSolicitarAsistencia').css('height', '79px');
            $('#divTextoSolicitarAsistencia').css('opacity', '0');
            $('#divInformacionEmpresa').css('padding-left', '0px');
            $('#divContenedorTextoSolicitarAsistencia').css('width', '0px');
            $('#iconoSolicitarAsistencia').removeClass('fa-shake').css('--fa-animation-duration', '0s');
            $('#enlaceSolicitarAsistencia').css({'background' : 'transparent', 'filter' : '', 'border-radius' : '5px'});
        }, 56000);

        /** Intervalo para animar las secciones informativas del login */
        /** ---------------------------------------------------------- */

        setInterval(() => 
        {
            /** Animaciones de la sección de documentos electrónicos */
            /** ---------------------------------------------------- */

            $('#divPresentacionEmpresa').css('display', 'flex');
            setTimeout(() => {$('#divConector1').css('height', '23px')}, 16000);
            setTimeout(() => {$('#divConector2').css('height', '23px')}, 18000);
            setTimeout(() => {$('#divConector3').css('height', '23px')}, 20000);
            $('#divContactoEmpresa').removeClass('animate__animated animate__fadeOut');
            setTimeout(() => {$('#imgDivPresentacionEmpresa').css('filter', '')}, 3000);
            setTimeout(() => {$('#divInformacionDocumentos').css('display', 'flex')}, 9000);
            setTimeout(() => {$('#divPresentacionEmpresa').addClass('animate__animated animate__fadeOut')}, 7000);
            setTimeout(() => {$('#divPresentacionEmpresa').hide().removeClass('animate__animated animate__fadeOut')}, 8000);
            setTimeout(() => 
            {
                $('#divTextoConsultaDocumentos').addClass('animate__animated animate__fadeOutLeft');
                $('#divListInformacionDocumentos').prop('class', 'animate__animated animate__fadeOutRight');
            }, 30000);

            /** Se reestablecen los estilos de la sección de documentos electrónicos */
            /** -------------------------------------------------------------------- */

            setTimeout(() => 
            {
                $('#divInformacionDocumentos').hide();
                $('#divConector1').css('height', '0px');
                $('#divConector2').css('height', '0px');
                $('#divConector3').css('height', '0px');
                $('#divTextoConsultaDocumentos').removeClass('animate__animated animate__fadeOutLeft');
                $('#divListInformacionDocumentos').prop('class', 'animate__animated animate__fadeInLeft animate__delay-4s');
            }, 31000);

            /** Animaciones de la sección de información de la empresa */
            /** ------------------------------------------------------ */

            setTimeout(() => {$('#divCorreo').css('display', 'flex')}, 37000);
            setTimeout(() => {$('#divTelefono').css('display', 'flex')}, 36000);
            setTimeout(() => {$('#divDireccion').css('display', 'flex')}, 38000);
            setTimeout(() => {$('#divInformacionEmpresa').css('opacity', '1')}, 35500);
            setTimeout(() => {$('#divContactoEmpresa').css('display', 'flex')}, 31500);
            setTimeout(() => {$('#divSolicitarAsistencia').css('height', '130px')}, 39000);
            setTimeout(() => {$('#divContenedorTextoSolicitarAsistencia').css('width', '270px')}, 40500);
            setTimeout(() => {$('#divContactoEmpresa').addClass('animate__animated animate__fadeOut')}, 55000);
            setTimeout(() => {$('#enlaceSolicitarAsistencia').css({'background' : '#17A2B8', 'filter' : 'drop-shadow(0px 0px 6px)', 'border-radius' : '50%'})}, 40000);
            setTimeout(() => 
            {
                $('#divInformacionEmpresa').css('width', '58%');
                $('#divNuestraEmpresa').css('margin-right', '-40px');
                $('#divInformacionEmpresa').css('padding-left', '20px');
            }, 35000);
            setTimeout(() => 
            {
                $('#divTextoSolicitarAsistencia').css('opacity', '1');
                $('#iconoSolicitarAsistencia').addClass('fa-shake').css('--fa-animation-duration', '6s');
            }, 41000);

            /** Se reestablecen los estilos de la sección de información empresa */
            /** ---------------------------------------------------------------- */

            setTimeout(() => 
            {
                $('#divCorreo').css('display', 'none');
                $('#divTelefono').css('display', 'none');
                $('#divDireccion').css('display', 'none');
                $('#divInformacionEmpresa').css('width', '0%');
                $('#divInformacionEmpresa').css('opacity', '1');
                $('#divContactoEmpresa').css('display', 'none');
                $('#divNuestraEmpresa').css('margin-right', '0px');
                $('#divSolicitarAsistencia').css('height', '79px');
                $('#divTextoSolicitarAsistencia').css('opacity', '0');
                $('#divInformacionEmpresa').css('padding-left', '0px');
                $('#divContenedorTextoSolicitarAsistencia').css('width', '0px');
                $('#iconoSolicitarAsistencia').removeClass('fa-shake').css('--fa-animation-duration', '0s');
                $('#enlaceSolicitarAsistencia').css({'background' : 'transparent', 'filter' : '', 'border-radius' : '5px'});
            }, 56000);
        }, 56500);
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
        if(valor === ''){$('#'+placeholder).css({'font-size' : '13px', 'top' : '7px'})}
    }

    showPassword(event)
    {
        /** En esta función se hace visible u oculta la contraseña */
        /** ------------------------------------------------------ */

        let estado = Number(event.currentTarget.dataset.estado);
        if(estado === 0)
        {
            estado = 1;
            $('#password').prop('type', 'text');
            $('#iconoPassword').prop('class', 'fa-solid fa-eye-slash');
        }
        else
        {
            estado = 0;
            $('#password').prop('type', 'password');
            $('#iconoPassword').prop('class', 'fa-solid fa-eye');
        }
        event.currentTarget.dataset.estado = estado;
    }

    async iniciarSesion(event)
    {
        /** En esta función reliza el inicio de sesión */
        /** ------------------------------------------ */

        event.preventDefault();
        let user = $('#user').val();
        let password = $('#password').val();
        $('#btnIngresar').html(
        `
            <span>Ingresando</span>
            <i class="fa-solid fa-spinner fa-spin" style="margin-top:4px; transition:all 0.3s ease;"></i>
        `);
        $('#messageError').css({'top' : '-150px', 'opacity' : '0'});
        let consulta = await fetch(this.urlLoginValue, 
        {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            credentials: 'same-origin',
            body: JSON.stringify(
            {
                'username' : user,
                'password' : password
            })
        });
        
        let result = await consulta.json();

        /** Se valida si el login fue exitoso */
        /** --------------------------------- */

        if(result.success)
        {
            window.location.href = this.urlHomeValue;
        }
        else
        {
            $('#messageError').css({'top' : '-68px', 'opacity' : '1'});
        }

        $('#btnIngresar').html(
        `
            <span>Ingresar</span>
            <i class="fa-solid fa-arrow-right-long" style="margin-top:4px; transition:all 0.3s ease;"></i>
        `);
    }
}