<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,
     initial-scale=1.0">

    <title>Meu Portifolio</title>

</head>

<body>
    <?php
       $nome = "Maria Emilia";
       $saudacao = "oi";
       $titulo = "Portifolio de " . $nome;
       $subtitulo = "Bem-vindo ao meu portifolio, " . $nome . "! Aqui você encontrará uma seleção dos meus melhores trabalhos.";
       $ano = 2025;

       $projeto = "Meu Projeto";
       $finalizado = true;
       $dataDoProjeto = "2025-01-01";   
       $descricao = "Este é um projeto incrível que eu desenvolvi para demonstrar minhas habilidades.";

       $projetos = [

           [
               "titulo" => "Meu Portifolio",
               
               "finalizado" => false,

               "ano" => 2021,

               "descricao" => "Meu primeiro portifolio. Escrito em PHP E HTML."
  

           ],

           [
               "titulo" => "Lista de Tarefas",
               
               "finalizado" => true,

               "ano" => 2024,

               "descricao" => "Lista de Tarefas. Escrito em PHP E HTML."
  

           ],

           [
              "titulo" => "Controle de Leitura de Livros",
               
               "finalizado" => true,

               "ano" => 2024,

               "descricao" => "Lista de Livros. Escrito em PHP E HTML."

           
           ],

           [
              "titulo" => "Mais um projeto",
               
               "finalizado" => false,

               "ano" => 2025,

               "descricao" => "Projeto secreto em andamento. Escrito em PHP E HTML."

           
           ],
                // "Lista de tarefas",

                //"Controle de leitura de Livros",

                //"Mais um projeto",
         ];

        

        function verificarSeEstaFinalizado($p) {
            if ($p['finalizado']) {
                return '<span style="color: green">✅ finalizado</span>';
            } 
                return '<span style="color: red">❌ não finalizado</span>';
            
        }

    $projetosFiltrados = array_filter($projetos,function($projeto){
            return $projeto['ano'] >=2024;
        });
        

        
    ?>
    
    <h1><?=$titulo?></h1>
    <p><?=$subtitulo?></p>
    <p><?=$ano?></p>


    <hr/>

    <ul>
       <?php foreach($projetosFiltrados as $projeto): ?>

          <div

        <?php if  ( ! ((2024 - $ano) > 2)): ?>
           style="background-color: burlywood;"
        <?php endif; ?> 

        

    >
        <h2><?=$projeto['titulo']?></h2>
        <p><?=$projeto['descricao']?></p>

     <div>
        <div><?=$projeto['ano']?></div>
        <div>Projeto:

            <?php if(! $projeto['finalizado']): ?>
                <span style="color: red">❌ Não Finalizado</span>
            <?php else: ?>
                 <span style="color: green">✅ Finalizado</span>
            <?php endif; ?>


            <!-- <?php

                if ($projeto['finalizado']) {
                    echo "✅ finalizado";
                } else {
                    echo "❌ não finalizado";
                }

            ?> -->
        </div>
     </div> 

        <?php endforeach; ?>  
        
        
    </ul>

     

</body>

</html>