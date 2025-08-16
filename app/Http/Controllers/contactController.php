<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class contactController extends Controller
{
    #[PathParameter('create Contact', description: 'Create a new contact message', type: string, format: 'json')]
    function create(Request $request){
        $validated = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email',
            'subject'=>'required|string|max:255',
            'message'=>'required|string'
        ]);
       try {
            $contacts = Contact::create([
                'name'=>$validated['name'],
                'email'=>$validated['email'],
                'subject'=>$validated['subject'],
                'message'=>$validated['message']
            ]);

            return response()->json([
                "success" => true,
                "data" => $contacts
            ]);
       } catch (\Throwable $th) {
            throw $th;
       }
    }

    #[PathParameter('View All Contact')]
    function getAll(){
        $contacts = Contact::all()->where('deletedAt', null);

        if ($contacts->isEmpty()) {
            return response()->json([
                "success" => false,
                "message" => "No contacts found"
            ], 404);
        }
        return response()->json([
            "success"=>true,
            "data"=>$contacts
        ]);
    }

   #[PathParameter('SoftDelete', description: 'Soft delete a contact by ID', type: string, format: 'json')]
    public function delete($id)
    {
        try {
            $destroy = Contact::where([
                'id'=>$id,
                'deletedAt'=>null
                ])->update([
                'deletedAt' => now()
            ]);

            if ($destroy) {
                return response()->json([
                    'success' => true,
                    'message' => 'Contact soft-deleted successfully'
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'Contact not found'
            ], 404);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}
