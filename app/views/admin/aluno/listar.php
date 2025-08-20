<link rel="stylesheet" href="<?=URL_BASE?>assets/css/lightbox.css">
<div class="card">
<div class="card-header">
                    <h3 class="card-title">Listar Cursos</h3>
                   
                    <div class="ajusteNOVO">
 
                    <a href="#"class="btn btn-primary ">
 
                      <i class="bi bi-clipboard2-plus-fill">Novo Curso</i>
 
                    </a>
 
                    </div>
 
                  </div>
    <!-- /.card-header -->
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>CEP</th>
                    <th>Data Nascimento</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Editar</th>
                    <th>Desativar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alunos as $linha): ?>
                    <tr>
                        <td><img style="width: 80px;" data-lightbox="image-1" data-title="My caption" src="" class="img-thumbnail" alt="..."></td>
                        <td><?= $linha['nome_aluno']; ?></td>
                        <td><?= $linha['cpf_aluno']; ?></td>
                        <td><?= $linha['cep_aluno']; ?></td>
                        <td><?= $linha['data_nasc_aluno']; ?></td>
                        <td><?= $linha['email_aluno']; ?></td>
                        <td><?= $linha['telefone1_aluno']; ?></td>
                        <td>
                            <a href="<?php $linha['id_aluno']; ?>" class="btn btn-primary">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                        <td>
                            <a href="<?php $linha['id_aluno']; ?>" class="btn btn-danger">
                            <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>

<script src="<?= URL_BASE?>assets/js/lighbox.js"></script>