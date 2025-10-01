<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Base\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('list', User::class);
        try
        {
            # authentication required
            $users = User::query()->with('roles:id,name')->where('id', '>', 4);
            $users->orderBy('id','desc');
            if(intval($request->input('userID')) > 0){
                $user =  $users->findOrFail(intval($request->input('userID')));
                $response = [
                    'user' => $user,
                    'dropdowns' => $this->dropdowns()
                ];
                return response()->json($response);
            }
            #restrict based on request parameters
            $items =  $users->paginate(20);
            $response = [
                'data' => $items->items(),
                'dropdowns' => $this->dropdowns()
            ];
            return response()->json($items);
        }
        catch (ModelNotFoundException $e)
        {
            return response()->json([
                'message' => 'Selected user not found.'
            ], 400);
        }
        catch (\Exception $e)
        {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }

    }

    public function dropdowns(): array
    {
        $items = Role::query()
            ->select(['id', 'name'])
            ->where('name', '!=', 'root')
            ->get();
        $roles = [];
        foreach ($items as $item){
            $roles[] = [
                'value' => $item->id,
                'label' => Str::ucfirst($item->name)
            ];
        }

        return ['roles' => $roles];
    }
    public function save(Request $request)
    {
        $this->authorize('edit', User::class);
        try
        {
            # assume new or updating a user
            $user = User::findOrNew(intval($request->input('id')));
            $user->fill([
                'username'  => $request->input('username'),
                'name'      => $request->input('name'),
                'email'     => $request->input('email'),
            ]);
            if(!empty($request->input('password'))){
                $user->password = Hash::make($request->input('password'));
            }
            if(intval($request->input('userTypeID')) > 0){
                $user->user_type_id = intval($request->input('userTypeID'));
            }
            $user->save();
            $user->syncRoles($request->input('roles'));
            return response()->json($user);
        }
        catch (QueryException $e){
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                // houston, we have a duplicate entry problem
                return response()->json([
                    'message' => 'Duplicate data error'
                ], 400);
            }
            return response()->json([
                'message' => 'Database query error'
            ], 400);
        }
        catch (\Exception $e)
        {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    #delete user
    public function delete($userID): \Illuminate\Http\JsonResponse
    {
        $this->authorize('delete', User::class);
        try
        {
            $user = User::query()->findOrFail($userID);
            if($user->hasRole('root')){
                return response()->json(['success'=>'User cannot be deleted!'], 400);
            }
            $user->delete();
            return response()->json(['message'=>'Deleted Successfully!']);
        }
        catch (\Exception $e)
        {
            return response()->json(['success'=>'Something went wrong!'], 400);
        }
    }
    public function updatePassword(Request $request): JsonResponse
    {
        #restrict password updates?
        try
        {
            # assume new or updating a user
            $user = User::findOrNew(intval($request->input('id')));
            $user->fill([
                'password'  => $request->input('password'),
            ]);
            if(!empty($request->input('password'))){
                $user->password = Hash::make($request->input('password'));
            }
            $user->save();
            return response()->json($user);
        }
        catch (QueryException $e){
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                // houston, we have a duplicate entry problem
                return response()->json([
                    'message' => 'Duplicate data error'
                ], 400);
            }
            return response()->json([
                'message' => 'Database query error'
            ], 400);
        }
        catch (\Exception $e)
        {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }

    }
}
