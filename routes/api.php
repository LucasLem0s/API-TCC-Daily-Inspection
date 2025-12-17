<?php

    use App\Http\Controllers\EngenheirosController;
    use App\Http\Controllers\CatInsumosController;
    use App\Http\Controllers\CondominiosController;
    use App\Http\Controllers\EnderecosController;
    use App\Http\Controllers\EspecialidadesController;
    use App\Http\Controllers\FornecedoresController;
    use App\Http\Controllers\FuncionariosController;
    use App\Http\Controllers\FuncoesController;
    use App\Http\Controllers\InsumosController;
    use App\Http\Controllers\MapeamentosController;
    use App\Http\Controllers\ObrasController;
    use App\Http\Controllers\UniMedidasController;
    use App\Http\Controllers\SindicosController;
    use App\Http\Controllers\SolicitacoesController;
    use App\Http\Controllers\SolicitacaoAmizadeController;
    use App\Http\Controllers\TelefonesController;
    use App\Http\Controllers\AuthController;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;
    
    //Rotas para visualizar os registros
    Route::get('/',function (){return response()->json(['Sucesso'=>true]);});
    
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');

    //Rota para inserir os registros
    Route::post('/engenheiros',[EngenheirosController::class,'store']);

    //Rota para inserir os registros
    Route::post('/sindicos',[SindicosController::class,'store']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/user', [AuthController::class, 'user']);
        
        //Inicio das rotas de engenheiro
            Route::get('/engenheiros',[EngenheirosController::class,'index']);
            Route::get('/engenheiros/{id}',[EngenheirosController::class,'show']);
            
            
            
            //Rota para alterar os registros
            Route::put('/engenheiros/{id}',[EngenheirosController::class,'update']);
            
            //Rota para excluir o registro por id/codigo
            Route::delete('/engenheiros/{id}',[EngenheirosController::class,'destroy']);
        //Fim das rotas de engenheiro

       // AMIZADE
            Route::post('/solicitacao-amizade/enviar', [SolicitacaoAmizadeController::class, 'enviar']);
            Route::post('/solicitacao-amizade/aceitar', [SolicitacaoAmizadeController::class, 'aceitar']);
            Route::post('/solicitacao-amizade/rejeitar', [SolicitacaoAmizadeController::class, 'rejeitar']);
            Route::get('/solicitacao-amizade/recebidas', [SolicitacaoAmizadeController::class, 'recebidas']);

            // SERVIÇO
            Route::post('/solicitacao-servico/enviar', [SolicitacoesController::class, 'enviar']);
            Route::post('/solicitacao-servico/aceitar', [SolicitacoesController::class, 'aceitar']);
            Route::post('/solicitacao-servico/rejeitar', [SolicitacoesController::class, 'rejeitar']);
            Route::get('/solicitacao-servico/recebidas', [SolicitacoesController::class, 'recebidas']);

        
        //Inicio das rotas de categoria de insumos
            Route::get('/categorias-insumos',[CatInsumosController::class,'index']);
            Route::get('/categorias-insumos/{id}',[CatInsumosController::class,'show']);
            
            //Rota para inserir os registros
            Route::post('/categorias-insumos',[CatInsumosController::class,'store']);

            //Rota para alterar os registros
            Route::put('/categorias-insumos/{id}',[CatInsumosController::class,'update']);
            
            //Rota para excluir o registro por id/codigo
            Route::delete('/categorias-insumos/{id}',[CatInsumosController::class,'destroy']);
            //Fim das rotas de categoria de insumos
        
        //Inicio das rotas de categoria de solicitacoes
            Route::get('/categorias-solicitacoes',[CatInsumosController::class,'index']);
            Route::get('/categorias-solicitacoes/{id}',[CatInsumosController::class,'show']);

            //Rota para inserir os registros
            Route::post('/categorias-solicitacoes',[CatInsumosController::class,'store']);
            
            //Rota para alterar os registros
            Route::put('/categorias-solicitacoes/{id}',[CatInsumosController::class,'update']);
            
            //Rota para excluir o registro por id/codigo
            Route::delete('/categorias-solicitacoes/{id}',[CatInsumosController::class,'destroy']);
        //Fim das rotas de categoria de solicitacoes
        
        //Inicio das rotas de condominios
            Route::get('/condominios',[CondominiosController::class, 'index']);
            Route::get('/condominios/{id}',[CondominiosController::class,'show']);
            
            //Rota para inserir os registros
            Route::post('/condominios',[CondominiosController::class,'store']);
            
            //Rota para alterar os registros
            Route::put('/condominios/{id}',[CondominiosController::class,'update']);
            
            //Rota para excluir o registro por id/codigo
            Route::delete('/condominios/{id}',[CondominiosController::class,'destroy']);
        //Fim das rotas de condominios
        
        //Inicio das rotas de enderecos
            Route::get('/enderecos',[EnderecosController::class,'index']);
            Route::get('/enderecos/{id}',[EnderecosController::class,'show']);

            //Rota para inserir os registros
            Route::post('/enderecos',[EnderecosController::class,'store']);

            //Rota para alterar os registros
            Route::put('/enderecos/{id}',[EnderecosController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/enderecos/{id}',[EnderecosController::class,'destroy']);
        //Fim das rotas de enderecos

        //Inicio das rotas de especialidades
            Route::get('/especialidades',[EspecialidadesController::class,'index']);
            Route::get('/especialidades/{id}',[EspecialidadesController::class,'show']);

            //Rota para inserir os registros
            Route::post('/especialidades',[EspecialidadesController::class,'store']);

            //Rota para alterar os registros
            Route::put('/especialidades/{id}',[EspecialidadesController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/especialidades/{id}',[EspecialidadesController::class,'destroy']);
        //Fim das rotas de especialidades

        //Inicio das rotas de fornecedores
            Route::get('/fornecedores',[FornecedoresController::class,'index']);
            Route::get('/fornecedores/{id}',[FornecedoresController::class,'show']);

            //Rota para inserir os registros
            Route::post('/fornecedores',[FornecedoresController::class,'store']);

            //Rota para alterar os registros
            Route::put('/fornecedores/{id}',[FornecedoresController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/fornecedores/{id}',[FornecedoresController::class,'destroy']);
        //Fim das rotas de fornecedores

        //Inicio das rotas de funcionarios
            Route::get('/funcionarios',[FuncionariosController::class,'index']);
            Route::get('/funcionarios/{id}',[FuncionariosController::class,'show']);

            //Rota para inserir os registros
            Route::post('/funcionarios',[FuncionariosController::class,'store']);

            //Rota para alterar os registros
            Route::put('/funcionarios/{id}',[FuncionariosController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/funcionarios/{id}',[FuncionariosController::class,'destroy']);
        //Fim das rotas de funcionarios

        //Inicio das rotas de funcoes
            Route::get('/funcoes',[FuncoesController::class,'index']);
            Route::get('/funcoes/{id}',[FuncoesController::class,'show']);

            //Rota para inserir os registros
            Route::post('/funcoes',[FuncoesController::class,'store']);

            //Rota para alterar os registros
            Route::put('/funcoes/{id}',[FuncoesController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/funcoes/{id}',[FuncoesController::class,'destroy']);
        //Fim das rotas de funcoes

        //Inicio das rotas de insumos
            Route::get('/insumos',[InsumosController::class,'index']);
            Route::get('/insumos/{id}',[InsumosController::class,'show']);

            //Rota para inserir os registros
            Route::post('/insumos',[InsumosController::class,'store']);

            //Rota para alterar os registros
            Route::put('/insumos/{id}',[InsumosController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/insumos/{id}',[InsumosController::class,'destroy']);
        //Fim das rotas de insumos

        //Inicio das rotas de mapeamentos
            Route::get('/mapeamentos',[MapeamentosController::class,'index']);
            Route::get('/mapeamentos/{id}',[MapeamentosController::class,'show']);

            //Rota para inserir os registros
            Route::post('/mapeamentos',[MapeamentosController::class,'store']);

            //Rota para alterar os registros
            Route::put('/mapeamentos/{id}',[MapeamentosController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/mapeamentos/{id}',[MapeamentosController::class,'destroy']);
        //Fim das rotas de mapeamentos

        //Inicio das rotas de unidades de medidas
            Route::get('/unidades-medidas',[UniMedidasController::class,'index']);
            Route::get('/unidades-medidas/{id}',[UniMedidasController::class,'show']);

            //Rota para inserir os registros
            Route::post('/unidades-medidas',[UniMedidasController::class,'store']);

            //Rota para alterar os registros
            Route::put('/unidades-medidas/{id}',[UniMedidasController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/unidades-medidas/{id}',[UniMedidasController::class,'destroy']);
        //Fim das rotas de unidades de medidas

        //Inicio das rotas de obras
            Route::get('/obras',[ObrasController::class,'index']);
            Route::get('/obras/{id}',[ObrasController::class,'show']);

            //Rota para inserir os registros
            Route::post('/obras',[ObrasController::class,'store']);
            
            //Rota para alterar os registros
            Route::put('/obras/{id}',[ObrasController::class,'update']);
            
            //Rota para excluir o registro por id/codigo
            Route::delete('/obras/{id}',[ObrasController::class,'destroy']);
        //Fim das rotas de obras

        //Inicio das rotas de sindicos
            Route::get('/sindicos',[SindicosController::class,'index']);
            Route::get('/sindicos/{id}',[SindicosController::class,'show']);

            //Rota para alterar os registros
            Route::put('/sindicos/{id}',[SindicosController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/sindicos/{id}',[SindicosController::class,'destroy']);
        //Fim das rotas de sindicos

        //Inicio das rotas de solicitacoes
            Route::get('/solicitacoes',[SolicitacoesController::class,'index']);
            Route::get('/solicitacoes/{id}',[SolicitacoesController::class,'show']);

            //Rota para inserir os registros
            Route::post('/solicitacoes',[SolicitacoesController::class,'store']);

            //Rota para alterar os registros
            Route::put('/solicitacoes/{id}',[SolicitacoesController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/solicitacoes/{id}',[SolicitacoesController::class,'destroy']);
        //Fim das rotas de solicitacoes

        //Inicio das rotas de telefones
            Route::get('/telefones',[TelefonesController::class,'index']);
            Route::get('/telefones/{id}',[TelefonesController::class,'show']);

            //Rota para inserir os registros
            Route::post('/telefones',[TelefonesController::class,'store']);

            //Rota para alterar os registros
            Route::put('/telefones/{id}',[TelefonesController::class,'update']);

            //Rota para excluir o registro por id/codigo
            Route::delete('/telefones/{id}',[TelefonesController::class,'destroy']);
        //Fim das rotas de telefones
    });