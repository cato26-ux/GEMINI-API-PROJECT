<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Chat con Gemini</title>

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f5f5f5;
            margin:0;
        }

        .contenedor{
            width:700px;
            margin:50px auto;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.2);
        }

        h2{
            text-align:center;
        }

        textarea{
            width:100%;
            height:120px;
            resize:none;
            font-size:16px;
            padding:10px;
        }

        button{
            margin-top:15px;
            padding:12px 25px;
            font-size:16px;
            cursor:pointer;
        }

        #respuesta{
            margin-top:30px;
            background:#eeeeee;
            padding:20px;
            border-radius:8px;
            min-height:100px;
            white-space: pre-wrap;
        }
    </style>

</head>
<body>

<div class="contenedor">

<h2>Chat con Google Gemini</h2>

<textarea id="pregunta" placeholder="Escribe Aqui"></textarea>

<br>

<button onclick="preguntar()">Preguntar</button>

<div id="respuesta">

</div>

</div>

<script>

async function preguntar(){

    let pregunta=document.getElementById("pregunta").value;

    let respuesta=document.getElementById("respuesta");

    respuesta.innerHTML="Pensando...";

    const peticion=await fetch("/preguntar",{

        method:"POST",

        headers:{
            "Content-Type":"application/json",
            "X-CSRF-TOKEN":"{{ csrf_token() }}"
        },

        body:JSON.stringify({
            pregunta:pregunta
        })

    });

    const datos=await peticion.json();

    respuesta.innerHTML=datos.respuesta;

}

</script>

</body>
</html>