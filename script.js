
const params = new URLSearchParams(window.location.search);
const estado = params.get("estado");

if(estado === "enviado"){
    document.getElementById("mensaje-exito").style.display = "block";
}

if(
    estado === "error" ||
    estado === "incompleto" ||
    estado === "correo-invalido"
){
    document.getElementById("mensaje-error").style.display = "block";
}
