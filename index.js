function promedio(){
    fetch('url')
    .then(response=>{
        if (!response.ok){
            throw newError('No se pudo encontrar respuesta');
        }return response.json();
    })
    .then(data){
        let total_registros = data.length;
        let suma_edades = 0;
        for (let i=0; i<data.length;i++){
            suma_edades +=data[i].edad;
        }
        let promedio_edades = suma_edades/total_registros;
        let resultado ={
            total_registros: total_registros,
            suma_edades: suma_edades,
            promedio_edades: promedio_edades}
        }
        document.getElementById('resultado').innerHTML = JSON.stringify(resultado,null,2);
        }