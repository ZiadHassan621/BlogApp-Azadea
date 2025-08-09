<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
  /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login','register']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $credentials = request(['email', 'password']);

        if(auth()->attempt($credentials) == false){
            return response()->json([
                'message' => 'invalid credentials'],400);
        }

        if (! $token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    public function register(Request $request)
    {
       $validator = Validator::make($request->all(),[
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
       ]);

       if($validator->fails()){
       $errors = [];

       foreach($validator->errors()->messages() as $field => $messageArray){
        $errors[$field] = $messageArray[0];
       }
       return response()->json($errors,422);
       }

      $user = User::create([
         'name' => $request->name,
         'email' => $request->email,
         'password' => $request->password
      ]);
       
      return response()->json(['message' => 'user created successfully' , 'user' => $user]);
   

    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        return response()->json([
            'user' =>[
            'id' => auth()->user()->id,
            'email' => auth()->user()->email,
            'name' => auth()->user()->name,
            'image' => auth()->user()->image]
        ],200);
    }

    public function update(Request $request)
    {
        $attrs = $request->validate([
            'name' => 'required|string'
        ]);
        $image = $this->saveImage($request->image , 'profiles');

        auth()->user()->update([
            'name' => $attrs['name'],
            'image' => $image
        ]);
        return response()->json([
            "message" => "User updated",
            "User" => auth()->user()
        ],200);
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'user' => [
            'id' => auth()->user()->id,
            'name' => auth()->user()->name,
            'email' => auth()->user()->email, 
            'image' => auth()->user()->image
        ],
            'access_token' => $token,
            // 'token_type' => 'bearer',
            // 'expires_in' => auth()->factory()->getTTL() * 60
        ]);
    }
}
