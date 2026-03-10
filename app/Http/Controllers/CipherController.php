<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CipherController extends Controller
{
    public function index()
    {
        return view('cipher');
    }

    public function encrypt(Request $request)
    {
        $text = $request->text;
        $shift = $request->shift;
        $result = "";

        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];

            if (ctype_alpha($char)) {
                $ascii = ord($char);
                $base = ctype_upper($char) ? 65 : 97;
                $result .= chr(($ascii - $base + $shift) % 26 + $base);
            } else {
                $result .= $char;
            }
        }

        return back()->with('result', $result);
    }

    public function decrypt(Request $request)
    {
        $text = $request->text;
        $shift = $request->shift;
        $result = "";

        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];

            if (ctype_alpha($char)) {
                $ascii = ord($char);
                $base = ctype_upper($char) ? 65 : 97;
                $result .= chr(($ascii - $base - $shift + 26) % 26 + $base);
            } else {
                $result .= $char;
            }
        }

        return back()->with('result', $result);
    }
}