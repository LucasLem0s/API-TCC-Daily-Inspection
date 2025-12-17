<?php
namespace App\Http\Controllers;

    use App\Models\Insumos;
    use App\Models\CatInsumos;
    use App\Models\UniMedidas;
    use FFI;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;
    use App\Models\Engenheiros;

    class InsumosController extends Controller
    {
        public function index(Request $request)
        {

            $user = $request->user();

             // Verifica o tipo e busca as obras relacionadas
            if($user instanceof Engenheiros) {
                $produtos = Insumos::with(relations: [
                    'cat_insumo',
                    'uni_medida',
                    'engenheiro'
                ])->where('id_engenheiro', $user->id)->get();
                $categorias = CatInsumos::All();
                $unidades = UniMedidas::All();
            } else {
                return response()->json(['message' => 'Tipo de usuário inválido'], 400);
            }

            // Contando o número de registros
            $contador = $produtos->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Insumos encontradas com sucesso!',
                    'data' => $produtos,
                    'total' => $contador,
                    'categorias' => $categorias,
                    'unidades' => $unidades
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => true,
                    'message' => 'Nenhum insumo encontrado.',
                    'data' => [],
                    'total' => 0,
                    'categorias' => $categorias,
                    'unidades' => $unidades
                ], 200);// Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'codigo' => 'required|string',
                'nome' => 'required|string',
                'valor_unitario' => 'required|decimal:2',
                'descricao' => 'required|string',
                'fornecedor' => 'required|string',
                'id_uni_medida' => [
                    'nullable',
                    'integer',
                    'exists:uni_medidas,id'
                ],
                'id_cat_insumo' => [
                    'nullable',
                    'integer',
                    'exists:cat_insumos,id'
                ],
                'id_engenheiro' => [
                    'nullable',
                    'integer',
                    'exists:engenheiros,id'
                ],
                'id_fornecedor' => [
                    'nullable',
                    'integer',
                    'exists:fornecedores,id'
                ]
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando um insumo no banco de dados
            $registros = Insumos::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'insumo cadastrado com sucesso!',
                    'data' => $registros
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar o insumo',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando o insumo pelo ID
            $registros = Insumos::find($id);

            // Verificando se o insumo foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'insumo localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados do insumo
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'insumo não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o insumo não for encontrada
            }
        }

        public function update(Request $request, string $id)
        {
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string',
                'valor_unitario' => 'required|decimal:2',
                'descricao' => 'required|string',
                'id_uni_medida' => [
                    'nullable',
                    'integer',
                    'exists:uni_medidas,id'
                ],
                'id_cat_insumo' => [
                    'nullable',
                    'integer',
                    'exists:cat_insumos,id'
                ],
                'id_engenheiro' => [
                    'nullable',
                    'integer',
                    'exists:engenheiros,id'
                ],
                'id_fornecedor' => [
                    'nullable',
                    'integer',
                    'exists:fornecedores,id'
                ]
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando o insumo no banco de dados
            $registrosBanco = Insumos::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'insumo não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;
            $registrosBanco->valor_unitario = $request->valor_unitario;
            $registrosBanco->descricao = $request->descricao;
            $registrosBanco->id_uni_medida = $request->id_uni_medida;
            $registrosBanco->id_cat_insumo = $request->id_cat_insumo;
            $registrosBanco->id_engenheiro = $request->id_engenheiro;
            $registrosBanco->id_fornecedor = $request->id_fornecedor;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'insumo atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar o insumo'
                ], 500); // Retorna HTTP 500 se houver erro ao salvar
            }
        }

        public function destroy($id)
        {
            // Encontrando o insumo
            $registros = Insumos::find($id);

            if(!$registros){
                return response()->json([
                    'success' => false,
                    'message' => 'insumo não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o insumo não for encontrada
            }

            // Deletando um insumo
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'insumo deletado com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o insumo'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }