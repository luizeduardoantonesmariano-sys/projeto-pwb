<?php include "cabecalho.php";?>

<div class="row">
    <div class="col-4"></div>
    <div class="col-4">
        <form action="salvarUsuarios.php" method="post">
            <input name="id" type="hidden"/>
            <div class="row aling-itens-center mb-3">
                <div class="col-2">
                    Nome:
                </div>
                <div class="col-10">
                    <Input class="form-control"
                                name="nome"
                                type="text"/>
                </div>
                </div><!--linha do Nome-->

                <div class="row aling-itens-center mb-3">
                <div class="col-2">
                    Email:
                </div>
                <div class="col-10">
                    <Input class="form-control"
                                name="email"
                                type="text"/>
                </div>
                </div><!--linha do email-->

                <div class="row aling-itens-center mb-3">
                <div class="col-2">
                    senha:
                </div>
                <div class="col-10">
                    <Input class="form-control"
                                name="senha"
                                type="password"/>
                </div>
                </div><!--linha da senha-->

                <div class="form-check form-switch">
  <input class="form-check-input" type="checkbox" role="switch" >
  <label class="form-check-label" for="switchCheckDefault">usuario ativo</label>
</div>
             
        </form>
    </div>
    <div class="col-4"></div>

        
</div>

<?php include "rodape.php";?>