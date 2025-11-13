<?php
    #CULMINAR LA LÓGICA PARA OBTENER EL DÍA
    $dia= $_GET['cbxdia'];
    $dia_sel="";
    $hora1 = "";
    $hora2 = "";
    $prof1 = "";
    $prof2 = "";
    $curso1 = "";
    $curso2 = "";
    $entorno1 = "";
    $entorno2 = "";
    $ambiente1 = "";
    $ambiente2 = "";

    switch($dia){
        case 1:
            $dia_sel="Lunes";
            $hora1="1:30 PM - 3:45 PM";
            $prof1="COLQUE CARCAUSOT LUIGI VICTOR";
            $curso1="BACKEND DEVELOPER WEB - LAB";
            $entorno1="PRESENCIAL";
            $ambiente1="CFP AREQUIPA PABELLÓN AULAS A 51-PA - 204";

            $hora2="4:00 PM - 5:30 PM";
            $prof2="COLQUE CARCAUSOT LUIGI VICTOR";
            $curso2="BACKEND DEVELOPER WEB - LAB";
            $entorno2="PRESENCIAL";
            $ambiente2="CFO AREQUIPA PABELLÓN AULAS A 51-PA - 204";
        break;
            
        case 2:
            $dia_sel="Martes";
            $hora1="1:30 PM - 3:45 PM";
            $prof1="COLQUE CARCAUSOT LUIGI VICTOR";
            $curso1="BACKEND DEVELOPER WEB - LAB";
            $entorno1="PRESENCIAL";
            $ambiente1="CFP AREQUIPA PABELLÓN AULAS A 51-PA - 204";

            $hora2="4:00 PM - 5:30 PM";
            $prof2="COLQUE CARCAUSOT LUIGI VICTOR";
            $curso2="BACKEND DEVELOPER WEB - LAB";
            $entorno2="PRESENCIAL";
            $ambiente2="CFO AREQUIPA PABELLÓN AULAS A 51-PA - 204";
        break;
        
        case 3:
            $dia_sel="Miercoles";
            $hora1="4:30 PM - 6:00 PM";
            $prof1="MAMANI BELLIDO JOSSELYN";
            $curso1="TÉCNICAS DE LA COMUNICACIÓN";
            $entorno1="VIRTUAL";
            $ambiente1="TEAMS - AULA VIRTUAL DEL CURSO";
        break;

        case 4:
            $dia_sel="Jueves";
            $hora1="1:46 PM - 3:16 PM";
            $prof1="Jesús";
            $curso1="BACKEND DEVELOPER WEB - TEC";
            $entorno1="PRESENCIAL";
            $ambiente1="CFO AREQUIPA PABELLÓN AULAS A 51-PA - 204";

            $hora2="3:29 PM - 5:44 PM";
            $prof2="Jesús";
            $curso2="BACKEND DEVELOPER WEB - TEC";
            $entorno2="PRESENCIAL";
            $ambiente2="CFO AREQUIPA PABELLÓN AULAS A 51-PA - 204";
        break;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="est1.css">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
<h1>
    Horario: <?=$dia_sel?>
</h1>
<hr color='red'>
<table border="1">
    <tr>
        <th>Hora</th>
        <th>Docente</th>
        <th>Curso</th>
        <th>Entorno</th>
        <th>Ambiente</th>
    </tr>
    <tr>
        <td> <?=$hora1?> </td>
        <td> <?=$prof1?> </td>
        <td> <?=$curso1?> </td>
        <td> <?=$entorno1?> </td>
        <td> <?=$ambiente1?> </td>
    </tr>
    <?php if (!empty($hora2)): ?>
    <tr>
        <td> <?=$hora2?> </td>
        <td> <?=$prof2?> </td>
        <td> <?=$curso2?> </td>
        <td> <?=$entorno2?> </td>
        <td> <?=$ambiente2?> </td>
    </tr>
    <?php endif; ?>
</table>