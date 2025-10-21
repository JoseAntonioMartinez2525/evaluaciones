<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Signature;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{

    public function index()
    {
        $evaluadores = User::where('role', 'evaluador')->with('signature')->get();
        return view('admin.welcome', compact('evaluadores'));
    }



    // listar firmas, etc
    public function listSignatures()
    {
        $signs = Signature::with('user')->get();
        return view('admin.signatures', compact('signs'));
    }

    public function previewPDF($id)
    {
        $user = User::with('signature')->findOrFail($id);
        $pdf = Pdf::loadView('admin.report', compact('user'));
        return $pdf->stream('reporte_usuario.pdf');
    }

    public function downloadPDF($id)
    {
        $user = User::with('signature')->findOrFail($id);
        $pdf = Pdf::loadView('admin.report', compact('user'));
        return $pdf->download('reporte_usuario.pdf');
    }
}