<?php
include "Conexion.php";
$db =  connect();
$query=$db->query("select * from clientes");
$clientes = array();
$n=0;
while($r=$query->fetch_object()){ $clientes[]=$r; $n++;}

?>
<!DOCTYPE html>
<html>
<head>

<title>Generar PDF con jsPDF con AutoTable</title>
<link rel="stylesheet" type="text/css" href="../libs/bootstrap-5.3.9/css/bootstrap.min.css">
<script src="../libs/bootstrap-5.3.9/js/bootstrap.bundle.min.js"></script>
<script src="jspdf/dist/jspdf.min.js"></script>
<script src="js/jspdf.plugin.autotable.min.js"></script>
<meta charset="utf-8">
</head>
<body>
<br>
 <div class="container">
<div class="card">


<nav class="navbar navbar-expand-lg bg-body-tertiary">
 
    <!-- Extra para moviles mostrar -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggler collapsed" data-bs-toggle="collapse" data-bs-target="#bs-example-navbar-collapse-1" aria-expanded="false">
        <span class="visually-hidden">Toggle navigation</span>
        <span class="navbar-toggler-icon"></span>
      </button>
      <a class="navbar-brand" href="./">BAULPHP</a>
    </div>

    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="./">INICIO <span class="visually-hidden">(current)</span></a></li>
      </ul>

    </div><!-- /.navbar-collapse -->
  
</nav>


<div class="card-body">

<div class="row">
<div class="col-md-12">

<h1>Crear un PDF con una Tabla</h1>
<br>
</div>
<div class="col-md-12"><br></div>


<div class="col-md-4">
<p><strong>Creando PDF con JavaScript.</strong></p>
<button id="GenerarPDF" class="btn btn-secondary">Crear PDF</button>
<br>
</div>

<div class="col-md-4">
<p><strong>Ejemplo usando PHP y MySQL.</strong></p>
<button id="GenerarMysql" class="btn btn-secondary">Crear PDF MySQL</button>
<br>
</div>

<div class="col-md-4"></div>

</div>

</div>

 <div class="card-footer"><p>Códigos <a href="https://www.baulphp.com/" target="_blank">BaulPHP</a></p></div>
</div><!-- /.Cierra-default-panel -->
</div><!-- /.container-fluid -->

<script>
document.getElementById("GenerarPDF").addEventListener("click", function(){
  var pdf = new jsPDF();
  pdf.text(20,20,"Mostrando una Tabla con JsPDF");

  var columns = ["Id", "Nombre", "Email", "Pais"];
  var data = [
      [1, "Carlos", "009@gmail.com", "Mexico"],
      [2, "Miguel",  "888@hotmail.com", "Brasil"],
      [3, "Jorge", "jorge@yandex.com", "Ecuador"],
      [3, "mario", "mario@yandex.com", "Colombia"],
  ];

  pdf.autoTable(columns,data,
    { margin:{ top: 25  }}
  );

  pdf.save('MiTabla.pdf');

});
</script>

<script>
document.getElementById("GenerarMysql").addEventListener("click", function(){
  var pdf = new jsPDF();
  pdf.text(20,20,"Mostrando una Tabla con PHP y MySQL");

  var columns = ["Id", "Nombres", "Apellidos", "Telefono", "Edad"];
  var data = [
<?php foreach($clientes as $c):?>
 [<?php echo $n; ?>, "<?php echo $c->nombres; ?>", "<?php echo $c->apellidos; ?>", "<?php echo $c->telefono; ?>", "<?php echo $c->edad; ?>"],
<?php endforeach; ?>  
  ];

  pdf.autoTable(columns,data,
    { margin:{ top: 25  }}
  );

  pdf.save('MiTabla.pdf');

});
</script>

</body>
</html>