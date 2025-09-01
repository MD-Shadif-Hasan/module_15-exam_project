<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class FormController extends Controller
{
    
    public function showForm(Request $request)
    {
        
        $fileUploaded = $request->cookie('file_uploaded', false);
        return view('form', compact('fileUploaded'));
    }

    
    public function handleForm(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
            'file'  => 'nullable|file|mimes:jpg,jpeg,png,pdf,docx|max:2048',
        ]);

        $fileName = null;

        
        if ($request->hasFile('file')) {
            $fileName = time().'_'.$request->file('file')->getClientOriginalName();
            $request->file('file')->storeAs('uploads', $fileName, 'public');

            
            cookie()->queue(cookie('file_uploaded', true, 60));
        }

        
        Session::flash('success', 'Form submitted successfully!');
        Session::put('formData', [
            'name'  => $request->name,
            'email' => $request->email,
            'file'  => $fileName,
        ]);

        return redirect()->route('form.confirmation');
    }

  
    public function confirmation()
    {
        $formData = Session::get('formData', []);
        return view('confirmation', compact('formData'));
    }
}
