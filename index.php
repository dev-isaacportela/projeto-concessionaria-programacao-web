<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title> consecionária </title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme
="dark" >
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Porscher</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Funcionários
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="?page=cadastra-Funcionario">Cadastra</a></li>
            <li><a class="dropdown-item" href="?page=listar-Funcionario">Listar</a></li>
          </ul>
      </li>
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Clientes
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="?page=cadastra-Cliente">Cadastra</a></li>
            <li><a class="dropdown-item" href="?page=listar-Cliente">Listar</a></li>
          </ul>
        </li>
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Marcas
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="?page=cadastra-Marca">Cadastra</a></li>
            <li><a class="dropdown-item" href="?page=listar-Marca">Listar</a></li>
          </ul>
        </li>
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Modelos
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="?page=cadastra-Modelo">Cadastra</a></li>
            <li><a class="dropdown-item" href="?page=listar-Modelo">Listar</a></li>
          </ul>
        </li>  
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Vendas
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="?page=cadastra-Vendas">Cadastra</a></li>
            <li><a class="dropdown-item" href="?page=Lista-Vendas">Listar</a></li>
          </ul>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<div classe="container mt-3">
    <div class="row">
      <div class="col">
        <?php
        switch (@$_REQUEST['page']) {
          //funcionario
          case 'cadastra-Funcionario':
          include('cadastrar-Funcionario.php');
            break;

          case 'listar-Funcionario':
          include('listar-Funcionario.php');
            break;

          case 'editar-Funcionario':
          include('editar-Funcionario.php');
            break;

          case 'salvar-Funcionario':
          include('salvar-Funcionario.php');
            break;

            //cliente
           case 'cadastra-Cliente':
          include('cadastrar-Cliente.php');
            break;

          case 'listar-Cliente':
          include('listar-Cliente.php');
            break;

          case 'editar-Cliente':
          include('editar-Cliente.php');
            break;

          case 'salvar-Cliente':
          include('salvar-Cliente.php');
            break;

            //Marca
             case 'cadastra-Marca':
          include('cadastrar-Marca.php');
            break;

          case 'listar-Marca':
          include('listar-Marca.php');
            break;

          case 'editar-Marca':
          include('editar-Marca.php');
            break;

          case 'salvar-Marca':
          include('salvar-Marca.php');
            break;

            //Modelo
             case 'cadastra-Modelo':
          include('cadastrar-Modelo.php');
            break;

          case 'listar-Modelo':
          include('listar-Modelo.php');
            break;

          case 'editar-Modelo':
          include('editar-Modelo.php');
            break;

          case 'salvar-Modelo':
          include('salvar-Modelo.php');
            break;

          default:
            print "<h1>Seja bem vindo ao sistema da Porsche</h1>";
            break;
        }
        ?>
      </div>
    </div>
</div>

<script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>
</body>
</html>