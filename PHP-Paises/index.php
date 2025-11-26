<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

    <title>Ejercicios con PHP y selectores</title>
</head>
<body>
    <div class="container mt-3 gap-3">
        <div class="container my-3 mx-auto bg-light  shadow-sm rounded">
            <div class=" my-3 p-2">
                <h1>Ejercicio 1:</h1>
                
                <?php //Ejercicio 1, Array Escalar y bucle FOR
                    $repetir=false;
                    $array_paises=array("España","Alemania","Italia","Francia","Portugal","Reino Unido");
                    $array_capitales=array("Madrid","Berlin","Roma","París","Lisboa","Londres");  
                    if (!isset($_POST["pais1"])&&$repetir==false)
                    {
                        echo 
                        "<div class=container>
                            <form method='post'>
                                <select class='btn ' name='pais1'";
                                for ($i= 0; $i<count($array_paises); $i++)
                                    {
                                        echo "<option class=' text-center' value='".$array_paises[$i]."'>$array_paises[$i]</option>";
                                    }
                                echo "></select>
                                <button class='btn btn-success' type='submit'>Ver capital del país seleccionado.</button>
                            </form>
                        ";
                    }
                    else
                    {
                        $pais_elegido= $_POST["pais1"];
                        $posicion = array_search($pais_elegido, $array_paises);
                        $capital_queBusca=$array_capitales[$posicion];
                        echo " <p>El país que ha elegido es ".$pais_elegido." y su capital es ".$capital_queBusca."</p>";
                        echo "<form method='post'>
                                <button class='btn btn-danger' type='submit'>Volver</button>
                            </form>";
                    }
                    echo"</div>";
                ?>
            </div>
        </div>
            <div class="container my-3 mx-auto bg-light  shadow-sm rounded">
            <div class="  p-2">
                <h1>Ejercicio 2:</h1>
                
                <?php //Ejercicio 2, Array Escalar y bucle FOR-EACH
                    $array_paises=array("España","Alemania","Italia","Francia","Portugal","Reino Unido");
                    $array_capitales=array("Madrid","Berlin","Roma","París","Lisboa","Londres");  
                   if (!isset($_POST["pais2"]))
                    {
                        echo 
                        "<div class=container>
                            <form method='post'>
                                <select class='btn ' name='pais2'";
                                foreach ($array_paises as $pais)
                                    {
                                        echo "<option class=' text-center' value='".$pais."'>".$pais."</option>";
                                    }
                                echo "></select>
                                <button class='btn btn-success' type='submit'>Ver capital del país seleccionado.</button>
                            </form>
                        ";
                    }
                    else
                    {
                        $pais_elegido= $_POST["pais2"];
                        $posicion = array_search($pais_elegido, $array_paises);
                        $capital_queBusca=$array_capitales[$posicion];
                        echo " <p>El país que ha elegido es ".$pais_elegido." y su capital es ".$capital_queBusca."</p>";
                        echo "<form method='post'>
                                <button class='btn btn-danger' type='submit'>Volver</button>
                            </form>";
                    }
                    echo"</div>";
                ?>
            </div>
        </div>
    </div>
    
</body>
</html>