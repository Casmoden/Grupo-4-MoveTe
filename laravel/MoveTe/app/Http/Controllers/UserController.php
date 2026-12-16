<?php
namespace App\Http\Controllers;

use App\Http\Requests\PasswordRequest;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /*use AuthorizesRequests;
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }*/

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (count($request->all()) == 0) {
            $users = User::all();
        } else {
            $users = User::query();
            if ($request->filled('name')) {
                $users->where('name', 'like', '%' . $request->name . '%');
            }
            if ($request->filled('email')) {
                $users->where('email', 'like', '%' . $request->email . '%');
            }
            if ($request->filled('role')) {
                $users->where('role', $request->role);
            }
            $users = $users->get();
        }
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = new User();
        return view('admin.users.create', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        //User::create($fields);
        //User::create(['name' => $fields['name']]);
        $fields = $request->validated();
        $user   = new User();
        $user->fill($fields);
        $user->password = Hash::make($fields['password']);
        $user->photo    = null;
        if ($request->hasFile('photo')) {
            $photo_path = $request->file('photo')->store(
                'users_photos', 'public');
            $user->photo = basename($photo_path);
        }

        $user->save();
        $user->sendEmailVerificationNotification();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilizador criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact("user"));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {

        if (Gate::allows('update-role')){
        $fields = $request->validated();
        }
        else
        {
        $fields = $request->except("role");
        }

        $fields = $request->validated();

        /*$user->update($fields);
        $user->update(['name' => $fields['name']]);*/

        $user->fill($fields);
        if ($request->hasFile('photo')) {
            if (! empty($user->photo)) {
                Storage::disk('public')->delete('users_photos/' .
                    $user->photo);
            }

            $photo_path = $request->file('photo')->store(
                'users_photos', 'public');
            $user->photo = basename($photo_path);
        }
        $user->save();
        return redirect()->route('admin.users.index')
            ->with('success', 'Utilizador atualizado com sucesso');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'Utilizador eliminado com sucesso');
    }

    public function destroy_photo(User $user)
    {
        Storage::disk('public')->delete('users_photos/' . $user->photo);
        $user->photo = null;
        $user->save();
        return redirect()->route('admin.users.edit', $user)->with('success',
            'A foto do utilizador foi apagada com sucesso.');
    }
    public function showChangePassword()
    {
        return view('auth.passwords.change');
    }
    public function updatePassword(PasswordRequest $request)
    {
        $fields                = $request->validated();
        Auth::user()->password = Hash::make($fields['new_password']);
        Auth::user()->save();
        return redirect()->route('admin.dashboard')->with('success',
            'A password do utilizador foi alterada com sucesso.');
    }

    public function send_reactivate_email(User $user)
    {
        $user->sendEmailVerificationNotification();
        return redirect()->route('admin.users.edit', $user)->with('success',
            'O email foi enviado com sucesso para o utilizador');
    }

}
