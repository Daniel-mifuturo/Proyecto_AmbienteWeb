const users = [
    {
        name: "admin",
        email: "admin@admin.com",
        password: "admin123"
    }
]; 

const form = document.getElementById('login-form');
const div_message = document.getElementById('login-message');

function login(){
    const userid = document.getElementById('login-userid').value.trim().toLowerCase();
    const password = document.getElementById('login-password').value;

    div_message.replaceChildren();

    const existe = users.find((id) => 
        id.name.toLowerCase() === userid ||
        id.email.toLowerCase() === userid
    );
    
    if(existe && existe.password === password){
        let message = "Login Exitoso!";
        div_message.innerHTML = `
            <p class="message-success">${message}</p>
        `;

        localStorage.setItem("loggedInUser", existe.name);
        setTimeout(()=>{
            window.location.href = "dashboard.html";
        },1200);//milisegundos

    }else{
        let message = "Credenciales Incorrectas!";
        div_message.innerHTML = `
            <p class="message-fail">${message}</p>
        `;
    };
};

form.addEventListener("submit", (event) =>{
    event.preventDefault();

    login();
    
});