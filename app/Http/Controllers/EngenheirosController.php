<?php
namespace App\Http\Controllers;

    use App\Models\Engenheiros;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Validation\Rule;

    class EngenheirosController extends Controller
    {
        public function index()
        {
            // Buscando os engenheiros
            $registros = Engenheiros::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'engenheiros encontradas com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum engenheiro encontrado.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string', 
                'email' => 'required|string|unique:engenheiros,email',
                'senha' => 'required|string',
                'crea' => 'required|string|max:16',
                'cnpj' => 'required|string|max:18'
            ],[
                'nome' => 'Nome obrigátorio',
                'email.required' => 'O e-mail é obrigatório.',
                'email.email'    => 'E-mail inválido.',
                'email.unique' => 'Email já cadastrado',
                'senha.required' => 'A senha é obrigatória.',
                'senha.min'      => 'A senha deve ter pelo menos 4 caracteres.',
                'tipo.required'  => 'O tipo de usuário é obrigatório.',
                'tipo.in'        => 'Tipo inválido.'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registro inválido',
                    'errors' => $validador->errors(),
                ], 400); // Retorna HTTP 400 (Bad Request) se houver erro de validação
            }
        
            //Criando um engenheiro no banco de dados
            $registros = Engenheiros::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Engenheiro cadastrado com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar o engenheiro',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando o engenheiro pelo ID
            $registros = Engenheiros::find($id);

            // Verificando se o engenheiro foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Engenheiro localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados do engenheiro
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Engenheiro não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o engenheiro não for encontrado
            }
        }

        public function update(Request $request, string $id)
        {
            $engenheiro = Engenheiros::findOrFail($id);

            $validador = Validator::make($request->all(), [
                'nome' => 'required|string', 
                'email' => [
                    'required',
                    'email',
                    Rule::unique('engenheiros')->ignore($engenheiro->id),
                ],
                'senha' => 'required|string',
                'crea' => [
                    'required', 
                    'string',
                    'max:16',
                    Rule::unique('engenheiros')->ignore($engenheiro->id),
                ],
                'cnpj' => [
                    'required',
                    'string',
                    'max:18',
                    Rule::unique('engenheiros')->ignore($engenheiro->id),
                ],
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando o engenheiro no banco de dados
            $registrosBanco = Engenheiros::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Engenheiro não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;
            $registrosBanco->email = $request->email;
            $registrosBanco->senha = $request->senha;
            $registrosBanco->crea = $request->crea;
            $registrosBanco->cnpj = $request->cnpj;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Engenheiro atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar o engenheiro'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando o engenheiro
            $registros = Engenheiros::find($id);

            if(!$registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Engenheiro deletado com sucesso'
                ], 200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            // Deletando um engenheiro
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Engenheiro deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o engenheiro'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }