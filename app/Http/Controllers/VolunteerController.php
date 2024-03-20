<?php

namespace App\Http\Controllers;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerController extends Controller{
    public function index()
{
    $volunteers = Volunteer::all();
    return view('volunteers.index', compact('volunteers'));
}
    
 public function store(Request $request){


    $request->validate([
        'full_name' => 'required|string|max:255',
        'email' => 'unique|required|email|max:255',
        'description' => 'required|string',
    ]);

    // Store the volunteer information in the database
    Volunteer::create([
        'full_name' => $request->input('full_name'),
        'email' => $request->input('email'),
        'description' => $request->input('description'),
    ]);

    // Optionally, you can redirect the user after successful submission
    return view('team')->with('success','Votre demande a été soumise!');
}
public function show($id)
{
    $volunteer = Volunteer::find($id);

    if (!$volunteer) {
        return redirect()->route('volunteers.index')->with('error', 'Volunteer not found.');
    }

    return view('volunteers.show', ['volunteer' => $volunteer]);
}
    public function destroy(Volunteer $volunteer,$id)
{
    $volunteer = Volunteer::find($id);
    $volunteer->delete();

    return redirect()->route('volunteers.index')->with('success', 'Volunteer deleted successfully.');
   
}
}