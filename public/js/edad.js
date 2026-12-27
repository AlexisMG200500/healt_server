// Calcula la edad del paciente con su fecha de nacimiento
// Necesita los inputs con id="fecha_nacimiento" y id="edad"
const fechanacimiento=document.getElementById("fecha_nacimiento");
const edad=document.getElementById("edad");

const calcularEdad=(fechanacimiento)=>{
const fechaActual=new Date();
const anoActual=parseInt(fechaActual.getFullYear());
const mesActual=parseInt(fechaActual.getMonth()) + 1;
const diaActual=parseInt(fechaActual.getDate());

//Al capturar la fecha de nacimiento se guarda en el siguiente formato 2000-12-26
//Necesitamos guardar el año, mes y día en varaibles distintas
const anoNacimiento=parseInt(String(fechanacimiento).substring(0, 4))
const mesNacimiento=parseInt(String(fechanacimiento).substring(5, 7))
const diaNacimiento=parseInt(String(fechanacimiento).substring(8, 10))
	let edad = anoActual-anoNacimiento;
	if(mesActual < mesNacimiento) {
		edad--;
	} else if(mesActual === mesNacimiento) {
		if(diaActual < diaNacimiento) {
			edad--;
		}
	}
	document.getElementById("edad").value = edad;
	
	
};

window.addEventListener('load', function() {
	fechanacimiento.addEventListener('change', function() {
		if (this.value){
			edad.innerText=`La edad es: ${calcularEdad(this.value)} años`;
		}
		console.log(this.value);
	});
});
