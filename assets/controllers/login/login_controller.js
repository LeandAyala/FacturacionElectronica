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