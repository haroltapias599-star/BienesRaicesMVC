document.addEventListener('DOMContentLoaded', function(){

    eventListeners();

});

function eventListeners(){
    const mobileMenu = document.querySelector('.mobile-menu');

    if(mobileMenu){
        mobileMenu.addEventListener('click', navegacionResponsive);
    }
    
    //muestra mensajes condicionales
    const metodoContacto = document.querySelectorAll('input[name="contacto[contacto]"]');
    metodoContacto.forEach(input => input.addEventListener('click', mostrarMetodosContacto));

    darkMode();
}

function darkMode(){
    const prefiereDarkMode = window.matchMedia('(prefers-color-scheme: dark)');
    const botonDarkMode = document.querySelector('.dark-mode-boton');

    if(prefiereDarkMode.matches){
        document.body.classList.add('dark-mode');
    }else{
        document.body.classList.remove('dark-mode');
    }

    prefiereDarkMode.addEventListener('change', function(){
        if(prefiereDarkMode.matches){
            document.body.classList.add('dark-mode');
        }else{
            document.body.classList.remove('dark-mode');
        }
    })


    if(botonDarkMode){
        botonDarkMode.addEventListener('click', function(){
            document.body.classList.toggle('dark-mode');
        });
    }
}

function navegacionResponsive () {
    
    const navegacion = document.querySelector('.navegacion');
    navegacion.classList.toggle('mostrar');
    
}

function mostrarMetodosContacto(e){
    const contactoDiv = document.querySelector('#contacto');

    if(e.target.value === 'telefono'){
        contactoDiv.innerHTML = `
            <label for="telefono">Numero de Telefono</label>
            <input type="tel" placeholder="Tu Telefono" id="telefono" name="contacto[telefono]" required>
            
            <p>Si eligio telefono, escriba la hora para ser contactodo</p>

            <label for="fecha">Fecha</label>
            <input type="date" id="fecha" name="contacto[fecha]">

            <label for="hora">Hora</label>
            <input type="time" id="hora" min="9:00" max="18:00" name="contacto[hora]">

        
        `;
    }else{
        contactoDiv.innerHTML = `
            <label for="email">E-mail</label>
            <input type="email" placeholder="Tu email" id="email" name="email" required>


        `;
    }
}