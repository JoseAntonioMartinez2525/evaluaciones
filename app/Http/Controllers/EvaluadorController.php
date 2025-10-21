<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Signature;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManagerStatic as Image;

class EvaluadorController extends Controller
{

    public function index() // bienvenida evaluador con formulario
    {
        $user = Auth::user();
        $signature = $user->signature;
        return view('evaluador.welcome', compact('user', 'signature'));
    }

    public function storeSignature(Request $request)
    {
        $request->validate([
            //'name' => 'required|string',
            'signature' => 'required|image|mimes:png,jpg,jpeg|max:5120'
        ]);

        $user = Auth::user();

        $file = $request->file('signature');
        $mime = $file->getClientMimeType();
        $extension = $file->getClientOriginalExtension();

        // preparar carpeta
        $path = storage_path('app/public/signatures');
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        $filename = 'firma_user_' . $user->id . '.png'; // guardamos siempre png final

        // Si jpg/jpeg -> quitar fondo (convertir a png con transparencia)
        if (in_array($extension, ['jpg', 'jpeg'])) {
            // Usamos Imagick a través de Intervention o directamente Imagick si disponible
            if (extension_loaded('imagick')) {
                $imagick = new \Imagick($file->getRealPath());
                $imagick->setImageFormat('png');

                // Asegurar canal alfa activo
                $imagick->setImageAlphaChannel(\Imagick::ALPHACHANNEL_ACTIVATE);

                // Convertir fondo blanco (y tonos cercanos) en transparente
                $imagick->transparentPaintImage('#ffffff', 0.0, 0.15 * \Imagick::getQuantumRange()['quantumRangeLong'], false);

                // Quitar fondo completamente blanco adicional si quedó algo
                $imagick->floodFillPaintImage('transparent', 0, '#ffffff', 0, 0, false);

                // Guardar imagen final
                $imagick->writeImage($path . '/' . $filename);
                $imagick->clear();
                $imagick->destroy();
            } else {
                // Fallback con Intervention: convertir fondo blanco a transparente aproximado
                $img = Image::make($file->getRealPath())->encode('png');
                // No hay método directo para quitar fondo con Intervention puro;
                // simple approach: attempt to set white to transparent pixel by pixel
                $imageResource = imagecreatefromstring($img);
                imagesavealpha($imageResource, true);
                $width = imagesx($imageResource);
                $height = imagesy($imageResource);
                $transparent = imagecolorallocatealpha($imageResource, 0, 0, 0, 127);
                for ($x = 0; $x < $width; $x++) {
                    for ($y = 0; $y < $height; $y++) {
                        $rgba = imagecolorat($imageResource, $x, $y);
                        $r = ($rgba >> 16) & 0xFF;
                        $g = ($rgba >> 8) & 0xFF;
                        $b = $rgba & 0xFF;
                        // si cerca de blanco -> transparente (umbral)
                        if ($r > 240 && $g > 240 && $b > 240) {
                            imagesetpixel($imageResource, $x, $y, $transparent);
                        }
                    }
                }
                imagepng($imageResource, $path . '/' . $filename);
                imagedestroy($imageResource);
            }
        } else {
            // PNG: solo mover directo (mantener transparencia)
            $img = Image::make($file->getRealPath())->encode('png');
            file_put_contents($path . '/' . $filename, $img);
        }

        // Guardar en DB (crear o actualizar)
        $sig = Signature::updateOrCreate(
            ['user_id' => $user->id],
            ['filename' => 'signatures/' . $filename, 'mime' => 'image/png']
        );

        return redirect()
            ->route('evaluador.home')
            ->with('success', 'Firma subida correctamente.');
    }

    // endpoint para obtener firma (ej: mostrar)
    public function showSignature()
    {
        $user = Auth::user();
        return $user->signature ? asset('storage/' . $user->signature->filename) : null;
    }
}
