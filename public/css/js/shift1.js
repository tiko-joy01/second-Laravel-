document.querySelector("form").addEventListener("submit", function (e) {
    e.preventDefault();
    const name = document.querySelector("input[placeholder='Name ...']").value;
    const email  =document.getElementById("email").value;
    message = `Thank you, ${name}. Your account has been successfully created. A confirmation email will be sent to ${email} shortly.`;

    if(name){
        document.getElementById("welcomeMessage").textContent = message;
        document.getElementById("welcomeMessage").style.display = "block"; 
    } else {
        alert("Please enter your details to proceed");
    }
});

document.getElementById("btn").addEventListener("click", function () {
    alert("Thank you for choosing to download our app. Your download will begin shortly.");
});

