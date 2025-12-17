<?php
namespace App\Http\Controllers;

    use App\Enums\PrioridadeSolicitacoes;
    use App\Models\Solicitacoes;
    use App\Enums\Statussolicitacoes;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Validation\Rules\Enum;

    class SolicitacoesController extends Controller
    {
        public function index()
        {
            // Buscando as solicitacoes
            $registros = Solicitacoes::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Solicitacoes encontradas com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhuma solicitacao encontrada.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'titulo' => 'required|string',
                'local' => 'required|string',
                'prioridade' => [
                    'required', 
                    new Enum(PrioridadeSolicitacoes::class)
                ],
                'descricao' => 'required|string',
                'data_solicitacao' => 'required|date',
                'data_resposta' => 'required|date',
                'id_cat_solicitacoes' => [
                    'nullable',
                    'integer',
                    'exists:cat_solicitacoes,id'
                ],
                'id_condominio' => [
                    'nullable',
                    'integer',
                    'exists:condominios,id'
                ],
                'id_sindico' => [
                    'nullable',
                    'integer',
                    'exists:sindicos,id'
                ],
                'id_engenheiro' => [
                    'nullable',
                    'integer',
                    'exists:engenheiros,id'
                ],
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando uma solicitacao no banco de dados
            $registros = Solicitacoes::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Solicitacao cadastrada com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar a solicitacao',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando a solicitacao pelo ID
            $registros = Solicitacoes::find($id);

            // Verificando se a solicitacao foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Solicitacao localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados da solicitacao
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Solicitacao não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se a solicitacao não for encontrado
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'titulo' => 'required|string',
                'local' => 'required|string',
                'prioridade' => [
                    'required', 
                    new Enum(PrioridadeSolicitacoes::class)
                ],
                'descricao' => 'required|string',
                'data_solicitacao' => 'required|date',
                'data_resposta' => 'required|date',
                'id_cat_solicitacoes' => [
                    'nullable',
                    'integer',
                    'exists:cat_solicitacoes,id'
                ],
                'id_condominio' => [
                    'nullable',
                    'integer',
                    'exists:condominios,id'
                ],
                'id_sindico' => [
                    'nullable',
                    'integer',
                    'exists:sindicos,id'
                ],
                'id_engenheiro' => [
                    'nullable',
                    'integer',
                    'exists:engenheiros,id'
                ],
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando a solicitacao no banco de dados
            $registrosBanco = Solicitacoes::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Solicitacao não encontrada.'
                ], 404);
            }

            // Atualizando os dados
                $registrosBanco->titulo = $request->titulo;
                $registrosBanco->local = $request->local;
                $registrosBanco->prioridade = $request->prioridade;
                $registrosBanco->descricao = $request->descricao;
                $registrosBanco->data_solicitacao = $request->data_solicitacao;
                $registrosBanco->data_resposta = $request->data_resposta;
                $registrosBanco->id_cat_solicitacoes = $request->id_cat_solicitacoes;
                $registrosBanco->id_condominio = $request->id_condominio;
                $registrosBanco->id_sindico = $request->id_sindico;
                $registrosBanco->id_engenheiro = $request->id_engenheiro;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Solicitacao atualizada com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar a solicitacao'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando o solicitacao
            $registros = Solicitacoes::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'Solicitacao não localizada.',
                ], 404); // Returna HTTP 404 (Not Found) se a solicitacao não for encontrado
            }

            // Deletando uma solicitacao
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Solicitacao deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o solicitacao'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }