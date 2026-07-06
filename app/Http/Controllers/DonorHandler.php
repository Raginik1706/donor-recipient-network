<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donor;
use App\Models\BloodRequest;
use App\Models\Contact;
// use App\Models\Register;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Hash;

class DonorHandler extends Controller
{
    
    public function donorRegister(Request $request)
    {
      try{

         DB::beginTransaction();

         Donor::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email?? null,
            'address' =>$request->address,
            'age' =>$request->age,
            'gender' =>$request->gender,
            'bloodGroup' =>$request->bloodGroup



         ]);
         DB::commit();
         return back()->with('success' , 'Donor Registered Successfully!');

         
      }catch(\Exception $e)
      {
         DB::rollBack();
      }
   }
   public function findDonor(Request $request)
{
    $request->validate([
        'blood_group' => 'required',
        'locality' => 'required'
    ]);

    $query = Donor::where('bloodGroup', $request->blood_group);

    // add condition WITHOUT overriding
    if ($request->locality) {
        $query->where('address', 'LIKE', '%' . $request->locality . '%');
    }

    $donors = $query->get();

    return back()->with('donors', $donors);
}
  public function bloodRequest(Request $request)
{
    try {
        DB::beginTransaction();

        $request->validate([
            'name' => 'required',
            'contact' => 'required|digits_between:10,15',
            'bloodGroup' => 'required',
            'location' => 'required',
            'email' => 'nullable|email',
            'message' => 'nullable'
        ]);

        BloodRequest::create([
            'name' => $request->name,
            'contact' => $request->contact,
            'blood_group' => $request->bloodGroup,
            'location' => $request->location,
            'email' => $request->email ?? null,
            'message' => $request->message ?? null
        ]);

        DB::commit();

        return back()->with('success', 'Request sent successfully!');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Something went wrong!');
      }
   }

   public function contactInfo(Request $request)
   {
        try{
            DB::beginTransaction();
            $request->validate([
                    'name'=>'required',
                    'phone'=>'required|digits_between:10,15',
                    'email'=>'required|email',
                    'message'=> 'required'

            ]);
            Contact::create([
                    'name' => $request->name,
                    'phone' =>$request->phone,
                    'email' =>$request->email,
                    'message'=>$request->message


            ]);
            DB::commit();
            return back()->with('success' ,'Message sent successfully');

        }catch(\Exception $e)
        {
            DB::rollBack();
             return back()->with('error', 'Something went wrong');
        }
   }
}
