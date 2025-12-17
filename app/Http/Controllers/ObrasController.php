<?php
namespace App\Http\Controllers;

    use App\Models\Condominios;
    use App\Models\Engenheiros;
    use App\Models\Sindicos;
    use App\Models\Obras;
    use App\Enums\Statusobras;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Validation\Rules\Enum;

    class ObrasController extends Controller
    {
        public function index(Request $request)
        {
            // Usuário autenticado
            $user = $request->user();

            // Verifica o tipo e busca as obras relacionadas
            if($user instanceof Engenheiros) {
                $obras = Obras::with('condominio', 'condominio.endereco', 'engenheiro')->where('id_engenheiro', $user->id)->get();
            } else if ($user instanceof Sindicos) {
                $condominios = Condominios::where('id_sindico', $user->id)->pluck('id');
                $obras = Obras::with('condominio', 'condominio.endereco',  'engenheiro')->whereIn('id_condominio', $condominios)->get();
            } else {
                return response()->json(['message' => 'Tipo de usuário inválido'], 400);
            }
            
            $contador = $obras->count();

            return response()->json([
                'success' => true,
                'message' => 'Obras encontradas com sucesso',
                'data' => [
                    'total' => $obras->count(),
                    'obras' => $obras
                ]
            ]);
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string',
                'descricao' => 'required|string',
                'valor_total' => 'required|decimal:2',
                'valor_gasto' => 'required|decimal:2',
                'data_inicio' => 'required|date',
                'data_termino' => 'required|date',
                'status' => [
                    'required', 
                    new Enum(StatusObras::class)
                ],
                'responsavel' => 'required|string',
                'id_condominio' => [
                    'nullable',
                    'integer',
                    'exists:condominios,id'
                ],
                'id_engenheiro' => [
                    'nullable',
                    'integer',
                    'exists:engenheiros,id'
                ]
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando uma obra no banco de dados
            $registros = Obras::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'obra cadastrada com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar a obra',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando a obra pelo ID
            $registros = Obras::find($id);

            // Verificando se a obra foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'obra localizada com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados da obra
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'obra não localizada.',
                ], 404); // Returna HTTP 404 (Not Found) se a obra não for encontrado
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string',
                'descricao' => 'required|string',
                'valor_total' => 'required|decimal:2',
                'valor_gasto' => 'required|decimal:2',
                'data_inicio' => 'required|date',
                'data_termino' => 'required|date',
                'status' => [
                    'required', 
                    new Enum(StatusObras::class)
                ],
                'responsavel' => 'required|string',
                'id_condominio' => [
                    'nullable',
                    'integer',
                    'exists:condominios,id'
                ],
                'id_engenheiro' => [
                    'nullable',
                    'integer',
                    'exists:engenheiros,id'
                ]
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando a obra no banco de dados
            $registrosBanco = Obras::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'obra não encontrada'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;
            $registrosBanco->descricao = $request->descricao;
            $registrosBanco->valor_total = $request->valor_total;
            $registrosBanco->valor_gasto = $request->valor_gasto;
            $registrosBanco->data_inicio = $request->data_inicio;
            $registrosBanco->data_termino = $request->data_termino;
            $registrosBanco->status = $request->status;
            $registrosBanco->responsavel = $request->responsavel;
            $registrosBanco->id_condominio = $request->id_condominio;
            $registrosBanco->id_engenheiro = $request->id_engenheiro;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'obra atualizada com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar a obra'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando o obra
            $registros = Obras::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'obra não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o obra não for encontrado
            }

            // Deletando um obra
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'obra deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o obra'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }