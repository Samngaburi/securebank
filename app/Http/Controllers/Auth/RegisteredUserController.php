<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // 1. Stricter Validation
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone_number' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()->symbols()],
            'transaction_pin' => [$request->has_existing_account === 'no' ? 'required' : 'nullable', 'digits:4'],
            'account_type' => ['required', 'in:checking,savings'],
            
            'national_id' => [
                'required', 
                'file', 
                'mimetypes:image/jpeg,image/png,application/pdf', 
                'max:5120'
            ], 
            'selfie_data' => ['required', 'string'],
        ]);

        try {
            return DB::transaction(function () use ($request) {
                
               
                $idPath = $request->file('national_id')->store('id_documents', 'public');

                
                $selfieData = $request->selfie_data;

                
                if (preg_match('/^data:image\/(\w+);base64,/', $selfieData, $type)) {
                    
                    $selfieData = substr($selfieData, strpos($selfieData, ',') + 1);
                    $extension = strtolower($type[1]); 

                    
                    if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
                        throw new \Exception('Invalid image format provided in selfie.');
                    }

                    $selfieBinary = base64_decode($selfieData);

                    if ($selfieBinary === false) {
                        throw new \Exception('Base64 decoding failed.');
                    }
                } else {
                    throw new \Exception('Invalid selfie data format.');
                }

                
                $selfieName = 'selfies/' . Str::random(40) . '.' . ($extension === 'png' ? 'png' : 'jpg');
                Storage::disk('public')->put($selfieName, $selfieBinary);

                
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone_number' => $request->phone_number,
                    'password' => Hash::make($request->password),
                    'transaction_pin' => $request->transaction_pin ? Hash::make($request->transaction_pin) : null,
                    'national_id_path' => $idPath,
                    'selfie_path' => $selfieName,
                    'status' => 'pending',
                ]);

                
                $account=$user->accounts()->create([
                    'type' => $request->account_type,
                    'account_number' => 'PENDING',
                    'balance' => 0.00,
                    'apy' => ($request->account_type === 'savings') ? 4.50 : 0.00,
                    'status' => 'pending',
                ]);
                $account->update(['account_number' => str_pad($account->id, 10, '0', STR_PAD_LEFT)]);
                return response()->json([
                    'success' => true,
                    'message' => 'Identity details saved. Your ' . ucfirst($request->account_type) . ' account is pending manual review.'
                ]);
            });

        } catch (\Exception $e) {
            Log::error('Registration Failure: ' . $e->getMessage());
            
            
            if (isset($idPath)) {
                Storage::disk('public')->delete($idPath);
            }

            return response()->json([
                'success' => false,
                'errors' => ['system' => ['Registration failed. Please try again later.']]
            ], 500);
        }
    }
}