<?php
namespace App\Http\Controllers;

    use App\Models\Condominios;
    use App\Models\Enderecos;
    use App\Models\Engenheiros;
    use App\Models\Sindicos;
    use App\Models\Mapeamentos;
    use FFI\Exception;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Support\Facades\DB;

    class CondominiosController extends Controller
    {
        public function index(Request $request)
        {
            // Usuário autenticado
            $user = $request->user();

            try{
                // Verifica o tipo e busca as obras relacionadas
                if($user instanceof Engenheiros) {
                    $condominios = Condominios::with(['endereco', 'engenheiro', 'sindico', 'mapeamentos'])->where('id_engenheiro', $user->id)->get();
                } else if ($user instanceof Sindicos) {
                    $condominios = Condominios::with(['endereco', 'engenheiro', 'sindico', 'mapeamentos'])->where('id_sindico', $user->id)->get();
                } else {
                    return response()->json(['message' => 'Tipo de usuário inválido'], 400);
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Condominios encontradas com sucesso',
                    'data' => [
                        'total' => $condominios->count(),
                        'condominios' => $condominios
                    ]
                ]);
            } catch(\Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao buscar condominios no servidor',
                    'error' => $e->getMessage(),
                    'line'  => $e->getLine(),
                    'file'  => $e->getFile(),
                    'trace' => $e->getTraceAsString(),
                ], 500);  
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string',
                'cnpj' => 'required|string|max:18',
                'tipo' => 'required|string|max:12',
                'ano_construcao' => 'required|integer',
                'total_torres' => 'required|integer',
                'total_andares' => 'required|integer',
                'area_total' => 'required|integer',
                'construtora' => 'required|string',
                'arquiteto' => 'required|string',
                'logradouro' => 'required|string',
                'bairro' => 'required|string',
                'cidade' => 'required|string',
                'uf' => 'required|string|max:2',
                'cep' => 'required|string',
                'id_sindico' => [
                    'nullable',
                    'integer',
                    'exists:sindicos,id'
                ],
                // 'facilidades' => 'required|json',
                'infraestrutura' => 'required|json',
                // 'observacoes' => 'required|string'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }

            DB::beginTransaction();
            
            try{
                $endereco = Enderecos::create([
                    'logradouro' => $request->logradouro,
                    'bairro' => $request->bairro,
                    'cidade' => $request->cidade,
                    'uf' => $request->uf,
                    'cep' => $request->cep,
                ]);

                //Criando um condominio no banco de dados
                $condominio = Condominios::create([
                    'nome' => $request->nome,
                    'cnpj' => $request->cnpj,
                    'tipo' => $request->tipo,
                    'ano_construcao' => $request->ano_construcao,
                    'total_torres' => $request->total_torres,
                    'total_andares' => $request->total_andares,
                    'area_total' => $request->area_total,
                    'construtora' => $request->construtora,
                    'arquiteto' => $request->arquiteto,
                    'id_endereco' => $endereco->id,
                    'id_engenheiro' => $request->user()->id,
                ]);

                $mapeamento = Mapeamentos::create([
                    'facilidades' => $request->facilidades,
                    'infraestrutura' => $request->infraestrutura,
                    'observacoes' => $request->observacoes,
                    'id_condominio' => $condominio->id,
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Condominio cadastrado com sucesso!',
                    'data' => $condominio->load('endereco'),
                ], 201);
            } catch (\Exception $e) {
                DB::rollback();

                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar o condominio',
                    'error' => $e->getMessage()
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando um condominio pelo ID
            $registros = Condominios::find($id);

            // Verificando se o condominio foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Condominio localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados do condominio
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Condominio não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o condominio não for encontrado
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string',
                'cnpj' => 'required|string|max:18',
                'tipo' => 'required|string|max:11',
                'ano_construcao' => 'required|integer',
                'total_torres' => 'required|integer',
                'total_andares' => 'required|integer',
                'area_total' => 'required|integer',
                'construtora' => 'required|string',
                'arquiteto' => 'required|string',
                'logradouro' => 'required|string',
                'bairro' => 'required|string',
                'cidade' => 'required|string',
                'uf' => 'required|string|max:2',
                'cep' => 'required|string',
                'id_sindico' => [
                    'nullable',
                    'integer',
                    'exists:sindicos,id'
                ],
                'facilidades' => 'required|json',
                'infraestrutura' => 'required|json'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrandoo condominio no banco de dados
            $registrosBanco = Condominios::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Condominio não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;
            $registrosBanco->tipo = $request->tipo;
            $registrosBanco->cnpj = $request->cnpj;
            $registrosBanco->ano_construcao = $request->ano_construcao;
            $registrosBanco->total_torres = $request->total_torres;
            $registrosBanco->total_andares = $request->total_andares;
            $registrosBanco->area_total = $request->area_total;
            $registrosBanco->construtora = $request->construtora;
            $registrosBanco->arquiteto = $request->arquiteto;
            
            $endereco = Enderecos::find($registrosBanco->id_endereco);

            $endereco->update([
                'logradouro' => $request->logradouro,
                'bairro' => $request->bairro,
                'cidade' => $request->cidade,
                'uf' => $request->uf,
                'cep' => $request->cep,
            ]);

            $mapeamento = Mapeamentos::find($registrosBanco->id, 'id_condominio');

            $mapeamento->update([
                'facilidades' => $request->facilidades,
                'infraestrutura' => $request->infraestrutura,
                'observacoes' => $request->observacoes,
            ]);

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Condominio atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar o condominio'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando o condominio
            $condominio = Condominios::find($id);

            if(!$condominio){
                return response()->json([
                    'success' => true,
                    'message' => 'Condominio deletado com sucesso'
                ], 200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            $condominio->mapeamentos()->delete();
            $condominio->endereco()->delete();
            $condominio->obras()->delete();

            // Deletando um condominio
            if ($condominio->delete()){
                return response()->json([
                    'success' => false,
                    'message' => 'Condominio deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o condominio'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }