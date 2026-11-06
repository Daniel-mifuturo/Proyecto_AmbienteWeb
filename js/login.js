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

    const existe = users.find((id) => 
        id.name.toLowerCase() === userid ||
        id.email.toLocaleLowerCase() === userid
    );
    
    if(existe && existe.password === password){
        let style = "message-success";
        let message = "Login Exitoso!";
        div_message.innerHTML = `
            <p class="${style}">${message}</p>
        `;

        localStorage.setItem("loggedInUser", existe.name);
        window.location.href = "../index.html";
    }else{
        let style = "message-fail";
        let message = "Credenciales Incorrectas!";
        div_message.innerHTML = `
            <p class="${style}">${message}</p>
        `;
    };
};

form.addEventListener("submit", (event) =>{
    event.preventDefault();

    login();
});