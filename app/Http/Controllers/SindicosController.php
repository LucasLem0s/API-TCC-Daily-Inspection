<?php
namespace App\Http\Controllers;

    use App\Models\Sindicos;
    use Illuminate\Http\Request;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Validation\Rule;

    class SindicosController extends Controller
    {
        public function index()
        {
            // Buscando os sindicos
            $registros = Sindicos::all();

            // Contando o número de registros
            $contador = $registros->count();

            // Verificando se há registros
            if($contador > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sindicos encontradas com sucesso!',
                    'data' => $registros,
                    'total' => $contador
                ] , 200); //Retorna HTTP 200 (OK) com os dados e a contagem
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum sindico encontrado.',
                ], 404); // Retorna HTTP 404 (Not Found) se não houver registros
            }
        }

        public function store(Request $request)
        {
            // Validação dos dados recebidos
            $validador = Validator::make($request->all(), [
                'nome' => 'required|string', 
                'email' => 'required|string|unique:sindicos,email',
                'senha' => 'required|string|min:4',
                'cnpj' => 'required|string|max:19'
            ],[
                'nome.required' => 'Nome obrigátorio',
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
        
            //Criando um sindico no banco de dados
            $registros = Sindicos::create($request->all());

            if($registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Sindico cadastrado com sucesso!',
                    'data' => $registros,
                ], 201);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao cadastrar o sindico',
                ], 500); // Retorna HTTP 500 (Internal Server Error) se o cadastro falhar
            }
        }

        public function show($id)
        {
            // Buscando o sindico pelo ID
            $registros = Sindicos::find($id);

            // Verificando se o sindico foi encontrado
            if($registros) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sindico localizado com sucesso!',
                    'data' => $registros
                ], 200); // Retorna HTTP 200 (OK) com os dados do sindico
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'sindico não localizado.',
                ], 404); // Returna HTTP 404 (Not Found) se o sindico não for encontrado
            }
        }

        public function update(Request $request, string $id)
        {
            $sindico = Sindicos::findOrFail($id);

            $validador = Validator::make($request->all(), [
                'nome' => 'required|string', 
                'email' => [
                    'required',
                    'email',
                    Rule::unique('sindicos')->ignore($sindico->id),
                ],
                'senha' => 'required|string',
                'cnpj' => 'required|string|max:19'
            ]);

            if($validador->fails()){
                return response()->json([
                    'success' => false,
                    'message' => 'Registros inválidos',
                    'errors' => $validador->errors()
                ], 400); // Retorna HTTP 400 se houver erro de validação
            }

            // Encontrando o sindico no banco de dados
            $registrosBanco = Sindicos::find($id);

            if(!$registrosBanco){
                return response()->json([
                    'success' => false,
                    'message' => 'Sindico não encontrado'
                ], 404);
            }

            // Atualizando os dados
            $registrosBanco->nome = $request->nome;
            $registrosBanco->email = $request->email;
            $registrosBanco->senha = $request->senha;
            $registrosBanco->cnpj = $request->cnpj;

            // Salvando as alterações
            if($registrosBanco->save()){
                    return response()->json([
                        'success' => true,
                        'message' => 'Sindico atualizado com sucesso!',
                        'data' => $registrosBanco
                ], 200);
            } else{
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao atualizar o sindico'
                ], 500); // Retorna HTTP 500 se houver erro ao salver
            }
        }

        public function destroy($id)
        {
            // Encontrando o sindico
            $registros = Sindicos::find($id);

            if(!$registros){
                return response()->json([
                    'success' => true,
                    'message' => 'Sindico deletado com sucesso'
                ], 200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            // Deletando um sindico
            if ($registros->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'sindico deletada com sucesso'
                ],200); // Retorna HTTP 200 se a exclusão for bem-sucedida
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar o sindico'
            ], 500); // Retorna HTTP 500 se houver erro na exclusão
        }
    }